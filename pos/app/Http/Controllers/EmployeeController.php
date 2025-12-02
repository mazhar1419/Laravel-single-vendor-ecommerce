<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class EmployeeController extends Controller
{
    // Add a new customer
    public function add(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'role' => 'required|string|max:255',
            'salary' => 'required|numeric',
            'address' => 'required|string|max:255',
             'phone' => 'required|string|max:15|unique:employee,phone',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $employee = DB::table('employee')->insertGetId($request->only(['name', 'address', 'phone','role','salary']));

        return response()->json(['message' => 'Employee added successfully',  'success'=>true]);
    }

// Edit customer details
public function edit(Request $request, $id)
{
    $validator = Validator::make($request->all(), [
        'name' => 'required|string|max:255',
        'address' => 'required|string|max:255',
         'role' => 'required|string|max:255',
            'salary' => 'required|numeric',
        'phone' => 'required|string|max:15|unique:customers,phone,' . $id,
    ]);

    if ($validator->fails()) {
        return response()->json(['errors' => $validator->errors()], 422);
    }

    DB::table('employee')->where('id', $id)->update([
        'name' => $request->input('name'),
        'address' => $request->input('address'),
        'role' => $request->input('role'),
        'salary' => $request->input('salary'),
        'phone' => $request->input('phone'),
        'updated_at' => now(),
    ]);

    return response()->json([
        'message' => 'Employee updated successfully',
        'success'=>true
    ]);
}

    // Get a single customer
public function getSingle($id)
{
    $customer = DB::table('employee')->where('id', $id)->first(); // Use first() instead of firstOrFail()

    if (!$customer) {
        abort(404, 'employee not found');
    }

    return response()->json($customer);
}


    // Get customer by phone number
    public function getByPhone($phone)
    {
        $customer = DB::table('employee')->where('phone', $phone)->first();
        if (!$customer) {
            return response()->json([$customer=>[], ], 200);
        }
        return response()->json($customer);
    }

    // Get all customers
    public function getAll(Request $request)
    {
         $query = $request->query('query');
    $title = 'employee';
        
        $employees = DB::table('employee')
       ->when($query, function ($q) use ($query) {
            return $q->where('employee.name', 'LIKE', "%$query%")
                ->orWhere('employee.phone', 'LIKE', "%$query%");
        })
        ->orderBy('employee.id', 'asc')  // Order by product_id (id) in ascending order
        ->paginate(10);
        
        
        
        return view('employee.list', compact('employees', 'title'));
    }

    // Delete a customer
    public function delete($id)
    {
        DB::table('employee')->where('id', $id)->delete();
        return response()->json(['message' => 'Employee deleted successfully']);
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
    $existingCustomers = DB::table('employee')->pluck('id', 'phone')->toArray();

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
        DB::table('employee')->insert($customers);
        return back()->with('success', 'Employee uploaded successfully!');
    }

    return back()->with('error', 'No new employee were added.');
}


    // Download a sample template for bulk upload
    public function downloadTemplate()
    {
        $template = "name,address,phone\n";
        return response($template, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="employee_template.csv"'
        ]);
    }
    
    
//         public function showLedger($id)
// {
//     // Fetch the product details
//     $customer = DB::table('employee')->where('id', $id)->first();

//     // Fetch inventory ledger for the product with pagination
//     $ledgerEntries = DB::table('customer_ledger')
//         ->where('customer_id', $id)
//         ->orderBy('created_at', 'desc')
//         ->paginate(10);
        
//     $title = "history";
//     // Return the view with data
//     return view('customers.ledger', compact('customer', 'ledgerEntries','title'));
// }
        public function attendance()
{
    // Fetch the product details
    $employees = DB::table('employee')->get();
        
    $title = "report";
    // Return the view with data
    return view('employee.report', compact('employees','title'));
}
public function attendanceReport(Request $request)
{
    $request->validate([
        'employee_id' => 'required|exists:employee,id',
        'date_from' => 'required|date_format:d-m-Y',
        'date_to' => 'required|date_format:d-m-Y',
    ]);

    $dateFrom = Carbon::createFromFormat('d-m-Y', $request->date_from)->startOfDay();
    $dateTo = Carbon::createFromFormat('d-m-Y', $request->date_to)->endOfDay();

    $attendances = DB::table('employee_attendance')
        ->where('employee_id', $request->employee_id)
        ->whereBetween('created_at', [$dateFrom, $dateTo])
        ->orderBy('created_at')
        ->get()
        ->groupBy(function ($item) {
            return Carbon::parse($item->created_at)->format('Y-m-d');
        });
        
    $employeeName =  DB::table('employee')->where('id', $request->employee_id)->value('name');

    $report = [];
    $totalMinutes = 0;

    foreach ($attendances as $date => $records) {
        $records = $records->values(); // reindex
        $i = 0;
        while ($i < $records->count()) {
            if ($records[$i]->action == 'Entry') {
                $entry = Carbon::parse($records[$i]->created_at);
                $out = null;

                // Find next 'Out'
                for ($j = $i + 1; $j < $records->count(); $j++) {
                    if ($records[$j]->action == 'Out') {
                        $out = Carbon::parse($records[$j]->created_at);
                        $i = $j; // move pointer after matched 'Out'
                        break;
                    }
                }

                if ($out) {
                    $duration = $entry->diffInMinutes($out);
                    $totalMinutes += $duration;

                    $report[] = [
                        'date' => $date,
                        'entry' => $entry->format('H:i'),
                        'exit' => $out->format('H:i'),
                        'duration' => $duration,
                    ];
                }
            }
            $i++;
        }
    }

    return view('employee.attendance', [
        'report' => $report,
        'totalMinutes' => $totalMinutes,
        'employee_id' => $employeeName,
        'dateFrom' => $dateFrom,
        'dateTo' => $dateTo,
    ]);
}

  public function attendanceEntryView()
{
    // Fetch the product details
    $employees = DB::table('employee')->get();
        
    return view('employee.entry', compact('employees'));
}
public function attendanceEntry(Request $request)
{
    // Validate input
    $request->validate([
        'employee_id' => 'required|exists:employee,id',
        'action' => 'required|in:Entry,Out',
        'time' => 'required|date_format:H:i'
    ]);

    try {
        // Insert attendance using query builder
        $result = DB::table('employee_attendance')->insert([
            'employee_id' => $request->employee_id,
            'action' => $request->action,
            'time' => $request->time,
            'created_at' => now()
        ]);

        if ($result) {
            return response()->json([
                'success' => true,
                'message' => 'Attendance recorded successfully.'
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Failed to insert attendance.'
            ]);
        }

    } catch (\Exception $e) {
        // Log the error for debugging
        \Log::error("Error inserting attendance: " . $e->getMessage());

        return response()->json([
            'success' => false,
            'message' => 'Failed to insert attendance.',
            'error' => $e->getMessage()  // Include error message for debugging
        ], 500);
    }
}

}
