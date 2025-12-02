<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AssetController extends Controller
{
    // Add Asset
    public function add(Request $request)
    {
        $data = $request->validate([
            'asset_name' => 'required|string|max:255',
            'qty' => 'required|numeric',
            'value' => 'required|numeric',
        ]);

        $asset = DB::table('assets')->insertGetId([
            'asset_name' => $data['asset_name'],
            'qty' => $data['qty'],
            'value' => $data['value'],
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        return response()->json(['message' => 'Asset added successfully!', 'asset_id' => $asset], 201);
    }

    // Edit Asset
    public function edit(Request $request, $id)
    {
        $data = $request->validate([
            'asset_name' => 'required|string|max:255',
            'qty' => 'required|numeric',
            'value' => 'required|numeric',
        ]);

        DB::table('assets')
            ->where('id', $id)
            ->update([
                'asset_name' => $data['asset_name'],
                'qty' => $data['qty'],
                'value' => $data['value'],
                'updated_at' => Carbon::now(),
            ]);

        return response()->json(['message' => 'Asset updated successfully!']);
    }

    // Get Single Asset
    public function getSingle($id)
    {
        $asset = DB::table('assets')->where('id', $id)->first();

        if (!$asset) {
            return response()->json(['message' => 'Asset not found!'], 404);
        }

        return response()->json($asset);
    }

    // Show Ledger of Asset
    public function showLedger($id)
    {
        $ledger = DB::table('asset_ledger')->where('asset_id', $id)->get();

        if ($ledger->isEmpty()) {
            return response()->json(['message' => 'No ledger records found for this asset!'], 404);
        }

        return response()->json($ledger);
    }

    // Get/Entry Asset by Phone (assuming it's related to assets in some way)
    public function entry()
    {
        // Logic for getting asset entry based on phone (use a more specific condition here)
        return response()->json(['message' => 'Asset entry details here']);
    }

    public function addEntry(Request $request, $id)
    {
        $data = $request->validate([
            'stock_in' => 'required|numeric',
            'stock_out' => 'required|numeric',
        ]);

        DB::table('asset_ledger')->insert([
            'asset_id' => $id,
            'stock_in' => $data['stock_in'],
            'stock_out' => $data['stock_out'],
            'current_qty' => $data['stock_in'] - $data['stock_out'], // Calculate current qty
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        // Update asset qty after ledger entry
        DB::table('assets')->where('id', $id)
            ->update(['qty' => DB::raw('qty + ' . $data['stock_in'] - $data['stock_out'])]);

        return response()->json(['message' => 'Asset entry added successfully!']);
    }

    // Deprecate Asset
    public function depricate()
    {
        // Logic to show deprecated assets (can filter by status or condition)
        return response()->json(['message' => 'Deprecated assets details here']);
    }

    public function addDepricate(Request $request, $id)
    {
        // Add logic to mark asset as deprecated (e.g., status change)
        DB::table('assets')->where('id', $id)
            ->update(['updated_at' => Carbon::now(), 'status' => 'deprecated']);

        return response()->json(['message' => 'Asset marked as deprecated!']);
    }

    // Get All Assets
    public function getAll()
    {
        $assets = DB::table('assets')->get();

        return response()->json($assets);
    }

    // Barcode Management (simplified; assume barcode is just an ID or asset code)
    public function getBarcode()
    {
        return response()->json(['message' => 'Barcode details or logic here']);
    }

    public function generateBarcode($id)
    {
        // Generate barcode logic (you can use libraries for actual barcode generation)
        $barcode = 'Barcode for asset ' . $id;

        return response()->json(['barcode' => $barcode]);
    }

    public function printBarcode()
    {
        // Barcode print logic here
        return response()->json(['message' => 'Barcode printed']);
    }

    // Inventory Management
    public function inventory()
    {
        // Show inventory list (e.g., all assets)
        return response()->json(['message' => 'Inventory details here']);
    }

    public function fetchInventory($id)
    {
        $inventory = DB::table('assets')->where('id', $id)->first();

        if (!$inventory) {
            return response()->json(['message' => 'Asset not found!'], 404);
        }

        return response()->json($inventory);
    }

    // Delete Asset
    public function delete($id)
    {
        $deleted = DB::table('assets')->where('id', $id)->delete();

        if ($deleted) {
            return response()->json(['message' => 'Asset deleted successfully!']);
        }

        return response()->json(['message' => 'Asset not found!'], 404);
    }
}
