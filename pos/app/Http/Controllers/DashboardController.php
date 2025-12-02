<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Base query
        $ordersQuery = DB::table('orders');

        // If not admin, restrict orders to logged-in user
        if ($user->role !== 'admin') {
            $ordersQuery->where('orders.user_id', $user->id);
        }

        // Total counts
        $totalOrders     = (clone $ordersQuery)->count();
        $totalPending    = (clone $ordersQuery)->where('status', 'pending')->count();
        $totalDelivered  = (clone $ordersQuery)->where('status', 'delivered')->count();
        $totalCancel     = (clone $ordersQuery)->where('status', 'cancel')->count();
        $totalShipped    = (clone $ordersQuery)->where('status', 'shipped')->count();
        $totalConfirmed  = (clone $ordersQuery)->where('status', 'confirmed')->count();

        // Top 5 latest orders with user info & address
        $latestOrders = $ordersQuery
            ->leftJoin('users', 'orders.user_id', '=', 'users.id')
            ->leftJoin('user_addresses', 'orders.address_id', '=', 'user_addresses.id')
            ->select(
                'orders.*',
                'users.name as customer_name',
                'users.email as customer_email',
                'user_addresses.address as customer_address'
            )
            ->orderBy('orders.created_at', 'desc')
            ->limit(5)
            ->get();

        return view('dashboard.index', compact(
            'totalOrders',
            'totalPending',
            'totalDelivered',
            'totalCancel',
            'totalShipped',
            'totalConfirmed',
            'latestOrders'
        ));
    }
}
