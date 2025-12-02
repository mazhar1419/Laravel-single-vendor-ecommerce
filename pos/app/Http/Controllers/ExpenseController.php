<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ExpenseController extends Controller
{
    public function index()
    {
             $title = 'Expenses';
        // Fetch today's expenses for the specific shop_id
        $expenses = DB::table('expenses')
            ->whereDate('created_at', '=', today())
            ->get();

        return view('expenses.list', compact('expenses', 'title'));
    }

    public function postExpense(Request $request)
    {
        $amount = $request->input('amount');
    $note = $request->input('note');
    $paymentDate = now();
         
         
 $id = DB::table('expenses')->insertGetId([
        'amount' => $amount,
        'note' => $note,
        'created_at' => $paymentDate,
    ]);
    

        return response()->json(['success' => true]);
    }
    

}
