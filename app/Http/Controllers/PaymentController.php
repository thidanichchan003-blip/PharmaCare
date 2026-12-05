<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\PaymentMethod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = Payment::with('paymentMethod');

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

    public function create()
    {
        $sales = DB::table('Sales')
            ->orderByDesc('SaleID')
            ->get();

        $methods = PaymentMethod::where('IsActive', 1)
            ->get();

        return view('payments.create', compact(
            'sales',
            'methods'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'SaleID' => 'required|integer|exists:Sales,SaleID',
            'PaymentMethodID' => 'required|integer|exists:PaymentMethods,PaymentMethodID',
            'Amount' => 'required|numeric|min:0.01|decimal:0,2',
            'PaymentDate' => 'required|date',
            'ReferenceNo' => 'nullable|string',
        ]);

        DB::transaction(function () use ($validated) {

            $sale = DB::table('Sales')
                ->where('SaleID', $validated['SaleID'])
                ->lockForUpdate()
                ->first();

            $method = PaymentMethod::findOrFail(
                $validated['PaymentMethodID']
            );

            if (!$method->IsActive) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'PaymentMethodID' => 'This payment method is inactive.'
                ]);
            }

            $paid = Payment::where('SaleID', $sale->SaleID)
                ->where('Status', 'Completed')
                ->sum('Amount');

            $remaining = round($sale->TotalAmount - $paid, 2);

            if ($validated['Amount'] > $remaining) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'Amount' => 'Payment exceeds the remaining balance.'
                ]);
            }

            Payment::create(array_merge($validated, [
                'Status' => 'Completed'
            ]));

            $totalPaid = round($paid + $validated['Amount'], 2);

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
        $payment = Payment::with('paymentMethod')
            ->findOrFail($id);

        return view('payments.show', compact('payment'));
    }
}