<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class QueryController extends Controller
{
    // List all queries
    public function index()
    {
        $queries = DB::table('search_queries')
                    ->orderBy('created_at', 'desc')
                    ->paginate(20);

        return view('queries.index', compact('queries'));
    }

    // Mark query as read
    public function markRead($id)
    {
        DB::table('search_queries')->where('id', $id)->update(['is_read' => 1]);

        return response()->json(['success' => true]);
    }

    // Delete a query
    public function destroy($id)
    {
        DB::table('search_queries')->where('id', $id)->delete();

        return response()->json(['success' => true]);
    }
}
