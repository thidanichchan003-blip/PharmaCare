<?php

namespace App\Http\Controllers;

use App\Models\PaymentMethod;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PaymentMethodController extends Controller
{
    public function index(Request $request)
    {
        $query = PaymentMethod::query();

        if ($request->filled('search')) {

            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('MethodName', 'like', "%{$search}%")
                  ->orWhere('Description', 'like', "%{$search}%");
            });
        }

        $paymentMethods = $query
            ->orderByDesc('PaymentMethodID')
            ->paginate(10)
            ->withQueryString();

        return view(
            'paymentmethods.index',
            compact('paymentMethods')
        );
    }

    public function create()
    {
        return view('paymentmethods.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'MethodName' => 'required|string|max:100|unique:PaymentMethods,MethodName',
            'Description' => 'nullable|string|max:255'
        ]);

        $validated['IsActive'] = true;

        PaymentMethod::create($validated);

        return redirect()
            ->route('paymentmethods.index')
            ->with('success', 'Payment method added successfully.');
    }

    public function edit($id)
    {
        $paymentMethod = PaymentMethod::findOrFail($id);

        return view(
            'paymentmethods.edit',
            compact('paymentMethod')
        );
    }

    public function update(Request $request, $id)
    {
        $paymentMethod = PaymentMethod::findOrFail($id);

        $validated = $request->validate([
            'MethodName' => [
                'required',
                'string',
                'max:100',
                Rule::unique('PaymentMethods', 'MethodName')
                    ->ignore($id, 'PaymentMethodID')
            ],
            'Description' => 'nullable|string|max:255'
        ]);

        $paymentMethod->update($validated);

        return redirect()
            ->route('paymentmethods.index')
            ->with('success', 'Payment method updated successfully.');
    }

    public function destroy($id)
    {
        $paymentMethod = PaymentMethod::findOrFail($id);

        $paymentMethod->update([
            'IsActive' => false
        ]);

        return redirect()
            ->route('paymentmethods.index')
            ->with('success', 'Payment method deactivated successfully.');
    }

    public function activate($id)
    {
        $paymentMethod = PaymentMethod::findOrFail($id);

        $paymentMethod->update([
            'IsActive' => true
        ]);

        return redirect()
            ->route('paymentmethods.index')
            ->with('success', 'Payment method activated successfully.');
    }
}