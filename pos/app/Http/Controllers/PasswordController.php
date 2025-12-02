<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Models\User;
use Illuminate\Support\Facades\Session;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class PasswordController extends Controller
{
    // Show the forgot password form
    public function showForgotPasswordForm()
    {
        
           $website = DB::table('website')->first();
        return view('pages.forgot-password',compact('website'));
    }

    // Send OTP to the user's email
   public function sendOtp(Request $request)
{
    // Validate email
    $request->validate([
        'email' => 'required|email|exists:users,email'
    ], [
        'email.exists' => 'This email is not registered with us.', // custom message
        'email.required' => 'Email is required.',
        'email.email' => 'Please enter a valid email address.'
    ]);

    $user = User::where('email', $request->email)->first();
    
    // Generate OTP
    $otp = random_int(100000, 999999);

    // Save OTP in session
    Session::put('reset_user', [
        'email' => $user->email,
        'otp' => $otp,
        'otp_expiry' => now()->addMinutes(2),
        'verified' => false,
    ]);

    // Send OTP email
    Mail::raw("Your OTP for password reset is: $otp", function ($message) use ($user) {
        $message->to($user->email)
                ->subject('Password Reset OTP');
    });

    return redirect()->route('verify-otp')->with('success', 'OTP sent to your email.');
}

    // Show OTP form to verify OTP
    public function showOtpForm()
    {
        // Prevent access if no OTP was sent
        $resetUser = Session::get('reset_user');
        if (!$resetUser) {
            return redirect()->route('forgot-password')->withErrors(['error' => 'Please request OTP first.']);
        }
        
        
          $website = DB::table('website')->first();
        return view('pages.verify-otp2',compact('website'));

    }

    // Verify OTP
    public function verifyOtp(Request $request)
    {
        $request->validate(['otp' => 'required|numeric']);

        $resetUser = Session::get('reset_user');

        if (!$resetUser) {
            return redirect()->route('forgot-password')->withErrors(['error' => 'Session expired. Please request OTP again.']);
        }

        if ($resetUser['otp'] == $request->otp && Carbon::now()->lt($resetUser['otp_expiry'])) {
            // Mark OTP as verified
            $resetUser['verified'] = true;
            Session::put('reset_user', $resetUser);

            return redirect()->route('set-new-password');
        }

        return back()->withErrors(['otp' => 'Invalid or expired OTP.']);
    }

    // Show the set new password form
    public function showSetNewPasswordForm()
    {
        // Prevent access if OTP not verified
        $resetUser = Session::get('reset_user');
        if (!$resetUser || !$resetUser['verified']) {
            return redirect()->route('forgot-password')->withErrors(['error' => 'OTP not verified. Please request OTP again.']);
        }
        
        
           $website = DB::table('website')->first();
        return view('pages.set-new-password2',compact('website'));

    }

    // Set new password after OTP verification
    public function setNewPassword(Request $request)
{
    $request->validate([
        'password' => 'required|min:6|confirmed',
    ]);

    $resetUser = Session::get('reset_user');

    if (!$resetUser || !$resetUser['verified']) {
        return redirect()->route('forgot-password')
                         ->withErrors(['error' => 'OTP not verified. Please request OTP again.']);
    }

    // Update the user's password in the database
    $user = User::where('email', $resetUser['email'])->first();
    $user->password = Hash::make($request->password);
    $user->save();

    // Send confirmation email
    Mail::raw("Hello {$user->name},\n\nYour password has been successfully changed.\nIf you did not perform this action, please contact support immediately.", function ($message) use ($user) {
        $message->to($user->email)
                ->subject('Password Changed Successfully');
    });

    // Clear session
    Session::forget('reset_user');

    return redirect('/login')->with('success', 'Password reset successful. Please log in.');
}
}
