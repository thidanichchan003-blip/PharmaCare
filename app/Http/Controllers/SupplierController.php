<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $query = Supplier::query();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('SupplierName', 'like', "%{$search}%")
                  ->orWhere('ContactPerson', 'like', "%{$search}%")
                  ->orWhere('Phone', 'like', "%{$search}%");
            });
        }

        $suppliers = $query->orderBy('SupplierID', 'desc')->get();

        return view('suppliers.index', compact(
            'suppliers',
            'search'
        ));
    }

    public function create()
    {
        $supplier = new Supplier();

        return view('suppliers.create', compact('supplier'));
    }

    public function store(Request $request)
    {
        $data = $this->validateSupplier($request);

        $data['Status'] = 'Active';
        $data['CreatedAt'] = now();

        Supplier::create($data);

        return redirect()->route('suppliers.index')
            ->with('success', 'Supplier added successfully.');
    }

    public function edit(Supplier $supplier)
    {
        return view('suppliers.edit', compact('supplier'));
    }

    public function update(Request $request, Supplier $supplier)
    {
        $data = $this->validateSupplier($request);

        $data['Status'] = $request->validate([
            'Status' => 'required|in:Active,Inactive'
        ])['Status'];

        $supplier->update($data);

        return redirect()->route('suppliers.index')
            ->with('success', 'Supplier updated successfully.');
    }

    public function destroy(Supplier $supplier)
    {
        $supplier->update([
            'Status' => 'Inactive'
        ]);

        return redirect()->route('suppliers.index')
            ->with('success', 'Supplier deactivated successfully.');
    }

    private function validateSupplier(Request $request)
    {
        return $request->validate([
            'SupplierName' => 'required|string',
            'ContactPerson' => 'nullable|string',
            'Phone' => 'nullable|string',
            'Email' => 'nullable|email',
            'Address' => 'nullable|string'
        ]);
    }
}