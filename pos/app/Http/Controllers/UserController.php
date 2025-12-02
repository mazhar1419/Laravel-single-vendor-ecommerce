<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function showRegisterForm()
    {
        $countries = DB::table('countries')->pluck('name', 'id');
        $website = DB::table('website')->first();
        return view('pages.register', compact('countries','website'));
    }

public function register(Request $request)
{
    $allowedDomains = ['gmail.com','yahoo.com','outlook.com','hotmail.com','icloud.com','live.com','aol.com'];

    // Manual email uniqueness check
    if (DB::table('users')->where('email', $request->email)->exists()) {
        return response()->json([
            'errors' => ['email' => ['This email is already registered. Please use a different email.']]
        ], 422);
    }

    $validator = \Validator::make($request->all(), [
        'name' => 'required',
        'email' => ['required','email', function($attribute, $value, $fail) use ($allowedDomains) {
            $domain = substr(strrchr($value, "@"), 1);
            if (!in_array(strtolower($domain), $allowedDomains)) {
                $fail('Email domain is not allowed. Please use a trusted email like Gmail, Yahoo, etc.');
            }
        }],
        'address' => 'required',
        'country' => 'required',
        'phone' => 'required',
    ]);

    if ($validator->fails()) {
        return response()->json(['errors' => $validator->errors()], 422);
    }

    $otp = random_int(100000, 999999);

    $countryName = DB::table('countries')->where('id', $request->country)->value('name');

    Session::put('temp_user', [
        'name' => $request->name,
        'email' => $request->email,
        'address' => $request->address,
        'country' => $countryName,
        'phone' => $request->phone,
        'otp' => $otp,
        'otp_expiry' => Carbon::now()->addMinutes(2),
    ]);

    Mail::raw("Your OTP is: $otp", function ($message) use ($request) {
        $message->to($request->email)->subject('OTP Verification');
    });

    return response()->json(['success' => true, 'message' => 'OTP sent to your email.']);
}


    public function showOtpForm()
    {
         $website = DB::table('website')->first();
        return view('pages.verify-otp',compact('website'));
    }

    public function verifyOtp(Request $request)
    {
        // Validate OTP field
        $request->validate(['otp' => 'required|numeric']);

        // Retrieve temporary user data from session
        $tempUser = Session::get('temp_user');

        // If no temporary user data is found, redirect back to registration
        if (!$tempUser) {
            return redirect('/register')->withErrors(['error' => 'Session expired. Please register again.']);
        }

        // Check if the OTP matches and if it has not expired
        if ($tempUser['otp'] != $request->otp) {
            return back()->withErrors(['otp' => 'Invalid OTP. Please try again.']);
        }

        // Check if OTP is expired
        if (Carbon::now()->gt($tempUser['otp_expiry'])) {
            return back()->withErrors(['otp' => 'OTP has expired. Please request a new one.']);
        }

        // OTP is valid and not expired, redirect to password setup page
        return redirect('/set-password');
    }


    public function showSetPasswordForm()
    {
          $website = DB::table('website')->first();
        return view('pages.set-password',compact('website'));
    }

public function setPassword(Request $request)
{
    // Validate the password and confirmation fields
    $request->validate([
        'password' => 'required|min:6|confirmed',
    ]);

    // Retrieve temporary user data from the session
    $tempUser = Session::get('temp_user');

    if (!$tempUser) {
        return redirect('/register')->withErrors(['error' => 'Session expired. Please register again.']);
    }

    // Save user to the database and assign to $user
    $user = User::create([
        'name' => $tempUser['name'],
        'email' => $tempUser['email'],
        'address' => $tempUser['address'],
        'country' => $tempUser['country'],
        'phone' => $tempUser['phone'],
        'password' => bcrypt($request->password),
        'role' => 'user',
        'email_verified_at' => now(),
    ]);

    // Clear the temporary user session data
    Session::forget('temp_user');

    // Send greeting email
    try {
        Mail::raw(
            "Hello {$user->name},\n\nWelcome to Bazaar! Your registration is successful. We are excited to have you on board.\n\nBest Regards,\nBazaar Team",
            function ($message) use ($user) {
                $message->to($user->email)
                        ->subject('Welcome to Bazaar!');
            }
        );
    } catch (\Exception $e) {
        // Log the error if email fails
        \Log::error('Registration email failed: '.$e->getMessage());
    }

    // Redirect to login page with success message
    return redirect('/login')->with('success', 'Registration complete. Please log in. A welcome email has been sent.');
}


    public function showLoginForm()
    {
        
          $website = DB::table('website')->first();
        return view('pages.login',compact('website'));
    }


public function login(Request $request)
{
    $request->validate([
        'email' => 'required|email',
        'password' => 'required|string',
    ]);

    $credentials = $request->only('email', 'password');
    $remember = $request->boolean('remember');

    if (auth()->attempt($credentials, $remember)) {
        $user = auth()->user();

        Session::put('user_id', $user->id);
        Session::put('user_name', $user->name);
        Session::put('user_image', $user->img_url);
        Session::put('user_role', $user->role);
        Session::put('user_token', bin2hex(random_bytes(32)));

        // Let Laravel decide intended redirect
        $redirectUrl = redirect()->intended(route('dashboard'))->getTargetUrl();

        return response()->json([
            'success'  => true,
            'redirect' => $redirectUrl,
        ]);
    }

    return response()->json([
        'success' => false,
        'message' => 'Invalid email or password.'
    ], 422);
}




    public function logout()
{
    Session::forget('user_token');
    Session::forget('user_id');  // Add this line to clear user_id as well
    Session::forget('user_name');  // Add this line to clear user_id as well
    Session::forget('user_role');  // Add this line to clear user_id as well
    auth()->logout();

    return redirect('/');
}

   public function index(Request $request)
{
    $query = DB::table('users');

    // Search by multiple columns
    if ($request->has('search') && !empty($request->search)) {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%")
              ->orWhere('phone', 'like', "%{$search}%")
              ->orWhere('address', 'like', "%{$search}%")
              ->orWhere('country', 'like', "%{$search}%")
              ->orWhere('role', 'like', "%{$search}%");
        });
    }

    // Paginate results
    $users = $query->simplePaginate(10)->withQueryString();

    // Preserve search query in pagination links
    $users->appends($request->all());
    
  $title = 'Users';
           $countries = DB::table('countries')->orderBy('name')->get();
        return view('users.index', compact('users','countries'));
        
}


    public function store(Request $request)
    {
        // Prevent duplicate email
        if (DB::table('users')->where('email', $request->email)->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Email already exists.'
            ]);
        }

        DB::table('users')->insert([
            'name'       => $request->name,
            'email'      => $request->email,
            'address'    => $request->address,
            'country'    => $request->country,
            'phone'      => $request->phone,
            'password'   => bcrypt($request->password),
            'role'       => $request->role,
            'is_banned'  => $request->is_banned ?? 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'User added successfully!'
        ]);
    }

    public function get($id)
    {
        $user = DB::table('users')->where('id', $id)->first();
        
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User not found'
            ]);
        }
        return response()->json($user);
    }

    public function update(Request $request, $id)
    {
        if (DB::table('users')->where('email', $request->email)->where('id', '!=', $id)->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Email already exists.'
            ]);
        }

        DB::table('users')->where('id', $id)->update([
            'name'       => $request->name,
            'email'      => $request->email,
            'address'    => $request->address,
            'country'    => $request->country,
            'phone'      => $request->phone,
            'role'       => $request->role,
            'is_banned'  => $request->is_banned ?? 0,
            'updated_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'User updated successfully!'
        ]);
    }

    public function destroy($id)
    {
        DB::table('users')->where('id', $id)->delete();
        return response()->json([
            'success' => true,
            'message' => 'User deleted successfully!'
        ]);
    }


}
