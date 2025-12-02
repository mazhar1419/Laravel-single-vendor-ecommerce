<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CurrierController extends Controller
{
    public function index()
    {
        $curriers = DB::table('currier')->orderBy('id', 'desc')->get();
        return view('currier.index', compact('curriers'));
    }

    public function add(Request $request)
    {
        $request->validate(['name' => 'required|string|max:255']);
        DB::table('currier')->insert([
            'name' => $request->name,
            'created_at' => now(),
            'updated_at' => now()
        ]);
        return redirect('/currier');
    }

    public function delete($id)
    {
        DB::table('currier')->where('id', $id)->delete();
        return response()->json(['status' => 'deleted']);
    }

    public function getInvoice($id)
    {
        $curriers = DB::table('currier')->get();
        $invoices = DB::table('currier_invoice')
            ->where('currier_id', $id)
            ->where('is_paid', '<>',1)
            ->get();
        return view('currier.index', compact('curriers', 'invoices', 'id'));
    }

    public function payInvoice($id)
    {
        DB::table('currier_invoice')->where('id', $id)->update(['is_paid' => 1]);
        return response()->json(['status' => 'paid']);
    }

    public function deleteInvoice($id)
    {
        DB::table('currier_invoice')->where('id', $id)->delete();
        return response()->json(['status' => 'deleted']);
    }
    public function update(Request $request, $id)
{
    $request->validate(['name' => 'required|string|max:255']);
    DB::table('currier')->where('id', $id)->update([
        'name' => $request->name,
        'updated_at' => now()
    ]);
    return redirect('/currier');
}

public function changeInvoiceCurrier(Request $request, $id)
{
    $request->validate(['currier_id' => 'required|integer']);
    DB::table('currier_invoice')->where('id', $id)->update([
        'currier_id' => $request->currier_id,
        'updated_at' => now()
    ]);
    return response()->json(['status' => 'updated']);
}

}
