<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Session;

class GoogleAuthController extends Controller
{
    // Step 1: Redirect to Google OAuth
    public function redirect()
    {
        $client_id = env('GOOGLE_CLIENT_ID');
        $redirect_uri = urlencode(env('GOOGLE_REDIRECT_URI'));
        $scope = urlencode("openid email profile");

        $url = "https://accounts.google.com/o/oauth2/v2/auth"
             . "?client_id={$client_id}"
             . "&redirect_uri={$redirect_uri}"
             . "&response_type=code"
             . "&scope={$scope}"
             . "&access_type=offline"
             . "&prompt=consent";

        return redirect($url);
    }

    // Step 2: Handle callback
    public function callback(Request $request)
    {
        $code = $request->get('code');

        if (!$code) {
            return redirect('/login')->with('error', 'Google login failed');
        }

        // Exchange code for access token
        $response = Http::asForm()->post('https://oauth2.googleapis.com/token', [
            'code' => $code,
            'client_id' => env('GOOGLE_CLIENT_ID'),
            'client_secret' => env('GOOGLE_CLIENT_SECRET'),
            'redirect_uri' => env('GOOGLE_REDIRECT_URI'),
            'grant_type' => 'authorization_code',
        ]);

        $tokenData = $response->json();

        if (!isset($tokenData['access_token'])) {
            return redirect('/login')->with('error', 'Token retrieval failed');
        }

        // Get user info
        $userInfo = Http::withToken($tokenData['access_token'])
            ->get('https://www.googleapis.com/oauth2/v2/userinfo')
            ->json();

        if (!isset($userInfo['email'])) {
            return redirect('/login')->with('error', 'Google account has no email');
        }

        // Check if user exists
        $user = User::where('google_id', $userInfo['id'])
                    ->orWhere('email', $userInfo['email'])
                    ->first();

        if (!$user) {
            // Register new Google user
            $user = User::create([
                'name' => $userInfo['name'] ?? 'Google User',
                'email' => $userInfo['email'],
                'google_id' => $userInfo['id'],
                'google_email' => $userInfo['email'],
                'google_avatar' => $userInfo['picture'] ?? null,
                'google_token' => $tokenData['access_token'],
                'google_refresh_token' => $tokenData['refresh_token'] ?? null,

                // Required fields
                'address' => 'Not provided',
                'country' => 'Not provided',
                'phone' => 'Not provided',
                'role' => 'user',

                // Mark email as verified automatically
                'email_verified_at' => now(),
            ]);
        } else {
            // Update Google details
            $user->update([
                'google_id' => $userInfo['id'],
                'google_email' => $userInfo['email'],
                'google_avatar' => $userInfo['picture'] ?? null,
                'google_token' => $tokenData['access_token'],
                'google_refresh_token' => $tokenData['refresh_token'] ?? null,
                'email_verified_at' => now(), // ensure verified
            ]);
        }

        // ✅ Login user and put into session (same as normal login)
        Auth::login($user);

        Session::put('user_id', $user->id);
        Session::put('user_name', $user->name);
        Session::put('user_role', $user->role);
        Session::put('user_token', bin2hex(random_bytes(32)));

        return redirect('/dashboard');
    }
}
