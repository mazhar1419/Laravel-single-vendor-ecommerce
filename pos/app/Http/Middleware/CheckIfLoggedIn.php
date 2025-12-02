<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckIfLoggedIn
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
        // Check if the session has a 'user_token'
        if (!$request->session()->has('user_token')) {
            // Redirect to login if not logged in
            return redirect()->guest('/login');

        }

        // Proceed to the next middleware or controller
        return $next($request);
    }
}
