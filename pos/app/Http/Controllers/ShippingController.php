<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;

class ShippingController extends Controller
{
    // ================= Shipping CRUD =================

    // Show shipping list page
    public function shipping()
    {
        $options = DB::table('shipping_options')->get();
        return view('admin.shipping', compact('options'));
    }

    // Get single shipping option
    public function getShipping($id)
    {
        $option = DB::table('shipping_options')->find($id);
        if($option){
            return response()->json($option);
        }
        return response()->json(['success'=>false,'message'=>'Option not found']);
    }

    // Add shipping option
    public function addShipping(Request $request)
    {
        $data = $request->only(['name','value']);
        $id = DB::table('shipping_options')->insertGetId(array_merge($data, [
            'created_at'=>now(), 'updated_at'=>now()
        ]));

        return response()->json([
            'success'=>true,
            'message'=>'Shipping option added successfully',
            'id'=>$id,
            'name'=>$data['name'],
            'value'=>$data['value']
        ]);
    }

    // Edit shipping option
    public function editShipping(Request $request, $id)
    {
        $option = DB::table('shipping_options')->find($id);
        if(!$option) return response()->json(['success'=>false,'message'=>'Option not found']);

        DB::table('shipping_options')->where('id',$id)->update(array_merge($request->only(['name','value']), [
            'updated_at'=>now()
        ]));

        return response()->json([
            'success'=>true,
            'message'=>'Shipping option updated successfully',
            'id'=>$id,
            'name'=>$request->name,
            'value'=>$request->value
        ]);
    }

    // Delete shipping option
    public function deleteShipping($id)
    {
        $option = DB::table('shipping_options')->find($id);
        if(!$option) return response()->json(['success'=>false,'message'=>'Option not found']);

        DB::table('shipping_options')->where('id',$id)->delete();
        return response()->json(['success'=>true,'message'=>'Shipping option deleted successfully']);
    }
}
