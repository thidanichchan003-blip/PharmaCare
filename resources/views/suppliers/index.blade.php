@extends('layouts.app')

@section('title', 'Suppliers')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold">Supplier Management</h2>
        <p class="text-muted">
            Manage pharmacy suppliers and contact information
        </p>
    </div>

    <a href="{{ route('suppliers.create') }}"
       class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Add Supplier
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="card shadow-sm p-4">

    <form method="GET"
          action="{{ route('suppliers.index') }}"
          class="d-flex gap-2 mb-4">

        <input type="text"
               name="search"
               class="form-control"
               placeholder="Search supplier..."
               value="{{ $search }}">

        <button class="btn btn-primary">
            Search
        </button>

        <a href="{{ route('suppliers.index') }}"
           class="btn btn-outline-secondary">
            Reset
        </a>
    </form>

    <div class="table-responsive">

        <table class="table table-hover align-middle">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Supplier Name</th>
                    <th>Contact Person</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th>Address</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                @forelse($suppliers as $supplier)

                <tr>
                    <td>{{ $supplier->SupplierID }}</td>

                    <td>{{ $supplier->SupplierName }}</td>

                    <td>{{ $supplier->ContactPerson ?? '-' }}</td>

                    <td>{{ $supplier->Phone ?? '-' }}</td>

                    <td>{{ $supplier->Email ?? '-' }}</td>

                    <td>{{ $supplier->Address ?? '-' }}</td>

                    <td>
                        @if($supplier->Status === 'Active')
                            <span class="badge bg-success">
                                Active
                            </span>
                        @elseif($supplier->Status === 'Inactive')
                            <span class="badge bg-secondary">
                                Inactive
                            </span>
                        @else
                            <span class="badge bg-secondary">
                                {{ $supplier->Status ?? 'Unknown' }}
                            </span>
                        @endif
                    </td>

                    <td>
                        <div class="d-flex gap-2">

                            <a href="{{ route('suppliers.edit', $supplier->SupplierID) }}"
                               class="btn btn-sm btn-outline-primary">
                                Edit
                            </a>

                            @if($supplier->Status !== 'Inactive')

                            <form method="POST"
                                  action="{{ route('suppliers.destroy', $supplier->SupplierID) }}"
                                  onsubmit="return confirm('Deactivate this supplier?')">

                                @csrf
                                @method('DELETE')

                                <button class="btn btn-sm btn-outline-danger">
                                    Deactivate
                                </button>

                            </form>

                            @endif

                        </div>
                    </td>
                </tr>

                @empty

                <tr>
                    <td colspan="8"
                        class="text-center text-muted py-4">
                        No suppliers found.
                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection