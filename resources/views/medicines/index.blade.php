
@extends('layouts.app')

@section('title', 'Medicines')

@section('content')

@php
    $user = auth()->user();

    $canManage = $user->hasRole('Admin')
        || $user->hasRole('Pharmacist')
        || $user->hasRole('Inventory Manager');
@endphp

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h2 class="fw-bold">Medicine Management</h2>

        <p class="text-muted">
            {{ $canManage
                ? 'Manage pharmacy medicine records'
                : 'View available pharmacy medicines' }}
        </p>
    </div>

    @if($canManage)

        <a href="{{ route('medicines.create') }}"
            class="btn text-white"
            style="background-color: #3ebbb1;">

            <i class="bi bi-plus-lg me-1"></i>
            Add Medicine

        </a>

    @endif

</div>

@if(session('success'))

    <div class="alert alert-success">
        {{ session('success') }}
    </div>

@endif

<div class="card border-0 shadow-sm p-4">

    <form method="GET"
        action="{{ route('medicines.index') }}"
        class="d-flex gap-2 mb-4">

        <input type="text"
            name="search"
            class="form-control"
            placeholder="Search medicine..."
            value="{{ request('search') }}">

        <button class="btn text-white"
            style="background-color: #3ebbb1;">

            <i class="bi bi-search me-1"></i>
            Search

        </button>

        <a href="{{ route('medicines.index') }}"
            class="btn btn-outline-secondary">

            Reset

        </a>

    </form>

    <div class="table-responsive">

        <table class="table table-hover align-middle">

            <thead>

                <tr>

                    <th>ID</th>
                    <th>Code</th>
                    <th>Medicine Name</th>
                    <th>Generic Name</th>

                    @if($canManage)
                        <th>Purchase Price</th>
                    @endif

                    <th>Selling Price</th>
                    <th>Status</th>

                    @if($canManage)
                        <th>Actions</th>
                    @endif

                </tr>

            </thead>

            <tbody>

                @forelse($medicines as $medicine)

                    <tr>

                        <td>{{ $medicine->MedicineID }}</td>

                        <td>{{ $medicine->MedicineCode }}</td>

                        <td>{{ $medicine->MedicineName }}</td>

                        <td>{{ $medicine->GenericName }}</td>

                        @if($canManage)

                            <td>
                                ${{ number_format($medicine->PurchasePrice, 2) }}
                            </td>

                        @endif

                        <td class="fw-semibold">
                            ${{ number_format($medicine->SellingPrice, 2) }}
                        </td>

                        <td>

                            @if($medicine->IsActive)

                                <span class="badge bg-success">
                                    Active
                                </span>

                            @else

                                <span class="badge bg-secondary">
                                    Inactive
                                </span>

                            @endif

                        </td>

                        @if($canManage)

                            <td>

                                <div class="d-flex gap-2">

                                    <a href="{{ route('medicines.edit', $medicine->MedicineID) }}"
                                        class="btn btn-sm btn-outline-primary">

                                        <i class="bi bi-pencil-square me-1"></i>
                                        Edit

                                    </a>

                                    @if($medicine->IsActive)

                                        <form action="{{ route('medicines.destroy', $medicine->MedicineID) }}"
                                            method="POST">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                class="btn btn-sm btn-outline-danger"
                                                onclick="return confirm('Deactivate this medicine?')">

                                                Deactivate

                                            </button>

                                        </form>

                                    @endif

                                </div>

                            </td>

                        @endif

                    </tr>

                @empty

                    <tr>

                        <td colspan="{{ $canManage ? 8 : 6 }}"
                            class="text-center text-muted py-4">

                            No medicines found.

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection
