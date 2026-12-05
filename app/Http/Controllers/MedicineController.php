<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class MedicineController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $medicines = Medicine::query()
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('MedicineName', 'like', "%{$search}%")
                      ->orWhere('MedicineCode', 'like', "%{$search}%")
                      ->orWhere('GenericName', 'like', "%{$search}%");
                });
            })
            ->orderBy('MedicineID')
            ->get();

        return view('medicines.index', compact('medicines'));
    }

    public function create()
    {
        $categories = DB::table('Categories')->get();
        $units = DB::table('Units')->get();

        return view('medicines.create',
            compact('categories', 'units'));
    }

    public function store(Request $request)
    {
        Medicine::create($this->validateMedicine($request));

        return redirect()->route('medicines.index')
            ->with('success', 'Medicine added successfully.');
    }

    public function edit($id)
    {
        $medicine = Medicine::findOrFail($id);
        $categories = DB::table('Categories')->get();
        $units = DB::table('Units')->get();

        return view('medicines.edit',
            compact('medicine', 'categories', 'units'));
    }

    public function update(Request $request, $id)
    {
        $medicine = Medicine::findOrFail($id);

        $medicine->update(
            $this->validateMedicine($request, $id)
        );

        return redirect()->route('medicines.index')
            ->with('success', 'Medicine updated successfully.');
    }

    public function destroy($id)
    {
        $medicine = Medicine::findOrFail($id);

        $medicine->update(['IsActive' => false]);

        return redirect()->route('medicines.index')
            ->with('success', 'Medicine deactivated successfully.');
    }

    private function validateMedicine(Request $request, $id = null)
    {
        return $request->validate([
            'CategoryID' => 'required|exists:Categories,CategoryID',
            'UnitID' => 'required|exists:Units,UnitID',
            'MedicineName' => 'required|string|max:100',
            'GenericName' => 'nullable|string|max:100',
            'BrandName' => 'nullable|string|max:100',

            'MedicineCode' => [
                'required',
                'string',
                'max:20',
                Rule::unique('Medicines', 'MedicineCode')
                    ->ignore($id, 'MedicineID')
            ],

            'Barcode' => 'nullable|string|max:50',
            'Description' => 'nullable|string',
            'PurchasePrice' => 'required|numeric|min:0',
            'SellingPrice' => 'required|numeric|min:0',
            'ReorderLevel' => 'nullable|integer|min:0',
            'IsActive' => 'required|boolean'
        ]);
    }
}