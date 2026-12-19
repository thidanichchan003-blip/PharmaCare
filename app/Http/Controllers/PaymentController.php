<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\PaymentMethod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = Payment::with([
            'paymentMethod',
            'user'
        ]);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('ReferenceNo', 'like', "%{$search}%")
                  ->orWhere('Status', 'like', "%{$search}%")
                  ->orWhereHas('paymentMethod', function ($method) use ($search) {
                      $method->where('MethodName', 'like', "%{$search}%");
                  });

                if (ctype_digit($search)) {
                    $q->orWhere('SaleID', $search);
                }
            });
        }

        $payments = $query
            ->orderByDesc('PaymentID')
            ->get();

        return view('payments.index', compact('payments'));
    }

    public function create(Request $request)
    {
        $sales = DB::table('Sales')
            ->whereIn('PaymentStatus', ['Unpaid', 'Partial'])
            ->orderByDesc('SaleID')
            ->get();

        foreach ($sales as $sale) {

            $paid = Payment::where('SaleID', $sale->SaleID)
                ->where('Status', 'Completed')
                ->sum('Amount');

            $sale->RemainingAmount = max(
                0,
                round($sale->TotalAmount - $paid, 2)
            );
        }

        $sales = $sales->filter(function ($sale) {
            return $sale->RemainingAmount > 0;
        });

        $selectedSaleID = $request->query('SaleID');

        $selectedSale = $sales->firstWhere(
            'SaleID',
            $selectedSaleID
        );

        $methods = PaymentMethod::where('IsActive', 1)
            ->get();

        return view('payments.create', compact(
            'sales',
            'methods',
            'selectedSaleID',
            'selectedSale'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'SaleID' => 'required|integer|exists:Sales,SaleID',
            'PaymentMethodID' => 'required|integer|exists:PaymentMethods,PaymentMethodID',
            'Amount' => 'required|numeric|min:0.01|decimal:0,2',
            'PaymentDate' => 'required|date',
            'ReferenceNo' => 'nullable|string|max:50',
        ]);

        // Get the currently authenticated employee

        $userId = auth()->user()?->UserID;

        if (!$userId) {
            abort(403, 'Please log in to process a payment.');
        }

        DB::transaction(function () use ($validated, $userId) {

            $sale = DB::table('Sales')
                ->where('SaleID', $validated['SaleID'])
                ->lockForUpdate()
                ->first();

            if (!$sale || !in_array($sale->PaymentStatus, [
                'Unpaid', 'Partial'
            ])) {
                throw ValidationException::withMessages([
                    'SaleID' => 'This sale is not available for payment.'
                ]);
            }

            $method = PaymentMethod::findOrFail(
                $validated['PaymentMethodID']
            );

            if (!$method->IsActive) {
                throw ValidationException::withMessages([
                    'PaymentMethodID' => 'This payment method is inactive.'
                ]);
            }

            // Calculate completed payments

            $paid = Payment::where('SaleID', $sale->SaleID)
                ->where('Status', 'Completed')
                ->sum('Amount');

            $remaining = round($sale->TotalAmount - $paid, 2);

            if ($remaining <= 0) {
                throw ValidationException::withMessages([
                    'Amount' => 'This sale has already been fully paid.'
                ]);
            }

            if ($validated['Amount'] > $remaining) {
                throw ValidationException::withMessages([
                    'Amount' => 'Payment exceeds the remaining balance.'
                ]);
            }

            // Record payment with employee ID

            Payment::create(array_merge($validated, [
                'UserID' => $userId,
                'Status' => 'Completed'
            ]));

            // Calculate total payment

            $totalPaid = round(
                $paid + $validated['Amount'], 2
            );

            // Update sale payment status

            DB::table('Sales')
                ->where('SaleID', $sale->SaleID)
                ->update([
                    'PaymentStatus' =>
                        $totalPaid >= $sale->TotalAmount
                            ? 'Paid'
                            : 'Partial'
                ]);
        });

        return redirect()
            ->route('payments.index')
            ->with('success', 'Payment recorded successfully.');
    }

    public function show($id)
    {
        $payment = Payment::with([
            'paymentMethod',
            'user'
        ])->findOrFail($id);

        return view('payments.show', compact('payment'));
    }
}