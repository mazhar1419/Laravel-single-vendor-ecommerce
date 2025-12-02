<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;

class SalesController extends Controller
{
    // Display the sales POS view
    public function index()
    {
        $shopName = 'Treatos BD';
        // Retrieve all products for sale
        $products = DB::table('products')->get();
        $curriers = DB::table('currier')->get();
        $customers = DB::table('customers')->get();
        $breakpoint = DB::table('settings')->where('id', 1)->value('point_break_point');
        $voucher = DB::table('settings')->where('id', 1)->value('discount');
        return view('sales.index', compact('products','customers','breakpoint','voucher', 'shopName','curriers'));
    }

    // Handle checkout and create invoice using SQL Builder

public function checkout(Request $request)
{
    
    DB::beginTransaction();

    try {
        // Validate request
        $request->validate([
            'products' => 'required|array',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.quantity' => 'required|numeric',
            'paid_amount' => 'required|numeric',
        ]);
        
      

        $subtotal = 0;
        foreach ($request->input('products') as $product) {
            $qty = $product['quantity'];
            $subtotal +=  $product['total_price'];

            // Prevent overselling
            $stockQty = DB::table('products')->where('id', $product['product_id'])->value('qty');
            if ($stockQty < $qty) {
                throw new \Exception("Insufficient stock for product ID {$product['product_id']}");
            }
        }

        $discount = $request->input('discount', 0);
        $payment_id = $request->input('payment_method');
        $total = $subtotal - $discount;
        $paidAmount = $request->input('paid_amount');
        $returnAmount = max(0, $paidAmount - $total);
        $totalQty = array_sum(array_column($request->input('products'), 'quantity'));
        $totalItem = count($request->input('products'));

        // Prevent duplicate transactions
        $cacheKey = 'sale:' . md5($subtotal . ':' . $paidAmount . ':' . $total);
        if (Cache::has($cacheKey)) {
            return response()->json(['error' => 'Duplicate sale detected.'], 400);
        }
        Cache::put($cacheKey, true, 5);

        // Insert invoice
        $invoiceData = [
            'customer_id' => $request->customer_id ?? null,
            'currier_id' => $request->currier_id ?? null,
            'subtotal' => $subtotal,
            'paid_amount' => $paidAmount,
            'payment_via_id' => $payment_id,
            'return_amount' => $returnAmount,
            'discount' => $discount,
            'total' => $total,
            'total_qty' => $totalQty,
            'total_item' => $totalItem,
            'created_at' => now(),
            'updated_at' => now(),
        ];
        if ($payment_id == 4) {
            $invoiceData['paid_card'] = $request->input('splitPay') ?? 0;
        } elseif ($payment_id == 5) {
            $invoiceData['paid_bkash'] = $request->input('splitPay') ?? 0;
        }
        $invoiceId = DB::table('invoices')->insertGetId($invoiceData);
        
        
       if ($request->currier_id > 0) {
    DB::table('currier_invoice')->insert([
        'invoice_id' => $invoiceId,
        'total' => $total,
        'is_paid' => 0,
        'currier_id' => $request->currier_id,
        'created_at' => now(),
        'updated_at' => now(),
    ]);
}

        
        
        if ($request->input('voucher') && $request->filled('customer_id')) {
    DB::table('customers')
        ->where('id', $request->customer_id)
        ->update(['point' => 0]);
}


        // Update customer balance & points safely
        $customer = DB::table('customers')->where('id', $request->customer_id)->first();
        if ($customer) {
            $previous_balance = $customer->balance;
            $current_balance = $previous_balance + $total;
            $rate = DB::table('settings')->where('id', 1)->value('point_rate');
            $points = $customer->point + ($rate * $total);

            DB::table('customer_ledger')->insert([
                'invoice_id' => $invoiceId,
                'customer_id' => $request->customer_id,
                'amount' => $total,
                'previous_amount' => $previous_balance,
                'current_amount' => $current_balance,
                'type' => 'Sale',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('customers')->where('id', $request->customer_id)->update([
                'balance' => $current_balance,
                'point' => $points,
                'updated_at' => now(),
            ]);
        }

        // Insert invoice products & update stock
        $invoiceProducts = [];
        foreach ($request->input('products') as $product) {
            $qty = $product['quantity'];
            $previous = DB::table('products')->where('id', $product['product_id'])->value('qty');
            
            $invoiceProducts[] = [
                'invoice_id' => $invoiceId,
                'product_id' => $product['product_id'],
                'price' => $product['price'],
                'cost_price' => $product['cost'],
                'discounted_price' => $product['discounted_price'],
                'qty' => $qty,
                'total_price' => $product['total_price'],
                'created_at' => now(),
                'updated_at' => now(),
            ];

            DB::table('products')->where('id', $product['product_id'])->decrement('qty', $qty);

            DB::table('product_inventory_ledger')->insert([
                'product_id' => $product['product_id'],
                'product_in' => 0,
                'product_out' => $qty,
                'previous_qty' => $previous,
                'current_qty' => $previous - $qty,
                'type' => 'sale',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        DB::table('invoice_product_mapping')->insert($invoiceProducts);

        DB::commit();

        return response()->json(['success' => true, 'invoiceId' => $invoiceId]);
    } catch (\Exception $e) {
        DB::rollBack();
        return response()->json(['error' => $e->getMessage()], 500);
    }
}


public function showInvoice($invoiceId)
{
    // Fetch the invoice data
    $invoice = DB::table('invoices')->leftJoin('customers','customers.id','invoices.customer_id')->leftJoin('currier','currier.id','invoices.currier_id')
    ->select('invoices.id', 'invoices.created_at','invoices.is_refunded','invoices.customer_id','invoices.subtotal','invoices.discount', 'invoices.total', 
    'invoices.paid_amount','invoices.payment_via_id','invoices.paid_bkash','invoices.paid_bkash', 'invoices.return_amount','invoices.paid_card',
    'customers.name', 'customers.address', 'customers.phone','customers.point','currier.name as currier','invoices.currier_id')
    ->where('invoices.id', $invoiceId)->first();
    
    $invoice->ShopName = 'Treatos BD';
    $invoice->ShopPhone = '01324-741192';
    $invoice->ShopAddress = 'Moylapota, Khulna';
    $invoice->Website = 'www.treatosbd.com';
    $invoice->ShopLogo = 'logo.jpg';
    

    if (!$invoice) {
        return response()->json(['error' => 'Invoice not found'], 404);
    }

    // Fetch the products from the invoice_product_mapping table
    $products = DB::table('invoice_product_mapping')
        ->join('products', 'invoice_product_mapping.product_id', '=', 'products.id')
        ->where('invoice_product_mapping.invoice_id', $invoiceId)
        ->select('invoice_product_mapping.*', 'products.product_name', 'invoice_product_mapping.price', 'invoice_product_mapping.discounted_price')
        ->get();
        
        
     $footerMessage = "বি দ্র : বিল হওয়ার পর যেকোনো এক্সেসরিজ চেঞ্জ / রিটার্ন / রিফান্ড সম্ভব নয় । 
    যেমন : শ্যাম্পু , ব্যাগ , কলার , নেইল কাটার ইত্যাদি । ইন্টাক্ট পেট ফুড বিল করার ৪৮ ঘণ্টার মধ্যে বিল সহ আনলে চেঞ্জ সম্ভব , রিটার্ন নয় ।
    ";

    // Return the data to the view
    return view('sales.invoice', compact('invoice', 'products', 'footerMessage'));
}

public function todayInvoices(Request $request)
{
    $query = DB::table('invoices');

    // Filter by Invoice ID if provided
    if ($request->has('invoice_id') && $request->invoice_id) {
        $query->where('id', $request->invoice_id);
    } else {
        // If no invoice ID, apply the date filter
        $date = $request->has('date') && $request->date ? $request->date : Carbon::now()->toDateString();
        $query->whereDate('created_at', $date);
    }

    $todayInvoices = $query->where('is_refunded', '<>', 1)->get();

    // Return the view with the data
    return view('sales.invoices', compact('todayInvoices'));
}
public function exchange($invoiceId)
{
    // Fetch the invoice data
    $invoice = DB::table('invoices')->where('id', $invoiceId)->first();
    
     $products = DB::table('products')->where('qty', '<>',0)->get();

    if (!$invoice) {
        return response()->json(['error' => 'Invoice not found'], 404);
    }

    // Fetch the products from the invoice_product_mapping table
    $productsInvoiced = DB::table('invoice_product_mapping')
        ->join('products', 'invoice_product_mapping.product_id', '=', 'products.id')
        ->where('invoice_product_mapping.invoice_id', $invoiceId)
        ->select('invoice_product_mapping.*', 'products.product_name','products.qty as availableQty', 'invoice_product_mapping.price', 'invoice_product_mapping.discounted_price')
        ->get();

    return view('sales.exchange', compact('invoice', 'products', 'productsInvoiced'));
}

public function invoiceUpdate(Request $request, $invoiceId)
{
    $invoice = DB::table('invoices')->where('id', $invoiceId)->first();
    $productsToRefund = $request->input('refund'); // array of ['product_id' => ..., 'qty' => ..., 'amount' => ...]

    if (!$invoice) {
        return response()->json(['message' => 'Invoice not found.'], 404);
    }

    $totalRequest = $request->input('total');
    $totalItemRequest = $request->input('totalItem');
    $totalQtyRequest = $request->input('totalQty');

    // Full refund
    if (
        $invoice->total == $totalRequest &&
        $invoice->total_item == $totalItemRequest &&
        $invoice->total_qty == $totalQtyRequest
    ) {
        foreach ($productsToRefund as $product) {
            $previous = DB::table('products')
                ->where('id', $product['product_id'])
                ->value('qty') ?? 0;

            $current = $previous + $product['qty'];

            DB::table('product_inventory_ledger')->insert([
                'product_id' => $product['product_id'],
                'product_in' => $product['qty'],
                 'product_out' => 0,
                'previous_qty' => $previous,
                'current_qty' => $current,
                'type' => 'Refund',
                'created_at' => now(),
                'updated_at' => now()
            ]);

            DB::table('products')
                ->where('id', $product['product_id'])
                ->update(['qty' => $current]);
        }

        DB::table('invoices')->where('id', $invoiceId)->delete();
        DB::table('invoice_product_mapping')->where('invoice_id', $invoiceId)->delete();

    } else {
        // Partial refund - adjust invoice and mapping
        DB::table('invoices')
            ->where('id', $invoiceId)
            ->update([
                'total' => $invoice->total - $totalRequest,
                'total_item' => $invoice->total_item - $totalItemRequest,
                'total_qty' => $invoice->total_qty - $totalQtyRequest,
            ]);

        foreach ($productsToRefund as $product) {
            $productRow = DB::table('invoice_product_mapping')
                ->where('invoice_id', $invoiceId)
                ->where('product_id', $product['product_id'])
                ->first();

            if ($productRow) {
                $previous = DB::table('products')
                    ->where('id', $product['product_id'])
                    ->value('qty') ?? 0;

                $current = $previous + $product['qty'];

                if ($productRow->qty == $product['qty']) {
                    // Fully refunded product
                    DB::table('invoice_product_mapping')
                        ->where('id', $productRow->id)
                        ->delete();
                } else {
                    // Partially refunded product
                    DB::table('invoice_product_mapping')
                        ->where('id', $productRow->id)
                        ->update([
                            'qty' => $productRow->qty - $product['qty'],
                            'total' => $productRow->total - $product['amount'],
                        ]);
                }

                DB::table('product_inventory_ledger')->insert([
                    'product_id' => $product['product_id'],
                    'product_in' => $product['qty'],
                    'product_out' => 0,
                    'previous_qty' => $previous,
                    'current_qty' => $current,
                    'type' => 'Refund',
                    'created_at' => now(),
                    'updated_at' => now()
                ]);

                DB::table('products')
                    ->where('id', $product['product_id'])
                    ->update(['qty' => $current]);
            }
        }
    }

    return response()->json(['message' => 'Invoice refunded successfully.', 'success' => true]);
}

}

