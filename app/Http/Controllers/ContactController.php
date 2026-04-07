<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    /**
     * Show the contact page.
     */
    public function index()
    {
        return view('contact');
    }

    /**
     * Store a contact message in the database.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'user_type' => 'required|in:Donor,NGO,Volunteer,Visitor',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|min:10',
            'attachment' => 'nullable|file|mimes:pdf,jpg,png,docx|max:2048',
        ]);

        if ($request->hasFile('attachment')) {
            $path = $request->file('attachment')->store('contact_attachments', 'public');
            $validated['file_path'] = $path;
        }

        // Remove attachment from validated array as it's not a column
        unset($validated['attachment']);

        ContactMessage::create($validated);

        return back()->with('success', 'Your message has been sent successfully! Our team will contact you shortly.');
    }
}
