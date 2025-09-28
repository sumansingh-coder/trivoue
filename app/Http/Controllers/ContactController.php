<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function show()
    {
        return view('pages.contact');
    }

    public function send(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'message' => 'required|string',
        ]);

        // Send email
        Mail::raw("Name: {$data['name']}\nEmail: {$data['email']}\n\nMessage:\n{$data['message']}", function ($message) use ($data) {
            $message->to('your-email@example.com') // replace with your email
                    ->subject('New Contact Form Submission');
        });

        return back()->with('success', 'Thank you for your message. We will get back to you soon!');
    }
}
