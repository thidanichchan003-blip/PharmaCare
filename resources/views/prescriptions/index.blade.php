@extends('layouts.app')

@section('title', 'Prescriptions')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h2 class="fw-bold">Prescription Management</h2>

        <p class="text-muted">
            Manage customer prescriptions and prescribed medicines
        </p>
    </div>

    <a href="{{ route('prescriptions.create') }}"
       class="btn btn-primary">

        <i class="bi bi-plus-lg"></i> Add Prescription

    </a>

</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="card shadow-sm p-4">

    <form method="GET" class="d-flex gap-2 mb-4">

        <input type="text"
               name="search"
               class="form-control"
               placeholder="Search customer or doctor..."
               value="{{ request('search') }}">

        <button class="btn btn-primary">
            Search
        </button>

        <a href="{{ route('prescriptions.index') }}"
           class="btn btn-outline-secondary">
            Reset
        </a>

    </form>

    <div class="table-responsive">

        <table class="table align-middle">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Customer</th>
                    <th>Doctor</th>
                    <th>Prescription Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                @forelse($prescriptions as $prescription)

                <tr>

                    <td>{{ $prescription->PrescriptionID }}</td>

                    <td>
                        {{ $prescription->customer->CustomerName ?? '-' }}
                    </td>

                    <td>
                        {{ $prescription->doctor->DoctorName ?? '-' }}
                    </td>

                    <td>
                        {{ $prescription->PrescriptionDate }}
                    </td>

                    <td>
                        <span class="badge {{ $prescription->Status == 'Completed' ? 'bg-success' : 'bg-warning text-dark' }}">

                            {{ $prescription->Status ?? 'Unknown' }}

                        </span>
                    </td>

                    <td>

                        <a href="{{ route('prescriptions.show', $prescription->PrescriptionID) }}"
                           class="btn btn-sm btn-outline-primary">

                            <i class="bi bi-eye"></i> View

                        </a>

                    </td>

                </tr>

                @empty

                <tr>
                    <td colspan="6"
                        class="text-center text-muted">

                        No prescriptions found.

                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection