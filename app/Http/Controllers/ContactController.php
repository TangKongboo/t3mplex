<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function show()
    {
        return view('pages.contact');
    }

    public function submit(Request $request)
    {
        $data = $request->validate([
            'name' => ['required','string','max:120'],
            'email' => ['required','email','max:190'],
            'phone' => ['nullable','string','max:50'],
            'subject' => ['nullable','string','max:190'],
            'message' => ['required','string','max:5000'],
        ]);

        $msg = ContactMessage::create($data);

        // Optional: send email (configure MAIL_ in .env)
        // Mail::raw("New message from {$msg->name}\n\n{$msg->message}", function($m) use ($msg) {
        //   $m->to(config('mail.from.address'))->subject($msg->subject ?? 'New Contact Message');
        // });

        return back()->with('success', 'Thanks! We will contact you soon.');
    }
}