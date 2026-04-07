<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Donation;
use App\Models\Newsletter;

class HomeController extends Controller
{
    public function index()
    {
        $stats = [
            'total_donations' => Donation::count(),
            'active_volunteers' => User::where('role', 'volunteer')->count(),
            'registered_ngos' => User::where('role', 'ngo')->count(),
            'lives_impacted' => Donation::where('donation_status', 'completed')->sum('quantity') ?: 1500, // Fallback if no data
        ];

        return view('welcome', compact('stats'));
    }

    public function about()
    {
        $stats = [
            'total_donations' => Donation::where('donation_status', 'completed')->count(),
            'active_volunteers' => User::where('role', 'volunteer')->count(),
            'registered_ngos' => User::where('role', 'ngo')->count(),
            'lives_impacted' => Donation::where('donation_status', 'completed')->sum('quantity') ?: 1500,
        ];

        return view('about', compact('stats'));
    }

    public function subscribe(Request $request)
    {
        $request->validate([
            'email' => 'required|email|unique:newsletters,email',
        ]);

        Newsletter::create($request->only('email'));

        return response()->json(['message' => 'Successfully subscribed to our newsletter!']);
    }
}
