<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\Customer;
use App\Models\Prescription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SaleController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $sales = Sale::with('customer')
            ->when($search, function ($query) use ($search) {
                $query->whereHas('customer', function ($q) use ($search) {
                    $q->where('CustomerName', 'like', "%{$search}%")
                      ->orWhere('Phone', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('SaleID')
            ->get();

        return view('sales.index', compact('sales'));
    }

    public function create(Request $request)
    {
        $customers = Customer::orderBy('CustomerName')->get();

        $prescription = null;

        $prescriptionItems = collect();

        // Load available medicine batches

        $batches = DB::table('Batches as b')
            ->join('Medicines as m', 'b.MedicineID', '=', 'm.MedicineID')
            ->where('b.QuantityAvailable', '>', 0)
            ->whereDate('b.ExpiryDate', '>', today())
            ->where('m.IsActive', 1)
            ->select(
                'b.BatchID',
                'b.MedicineID',
                'b.BatchNumber',
                'b.QuantityAvailable',
                'b.SellingPrice',
                'b.ExpiryDate',
                'm.MedicineName'
            )
            ->orderBy('b.ExpiryDate')
            ->get();

        // Load prescription if selected

        if ($request->filled('PrescriptionID')) {

            $prescription = Prescription::with([
                'customer',
                'doctor',
                'details.medicine'
            ])->findOrFail($request->PrescriptionID);

            if (!in_array($prescription->Status, [
                'Pending', 'Partial', 'Active'
            ])) {
                return redirect()
                    ->route(
                        'prescriptions.show',
                        $prescription->PrescriptionID
                    )
                    ->withErrors([
                        'prescription' =>
                            'This prescription cannot be processed.'
                    ]);
            }

            foreach ($prescription->details as $detail) {

                $dispensed = DB::table('SaleDetails')
                    ->where(
                        'PrescriptionDetailID',
                        $detail->PrescriptionDetailID
                    )
                    ->sum('Quantity');

                $remaining = max(
                    0,
                    $detail->Quantity - $dispensed
                );

                if ($remaining > 0) {

                    $prescriptionItems->push([
                        'PrescriptionDetailID' =>
                            $detail->PrescriptionDetailID,

                        'MedicineID' => $detail->MedicineID,

                        'MedicineName' =>
                            $detail->medicine->MedicineName ?? '-',

                        'PrescribedQuantity' => $detail->Quantity,

                        'DispensedQuantity' => $dispensed,

                        'RemainingQuantity' => $remaining,

                        'Dosage' => $detail->Dosage,

                        'Instructions' => $detail->Instructions
                    ]);
                }
            }

            if ($prescriptionItems->isEmpty()) {

                return redirect()
                    ->route(
                        'prescriptions.show',
                        $prescription->PrescriptionID
                    )
                    ->withErrors([
                        'prescription' =>
                            'No remaining medicines to dispense.'
                    ]);
            }
        }

        return view('sales.create', compact(
            'customers',
            'batches',
            'prescription',
            'prescriptionItems'
        ));
    }

    public function store(Request $request)
    {
        $data = $request->validate([

            'CustomerID' =>
                'nullable|exists:Customers,CustomerID',

            'PrescriptionID' =>
                'nullable|integer|exists:Prescriptions,PrescriptionID',

            'DiscountAmount' =>
                'nullable|numeric|min:0|decimal:0,2',

            'items' => 'required|array|min:1',

            'items.*.BatchID' =>
                'required|integer|distinct|exists:Batches,BatchID',

            'items.*.Quantity' =>
                'required|integer|min:1',

            'items.*.PrescriptionDetailID' =>
                'nullable|integer|exists:PrescriptionDetails,PrescriptionDetailID'
        ]);

        // Get currently authenticated employee

        $userId = auth()->user()?->UserID;

        if (!$userId) {
            abort(403, 'Please log in to process a sale.');
        }

        $saleId = DB::transaction(function () use ($data, $userId) {

            $subtotal = 0;

            $details = [];

            $prescription = null;

            $prescriptionDetails = collect();

            $remainingQuantities = [];

            $customerId = $data['CustomerID'] ?? null;

            // Validate and lock prescription

            if (!empty($data['PrescriptionID'])) {

                $prescription = DB::table('Prescriptions')
                    ->where(
                        'PrescriptionID',
                        $data['PrescriptionID']
                    )
                    ->lockForUpdate()
                    ->first();

                if (!$prescription || !in_array(
                    $prescription->Status,
                    ['Pending', 'Partial', 'Active']
                )) {

                    throw ValidationException::withMessages([
                        'PrescriptionID' =>
                            'This prescription cannot be processed.'
                    ]);
                }

                // Use the original prescription customer

                $customerId = $prescription->CustomerID;

                $prescriptionDetails = DB::table('PrescriptionDetails')
                    ->where(
                        'PrescriptionID',
                        $prescription->PrescriptionID
                    )
                    ->get()
                    ->keyBy('PrescriptionDetailID');

                foreach ($prescriptionDetails as $detail) {

                    $dispensed = DB::table('SaleDetails')
                        ->where(
                            'PrescriptionDetailID',
                            $detail->PrescriptionDetailID
                        )
                        ->sum('Quantity');

                    $remainingQuantities[
                        $detail->PrescriptionDetailID
                    ] = max(
                        0,
                        $detail->Quantity - $dispensed
                    );
                }
            }

            // Process sale items

            $items = collect($data['items'])->sortBy('BatchID');

            foreach ($items as $item) {

                $batch = DB::table('Batches')
                    ->where('BatchID', $item['BatchID'])
                    ->lockForUpdate()
                    ->first();

                if (
                    !$batch ||
                    $batch->QuantityAvailable < $item['Quantity'] ||
                    \Carbon\Carbon::parse($batch->ExpiryDate)->lte(today())
                ) {

                    throw ValidationException::withMessages([
                        'items' =>
                            'Insufficient stock or expired medicine batch.'
                    ]);
                }

                $active = DB::table('Medicines')
                    ->where('MedicineID', $batch->MedicineID)
                    ->where('IsActive', 1)
                    ->exists();

                if (!$active) {

                    throw ValidationException::withMessages([
                        'items' =>
                            'The selected medicine is inactive.'
                    ]);
                }

                $quantity = (int) $item['Quantity'];

                $prescriptionDetailId =
                    $item['PrescriptionDetailID'] ?? null;

                // Validate prescription medicine

                if ($prescription) {

                    $prescribedDetail = $prescriptionDetails
                        ->get($prescriptionDetailId);

                    if (!$prescribedDetail) {

                        throw ValidationException::withMessages([
                            'items' =>
                                'Medicine does not belong to this prescription.'
                        ]);
                    }

                    if (
                        $prescribedDetail->MedicineID !=
                        $batch->MedicineID
                    ) {

                        throw ValidationException::withMessages([
                            'items' =>
                                'Selected batch does not match prescribed medicine.'
                        ]);
                    }

                    if (
                        $quantity >
                        $remainingQuantities[$prescriptionDetailId]
                    ) {

                        throw ValidationException::withMessages([
                            'items' =>
                                'Quantity exceeds the remaining prescribed quantity.'
                        ]);
                    }

                    $remainingQuantities[
                        $prescriptionDetailId
                    ] -= $quantity;

                } elseif ($prescriptionDetailId !== null) {

                    throw ValidationException::withMessages([
                        'items' =>
                            'A valid prescription must be selected.'
                    ]);
                }

                // Calculate medicine price

                $price = $batch->SellingPrice;

                $lineTotal = round($quantity * $price, 2);

                $subtotal += $lineTotal;

                $details[] = [
                    'MedicineID' => $batch->MedicineID,
                    'BatchID' => $batch->BatchID,
                    'PrescriptionDetailID' => $prescriptionDetailId,
                    'Quantity' => $quantity,
                    'UnitPrice' => $price,
                    'Subtotal' => $lineTotal
                ];

                // Deduct inventory stock

                DB::table('Batches')
                    ->where('BatchID', $batch->BatchID)
                    ->decrement(
                        'QuantityAvailable',
                        $quantity
                    );
            }

            $discount = $data['DiscountAmount'] ?? 0;

            if ($discount > $subtotal) {

                throw ValidationException::withMessages([
                    'DiscountAmount' =>
                        'Discount cannot exceed subtotal.'
                ]);
            }

            $totalAmount = round($subtotal - $discount, 2);

            $paymentStatus = $totalAmount == 0
                ? 'Paid'
                : 'Unpaid';

            // Create sale

            $result = DB::selectOne("
                set nocount on;

                declare @NewSale table (SaleID int);

                insert into dbo.Sales (
                    CustomerID,
                    UserID,
                    SaleDate,
                    SubTotal,
                    DiscountAmount,
                    TotalAmount,
                    PaymentStatus,
                    CreatedAt
                )
                output inserted.SaleID into @NewSale
                values (?, ?, ?, ?, ?, ?, ?, ?);

                select SaleID from @NewSale;
            ", [
                $customerId,
                $userId,
                now(),
                $subtotal,
                $discount,
                $totalAmount,
                $paymentStatus,
                now()
            ]);

            $sale = Sale::findOrFail($result->SaleID);

            // Create sale details

            foreach ($details as $detail) {

                $detail['SaleID'] = $sale->SaleID;

                SaleDetail::create($detail);

                // Record stock movement

                DB::table('StockMovements')->insert([
                    'BatchID' => $detail['BatchID'],
                    'MovementType' => 'OUT',
                    'Quantity' => $detail['Quantity'],
                    'ReferenceType' => 'Sale',
                    'ReferenceID' => $sale->SaleID,
                    'MovementDate' => now(),
                    'UserID' => $userId,
                    'Remarks' => $prescription
                        ? 'Dispensed from prescription #'
                            . $prescription->PrescriptionID
                        : 'Stock deducted from sale'
                ]);
            }

            // Automatically update prescription status

            if ($prescription) {

                $hasRemaining = false;

                foreach ($remainingQuantities as $remaining) {

                    if ($remaining > 0) {
                        $hasRemaining = true;
                        break;
                    }
                }

                DB::table('Prescriptions')
                    ->where(
                        'PrescriptionID',
                        $prescription->PrescriptionID
                    )
                    ->update([
                        'Status' => $hasRemaining
                            ? 'Partial'
                            : 'Completed'
                    ]);
            }

            return $sale->SaleID;
        });

        return redirect()
            ->route('sales.show', $saleId)
            ->with('success', 'Sale created successfully.');
    }

    // Sale details and printable invoice

    public function show($id)
    {
        $sale = Sale::with([
            'customer',
            'details.medicine'
        ])->findOrFail($id);

        $totalPaid = DB::table('Payments')
            ->where('SaleID', $id)
            ->where('Status', 'Completed')
            ->sum('Amount');

        $outstanding = max(
            0,
            $sale->TotalAmount - $totalPaid
        );

        return view('sales.show', compact(
            'sale',
            'totalPaid',
            'outstanding'
        ));
    }
}