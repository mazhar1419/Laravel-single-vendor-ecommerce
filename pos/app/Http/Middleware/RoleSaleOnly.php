<?php 
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Models\User;

class RoleSaleOnly
{
    public function handle(Request $request, Closure $next)
    {
        $userId = Session::get('user_id');

        if (!$userId) {
            return redirect('/login')->withErrors(['access' => 'Please login first.']);
        }

        $user = User::find($userId);

        // Allow Admin to access everything
        if (!$user || !in_array($user->role, ['admin'])) {
            return redirect('/sale');
        }

        // If Sale role and trying to access non-allowed route, block (handled in route groups)
        return $next($request);
    }
}
