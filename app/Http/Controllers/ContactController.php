<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function send(Request $request)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email',
            'phone'   => 'nullable|string|max:20',
            'branch'  => 'required|string',
            'message' => 'nullable|string',
        ]);

        
        Mail::send('emails.contact', ['data' => $validated], function ($message) use ($validated) {
            $message->to('owner@example.com') 
                    ->subject('New Contact Message from ' . $validated['name']);
        });

        return back()->with('success', 'Message sent successfully!');
    }
}
