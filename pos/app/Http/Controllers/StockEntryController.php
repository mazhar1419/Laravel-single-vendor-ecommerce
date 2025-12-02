<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StockEntry;



class StockEntryController extends Controller
{
    public function add(Request $request)
    {
        $stockEntry = StockEntry::create($request->all());
        return response()->json(['message' => 'Stock entry added successfully', 'stock_entry' => $stockEntry]);
    }

    public function getProductStock($id)
    {
        $stockEntries = StockEntry::where('product_id', $id)->get();
        return response()->json($stockEntries);
    }
}