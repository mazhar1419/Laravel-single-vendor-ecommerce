<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
    
    use Minishlink\WebPush\WebPush;
use Minishlink\WebPush\Subscription;

class PushController extends Controller
{
    public function subscribe(Request $request)
    {
        $data = $request->all();

        // check if already exists
        $exists = DB::table('push_subscriptions')
            ->where('endpoint', $data['endpoint'])
            ->first();

        if ($exists) {
            DB::table('push_subscriptions')
                ->where('endpoint', $data['endpoint'])
                ->update([
                    'auth' => $data['keys']['auth'],
                    'p256dh' => $data['keys']['p256dh'],
                    'updated_at' => now(),
                ]);
        } else {
            DB::table('push_subscriptions')->insert([
                'endpoint' => $data['endpoint'],
                'auth' => $data['keys']['auth'],
                'p256dh' => $data['keys']['p256dh'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return response()->json(['success' => true]);
    }


 public function index()
    {
        return view('notification.index'); // the blade view we will create
    }


public function notifyAll(Request $request)
{
    $message = $request->input('message', 'Hello from Laravel!');
    
    // Fetch website info for title, icon, and image
    $website = DB::table('website')->first();
    $title = $website->name ?? 'Laravel App';
    $icon = $website->logo ? 'url/'.$website->logo : asset('images/default-icon.png');
    $image = $website->logo ? 'url/'.$website->logo : asset('images/default-image.png');

    $auth = [
        'VAPID' => [
            'subject' => config('app.url'),
            'publicKey' => env('VAPID_PUBLIC_KEY'),
            'privateKey' => env('VAPID_PRIVATE_KEY'),
        ],
    ];

    $webPush = new WebPush($auth);
    $subs = DB::table('push_subscriptions')->get();
    $results = [];

    foreach ($subs as $sub) {
        try {
            $subscription = Subscription::create([
                'endpoint' => $sub->endpoint,
                'publicKey' => $sub->p256dh,
                'authToken' => $sub->auth,
            ]);

            $payload = json_encode([
                'title' => $title,
                'body' => $message,
                'icon' => $icon,      // small icon
                'image' => $image,    // main image
                'badge' => $icon,     // optional
                'data'  => ['url' => url('/')], // click action
            ]);

            $webPush->queueNotification($subscription, $payload);

        } catch (\Exception $e) {
            $results[] = [
                'endpoint' => $sub->endpoint,
                'status' => 'failed',
                'reason' => $e->getMessage(),
                'icon' => asset('images/error-icon.png'),
                'image' => asset('images/error-icon.png'),
            ];
        }
    }

    foreach ($webPush->flush() as $report) {
        $results[] = [
            'endpoint' => $report->getRequest()->getUri(),
            'status' => $report->isSuccess() ? 'success' : 'failed',
            'reason' => $report->isSuccess() ? null : $report->getReason(),
            'icon' => $report->isSuccess() ? $icon : asset('images/error-icon.png'),
            'image' => $report->isSuccess() ? $image : asset('images/error-icon.png'),
        ];
    }

    return response()->json([
        'message' => 'Notifications processed.',
        'total' => $subs->count(),
        'results' => $results,
    ]);
}


}
