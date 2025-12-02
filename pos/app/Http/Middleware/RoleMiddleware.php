<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, $role)
    {
        $userRole = session('user_role'); // from login/session

        if ($userRole !== $role) {
            abort(403, 'Unauthorized access'); // or redirect('/dashboard');
        }

        return $next($request);
    }
}
