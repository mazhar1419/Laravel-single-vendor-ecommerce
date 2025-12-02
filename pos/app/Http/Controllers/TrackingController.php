<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TrackingController extends Controller
{
    /**
     * Generate new session token and log first page view
     */
    public function generateSession(Request $request)
    {
        do {
            $token = Str::random(32);
            $exists = DB::table('sessions')->where('session_token', $token)->exists();
        } while ($exists);

        // Insert session
        $sessionId = DB::table('sessions')->insertGetId([
            'session_token' => $token,
            'ip_address'    => $request->ip(),
            'user_agent'    => $request->userAgent(),
            'created_at'    => now(),
            'updated_at'    => now(),
        ]);

        // Log first page view
        DB::table('page_views')->insert([
            'session_id' => $sessionId,
            'url'        => $request->input('url'),
            'referrer'   => $request->input('referrer'),
            'created_at' => now(),
        ]);

        return response()->json(['token' => $token]);
    }

    /**
     * Log page view for existing session
     */
    public function logPageView(Request $request)
    {
        $token = $request->header('X-TRACKING-TOKEN') ?: $request->input('session_token');

        if (!$token) {
            return response()->json(['status' => 'error', 'message' => 'No session token provided'], 400);
        }

        $session = DB::table('sessions')->where('session_token', $token)->first();

        if (!$session) {
            return response()->json(['status' => 'error', 'message' => 'Invalid session token'], 400);
        }

        DB::table('page_views')->insert([
            'session_id' => $session->id,
            'url'        => $request->input('url'),
            'referrer'   => $request->input('referrer'),
            'created_at' => now(),
        ]);

        return response()->json(['status' => 'success']);
    }

    /**
     * Track custom events (click, add-to-cart, purchase, etc.)
     */
    public function trackEvent(Request $request)
    {
        $token = $request->input('session_token');

        if (!$token) {
            return response()->json(['status' => 'error', 'message' => 'No session token provided'], 400);
        }

        $session = DB::table('sessions')->where('session_token', $token)->first();

        if (!$session) {
            return response()->json(['status' => 'error', 'message' => 'Invalid session token'], 400);
        }

        DB::table('events')->insert([
            'session_id' => $session->id,
            'event_name' => $request->event_name,
            'data'       => json_encode($request->data ?? []),
            'created_at' => now(),
        ]);

        return response()->json(['status' => 'success']);
    }
}
