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
            'Phone' => 'nullable|string|max:20',
            'Email' => 'nullable|email|max:100',
            'Address' => 'nullable|string|max:255'
        ]);

        Customer::create($data);

        return redirect()->route('customers.index')
            ->with('success', 'Customer added successfully.');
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
            'Phone' => 'nullable|string|max:20',
            'Email' => 'nullable|email|max:100',
            'Address' => 'nullable|string|max:255'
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