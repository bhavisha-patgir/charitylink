<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DonationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();
        
        // Donor: View own donations
        if ($user->role === 'donor') {
            // Safeguard: Create donor profile if missing (or redirect with error)
            if (!$user->donor) {
                \App\Models\Donor::create([
                    'user_id' => $user->id,
                    'address' => 'Not provided',
                    'city' => 'Not provided',
                ]);
                $user->load('donor'); // Reload relationship
            }

            $donorId = $user->donor->id;
            $donationsQuery = Donation::where('donor_id', $donorId);
            $donations = $donationsQuery->latest()->paginate(10);
            
            // Statistics for Dashboard Cards
            $stats = [
                'total' => Donation::where('donor_id', $donorId)->count(),
                'pending' => Donation::where('donor_id', $donorId)->where('donation_status', 'pending')->count(),
                'accepted' => Donation::where('donor_id', $donorId)->whereIn('donation_status', ['approved', 'assigned'])->count(),
                'completed' => Donation::where('donor_id', $donorId)->where('donation_status', 'completed')->count(),
            ];

            return view('donations.index', compact('donations', 'stats'));
        }

        // NGO: View all available donations
        if ($user->role === 'ngo') {
            $donations = Donation::where('donation_status', 'approved')->orWhere('donation_status', 'pending')->orderBy('created_at', 'desc')->get();
            // Note: Different view or same view with different columns? 
            // For this specific task, we focus on Donor CRUD.
            return view('donations.index', compact('donations')); 
        }

        return abort(403);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function list()
    {
        $user = Auth::user();
        if (!$user->donor) {
             return redirect()->route('dashboard')->with('error', 'Profile not found.');
        }
        $donations = $user->donations()->latest()->paginate(10);
        return view('donations.list', compact('donations'));
    }

    public function profile()
    {
        $user = Auth::user();
        return view('donor.profile', compact('user'));
    }

    public function vault()
    {
        $user = Auth::user();
        $wallet = \App\Models\CreditWallet::firstOrCreate(
            ['user_id' => $user->id],
            ['total_credits' => 0]
        );
        $transactions = \App\Models\CreditTransaction::where('user_id', $user->id)
                        ->latest()
                        ->paginate(10);
        return view('donor.vault', compact('user', 'wallet', 'transactions'));
    }

    public function notifications()
    {
        $user = Auth::user();
        $notifications = \App\Models\Notification::where('user_id', $user->id)
                            ->latest()
                            ->get();

        // Mark as read
        \App\Models\Notification::where('user_id', $user->id)->update(['is_read' => true]);

        return view('donor.notifications', compact('notifications'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('donations.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'resource_type' => 'required|in:food,clothes,books,essentials',
            'quantity' => 'required|integer|min:1',
            'description' => 'required|string',
            'pickup_address' => 'required|string',
            'city' => 'required|string',
            'preferred_pickup_date' => 'nullable|date|after_or_equal:today',
        ]);

        $validated['donation_status'] = 'pending';
        // Ensure donor_id is set to the Donor profile ID
        if (!$request->user()->donor) {
            return back()->with('error', 'Please complete your profile before donating.');
        }
        $validated['donor_id'] = $request->user()->donor->id;
        Donation::create($validated);

        return redirect()->route('donor.donations.index')->with('success', 'Donation posted successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Donation $donation)
    {
        // Simple view logic
        return view('donations.show', compact('donation'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Donation $donation)
    {
        $user = Auth::user();
        // Authorization: Only owner can edit
        if (!$user->donor || $donation->donor_id !== $user->donor->id) {
            abort(403);
        }

        // Logic restrict: Only pending can be edited
        if ($donation->donation_status !== 'pending') {
            return back()->with('error', 'Cannot edit donation that is already processing.');
        }

        return view('donations.edit', compact('donation'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Donation $donation)
    {
        $user = $request->user();
        if (!$user->donor || $donation->donor_id !== $user->donor->id) {
            abort(403);
        }

        if ($donation->donation_status !== 'pending') {
            return back()->with('error', 'Cannot update donation that is already processing.');
        }

        $validated = $request->validate([
            'resource_type' => 'required|in:food,clothes,books,essentials',
            'quantity' => 'required|integer|min:1',
            'description' => 'required|string',
            'pickup_address' => 'required|string',
            'city' => 'required|string',
            'preferred_pickup_date' => 'nullable|date|after_or_equal:today',
        ]);

        $donation->update($validated);

        return redirect()->route('donor.donations.index')->with('success', 'Donation updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Donation $donation)
    {
        $user = Auth::user();
        if (!$user->donor || $donation->donor_id !== $user->donor->id) {
            abort(403);
        }

        if ($donation->donation_status !== 'pending') {
            return back()->with('error', 'Cannot delete donation that is already processing.');
        }

        $donation->delete();

        return redirect()->route('donor.donations.index')->with('success', 'Donation deleted successfully!');
    }
    public function updateProfile(\Illuminate\Http\Request $request)
    {
        $user = Auth::user();
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $user->name = $request->name;
        $user->phone = $request->phone;
        if ($request->filled('password')) {
            $user->password = \Illuminate\Support\Facades\Hash::make($request->password);
        }
        $user->save();

        return redirect()->back()->with('success', 'Profile updated successfully.');
    }
}
