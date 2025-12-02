<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class CustomerController extends Controller
{
    // Add a new customer
    public function add(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:255',
             'phone' => 'required|string|max:15|unique:customers,phone',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $customer = DB::table('customers')->insertGetId($request->only(['name', 'address', 'phone']));

        return response()->json(['message' => 'Customer added successfully', 'data' => DB::table('customers')->where('id', $customer)->first()], 201);
    }

// Edit customer details
public function edit(Request $request, $id)
{
    $validator = Validator::make($request->all(), [
        'name' => 'required|string|max:255',
        'address' => 'required|string|max:255',
        'phone' => 'required|string|max:15|unique:customers,phone,' . $id,
    ]);

    if ($validator->fails()) {
        return response()->json(['errors' => $validator->errors()], 422);
    }

    DB::table('customers')->where('id', $id)->update([
        'name' => $request->input('name'),
        'address' => $request->input('address'),
        'phone' => $request->input('phone'),
        'updated_at' => now(),
    ]);

    return response()->json([
        'message' => 'Customer updated successfully',
        'data' => DB::table('customers')->where('id', $id)->first()
    ]);
}

    // Get a single customer
public function getSingle($id)
{
    $customer = DB::table('customers')->where('id', $id)->first(); // Use first() instead of firstOrFail()

    if (!$customer) {
        abort(404, 'Customer not found');
    }

    return response()->json($customer);
}


    // Get customer by phone number
    public function getByPhone($phone)
    {
        $customer = DB::table('customers')->where('phone', $phone)->first();
        if (!$customer) {
            return response()->json([$customer=>[], ], 200);
        }
        return response()->json($customer);
    }

    // Get all customers
    public function getAll(Request $request)
    {
         $query = $request->query('query');
    $title = 'customers';
        
        $customers = DB::table('customers')
       ->when($query, function ($q) use ($query) {
            return $q->where('customers.name', 'LIKE', "%$query%")
                ->orWhere('customers.phone', 'LIKE', "%$query%");
        })
        ->orderBy('customers.id', 'asc')  // Order by product_id (id) in ascending order
        ->paginate(10);
        
        
        
        return view('customers.list', compact('customers', 'title'));
    }

    // Delete a customer
    public function delete($id)
    {
        DB::table('customers')->where('id', $id)->delete();
        return response()->json(['message' => 'Customer deleted successfully']);
    }

    // Bulk store customers
public function bulkStore(Request $request)
{
    $request->validate([
        'file' => 'required|mimes:csv,txt|max:2048',
    ]);

    if (!$request->hasFile('file')) {
        return back()->with('error', 'Please upload a valid CSV file.');
    }

    $file = $request->file('file');
    $handle = fopen($file, 'r');
    $customers = [];
    $header = fgetcsv($handle);

    // Convert CSV header to lowercase for case-insensitive comparison
    $header = array_map('strtolower', $header);

    // Check if required columns exist (No strict column order)
    $requiredColumns = ['name', 'address', 'phone'];
    if (array_diff($requiredColumns, $header)) {
        return back()->with('error', 'Invalid CSV format. Required columns: ' . implode(', ', $requiredColumns));
    }

    // Get column indexes dynamically
    $columnIndex = array_flip($header);

    // Fetch existing customers to avoid duplicates
    $existingCustomers = DB::table('customers')->pluck('id', 'phone')->toArray();

    while (($row = fgetcsv($handle)) !== false) {
        $name = trim($row[$columnIndex['name']]);
        $address = trim($row[$columnIndex['address']]);
        $phone = trim($row[$columnIndex['phone']]);

        if (!isset($existingCustomers[$phone])) {
            // Store new customer
            $customers[] = [
                'name' => $name,
                'address' => $address,
                'phone' => $phone,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
    }

    fclose($handle);

    if (count($customers) > 0) {
        // Insert new customers into the database
        DB::table('customers')->insert($customers);
        return back()->with('success', 'Customers uploaded successfully!');
    }

    return back()->with('error', 'No new customers were added.');
}


    // Download a sample template for bulk upload
    public function downloadTemplate()
    {
        $template = "name,address,phone\n";
        return response($template, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="customer_template.csv"'
        ]);
    }
    
    
        public function showLedger($id)
{
    // Fetch the product details
    $customer = DB::table('customers')->where('id', $id)->first();

    // Fetch inventory ledger for the product with pagination
    $ledgerEntries = DB::table('customer_ledger')
        ->where('customer_id', $id)
        ->orderBy('created_at', 'desc')
        ->paginate(10);
        
    $title = "history";
    // Return the view with data
    return view('customers.ledger', compact('customer', 'ledgerEntries','title'));
}

public function getCustomer($phone)
{
    $customer = DB::table('customers')->where('phone', $phone)->first();

    return response()->json($customer); // ✅ fixed
}


}
