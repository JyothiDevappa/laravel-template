<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function showForm()
    {
        return view('contact-us');
    }

    public function submit(Request $request)
    {
        // dd('Form reached controller!');

        $data = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email',
            'phone' => 'nullable|string',
            'city' => 'nullable|string',
            'message' => 'required|string',
        ]);

        // Send email to admin
        Mail::send('emails.contact', ['data' => $data], function ($message) use ($data) {
            $message->to('jyothidevappa0@gmail.com')
                    ->subject('New Contact Form Submission');
        });

        // Send welcome email to user
        Mail::send('emails.welcome', ['user' => (object)$data], function ($message) use ($data) {
            $message->to($data['email'])
                    ->subject('Welcome to Logistip!');
        });

        return back()->with('success', 'Your message has been sent successfully!');
    }
}
