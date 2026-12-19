<?php

namespace App\Http\Controllers;

use App\Models\Prescription;
use App\Models\Customer;
use App\Models\Doctor;
use App\Models\Medicine;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PrescriptionController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $prescriptions = Prescription::with([
            'customer',
            'doctor',
            'user'
        ])
        ->when($search, function ($query) use ($search) {
            $query->where(function ($q) use ($search) {
                $q->whereHas('customer', function ($c) use ($search) {
                    $c->where('CustomerName', 'like', "%{$search}%");
                })
                ->orWhereHas('doctor', function ($d) use ($search) {
                    $d->where('DoctorName', 'like', "%{$search}%");
                })
                ->orWhereHas('user', function ($u) use ($search) {
                    $u->where('Username', 'like', "%{$search}%");
                });
            });
        })
        ->orderByDesc('PrescriptionID')
        ->get();

        return view(
            'prescriptions.index',
            compact('prescriptions')
        );
    }

    public function create()
    {
        $customers = Customer::orderBy('CustomerName')->get();

        $doctors = Doctor::orderBy('DoctorName')->get();

        $medicines = Medicine::where('IsActive', 1)
            ->orderBy('MedicineName')
            ->get();

        return view(
            'prescriptions.create',
            compact('customers', 'doctors', 'medicines')
        );
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'CustomerID' => 'required|exists:Customers,CustomerID',
            'DoctorID' => 'required|exists:Doctors,DoctorID',
            'PrescriptionDate' => 'required|date',
            'Notes' => 'nullable|string|max:255',

            'items' => 'required|array|min:1',
            'items.*.MedicineID' => [
                'required',
                'distinct',
                'exists:Medicines,MedicineID,IsActive,1'
            ],
            'items.*.Quantity' => 'required|integer|min:1',
            'items.*.Dosage' => 'nullable|string|max:100',
            'items.*.Instructions' => 'nullable|string|max:255'
        ]);

        // Get the currently authenticated employee

        $userId = auth()->user()?->UserID;

        if (!$userId) {
            abort(403, 'Please log in to register a prescription.');
        }

        DB::transaction(function () use ($data, $userId) {

            // Create prescription with employee ID

            $prescription = Prescription::create([
                'CustomerID' => $data['CustomerID'],
                'DoctorID' => $data['DoctorID'],
                'UserID' => $userId,
                'PrescriptionDate' => $data['PrescriptionDate'],
                'Notes' => $data['Notes'] ?? null,
                'Status' => 'Pending',
                'CreatedAt' => now()
            ]);

            // Record prescription medicine details

            foreach ($data['items'] as $item) {

                $prescription->details()->create([
                    'MedicineID' => $item['MedicineID'],
                    'Quantity' => $item['Quantity'],
                    'Dosage' => $item['Dosage'] ?? null,
                    'Instructions' => $item['Instructions'] ?? null
                ]);
            }
        });

        return redirect()
            ->route('prescriptions.index')
            ->with('success', 'Prescription added successfully.');
    }

    public function show($id)
    {
        $prescription = Prescription::with([
            'customer',
            'doctor',
            'user',
            'details.medicine'
        ])->findOrFail($id);

        // Calculate dispensed and remaining quantities

        foreach ($prescription->details as $detail) {

            $detail->DispensedQuantity = DB::table('SaleDetails')
                ->where(
                    'PrescriptionDetailID',
                    $detail->PrescriptionDetailID
                )
                ->sum('Quantity');

            $detail->RemainingQuantity = max(
                0,
                $detail->Quantity - $detail->DispensedQuantity
            );
        }

        return view(
            'prescriptions.show',
            compact('prescription')
        );
    }

    // Process prescription and redirect to sales

    public function process($id)
    {
        $prescription = Prescription::with([
            'customer',
            'doctor',
            'details.medicine'
        ])->findOrFail($id);

        // Check prescription status

        if (!in_array($prescription->Status, [
            'Pending',
            'Partial',
            'Active'
        ])) {

            return redirect()
                ->route('prescriptions.show', $id)
                ->withErrors([
                    'prescription' =>
                        'This prescription cannot be processed.'
                ]);
        }

        // Check remaining prescribed quantities

        $hasRemaining = false;

        foreach ($prescription->details as $detail) {

            $dispensed = DB::table('SaleDetails')
                ->where(
                    'PrescriptionDetailID',
                    $detail->PrescriptionDetailID
                )
                ->sum('Quantity');

            $remaining = $detail->Quantity - $dispensed;

            if ($remaining > 0) {
                $hasRemaining = true;
            }
        }

        if (!$hasRemaining) {

            return redirect()
                ->route('prescriptions.show', $id)
                ->withErrors([
                    'prescription' =>
                        'No remaining medicines to dispense.'
                ]);
        }

        // Redirect to create sale with prescription ID

        return redirect()->route('sales.create', [
            'PrescriptionID' => $prescription->PrescriptionID
        ]);
    }
}