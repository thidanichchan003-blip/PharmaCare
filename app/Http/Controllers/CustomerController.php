<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $customers = Customer::when($search, function ($query) use ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('CustomerName', 'like', "%{$search}%")
                  ->orWhere('Phone', 'like', "%{$search}%")
                  ->orWhere('Email', 'like', "%{$search}%");
            });
        })
        ->orderByDesc('CustomerID')
        ->get();

        return view('customers.index', compact('customers'));
    }

    public function create()
    {
        return view('customers.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'CustomerName' => 'required|string|max:100',
            'Phone' => [
                $request->expectsJson() ? 'required' : 'nullable',
                'string',
                'max:20',
                'unique:Customers,Phone'
            ],
            'Email' => 'nullable|email|max:100',
            'Address' => 'nullable|string|max:255'
        ], [
            'Phone.unique' => 'This phone number is already registered. Please select the existing customer.'
        ]);

        $customer = Customer::create($data);

        // Registration from New Sale page

        if ($request->expectsJson()) {

            return response()->json([
                'success' => true,
                'message' => 'Customer registered successfully.',
                'customer' => [
                    'CustomerID' => $customer->CustomerID,
                    'CustomerName' => $customer->CustomerName,
                    'Phone' => $customer->Phone
                ]
            ], 201);
        }

        return redirect()->route('customers.index')
            ->with('success', 'Customer added successfully.');
    }

    // Customer Details and Purchase History

    public function show($id)
    {
        $customer = Customer::findOrFail($id);

        $sales = DB::table('Sales')
            ->where('CustomerID', $id)
            ->orderByDesc('SaleID')
            ->get();

        $totalPurchases = $sales->count();

        $totalAmount = $sales->sum('TotalAmount');

        $totalPaid = DB::table('Payments as p')
            ->join('Sales as s', 'p.SaleID', '=', 's.SaleID')
            ->where('s.CustomerID', $id)
            ->where('p.Status', 'Completed')
            ->sum('p.Amount');

        $outstanding = max(0, $totalAmount - $totalPaid);

        return view('customers.show', compact(
            'customer',
            'sales',
            'totalPurchases',
            'totalAmount',
            'totalPaid',
            'outstanding'
        ));
    }

    public function edit($id)
    {
        $customer = Customer::findOrFail($id);

        return view('customers.edit', compact('customer'));
    }

    public function update(Request $request, $id)
    {
        $customer = Customer::findOrFail($id);

        $data = $request->validate([
            'CustomerName' => 'required|string|max:100',
            'Phone' => 'nullable|string|max:20|unique:Customers,Phone,'
                        . $customer->CustomerID . ',CustomerID',
            'Email' => 'nullable|email|max:100',
            'Address' => 'nullable|string|max:255'
        ], [
            'Phone.unique' => 'This phone number is already registered.'
        ]);

        $customer->update($data);

        return redirect()->route('customers.index')
            ->with('success', 'Customer updated successfully.');
    }

    public function destroy($id)
    {
        $customer = Customer::findOrFail($id);

        $hasSales = DB::table('Sales')
            ->where('CustomerID', $id)
            ->exists();

        if ($hasSales) {

            return back()->with(
                'error',
                'Cannot delete a customer with sales records.'
            );
        }

        try {

            $customer->delete();

        } catch (QueryException $e) {

            return back()->with(
                'error',
                'Customer could not be deleted. Related records may exist.'
            );
        }

        return redirect()->route('customers.index')
            ->with('success', 'Customer deleted successfully.');
    }
}