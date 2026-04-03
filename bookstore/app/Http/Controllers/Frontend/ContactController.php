<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function index()
    {
        return view('frontend.contact.index');
    }

    public function send(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'order_number' => 'nullable|string|max:100',
            'message' => 'required|string|max:2000',
        ]);

        // Store the message (you could also send an email here)
        // For now, we'll just store it in session as a success message
        
        // Example of how to send email:
        // Mail::to('support@bookstore.com')->send(new ContactMessage($validated));

        return redirect()->back()->with('success', 'Thank you for your message! We will get back to you within 24 hours.');
    }
}
