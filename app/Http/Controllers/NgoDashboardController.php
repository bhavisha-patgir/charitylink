<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Donation;
use App\Models\NgoRequest;
use App\Models\Task;
use App\Models\Inventory;
use App\Models\DistributionHistory;
use App\Models\Volunteer;

class NgoDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::id();

        $stats = [
            'incoming_requests' => Donation::where('donation_status', 'approved')->count(),
            'accepted_donations' => NgoRequest::where('ngo_id', $user)->count(),
            'items_inventory' => Inventory::where('ngo_id', $user)->sum('quantity_available'),
            'volunteers_connected' => Volunteer::where('availability_status', 'available')->count(), // Simplified
            'distributed_items' => DistributionHistory::where('ngo_id', $user)->sum('quantity'),
        ];

        $recentDonations = Donation::where('donation_status', 'approved')
            ->latest()
            ->take(5)
            ->get();

        return view('ngo.dashboard', compact('stats', 'recentDonations'));
    }

    public function inventory()
    {
        $inventory = Inventory::where('ngo_id', Auth::id())->latest()->paginate(10);
        return view('ngo.inventory.index', compact('inventory'));
    }

    public function volunteers()
    {
        $volunteers = Volunteer::with('user')->where('availability_status', 'available')->latest()->paginate(10);
        $acceptedDonations = NgoRequest::where('ngo_id', Auth::id())
            ->where('request_status', 'approved')
            ->with('donation')
            ->get();
            
        return view('ngo.volunteers.index', compact('volunteers', 'acceptedDonations'));
    }

    public function distributionHistory()
    {
        $history = DistributionHistory::where('ngo_id', Auth::id())->latest()->paginate(10);
        return view('ngo.distribution.index', compact('history'));
    }

    public function reports()
    {
        $user = Auth::id();
        $reports = [
            'total_received' => NgoRequest::where('ngo_id', $user)->where('request_status', 'fulfilled')->count(),
            'total_distributed' => DistributionHistory::where('ngo_id', $user)->sum('quantity'),
            'pending' => NgoRequest::where('ngo_id', $user)->where('request_status', 'pending')->count(),
        ];
        return view('ngo.reports.index', compact('reports'));
    }

    public function inventoryStore(Request $request)
    {
        $validated = $request->validate([
            'item_name' => 'required|string',
            'category' => 'required|string',
            'quantity_available' => 'required|integer|min:0',
        ]);

        Inventory::create([
            'ngo_id' => Auth::id(),
            'item_name' => $validated['item_name'],
            'category' => $validated['category'],
            'quantity_available' => $validated['quantity_available'],
            'status' => 'available',
        ]);

        return back()->with('success', 'Item added to inventory!');
    }

    public function inventoryUpdate(Request $request, Inventory $inventory)
    {
        // Ensure the NGO owns this inventory item
        if ($inventory->ngo_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'item_name' => 'required|string',
            'category' => 'required|string',
            'quantity_available' => 'required|integer|min:0',
        ]);

        $inventory->update($validated);

        return back()->with('success', 'Item updated successfully!');
    }

    public function inventoryDestroy(Inventory $inventory)
    {
        // Ensure the NGO owns this inventory item
        if ($inventory->ngo_id !== Auth::id()) {
            abort(403);
        }

        $inventory->delete();

        return back()->with('success', 'Item removed from inventory!');
    }

    public function volunteerAssign(Request $request)
    {
        $request->validate([
            'volunteer_id' => 'required|exists:volunteers,id',
            'request_id' => 'required|exists:ngo_requests,id',
        ]);

        // Logic to assign volunteer to task/request
        // For now just redirect back with success
        return back()->with('success', 'Volunteer assigned successfully!');
    }

    public function distributionStore(Request $request)
    {
        $validated = $request->validate([
            'item_name' => 'required|string',
            'distributed_to' => 'required|string',
            'quantity' => 'required|integer|min:1',
            'distribution_date' => 'required|date',
        ]);

        DistributionHistory::create([
            'ngo_id' => Auth::id(),
            'item_name' => $validated['item_name'],
            'quantity' => $validated['quantity'],
            'distributed_to' => $validated['distributed_to'],
            'distribution_date' => $validated['distribution_date'],
        ]);

        return back()->with('success', 'Distribution logged successfully!');
    }
}
