<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    // Show Login Form
    public function showLogin() {
        return view('auth.login');
    }

    // Handle Login
    public function login(Request $request) {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/dashboard');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ]);
    }

    // Show Register Form
    public function showRegister() {
        return view('auth.register');
    }

    // Handle Register
    public function register(Request $request) {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:admin,donor,volunteer,ngo',
            'phone' => 'nullable|string',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'], // Model cast handles hashing
            'role' => $validated['role'],
            'phone' => $validated['phone'] ?? null,
            'status' => 'active',
        ]);

        // Create matching profile
        if ($user->role === 'donor') {
            \App\Models\Donor::create([
                'user_id' => $user->id,
                'address' => $request->address ?? 'Not provided',
                'city' => $request->city ?? 'Not provided'
            ]);
        } elseif ($user->role === 'volunteer') {
            \App\Models\Volunteer::create([
                'user_id' => $user->id,
                'availability_status' => 'available',
                'area_of_service' => $request->area_of_service ?? null
            ]);
        } elseif ($user->role === 'ngo') {
            \App\Models\NgoProfile::create([
                'user_id' => $user->id,
                'organization_name' => $user->name,
                'contact_person' => 'Not provided',
                'city' => $request->city ?? 'Not provided',
                'address' => $request->address ?? 'Not provided'
            ]);
        }

        Auth::login($user);

        return redirect('/dashboard');
    }

    // Handle Logout
    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
