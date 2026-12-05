<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $doctors = Doctor::when($search, function ($query) use ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('DoctorName', 'like', "%{$search}%")
                  ->orWhere('Specialization', 'like', "%{$search}%")
                  ->orWhere('Phone', 'like', "%{$search}%")
                  ->orWhere('Email', 'like', "%{$search}%");
            });
        })->orderBy('DoctorID')->get();

        return view('doctors.index', compact('doctors', 'search'));
    }

    public function create()
    {
        return view('doctors.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'DoctorName' => 'required|string|max:255',
            'Specialization' => 'nullable|string|max:255',
            'Phone' => 'nullable|string|max:50',
            'Email' => 'nullable|email|max:255'
        ]);

        $data['Status'] = 'Active';

        Doctor::create($data);

        return redirect()->route('doctors.index')
            ->with('success', 'Doctor added successfully.');
    }

    public function edit($id)
    {
        $doctor = Doctor::findOrFail($id);

        return view('doctors.edit', compact('doctor'));
    }

    public function update(Request $request, $id)
    {
        $doctor = Doctor::findOrFail($id);

        $data = $request->validate([
            'DoctorName' => 'required|string|max:255',
            'Specialization' => 'nullable|string|max:255',
            'Phone' => 'nullable|string|max:50',
            'Email' => 'nullable|email|max:255'
        ]);

        $doctor->update($data);

        return redirect()->route('doctors.index')
            ->with('success', 'Doctor updated successfully.');
    }

    public function destroy($id)
    {
        $doctor = Doctor::findOrFail($id);

        $doctor->update([
            'Status' => $doctor->Status === 'Active'
                ? 'Inactive'
                : 'Active'
        ]);

        return redirect()->route('doctors.index')
            ->with('success', 'Doctor status updated successfully.');
    }
}