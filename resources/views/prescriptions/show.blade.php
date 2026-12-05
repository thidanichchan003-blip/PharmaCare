@extends('layouts.app')

@section('title', 'Prescription Details')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>

        <h2 class="fw-bold">Prescription Details</h2>

        <p class="text-muted">
            Prescription #{{ $prescription->PrescriptionID }}
        </p>

    </div>

    <a href="{{ route('prescriptions.index') }}"
       class="btn btn-secondary">

        <i class="bi bi-arrow-left"></i> Back

    </a>

</div>

<div class="card shadow-sm p-4 mb-4">

    <h5 class="fw-bold mb-4">Prescription Information</h5>

    <div class="row">

        <div class="col-md-6 mb-3">

            <strong>Customer:</strong>

            {{ $prescription->customer->CustomerName ?? '-' }}

        </div>

        <div class="col-md-6 mb-3">

            <strong>Doctor:</strong>

            {{ $prescription->doctor->DoctorName ?? '-' }}

        </div>

        <div class="col-md-6 mb-3">

            <strong>Prescription Date:</strong>

            {{ $prescription->PrescriptionDate }}

        </div>

        <div class="col-md-6 mb-3">

            <strong>Status:</strong>

            {{ $prescription->Status ?? '-' }}

        </div>

        <div class="col-12">

            <strong>Notes:</strong>

            <p>{{ $prescription->Notes ?? 'No notes' }}</p>

        </div>

    </div>

</div>

<div class="card shadow-sm p-4">

    <h5 class="fw-bold mb-4">Prescribed Medicines</h5>

    <div class="table-responsive">

        <table class="table align-middle">

            <thead>
                <tr>
                    <th>Medicine</th>
                    <th>Quantity</th>
                    <th>Dosage</th>
                    <th>Instructions</th>
                </tr>
            </thead>

            <tbody>

                @forelse($prescription->details as $detail)

                <tr>

                    <td>
                        {{ $detail->medicine->MedicineName ?? '-' }}
                    </td>

                    <td>{{ $detail->Quantity }}</td>

                    <td>{{ $detail->Dosage ?? '-' }}</td>

                    <td>{{ $detail->Instructions ?? '-' }}</td>

                </tr>

                @empty

                <tr>
                    <td colspan="4" class="text-center text-muted">
                        No prescribed medicines found.
                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection