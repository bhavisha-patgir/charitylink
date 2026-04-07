<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Donation;
use App\Models\NgoRequest;
use App\Models\Volunteer;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    /**
     * Admin Dashboard Overview
     */
    public function index()
    {
        // Stats
        $stats = [
            'donors' => User::where('role', 'donor')->count(),
            'ngos' => User::where('role', 'ngo')->count(),
            'total_donations' => Donation::count(),
            'pending_approvals' => Donation::where('donation_status', 'pending')->count() + NgoRequest::where('request_status', 'pending')->count(),
            'active_campaigns' => \App\Models\Campaign::where('status', 'active')->count(),
        ];

        // Charts Data
        // 1. Weekly Donations (Last 7 Days) - Count of donations
        $weeklyStats = Donation::selectRaw('DATE(created_at) as date, COUNT(*) as total')
            ->where('created_at', '>=', now()->subDays(6)) // 7 days inc today
            ->groupBy('date')
            ->orderBy('date')
            ->get();
            
        $weeklyDonations = [];
        $weekLabels = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $dayName = now()->subDays($i)->format('D');
            $found = $weeklyStats->firstWhere('date', $date);
            $weeklyDonations[] = $found ? $found->total : 0;
            $weekLabels[] = $dayName;
        }

        // 2. Monthly Donations (Current Year) - Count of donations
        $donationsThisYear = Donation::whereYear('created_at', date('Y'))->get();
            
        $monthlyDonations = array_fill(0, 12, 0); // Jan-Dec
        foreach ($donationsThisYear as $donation) {
            $monthIndex = (int)$donation->created_at->format('n') - 1;
            $monthlyDonations[$monthIndex]++;
        }

        // Recent Activity
        // Using ActivityLog if available, or fallback to latest donations
        try {
            $recentActivity = \App\Models\ActivityLog::with('user')->latest()->take(5)->get();
        } catch (\Exception $e) {
            // Fallback if table doesn't exist yet/migration issue
            $recentActivity = collect([]); 
        }

        return view('admin.dashboard', compact('stats', 'weeklyDonations', 'weekLabels', 'monthlyDonations', 'recentActivity'));
    }

    /**
     * User Management
     */
    public function users(Request $request)
    {
        $query = User::query();

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        $users = $query->latest()->paginate(15);

        return view('admin.users.index', compact('users'));
    }

    /**
     * Toggle User Status
     */
    public function toggleUserStatus(User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'You cannot deactivate your own account.');
        }

        $user->status = $user->status === 'active' ? 'inactive' : 'active';
        $user->save();

        return back()->with('success', 'User status updated successfully.');
    }

    /**
     * Donation Management
     */
    public function donations()
    {
        $donations = Donation::with('donor.user')->latest()->paginate(15);
        return view('admin.donations.index', compact('donations'));
    }

    /**
     * Approve/Reject Donation
     */
    public function updateDonationStatus(Request $request, Donation $donation)
    {
        $request->validate(['status' => 'required|in:approved,rejected']);

        $donation->update(['donation_status' => $request->status]);

        return back()->with('success', 'Donation status updated to ' . $request->status);
    }

    /**
     * NGO Request Management
     */
    public function requests(Request $request)
    {
        $query = NgoRequest::with(['donation', 'ngo', 'ngo.ngoProfile'])->latest();

        if ($request->filled('search')) {
            $query->whereHas('ngo', function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhereHas('ngoProfile', function($subQ) use ($request) {
                      $subQ->where('organization_name', 'like', '%' . $request->search . '%');
                  });
            })->orWhereHas('donation', function($q) use ($request) {
                $q->where('description', 'like', '%' . $request->search . '%')
                  ->orWhere('resource_type', 'like', '%' . $request->search . '%');
            });
        }

        $requests = $query->paginate(15);
        return view('admin.requests.index', compact('requests'));
    }

    public function updateRequestStatus(Request $request, NgoRequest $ngoRequest)
    {
        $request->validate(['status' => 'required|in:approved,rejected']);

        // Logic constraint: Cannot approve if donation is not approved or already taken?
        // For simplicity, we assume donation is good.
        
        $ngoRequest->update(['request_status' => $request->status]);

        return back()->with('success', 'Request status updated.');
    }

    /**
     * Task Management (Volunteer Assignments)
     */
    public function tasks()
    {
        $tasks = Task::with(['volunteer', 'volunteer.user', 'donation'])->latest()->paginate(15);
        $volunteers = Volunteer::with('user')->where('availability_status', 'available')->get();
        // Donations ready for assignment (Approved, but maybe not yet assigned?)
        // In real app, we filter strict. Here: Status 'approved'.
        $donations = Donation::where('donation_status', 'approved')->get();

        return view('admin.tasks.index', compact('tasks', 'volunteers', 'donations'));
    }

    public function assignTask(Request $request)
    {
        $request->validate([
            'donation_id' => 'required|exists:donations,id',
            'volunteer_id' => 'required|exists:volunteers,id',
        ]);

        // Create Task
        Task::create([
            'donation_id' => $request->donation_id,
            'volunteer_id' => $request->volunteer_id,
            'assigned_by' => Auth::id(),
            'task_status' => 'assigned',
            'assigned_date' => now(),
        ]);

        // Update Volunteer Status
        Volunteer::where('id', $request->volunteer_id)->update(['availability_status' => 'busy']);

        return back()->with('success', 'Task assigned successfully.');
    }

    /**
     * Credits Management
     */
    public function credits()
    {
        $volunteers = Volunteer::with(['user', 'user.wallet'])->get();
        return view('admin.credits.index', compact('volunteers'));
    }

    public function updateCredits(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'action' => 'required|in:add,deduct',
            'amount' => 'required|integer|min:1',
            'reason' => 'required|string|max:255',
        ]);

        $user = User::findOrFail($request->user_id);
        $wallet = $user->wallet ?? \App\Models\CreditWallet::create(['user_id' => $user->id, 'total_credits' => 0]);

        if ($request->action === 'add') {
            $wallet->increment('total_credits', $request->amount);
        } else {
            if ($wallet->total_credits < $request->amount) {
                return back()->with('error', 'Insufficient credits to deduct.');
            }
            $wallet->decrement('total_credits', $request->amount);
        }

        // Log transaction
        \App\Models\CreditTransaction::create([
            'user_id' => $user->id,
            'credits' => $request->amount,
            'transaction_type' => $request->action === 'add' ? 'earned' : 'spent',
            'reference_note' => "Admin Adjustment: " . $request->reason,
        ]);

        return back()->with('success', 'Credits updated successfully.');
    }

    /**
     * Contact Messages
     */
    public function messages()
    {
        $messages = \App\Models\ContactMessage::latest()->paginate(15);
        return view('admin.contacts.index', compact('messages'));
    }

    public function toggleMessageStatus(\App\Models\ContactMessage $message)
    {
        $newStatus = $message->status === 'pending' ? 'replied' : 'pending';
        $message->update(['status' => $newStatus]);
        
        return back()->with('success', 'Message status updated to ' . ucfirst($newStatus));
    }

    public function destroyMessage(\App\Models\ContactMessage $message)
    {
        $message->delete();
        return back()->with('success', 'Message deleted successfully.');
    }

    /**
     * Settings & Profile
     */
    public function settings()
    {
        $admin = Auth::guard('admin')->user();
        return view('admin.settings.index', compact('admin'));
    }

    public function updateSettings(Request $request)
    {
        $admin = Auth::guard('admin')->user();
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:admins,email,' . $admin->id,
            'phone' => 'nullable|string|max:20',
        ]);

        $admin->update($request->only('name', 'email', 'phone'));

        return back()->with('success', 'Profile updated successfully.');
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:8|confirmed',
        ]);

        $admin = Auth::guard('admin')->user();

        if (!\Illuminate\Support\Facades\Hash::check($request->current_password, $admin->password)) {
            return back()->withErrors(['current_password' => 'Incorrect current password.']);
        }

        $admin->update(['password' => \Illuminate\Support\Facades\Hash::make($request->new_password)]);

        return back()->with('success', 'Password changed successfully.');
    }

    /**
     * Activity Logs
     */
    public function logs()
    {
        // Assuming ActivityLog model exists and has 'user' relation
        $logs = \App\Models\ActivityLog::with('user')->latest()->paginate(20);
        return view('admin.logs.index', compact('logs'));
    }

    /**
     * Donor Management
     */
    public function donors(Request $request)
    {
        $query = User::where('role', 'donor');
        
        // Eager load total donations count instead of amount (as amount doesn't exist)
        $query->withCount('donations');

        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        $donors = $query->latest()->paginate(15);
        return view('admin.donors.index', compact('donors'));
    }

    public function donorHistory(User $user)
    {
        if ($user->role !== 'donor') {
            return back()->with('error', 'User is not a donor.');
        }

        $donations = $user->donations()->latest()->paginate(15);
        return view('admin.donors.history', compact('user', 'donations'));
    }

    /**
     * Campaign Management
     */
    public function campaigns()
    {
        $campaigns = \App\Models\Campaign::latest()->paginate(9);
        return view('admin.campaigns.index', compact('campaigns'));
    }

    public function storeCampaign(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'target_amount' => 'required|numeric|min:1',
            'deadline' => 'nullable|date',
        ]);

        \App\Models\Campaign::create($request->all());

        return back()->with('success', 'Campaign created successfully.');
    }
    
    public function updateCampaign(Request $request, \App\Models\Campaign $campaign)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'target_amount' => 'required|numeric|min:1',
            'deadline' => 'nullable|date',
            'status' => 'required|in:active,completed,cancelled',
        ]);

        $campaign->update($request->all());
        
        return back()->with('success', 'Campaign updated successfully.');
    }

    public function destroyCampaign(\App\Models\Campaign $campaign)
    {
        $campaign->delete();
        return back()->with('success', 'Campaign deleted successfully.');
    }

    /**
     * Notifications
     */
    public function notifications()
    {
        return view('admin.notifications.index');
    }
}
