<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VoucherController extends Controller
{
    public function getAll(Request $request)
    {
        $query = DB::table('vouchers')->leftJoin('users','users.id','vouchers.user_id')
        ->select('vouchers.*','users.name','users.email');

        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where('voucher_name', 'like', "%{$search}%");
        }

        $vouchers = $query->orderBy('id', 'desc')->simplePaginate(10)->withQueryString();
        $vouchers->appends($request->all());
        
        $users = DB::table('users')->select('name','id','email','phone')->get();
        
        $title = "Vouchers";
        
        return view('voucher.list', compact('vouchers', 'title','users'));
    }

    public function add(Request $request)
    {
       $request->validate([
    'voucher_name' => 'required|string|max:255',
    'amount' => 'required|numeric',
    'shopping_limit' => 'required|numeric|min:0',
    'start_date' => 'required|date',
    'expire_date' => 'required|date|after_or_equal:start_date',
    'usage_limit' => 'required|integer|min:1',
    'is_active' => 'nullable|boolean',
    'for_all' => 'nullable|boolean',
    'user_id' => 'nullable|integer|exists:users,id',
]);


        $id = DB::table('vouchers')->insertGetId([
            'voucher_name' => $request->voucher_name,
            'amount' => $request->amount,
             'shopping_limit' => $request->shopping_limit,
            'start_date' => $request->start_date,
            'expire_date' => $request->expire_date,
            'usage_limit' => $request->usage_limit,
        'is_active' => $request->is_active ?? 1,
        'for_all' => $request->for_all ?? 1,
        'user_id' => $request->for_all ? null : $request->user_id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json(['success' => true, 'message' => 'Voucher added successfully', 'id' => $id]);
    }

    public function edit($id, Request $request)
    {
       $request->validate([
    'voucher_name' => 'required|string|max:255',
    'amount' => 'required|numeric',
    'shopping_limit' => 'required|numeric|min:0',
    'start_date' => 'required|date',
    'expire_date' => 'required|date|after_or_equal:start_date',
    'usage_limit' => 'required|integer|min:1',
    'is_active' => 'nullable|boolean',
    'for_all' => 'nullable|boolean',
    'user_id' => 'nullable|integer|exists:users,id',
]);


        DB::table('vouchers')->where('id', $id)->update([
            'voucher_name' => $request->voucher_name,
            'amount' => $request->amount,
             'shopping_limit' => $request->shopping_limit,
            'start_date' => $request->start_date,
            'expire_date' => $request->expire_date,
            'usage_limit' => $request->usage_limit,
        'is_active' => $request->is_active ?? 1,
        'for_all' => $request->for_all ?? 1,
        'user_id' => $request->for_all ? null : $request->user_id,
            'updated_at' => now(),
        ]);

        return response()->json(['success' => true, 'message' => 'Voucher updated successfully']);
    }

    public function delete($id)
    {
        DB::table('vouchers')->where('id', $id)->delete();
        return response()->json(['success' => true, 'message' => 'Voucher deleted successfully']);
    }

    public function getSingle($id)
    {
        $voucher = DB::table('vouchers')->where('id', $id)->first();
        
        return response()->json($voucher);
    }
}
