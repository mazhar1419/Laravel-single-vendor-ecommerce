<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
   public function checkout(Request $request)
{
    $data = $request->all();
    $phone = $data['phone'];

   if (strlen($phone) === 11 && is_numeric($phone)) {
    $customer = DB::table('customers')->where('phone', $phone)->first();
} else {
    // Handle invalid phone number
    return response()->json([
        'message' => 'Phone number must be exactly 11 digits.'
    ],400);
}


    if (!$customer) {
        $customerId = DB::table('customers')->insertGetId([
            'name' => $data['name'],
            'address' => $data['address'],
            'phone' => $phone,
            'balance' => 0,
            'point' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    } else {
        $customerId = $customer->id;
    }

    $orderId = DB::table('orders')->insertGetId([
        'customer_id' => $customerId,
        'subtotal' => $data['subtotal'],
        'shipping_method' => $data['shipping_method'],
        'shipping_cost' => $data['shipping_cost'],
        'platform' => $data['platform'],
        'total' => $data['total'],
        'notes' => $data['notes'] ?? null,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    foreach ($data['products'] as $product) {
        DB::table('order_products')->insert([
            'order_id' => $orderId,
            'product_id' => $product['id'],
            'product_name' => $product['product_name'],
            'quantity' => $product['quantity'],
            'price' => $product['sale_price'],
            'total_price' => $product['total_price'],
        ]);
    }

    return response()->json([
        'message' => 'Order placed successfully',
        'success' => true,
        'order_id' => $orderId
    ]);
}

public function orderList(Request $request)
{
    $query = DB::table('orders')
        ->join('customers', 'orders.customer_id', '=', 'customers.id')
        ->select(
            'orders.id', 
            'customers.name as customer_name', 
            'orders.total', 
            'orders.status', 
            'orders.platform', 
            'orders.created_at'
        );

    // Filter by status if selected
    if ($request->filled('status')) {
        $query->where('orders.status', $request->status);
    }

    // Filter by date range if provided
    if ($request->filled('from_date') && $request->filled('to_date')) {
        $from = Carbon::parse($request->from_date)->startOfDay();
        $to = Carbon::parse($request->to_date)->endOfDay();
        $query->whereBetween('orders.created_at', [$from, $to]);
    }

    $orders = $query->orderBy('orders.created_at', 'desc')->get();

    return view('orders.list', compact('orders'));
}

    
    public function show($id)
{
    $order = DB::table('orders')
        ->join('customers', 'orders.customer_id', '=', 'customers.id')
        ->where('orders.id', $id)
        ->select('orders.*', 'customers.name as customer_name', 'customers.phone', 'customers.address')
        ->first();

    $orderProducts = DB::table('order_products')
        ->where('order_id', $id)
        ->get();

    if (!$order) {
        abort(404);
    }

    return view('orders.show', compact('order', 'orderProducts'));
}

// Update order status
public function updateStatus(Request $request, $id)
{
    $request->validate([
        'status' => 'required|in:pending,delivered,cancel,courier',
    ]);

    $updated = DB::table('orders')
        ->where('id', $id)
        ->update(['status' => $request->status]);

    if ($updated) {
        return response()->json(['success' => true]);
    } else {
        return response()->json(['success' => false, 'message' => 'Failed to update status'], 500);
    }
}

public function trackByPhone(Request $request)
{
    $phone = $request->phone;

    $customer = DB::table('customers')->where('phone', $phone)->first();

    if (!$customer) {
        return response()->json(['success' => false, 'message' => 'Customer not found']);
    }

    $orders = DB::table('orders')
        ->where('customer_id', $customer->id)
        ->orderBy('created_at', 'desc')
        ->get();

    foreach ($orders as $order) {
        $products = DB::table('order_products')
            ->join('products', 'order_products.product_id', '=', 'products.id')
            ->where('order_id', $order->id)
            ->select('order_products.product_name', 'order_products.quantity', 'order_products.price', DB::raw('order_products.quantity * order_products.price as total'))
            ->get();
        $order->products = $products;
    }

    return response()->json(['success' => true, 'orders' => $orders]);
}

public function showTrackForm()
    {
        return view('pages.track-order');
    }

    public function trackOrder(Request $request)
    {
        $request->validate([
            'phone' => 'required|string|max:20',
        ]);

        // Fetch orders for the phone number where status is not delivered
        $orders = DB::table('orders')
            ->join('users', 'users.id', '=', 'orders.user_id')
            ->where('users.phone', $request->phone)
            ->where('orders.status', '!=', 'delivered')
            ->select(
                'orders.id',
                'orders.total_amount',
                'orders.subtotal',
                'orders.shipping_amount',
                'orders.voucher_amount',
                'orders.payment_method',
                'orders.status',
                'orders.created_at'
            )
            ->orderBy('orders.created_at', 'desc')
            ->get();

        if ($orders->isEmpty()) {
            return back()->withErrors(['phone' => 'No active orders found for this phone number.']);
        }

        return view('pages.track-order', compact('orders'));
    }

}
