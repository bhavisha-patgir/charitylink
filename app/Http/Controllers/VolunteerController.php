<?php

namespace App\Http\Controllers;

use App\Models\Volunteer;
use App\Models\Task;
use App\Models\CreditTransaction;
use App\Models\Donation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VolunteerController extends Controller
{
    /**
     * Display Volunteer Dashboard.
     */
    public function index()
    {
        $user = Auth::user();
        if (!$user->isVolunteer()) abort(403);

        $stats = [
            'active_tasks' => Task::where('volunteer_id', $user->volunteer->id ?? 0)
                                ->whereIn('task_status', ['assigned', 'in_progress'])
                                ->count(),
            'completed_tasks' => Task::where('volunteer_id', $user->volunteer->id ?? 0)
                                 ->where('task_status', 'completed')
                                 ->count()
        ];
                             
        // Credits
        $wallet = \App\Models\CreditWallet::firstOrCreate(['user_id' => $user->id]);

        // Recent Tasks & Transactions
        $recentTasks = Task::where('volunteer_id', $user->volunteer->id ?? 0)
                            ->whereIn('task_status', ['assigned', 'in_progress'])
                            ->with('donation')
                            ->latest()
                            ->take(5)
                            ->get();

        $recentTransactions = \App\Models\CreditTransaction::where('user_id', $user->id)
                                ->latest()
                                ->take(5)
                                ->get();

        return view('dashboard.volunteer', compact('stats', 'wallet', 'recentTasks', 'recentTransactions'));
    }

    public function tasks(Request $request)
    {
        $user = Auth::user();
        $type = $request->query('type', 'assigned');

        if ($type === 'available') {
            $donations = Donation::where('donation_status', 'approved')
                ->whereDoesntHave('task')
                ->with(['donor', 'ngoRequest.ngo.ngoProfile'])
                ->latest()
                ->get();

            return view('volunteer.tasks.index', [
                'donations' => $donations,
                'tasks' => collect(),
                'type' => $type
            ]);
        }

        $tasks = Task::where('volunteer_id', $user->volunteer->id ?? 0)
                     ->whereIn('task_status', ['assigned', 'in_progress'])
                     ->with(['donation.donor', 'donation.ngoRequest.ngo.ngoProfile'])
                     ->latest()
                     ->get();

        return view('volunteer.tasks.index', [
            'donations' => collect(),
            'tasks' => $tasks,
            'type' => $type
        ]);
    }

    /**
     * Claim an available donation as a task.
     */
    public function claimTask(Donation $donation)
    {
        $user = Auth::user();
        $volunteer = $user->volunteer;

        if (!$volunteer) {
            return redirect()->back()->with('error', 'Volunteer profile not found.');
        }

        // Check if already assigned
        if ($donation->donation_status !== 'approved' || $donation->task) {
            return redirect()->back()->with('error', 'This donation is no longer available.');
        }

        // Create Task
        Task::create([
            'donation_id' => $donation->id,
            'volunteer_id' => $volunteer->id,
            'assigned_by' => $user->id, // Self-assigned
            'task_status' => 'assigned',
            'assigned_date' => now(),
        ]);

        // Update Donation Status
        $donation->update(['donation_status' => 'assigned']);

        return redirect()->route('volunteer.tasks', ['type' => 'assigned'])->with('success', 'Task claimed successfully! You can now start the pickup.');
    }

    /**
     * Update Task Status (Accept/Complete).
     */
    public function updateTaskStatus(Request $request, Task $task)
    {
        $user = Auth::user();
        if ($task->volunteer_id != $user->volunteer->id) abort(403);

        $status = $request->input('status'); // in_progress, completed

        if ($status == 'in_progress' && $task->task_status == 'assigned') {
            $task->update(['task_status' => 'in_progress']);
            // Notify NGO? (Logic to come)
        } elseif ($status == 'completed' && $task->task_status == 'in_progress') {
            $task->update([
                'task_status' => 'completed',
                'completed_date' => now(),
            ]);

            // Mark Donation as Fulfilled/Completed?
            // Usually donation is 'completed' once delivered.
            if ($task->donation) {
                $task->donation->update(['donation_status' => 'completed']);
            }

            // Award Credits
            \App\Models\CreditWallet::firstOrCreate(['user_id' => $user->id])->increment('total_credits', 50); // 50 credits per task
            
            \App\Models\CreditTransaction::create([
                'user_id' => $user->id,
                'transaction_type' => 'earned',
                'credits' => 50,
                'reference_note' => 'Completed Task #' . $task->id,
            ]);
        }

        return redirect()->back()->with('success', 'Task status updated successfully!');
    }

    /**
     * Volunteer Profile Edit.
     */
    public function profile()
    {
        $user = Auth::user();
        // Ensure volunteer record exists
        $profile = Volunteer::firstOrCreate(['user_id' => $user->id]);

        return view('volunteer.profile', compact('user', 'profile'));
    }

    /**
     * Update Profile.
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        $volunteer = Volunteer::where('user_id', $user->id)->firstOrFail();

        $request->validate([
            'phone' => 'required|string|max:20',
            'city' => 'required|string|max:100',
            'area_of_service' => 'nullable|string|max:255',
        ]);

        $user->update(['phone' => $request->phone]); // Phone is in users table
        
        $volunteer->update([
            'city' => $request->city,
            'area_of_service' => $request->area_of_service,
            'vehicle_available' => $request->has('vehicle_available'),
            'availability_status' => $request->has('available') ? 'available' : 'busy',
        ]);

        return redirect()->back()->with('success', 'Profile updated successfully!');
    }
    
    /**
     * History
     */
    public function history()
    {
         $user = Auth::user();
         $tasks = Task::where('volunteer_id', $user->volunteer->id ?? 0)
                     ->where('task_status', 'completed')
                     ->with('donation')
                     ->latest()
                     ->get();
                     
         return view('volunteer.history', compact('tasks'));
    }

    /**
     * Notifications
     */
    public function notifications()
    {
        $user = Auth::user();
        $notifications = \App\Models\Notification::where('user_id', $user->id)
                            ->latest()
                            ->get();

        // Mark all as read when visiting page
        \App\Models\Notification::where('user_id', $user->id)->update(['is_read' => true]);

        return view('volunteer.notifications', compact('notifications'));
    }

    /**
     * Credit Wallet
     */
    public function wallet()
    {
        $user = Auth::user();
        $wallet = \App\Models\CreditWallet::firstOrCreate(['user_id' => $user->id]);
        
        // Ensure total is synced with transactions
        $wallet->recalculateTotal();

        $transactions = \App\Models\CreditTransaction::where('user_id', $user->id)
                            ->latest()
                            ->get();

        return view('volunteer.wallet', compact('wallet', 'transactions'));
    }
}
