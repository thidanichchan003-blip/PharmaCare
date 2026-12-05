<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\Customer;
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
                    $q->where('CustomerName', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('SaleID')
            ->get();

        return view('sales.index', compact('sales'));
    }

    public function create()
    {
        $customers = Customer::orderBy('CustomerName')->get();

        $batches = DB::table('Batches as b')
            ->join('Medicines as m', 'b.MedicineID', '=', 'm.MedicineID')
            ->where('b.QuantityAvailable', '>', 0)
            ->whereDate('b.ExpiryDate', '>', today())
            ->where('m.IsActive', 1)
            ->select(
                'b.BatchID',
                'b.BatchNumber',
                'b.QuantityAvailable',
                'b.SellingPrice',
                'b.ExpiryDate',
                'm.MedicineName'
            )
            ->orderBy('b.ExpiryDate')
            ->get();

        return view('sales.create', compact(
            'customers',
            'batches'
        ));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'CustomerID' => 'nullable|exists:Customers,CustomerID',
            'DiscountAmount' => 'nullable|numeric|min:0|decimal:0,2',
            'items' => 'required|array|min:1',
            'items.*.BatchID' => 'required|integer|distinct|exists:Batches,BatchID',
            'items.*.Quantity' => 'required|integer|min:1'
        ]);

        // Temporary user for local development.
        $userId = DB::table('Users')->min('UserID');

        if (!$userId) {
            return back()->withInput()->withErrors([
                'UserID' => 'Please create a user first.'
            ]);
        }

        DB::transaction(function () use ($data, $userId) {

            $subtotal = 0;
            $details = [];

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
                        'items' => 'Insufficient stock or expired medicine batch.'
                    ]);
                }

                $active = DB::table('Medicines')
                    ->where('MedicineID', $batch->MedicineID)
                    ->where('IsActive', 1)
                    ->exists();

                if (!$active) {
                    throw ValidationException::withMessages([
                        'items' => 'The selected medicine is inactive.'
                    ]);
                }

                $quantity = (int) $item['Quantity'];
                $price = $batch->SellingPrice;

                $lineTotal = round($quantity * $price, 2);

                $subtotal += $lineTotal;

                $details[] = [
                    'MedicineID' => $batch->MedicineID,
                    'BatchID' => $batch->BatchID,
                    'PrescriptionDetailID' => null,
                    'Quantity' => $quantity,
                    'UnitPrice' => $price,
                    'Subtotal' => $lineTotal
                ];

                DB::table('Batches')
                    ->where('BatchID', $batch->BatchID)
                    ->decrement('QuantityAvailable', $quantity);
            }

            $discount = $data['DiscountAmount'] ?? 0;

            if ($discount > $subtotal) {
                throw ValidationException::withMessages([
                    'DiscountAmount' => 'Discount cannot exceed subtotal.'
                ]);
            }

            $result = DB::selectOne("
                SET NOCOUNT ON;

                DECLARE @NewSale TABLE (SaleID INT);

                INSERT INTO dbo.Sales (
                    CustomerID,
                    UserID,
                    SaleDate,
                    SubTotal,
                    DiscountAmount,
                    TotalAmount,
                    PaymentStatus,
                    CreatedAt
                )
                OUTPUT INSERTED.SaleID INTO @NewSale
                VALUES (?, ?, ?, ?, ?, ?, ?, ?);

                SELECT SaleID FROM @NewSale;
            ", [
                $data['CustomerID'] ?? null,
                $userId,
                now(),
                $subtotal,
                $discount,
                round($subtotal - $discount, 2),
                'Unpaid',
                now()
            ]);

            $sale = Sale::findOrFail($result->SaleID);
            foreach ($details as $detail) {

    $detail['SaleID'] = $sale->SaleID;

    SaleDetail::create($detail);

            // Record stock out movement
            DB::table('StockMovements')->insert([
                'BatchID' => $detail['BatchID'],
                'MovementType' => 'OUT',
                'Quantity' => $detail['Quantity'],
                'ReferenceType' => 'Sale',
                'ReferenceID' => $sale->SaleID,
                'MovementDate' => now(),
                'UserID' => $userId,
                'Remarks' => 'Stock deducted from sale'
            ]);
        }
        });

        return redirect()->route('sales.index')
            ->with('success', 'Sale created successfully.');
    }

    public function show($id)
    {
        $sale = Sale::with([
            'customer',
            'details.medicine'
        ])->findOrFail($id);

        return view('sales.show', compact('sale'));
    }
}
