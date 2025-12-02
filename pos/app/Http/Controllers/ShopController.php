<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ShopController extends Controller
{
    public function index()
    {
        $shops = DB::table('shops')->paginate(10); // Pagination without ordering
        return view('shops.index', compact('shops'));
    }

    public function get($id)
    {
        $shop = DB::table('shops')->where('ShopID', $id)->first();
        if ($shop) {
            return response()->json($shop);
        }
        return response()->json(['success' => false, 'message' => 'Shop not found'], 404);
    }

    public function store(Request $request)
    {
        // Check duplicate by Name
        $exists = DB::table('shops')->where('Name', $request->input('name'))->exists();
        if ($exists) {
            return response()->json(['success' => false, 'message' => 'Shop name already exists']);
        }

        DB::table('shops')->insert([
            'Name'    => $request->input('name'),
            'URL'     => $request->input('url'),
            'Address' => $request->input('address'),
            'Phone'   => $request->input('phone'),
        ]);

        return response()->json(['success' => true, 'message' => 'Shop added successfully']);
    }

    public function update(Request $request, $id)
    {
        // Check duplicate by Name excluding current
        $exists = DB::table('shops')
            ->where('Name', $request->input('name'))
            ->where('ShopID', '!=', $id)
            ->exists();
        if ($exists) {
            return response()->json(['success' => false, 'message' => 'Shop name already exists']);
        }

        DB::table('shops')->where('ShopID', $id)->update([
            'Name'    => $request->input('name'),
            'URL'     => $request->input('url'),
            'Address' => $request->input('address'),
            'Phone'   => $request->input('phone'),
        ]);

        return response()->json(['success' => true, 'message' => 'Shop updated successfully']);
    }

    public function destroy($id)
    {
        $deleted = DB::table('shops')->where('ShopID', $id)->delete();
        if ($deleted) {
            return response()->json(['success' => true, 'message' => 'Shop deleted successfully']);
        }
        return response()->json(['success' => false, 'message' => 'Shop not found']);
    }
}
