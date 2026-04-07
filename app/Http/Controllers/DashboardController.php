<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'donor') {
            return redirect()->route('donor.donations.index');
        }

        if ($user->role === 'ngo') {
            return redirect()->route('ngo.dashboard');
        }

        if ($user->role === 'volunteer') {
            return redirect()->route('volunteer.dashboard');
        }

        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        return abort(403);
    }

    public function ngoIndex()
    {
        $user = Auth::user();

        // Standalone Resource Requests stats
        $myRequests = \App\Models\Request::where('user_id', $user->id);

        // Incoming Donation Mapping (NgoRequest) stats
        $ngoRequests = \App\Models\NgoRequest::where('ngo_id', $user->id);

        $stats = [
            'total_requests' => $myRequests->count(),
            'approved_requests' => $ngoRequests->where('request_status', 'approved')->count(),
            'received' => $ngoRequests->where('request_status', 'fulfilled')->count(),
            'pending_deliveries' => \App\Models\Task::whereHas('donation.ngoRequest', function ($q) use ($user) {
                $q->where('ngo_id', $user->id);
            })->where('task_status', '!=', 'completed')->count(),
        ];

        $recentRequests = \App\Models\Request::where('user_id', $user->id)->latest()->take(5)->get();

        return view('ngo.dashboard', compact('stats', 'recentRequests'));
    }
}
