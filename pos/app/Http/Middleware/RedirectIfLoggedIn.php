<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RedirectIfLoggedIn
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
   public function handle(Request $request, Closure $next)
{
    if ($request->session()->has('user_token')) {
        // Only prevent login/register access for already logged-in users
        if ($request->is('login') || $request->is('register')) {
            return redirect()->intended('/dashboard');
        }
    }

    return $next($request);
}

}
