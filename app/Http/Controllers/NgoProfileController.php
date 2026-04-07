<?php

namespace App\Http\Controllers;

use App\Models\NgoProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NgoProfileController extends Controller
{
    /**
     * Show the form for editing the NGO profile.
     */
    public function edit()
    {
        $user = Auth::user();
        $profile = $user->ngoProfile ?? new NgoProfile(['user_id' => $user->id]);

        return view('ngo.profile.edit', compact('profile'));
    }

    /**
     * Update the NGO profile.
     */
    public function update(Request $request)
    {
        $user = Auth::user();
        
        $validated = $request->validate([
            'organization_name' => 'required|string|max:255',
            'registration_number' => 'nullable|string|max:100',
            'contact_person' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'city' => 'required|string|max:100',
            'address' => 'required|string',
            'service_areas' => 'nullable|string', // Comma separated for simplicity in UI
        ]);

        $profile = $user->ngoProfile()->updateOrCreate(
            ['user_id' => $user->id],
            $validated
        );

        return redirect()->back()->with('success', 'Profile updated successfully!');
    }
}
