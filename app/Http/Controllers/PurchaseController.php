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
            'Quantity' => 'required|array',
            'Quantity.*' => 'required|integer|min:1',
            'UnitCost' => 'required|array',
            'UnitCost.*' => 'required|numeric|min:0'
        ]);

        // Validate purchase detail arrays

        if (
            array_keys($request->MedicineID) !== array_keys($request->Quantity) ||
            array_keys($request->MedicineID) !== array_keys($request->UnitCost)
        ) {
            return back()
                ->withErrors([
                    'MedicineID' => 'Invalid purchase details.'
                ])
                ->withInput();
        }

        // Get the authenticated employee

        $userId = auth()->user()?->UserID;

        if (!$userId) {
            abort(403, 'Please log in to process a purchase.');
        }

        DB::transaction(function () use ($request, $userId) {

            $total = 0;

            foreach ($request->MedicineID as $i => $medicineId) {

                $total += round(
                    $request->Quantity[$i] *
                    $request->UnitCost[$i], 2
                );
            }

            // Create purchase
            // AuditObserver automatically records this activity.

            $purchase = Purchase::create([
                'SupplierID' => $request->SupplierID,
                'UserID' => $userId,
                'PurchaseDate' => $request->PurchaseDate,
                'TotalAmount' => $total,
                'PurchaseStatus' => 'Pending',
                'PaymentStatus' => 'Unpaid',
                'CreatedAt' => now()
            ]);

            // Create purchase details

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

    // Update purchase payment status

    public function updatePaymentStatus(Request $request, $id)
    {
        $request->validate([
            'PaymentStatus' => 'required|in:Unpaid,Partial,Paid'
        ]);

        $userId = auth()->user()?->UserID;

        if (!$userId) {
            abort(403, 'Please log in to update payment status.');
        }

        DB::transaction(function () use ($request, $id) {

            $purchase = Purchase::lockForUpdate()
                ->findOrFail($id);

            // Avoid unnecessary updates

            if ($purchase->PaymentStatus === $request->PaymentStatus) {
                return;
            }

            // AuditObserver automatically records old and new values.

            $purchase->PaymentStatus = $request->PaymentStatus;
            $purchase->save();
        });

        return redirect()->route('purchases.index')
            ->with('success', 'Payment status updated successfully.');
    }
}