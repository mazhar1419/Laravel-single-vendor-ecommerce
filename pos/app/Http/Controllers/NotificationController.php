<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NotificationController extends Controller
{
    // Show notification management page
    public function viewNotify()
    {
        $messages = DB::table('notification_messages')->orderByDesc('id')->get();
        return view('settings.notification', compact('messages'));
    }

    // Save new notification
    public function saveNotify(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        DB::table('notification_messages')->insert([
            'title' => $request->title,
            'message' => $request->message,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Notification saved.');
    }

    // Delete notification
    public function deleteNotify($id)
    {
        DB::table('notification_messages')->where('id', $id)->delete();
        return redirect()->back()->with('success', 'Notification deleted.');
    }

    // Save push subscription (called by client when subscribing)
    public function saveSubscription(Request $request)
    {
        $sub = $request->all();

        if (!isset($sub['endpoint'])) {
            return response()->json(['error' => 'Invalid subscription'], 400);
        }

        DB::table('push_subscriptions')->updateOrInsert(
            ['endpoint' => $sub['endpoint']],
            [
                'public_key' => $sub['keys']['p256dh'] ?? '',
                'auth_token' => $sub['keys']['auth'] ?? '',
                'updated_at' => now()
            ]
        );

        return response()->json(['success' => true]);
    }

    // Send push notification to all subscribers
    public function sendNotify(Request $request)
    {
        $id = $request->input('message_id');
        $notification = DB::table('notification_messages')->find($id);

        if (!$notification) {
            return redirect()->back()->with('error', 'Notification not found.');
        }

        $subscriptions = DB::table('push_subscriptions')->get();

        // Your VAPID keys - keep private key secure, load from .env in production
        $vapid = [
            'subject' => 'mailto:designersplatoon@gmail.com',
            'publicKey' => 'BGAJKgJPG4dKFZ7Gu54Ra9xy4A100dtOULa4BkbJfzcDODYvzDCNZOuu9DC5H3nPvO6ZQLk7GOT4ANu7IcHVd5U',
            'privateKey' => 'IYfkJMOX0Utmj3vzMySKx5Eocg_bj5gDBzM3eqx8BAE',
        ];

        foreach ($subscriptions as $sub) {
            $this->sendWebPush(
                $sub->endpoint,
                $sub->public_key,
                $sub->auth_token,
                json_encode([
                    'title' => $notification->title,
                    'body' => $notification->message,
                ]),
                $vapid
            );
        }

        return redirect()->back()->with('success', 'Notification sent to all.');
    }

    // Minimal web push sending function with encryption & VAPID headers (simplified)
    private function sendWebPush($endpoint, $p256dh, $auth, $payload, $vapid)
    {
        // For a full production-ready solution, use web-push libraries
        // Here we send a raw POST request with minimal headers (payload encryption skipped for simplicity)
        // Most browsers require encrypted payload, so this is a limitation of "no 3rd party" approach

        $headers = [
            'TTL: 60',
            'Content-Type: application/json',
            'Authorization: WebPush ' . base64_encode($vapid['publicKey']), // Simplified
            // Real VAPID headers require JWT and Crypto - this example skips it
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $endpoint);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $result = curl_exec($ch);
        curl_close($ch);

        return $result;
    }
}
