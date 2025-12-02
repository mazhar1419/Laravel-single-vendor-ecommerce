<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class NewsletterController extends Controller
{
public function store(Request $request)
{
    $request->validate([
        'email' => 'required|email|unique:newsletter_subscribers,email',
    ]);

    $allowedDomains = ['gmail.com', 'yahoo.com', 'outlook.com', 'hotmail.com', 'icloud.com', 'live.com', 'aol.com'];
    $emailDomain = substr(strrchr($request->email, "@"), 1);

    if (!in_array(strtolower($emailDomain), $allowedDomains)) {
        return response()->json(['error' => 'Email domain not allowed. Please use a valid email provider.'], 422);
    }

    DB::table('newsletter_subscribers')->insert([
        'email' => $request->email,
        'created_at' => now(),
    ]);

    return response()->json(['success' => 'You have successfully subscribed to our newsletter!']);
}

    
     public function create()
    {
        return view('campaign.create');
    }

    public function send(Request $request)
    {
        $request->validate([
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
            'recipient_type' => 'required|in:all,users,subscribers',
        ]);

        // Fetch emails based on recipient_type
        if ($request->recipient_type === 'all') {
            $emails = DB::table('users')->pluck('email')
                ->merge(DB::table('newsletter_subscribers')->pluck('email'))
                ->unique();
        } elseif ($request->recipient_type === 'users') {
            $emails = DB::table('users')->pluck('email');
        } else {
            $emails = DB::table('newsletter_subscribers')->pluck('email');
        }

        // Store campaign in DB
        DB::table('mail_campaigns')->insert([
            'subject' => $request->subject,
            'message' => $request->message,
            'recipient_type' => $request->recipient_type,
            'created_at' => now(),
        ]);

        // Send emails (you should use queue for large emails)
        foreach ($emails as $email) {
            Mail::raw($request->message, function ($msg) use ($email, $request) {
                $msg->to($email)
                    ->subject($request->subject);
            });
        }

        return redirect()->back()->with('success', 'Campaign sent successfully!');
    }
}
