<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class CheckoutController extends Controller
{
    public function index(Request $request)
{
    $query = DB::table('orders')
        ->leftJoin('users', 'users.id', '=', 'orders.user_id')
        ->leftJoin('user_addresses', 'user_addresses.id', '=', 'orders.address_id')
        ->select('orders.*', 'user_addresses.address', 'users.name', 'users.phone')
        ->orderBy('orders.id', 'desc');

    // Only admins see all orders, others see only their own
    if (auth()->user()->role !== 'admin') {
        $query->where('orders.user_id', auth()->id());
    }

    // Apply search filter
    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function ($q) use ($search) {
            $q->where('orders.id', $search)
              ->orWhere('users.name', 'like', "%$search%")
              ->orWhere('users.phone', 'like', "%$search%");
        });
    }

    // Paginate and format
    $orders = $query->simplePaginate(10)->withQueryString();

    return view('orders.index', compact('orders'));
}

public function show($id)
{
    $user = auth()->user();

    // Base query
    $query = DB::table('orders')
        ->leftJoin('users', 'users.id', '=', 'orders.user_id')
        ->leftJoin('user_addresses', 'user_addresses.id', '=', 'orders.address_id')
        ->select(
            'orders.*',
            'user_addresses.address as shipping_address',
            'users.name as customer_name',
            'users.phone as customer_phone',
            'users.email as customer_email'
        )
        ->where('orders.id', $id);

    // Non-admin users can only see their own orders
    if ($user->role !== 'admin') {
        $query->where('orders.user_id', $user->id);
    }

    $order = $query->first();

    if (!$order) {
        abort(404, 'Order not found.');
    }

    // Fetch order items
    $orderItems = DB::table('order_products')
        ->where('order_id', $order->id)
        ->get();

    // Attach attributes for each item
    $order->items = $orderItems->map(function ($item) {
        $attributeIds = json_decode($item->attribute_ids ?? '[]', true);
        
        if (count($attributeIds) > 0) {
            $item->attributes = DB::table('product_attributes')
                ->whereIn('id', $attributeIds)
                ->get(['attribute_id', 'option_name', 'price', 'discount_price']);
        } else {
            $item->attributes = collect();
        }

        return $item;
    });

    // Compute totals for Blade
    $order->grand_total = $order->total_amount ?? 0;
    $order->discount = $order->discount ?? 0;
    $order->voucher_amount = $order->voucher_amount ?? 0;

    return view('orders.show', compact('order'));
}

 public function invoice($id)
{
    $user = auth()->user();

    // Base query
    $query = DB::table('orders')
        ->leftJoin('users', 'users.id', '=', 'orders.user_id')
        ->leftJoin('user_addresses', 'user_addresses.id', '=', 'orders.address_id')
        ->leftJoin('shipping_options', 'shipping_options.id', '=', 'orders.shipping_id')
        ->select(
            'orders.*',
            'shipping_options.name as shipping_area',
            'user_addresses.address as shipping_address',
            'users.name as customer_name',
            'users.phone as customer_phone',
            'users.email as customer_email'
        )
        ->where('orders.id', $id);

    // Non-admin users can only see their own orders
    if ($user->role !== 'admin') {
        $query->where('orders.user_id', $user->id);
    }

    $order = $query->first();

    if (!$order) {
        abort(404, 'Order not found.');
    }

    // Fetch order items
    $orderItems = DB::table('order_products')
      ->join('products', 'order_products.product_id', '=', 'products.id')
        ->select('order_products.*', 'products.sku')
        ->where('order_id', $order->id)
        ->get();
        

    // Attach attributes for each item
    $order->items = $orderItems->map(function ($item) {
        $attributeIds = json_decode($item->attribute_ids ?? '[]', true);
        
        if (count($attributeIds) > 0) {
            $item->attributes = DB::table('product_attributes')
                ->whereIn('id', $attributeIds)
                ->get(['attribute_id', 'option_name', 'price', 'discount_price']);
        } else {
            $item->attributes = collect();
        }

        return $item;
    });

    // Rename totals for Blade
    $order->grand_total = $order->total_amount ?? 0;
    $order->discount = $order->discount ?? 0;
    $order->voucher_amount = $order->voucher_amount ?? 0;

    // Fetch website info
    $website = DB::table('website')->first();

    return view('orders.invoice', compact('order', 'website'));
}

    
public function updateStatus(Request $request)
{
    $request->validate([
        'order_id' => 'required|integer|exists:orders,id',
        'status' => 'required|string|in:pending,confirmed,shipped,delivered,cancelled,refunded',
    ]);

    $order = DB::table('orders')->where('id', $request->order_id)->first();

    if (!$order) {
        return response()->json(['success' => false, 'message' => 'Order not found']);
    }

    DB::table('orders')->where('id', $request->order_id)->update([
        'status' => $request->status,
        'updated_at' => now(),
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Order status updated successfully',
        'new_status' => $request->status
    ]);
}



public function submit(Request $request)
{
    
    // Validate request
    $request->validate([
        'name' => 'required|string|max:255',
        'phone' => 'required|string|max:20',
        'address' => 'nullable|string|max:1000', // can be empty
        'payment_method' => 'required|string',
        'subtotal' => 'required|numeric',
        'cart' => 'required|json',
    ]);

    DB::beginTransaction();
    try {
        $user = auth()->user();

        // Update user info if changed
        $updateUser = false;
        if ($user->name !== $request->name) {
            $user->name = $request->name;
            $updateUser = true;
        }
        if ($user->phone !== $request->phone) {
            $user->phone = $request->phone;
            $updateUser = true;
        }
        if ($updateUser) {
            $user->save();
        }

        // Insert new address if not empty
$addressId = null;
if (!empty($request->address)) {
    $existingAddress = DB::table('user_addresses')
        ->where('user_id', $user->id)
        ->where('address', $request->address)
        ->first();

    if ($existingAddress) {
        $addressId = $existingAddress->id;
    } else {
        $addressId = DB::table('user_addresses')->insertGetId([
            'user_id' => $user->id,
            'address' => $request->address,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}

        // Decode cart
        $cart = json_decode($request->cart, true);
        if (!$cart || count($cart) == 0) {
            throw new \Exception('Cart is empty or invalid JSON.');
        }

        // Calculate totals
        $shipping = floatval($request->shipping_amount ?? 0);
        $voucher = floatval($request->voucher_amount ?? 0);
        $subtotal = floatval($request->subtotal);
        $total = $subtotal + $shipping - $voucher;
        if ($total < 0) $total = 0;

        // Insert order
        $orderId = DB::table('orders')->insertGetId([
            'user_id' => $user->id,
            'address_id' => $addressId,
            'subtotal' => $subtotal,
            'shipping_amount' => $shipping,
            'voucher_amount' => $voucher,
            'total_amount' => $total,
            'payment_method' => $request->payment_method,
            'shipping_id' => $request->shipping_id,
            'status' => 'pending',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Insert order products
       foreach ($cart as $item) {
    $attributeIds = [];
    if (!empty($item['attributes'])) {
        $attributeIds = array_column($item['attributes'], 'id'); // get only IDs
    }

    DB::table('order_products')->insert([
        'order_id' => $orderId,
        'product_id' => $item['id'] ?? 0,
        'name' => $item['name'] ?? '',
        'price' => floatval($item['price'] ?? 0),
        'qty' => intval($item['qty'] ?? 1),
        'subtotal' => (floatval($item['price'] ?? 0)) * (intval($item['qty'] ?? 1)),
        'attribute_ids' => json_encode($attributeIds), // <-- new column
        'created_at' => now(),
        'updated_at' => now(),
    ]);
}


        // Record voucher usage
        if ($voucher > 0 && $request->has('voucher_id')) {
            DB::table('voucher_uses')->insert([
                'user_id' => $user->id,
                'voucher_id' => $request->voucher_id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        DB::commit();
        
        
        
// Send thank you email
if ($request->filled('email')) {
    $email = $request->email; 
    
     $website = DB::table('website')->first();

    $subject = "Thank You! Your Order #{$orderId} is Placed";
    $messageBody = "Dear {$request->name},\n\n".
                   "Thank you for your order. Your order ID is #{$orderId}.\n\n".
                   "We will process your order shortly.\n\n".
                   "Regards,\n".
                   ($website->name ?? 'Our Store');

    Mail::raw($messageBody, function ($msg) use ($email, $subject) {
        $msg->to($email)
            ->subject($subject);
    });
}


        return response()->json([
            'success' => true,
            'order_id' => $orderId,
            'message' => 'Order placed successfully!'
        ]);
    } catch (\Exception $e) {
        DB::rollBack();
        return response()->json([
            'error' => $e->getMessage(),
            'stack_trace' => $e->getTraceAsString(),
            'request_data' => $request->all(),
        ], 500);
    }
}

public function submitBuyNow(Request $request)
{
    // Validate request
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255',
        'phone' => 'required|string|max:20',
        'address' => 'nullable|string|max:1000',
        'payment_method' => 'required|string',
        'subtotal' => 'required|numeric',
        'cart' => 'required|json',
    ]);

    DB::beginTransaction();

    try {
        // Get or create user
        $user = DB::table('users')->where('email', $request->email)->first();

        if (!$user) {
            $userId = DB::table('users')->insertGetId([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'address' => $request->address,
                'role' => 'user',
                'email_verified_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $user = DB::table('users')->where('id', $userId)->first();
        } else {
            // Update if user info has changed
            $updateData = [];
            if ($user->name !== $request->name) $updateData['name'] = $request->name;
            if ($user->phone !== $request->phone) $updateData['phone'] = $request->phone;
            if (!empty($updateData)) {
                DB::table('users')->where('id', $user->id)->update($updateData);
            }
        }

        // Insert address if not already saved
        $addressId = null;
        if (!empty($request->address)) {
            $existingAddress = DB::table('user_addresses')
                ->where('user_id', $user->id)
                ->where('address', $request->address)
                ->first();

            if ($existingAddress) {
                $addressId = $existingAddress->id;
            } else {
                $addressId = DB::table('user_addresses')->insertGetId([
                    'user_id' => $user->id,
                    'address' => $request->address,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        // Decode cart
        $cart = json_decode($request->cart, true);
        if (!$cart || !is_array($cart) || count($cart) === 0) {
            throw new \Exception('Cart is empty or invalid.');
        }

        // Calculate totals
        $shipping = floatval($request->shipping_amount ?? 0);
        $voucher = floatval($request->voucher_amount ?? 0);
        $subtotal = floatval($request->subtotal);
        $total = max($subtotal + $shipping - $voucher, 0);

        // Create order
        $orderId = DB::table('orders')->insertGetId([
            'user_id' => $user->id,
            'address_id' => $addressId,
            'subtotal' => $subtotal,
            'shipping_amount' => $shipping,
            'voucher_amount' => $voucher,
            'total_amount' => $total,
            'payment_method' => $request->payment_method,
            'shipping_id' => $request->shipping_id ?? null,
            'status' => 'pending',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Save products
        foreach ($cart as $item) {
            DB::table('order_products')->insert([
                'order_id' => $orderId,
                'product_id' => $item['id'] ?? 0,
                'name' => $item['name'] ?? '',
                'price' => floatval($item['price'] ?? 0),
                'qty' => intval($item['qty'] ?? 1),
                'subtotal' => floatval($item['price']) * intval($item['qty']),
                'attribute_ids' => json_encode(array_column($item['attributes'] ?? [], 'id')),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Record voucher
        if ($voucher > 0 && $request->filled('voucher_id')) {
            DB::table('voucher_uses')->insert([
                'user_id' => $user->id,
                'voucher_id' => $request->voucher_id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        DB::commit();

        // Send order email
        if ($request->filled('email')) {
            $website = DB::table('website')->first();
            $storeName = $website->name ?? 'Our Store';

            $subject = "Thank You! Your Order #{$orderId} is Placed";
            $messageBody = "Dear {$request->name},\n\n" .
                "Thank you for your order. Your order ID is #{$orderId}.\n\n" .
                "We will process your order shortly.\n\n" .
                "Regards,\n{$storeName}";

            Mail::raw($messageBody, function ($msg) use ($request, $subject) {
                $msg->to($request->email)->subject($subject);
            });
        }

        return response()->json([
            'success' => true,
            'order_id' => $orderId,
            'message' => 'Order placed successfully!',
        ]);
    } catch (\Exception $e) {
        DB::rollBack();

        return response()->json([
            'error' => $e->getMessage(),
            'trace' => config('app.debug') ? $e->getTraceAsString() : null,
        ], 500);
    }
}

public function greet()
    {
        $website = DB::table('website')->first();
        return view('pages.greet', compact('website'));
    }
}
