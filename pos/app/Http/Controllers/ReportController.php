<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        $categories = DB::table('categories')->select('id','category_name')->get();
        $subcategories = DB::table('sub_categories')->select('id','sub_category_name')->get();
        $products = DB::table('products')->select('id','product_name')->get();
        $users = DB::table('users')->select('id','name')->get();

        return view('reports.orders', compact('categories','subcategories','products','users'));
    }

public function generate(Request $request)
{
    $query = DB::table('order_products')
        ->join('orders', 'order_products.order_id', '=', 'orders.id')
        ->join('products', 'order_products.product_id', '=', 'products.id')
        ->join('users', 'orders.user_id', '=', 'users.id')
        ->select(
            'products.id as product_id',
            'products.product_name',
            'users.id as user_id',
            'users.name as user_name',
            DB::raw('SUM(order_products.qty) as total_quantity'),
            DB::raw('SUM(order_products.subtotal) as total_amount'),
            DB::raw('GROUP_CONCAT(DISTINCT order_products.attribute_ids) as attribute_ids')
        );

    // Filters
    if ($request->category_id) {
        $query->where('products.category_id', $request->category_id);
    }
    if ($request->subcategory_id) {
        $query->where('products.sub_category_id', $request->subcategory_id);
    }
    if ($request->product_id) {
        $query->where('products.id', $request->product_id);
    }
    if ($request->user_id) {
        $query->where('orders.user_id', $request->user_id);
    }
    if ($request->from_date) {
        $query->whereDate('orders.created_at', '>=', $request->from_date);
    }
    if ($request->to_date) {
        $query->whereDate('orders.created_at', '<=', $request->to_date);
    }

    // Group by product + user
    $query->groupBy('products.id', 'products.product_name', 'users.id', 'users.name');

    $results = $query->get();

    // Fetch attribute names for each product
    foreach ($results as $item) {
        if ($item->attribute_ids) {
            $attr_ids = explode(',', $item->attribute_ids);
            $item->attributes = DB::table('attributes')
                ->whereIn('id', $attr_ids)
                ->pluck('attribute_name')
                ->toArray();
        } else {
            $item->attributes = [];
        }
    }

    return view('reports.orders_result', compact('results'));
}


}
