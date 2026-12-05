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
            'doctor'
        ])
        ->when($search, function ($query) use ($search) {
            $query->where(function ($q) use ($search) {
                $q->whereHas('customer', function ($c) use ($search) {
                    $c->where('CustomerName', 'like', "%{$search}%");
                })
                ->orWhereHas('doctor', function ($d) use ($search) {
                    $d->where('DoctorName', 'like', "%{$search}%");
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

        DB::transaction(function () use ($data) {

            $prescription = Prescription::create([
                'CustomerID' => $data['CustomerID'],
                'DoctorID' => $data['DoctorID'],
                'PrescriptionDate' => $data['PrescriptionDate'],
                'Notes' => $data['Notes'] ?? null,
                'Status' => 'Pending',
                'CreatedAt' => now()
            ]);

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
            'details.medicine'
        ])->findOrFail($id);

        return view(
            'prescriptions.show',
            compact('prescription')
        );
    }
}