<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SettingsController extends Controller
{
    // Show settings view
    public function pointSet()
    {
        $settings = DB::table('settings')->first();
         $title = 'point settings';
        return view('settings.points', compact('settings','title'));
    }

    // Update settings
    public function updatePoint(Request $request)
    {
        $request->validate([
            'point_rate' => 'required|numeric|min:0',
            'point_break_point' => 'required|numeric|min:0',
            'discount' => 'required|numeric|min:0',
        ]);

        DB::table('settings')->update([
            'point_rate' => $request->point_rate,
            'point_break_point' => $request->point_break_point,
            'discount' => $request->discount,
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Settings updated successfully!');
    }
}
