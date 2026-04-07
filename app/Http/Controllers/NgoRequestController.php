<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use App\Models\NgoRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NgoRequestController extends Controller
{
    /**
     * Display a listing of available donations for NGOs.
     */
    public function index(Request $request)
    {
        $query = Donation::where('donation_status', 'approved');

        // Feature 3: Location-based Filtering (City)
        if ($request->filled('city')) {
            $query->where('city', 'like', '%' . $request->city . '%');
        }

        // Feature 3: Resource Type Filtering
        if ($request->filled('type')) {
            $query->where('resource_type', $request->type);
        }

        $donations = $query->latest()->get();

        return view('ngo.donations.index', compact('donations'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Donation $donation)
    {
        // Validation
        if ($donation->donation_status !== 'approved') {
            return back()->with('error', 'This donation is not available for request.');
        }

        // Check for duplicate request
        $existingRequest = NgoRequest::where('ngo_id', Auth::id())
                                     ->where('donation_id', $donation->id)
                                     ->first();

        if ($existingRequest) {
            return back()->with('error', 'You have already requested this donation.');
        }

        // Feature 2: Priority Request
        $priority = $request->input('priority', 'normal');

        // Create Request
        NgoRequest::create([
            'ngo_id' => Auth::id(),
            'donation_id' => $donation->id,
            'request_status' => 'requested',
            'priority' => $priority,
        ]);

        return redirect()->route('ngo.requests.index')->with('success', 'Donation requested successfully!');
    }

    /**
     * Show NGO's requested donations.
     */
    public function myRequests()
    {
        $requests = \App\Models\Request::where('user_id', Auth::id())
                                      ->latest()
                                      ->get();

        return view('ngo.requests.index', compact('requests'));
    }

    /**
     * Feature 4: Request History & Logs
     */
    public function history()
    {
        $requests = NgoRequest::where('ngo_id', Auth::id())
                              ->with('donation')
                              ->latest()
                              ->get();

        return view('ngo.requests.history', compact('requests'));
    }

    /**
     * Feature 5: Request Cancellation
     */
    public function cancel(NgoRequest $request)
    {
        if ($request->ngo_id !== Auth::id()) {
            abort(403);
        }

        if ($request->request_status !== 'requested') {
            return back()->with('error', 'Only pending requests can be cancelled.');
        }

        $request->update(['request_status' => 'cancelled']);

        return back()->with('success', 'Request cancelled successfully.');
    }

    public function deliveryStatus()
    {
        return view('ngo.deliveries.status');
    }

    public function notifications()
    {
        $user = Auth::user();
        $notifications = \App\Models\Notification::where('user_id', $user->id)
                            ->latest()
                            ->get();

        // Mark as read
        \App\Models\Notification::where('user_id', $user->id)->update(['is_read' => true]);

        return view('ngo.notifications', compact('notifications'));
    }

    public function incomingCollections()
    {
        return view('ngo.donations.incoming');
    }

    public function createStandalone()
    {
        return view('ngo.requests.create');
    }

    public function storeStandalone(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|in:food,clothes,medicine,books,others',
            'quantity_needed' => 'required|integer|min:1',
            'priority' => 'required|in:low,medium,high',
            'description' => 'required|string',
            'delivery_address' => 'required|string',
            'city' => 'required|string|max:100',
        ]);

        $validated['user_id'] = Auth::id();
        $validated['status'] = 'pending';

        \App\Models\Request::create($validated);

        return redirect()->route('ngo.requests.index')->with('success', 'Resource request posted successfully!');
    }
}
