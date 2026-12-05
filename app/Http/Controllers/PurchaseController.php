<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use App\Models\PurchaseDetail;
use App\Models\Supplier;
use App\Models\Medicine;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PurchaseController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $purchases = Purchase::with('supplier')
            ->when($search, function ($query) use ($search) {
                $query->whereHas('supplier', function ($q) use ($search) {
                    $q->where('SupplierName', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('PurchaseID')
            ->get();

        return view('purchases.index', compact('purchases'));
    }

    public function create()
    {
        $suppliers = Supplier::where('Status', 'Active')->get();

        $medicines = Medicine::where('IsActive', 1)->get();

        return view('purchases.create', compact(
            'suppliers',
            'medicines'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'SupplierID' => 'required|exists:Suppliers,SupplierID',
            'PurchaseDate' => 'required|date',
            'MedicineID' => 'required|array|min:1',
            'MedicineID.*' => 'required|exists:Medicines,MedicineID',
            'Quantity' => 'required|array|size:' . count($request->input('MedicineID', [])),
            'Quantity.*' => 'required|integer|min:1',
            'UnitCost' => 'required|array|size:' . count($request->input('MedicineID', [])),
            'UnitCost.*' => 'required|numeric|min:0'
        ]);

        // Temporary user for local development.
        $userId = DB::table('Users')->min('UserID');

        if (!$userId) {
            return back()->withInput()->withErrors([
                'UserID' => 'Please create a user first.'
            ]);
        }

        DB::transaction(function () use ($request, $userId) {

            $total = 0;

            foreach ($request->MedicineID as $i => $medicineId) {
                $total += round(
                    $request->Quantity[$i] *
                    $request->UnitCost[$i], 2
                );
            }

            $purchase = Purchase::create([
                'SupplierID' => $request->SupplierID,
                'UserID' => $userId,
                'PurchaseDate' => $request->PurchaseDate,
                'TotalAmount' => $total,
                'PurchaseStatus' => 'Pending',
                'CreatedAt' => now()
            ]);

            foreach ($request->MedicineID as $i => $medicineId) {

                PurchaseDetail::create([
                    'PurchaseID' => $purchase->PurchaseID,
                    'MedicineID' => $medicineId,
                    'Quantity' => $request->Quantity[$i],
                    'UnitCost' => $request->UnitCost[$i]
                ]);
            }
        });

        return redirect()->route('purchases.index')
            ->with('success', 'Purchase created successfully.');
    }

    public function show($id)
    {
        $purchase = Purchase::with([
            'supplier',
            'details.medicine'
        ])->findOrFail($id);

        return view('purchases.show', compact('purchase'));
    }
}