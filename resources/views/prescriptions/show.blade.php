@extends('layouts.app')

@section('title', 'Prescription Details')

@section('content')

@php
    $totalPrescribed = $prescription->details->sum('Quantity');
    $totalDispensed = $prescription->details->sum('DispensedQuantity');
    $totalRemaining = $prescription->details->sum('RemainingQuantity');

    $canProcess = in_array($prescription->Status, [
        'Pending', 'Partial', 'Active'
    ]) && $totalRemaining > 0;
@endphp

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h2 class="fw-bold">Prescription Details</h2>

        <p class="text-muted">
            Prescription #{{ $prescription->PrescriptionID }}
        </p>
    </div>

    <div class="d-flex gap-2">

        @if($canProcess)

            <a href="{{ route('prescriptions.process', $prescription->PrescriptionID) }}"
               class="btn text-white"
               style="background:#3ebbb1">

                <i class="bi bi-cart-plus"></i>
                Process Prescription

            </a>

        @endif

        <a href="{{ route('prescriptions.index') }}"
           class="btn btn-outline-secondary">

            <i class="bi bi-arrow-left"></i> Back

        </a>

    </div>

</div>

@if(session('success'))

    <div class="alert alert-success">
        {{ session('success') }}
    </div>

@endif

@if($errors->any())

    <div class="alert alert-danger">

        @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach

    </div>

@endif

{{-- Prescription Summary --}}

<div class="row g-3 mb-4">

    <div class="col-md-3">

        <div class="card border-0 shadow-sm p-4">

            <h6 class="text-muted">Prescribed Quantity</h6>

            <h2 class="fw-bold" style="color:#3ebbb1">
                {{ $totalPrescribed }}
            </h2>

        </div>

    </div>

    <div class="col-md-3">

        <div class="card border-0 shadow-sm p-4">

            <h6 class="text-muted">Dispensed Quantity</h6>

            <h2 class="fw-bold text-success">
                {{ $totalDispensed }}
            </h2>

        </div>

    </div>

    <div class="col-md-3">

        <div class="card border-0 shadow-sm p-4">

            <h6 class="text-muted">Remaining Quantity</h6>

            <h2 class="fw-bold text-warning">
                {{ $totalRemaining }}
            </h2>

        </div>

    </div>

    <div class="col-md-3">

        <div class="card border-0 shadow-sm p-4">

            <h6 class="text-muted">Completion</h6>

            <h2 class="fw-bold" style="color:#3ebbb1">

                {{ $totalPrescribed > 0
                    ? round(($totalDispensed / $totalPrescribed) * 100)
                    : 0 }}%

            </h2>

        </div>

    </div>

</div>

{{-- Prescription Information --}}

<div class="card border-0 shadow-sm p-4 mb-4">

    <h5 class="fw-bold mb-4">
        Prescription Information
    </h5>

    <div class="row">

        <div class="col-md-6 mb-4">

            <label class="text-muted">Customer</label>

            <h5>
                {{ $prescription->customer->CustomerName ?? '-' }}
            </h5>

        </div>

        <div class="col-md-6 mb-4">

            <label class="text-muted">Doctor</label>

            <h5>
                {{ $prescription->doctor->DoctorName ?? '-' }}
            </h5>

        </div>

        <div class="col-md-6 mb-4">

            <label class="text-muted">Prescription Date</label>

            <h5>
                {{ $prescription->PrescriptionDate
                    ? \Carbon\Carbon::parse($prescription->PrescriptionDate)->format('d M Y')
                    : '-' }}
            </h5>

        </div>

        <div class="col-md-6 mb-4">

            <label class="text-muted">Status</label>

            <div class="mt-1">

                @if($prescription->Status == 'Completed')

                    <span class="badge bg-success">
                        Completed
                    </span>

                @elseif($prescription->Status == 'Partial')

                    <span class="badge bg-info text-dark">
                        Partial
                    </span>

                @elseif($prescription->Status == 'Pending')

                    <span class="badge bg-warning text-dark">
                        Pending
                    </span>

                @elseif($prescription->Status == 'Active')

                    <span class="badge bg-primary">
                        Active
                    </span>

                @elseif($prescription->Status == 'Cancelled')

                    <span class="badge bg-danger">
                        Cancelled
                    </span>

                @else

                    <span class="badge bg-secondary">
                        {{ $prescription->Status ?? 'Unknown' }}
                    </span>

                @endif

            </div>

        </div>

        <div class="col-12 mb-3">

            <label class="text-muted">Notes</label>

            <p class="mt-1">
                {{ $prescription->Notes ?? 'No notes' }}
            </p>

        </div>

    </div>

    {{-- Employee Information --}}

    <div class="rounded p-4"
         style="background:#f0faf9; border:1px solid #d5efec;">

        <h6 class="fw-bold mb-4" style="color:#258e87">

            <i class="bi bi-person-circle me-2"></i>
            Employee Information

        </h6>

        <div class="row">

            <div class="col-md-4 mb-3">

                <label class="text-muted">Registered By</label>

                <h5 class="mt-1">

                    {{ $prescription->user->FullName
                        ?? $prescription->user->Username
                        ?? 'Not recorded' }}

                </h5>

            </div>

            <div class="col-md-4 mb-3">

                <label class="text-muted">Employee ID</label>

                <h5 class="mt-1">

                    {{ $prescription->UserID
                        ? '#' . $prescription->UserID
                        : 'Not recorded' }}

                </h5>

            </div>

            <div class="col-md-4 mb-3">

                <label class="text-muted">Registration Date</label>

                <h5 class="mt-1">

                    {{ $prescription->CreatedAt
                        ? \Carbon\Carbon::parse($prescription->CreatedAt)->format('d M Y, H:i')
                        : '-' }}

                </h5>

            </div>

        </div>

    </div>

</div>

{{-- Prescribed Medicines --}}

<div class="card border-0 shadow-sm p-4">

    <h5 class="fw-bold mb-4">

        <i class="bi bi-capsule me-2"
           style="color:#3ebbb1"></i>

        Prescribed Medicines

    </h5>

    <div class="table-responsive">

        <table class="table align-middle table-hover">

            <thead>

                <tr>
                    <th>No.</th>
                    <th>Medicine</th>
                    <th>Prescribed</th>
                    <th>Dispensed</th>
                    <th>Remaining</th>
                    <th>Dosage</th>
                    <th>Instructions</th>
                    <th>Status</th>
                </tr>

            </thead>

            <tbody>

                @forelse($prescription->details as $detail)

                <tr>

                    <td>{{ $loop->iteration }}</td>

                    <td class="fw-semibold">
                        {{ $detail->medicine->MedicineName ?? '-' }}
                    </td>

                    <td>{{ $detail->Quantity }}</td>

                    <td class="text-success fw-semibold">

                        {{ $detail->DispensedQuantity ?? 0 }}

                    </td>

                    <td class="text-warning fw-semibold">

                        {{ $detail->RemainingQuantity ?? $detail->Quantity }}

                    </td>

                    <td>{{ $detail->Dosage ?? '-' }}</td>

                    <td>{{ $detail->Instructions ?? '-' }}</td>

                    <td>

                        @if($detail->RemainingQuantity == 0)

                            <span class="badge bg-success">
                                Completed
                            </span>

                        @elseif($detail->DispensedQuantity > 0)

                            <span class="badge bg-info text-dark">
                                Partial
                            </span>

                        @else

                            <span class="badge bg-warning text-dark">
                                Pending
                            </span>

                        @endif

                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="8"
                        class="text-center text-muted py-4">

                        No prescribed medicines found.

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    {{-- Dispensing Progress --}}

    @php
        $progress = $totalPrescribed > 0
            ? min(100, round(($totalDispensed / $totalPrescribed) * 100))
            : 0;
    @endphp

    <div class="mt-4">

        <div class="d-flex justify-content-between mb-2">

            <span class="fw-semibold">
                Dispensing Progress
            </span>

            <span style="color:#258e87">
                {{ $progress }}%
            </span>

        </div>

        <div class="progress" style="height:12px">

            <div class="progress-bar"
                 role="progressbar"
                 style="width:{{ $progress }}%; background:#3ebbb1"
                 aria-valuenow="{{ $progress }}"
                 aria-valuemin="0"
                 aria-valuemax="100">
            </div>

        </div>

    </div>

    @if($prescription->Status == 'Completed')

        <div class="alert alert-success mt-4 mb-0">

            <i class="bi bi-check-circle me-2"></i>

            All prescribed medicines have been dispensed successfully.

        </div>

    @endif

</div>

@endsection