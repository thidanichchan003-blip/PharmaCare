@extends('layouts.app')

@section('title', 'Stock Movements')

@section('content')

<div class="mb-4">
    <h2 class="fw-bold">Stock Movement Management</h2>

    <p class="text-muted">
        Monitor inventory transactions and stock movement history
    </p>
</div>

{{-- Summary Cards --}}

<div class="row g-3 mb-4">

    <div class="col-md-3">
        <div class="card shadow-sm p-4">
            <i class="bi bi-arrow-left-right fs-3"
               style="color: #3ebbb1;"></i>

            <p class="text-muted mt-3 mb-1">
                Total Movements
            </p>

            <h3 class="fw-bold" style="color: #3ebbb1;">
                {{ number_format($totalMovements) }}
            </h3>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm p-4">
            <i class="bi bi-box-arrow-in-down fs-3 text-success"></i>

            <p class="text-muted mt-3 mb-1">
                Total Stock In
            </p>

            <h3 class="fw-bold text-success">
                {{ number_format($totalStockIn) }}
            </h3>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm p-4">
            <i class="bi bi-box-arrow-up fs-3 text-danger"></i>

            <p class="text-muted mt-3 mb-1">
                Total Stock Out
            </p>

            <h3 class="fw-bold text-danger">
                {{ number_format($totalStockOut) }}
            </h3>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm p-4">
            <i class="bi bi-box-seam fs-3"
               style="color: #3ebbb1;"></i>

            <p class="text-muted mt-3 mb-1">
                Net Stock
            </p>

            <h3 class="fw-bold">
                {{ number_format($netStock) }}
            </h3>
        </div>
    </div>

</div>

{{-- Stock Movement Table --}}

<div class="card shadow-sm p-4">

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    {{-- Search and Filter --}}

    <form action="{{ route('stockmovements.index') }}"
          method="GET"
          class="row g-3 align-items-end mb-4">

        <div class="col-md-4">
            <label class="form-label">Search</label>

            <input type="text"
                   name="search"
                   class="form-control"
                   placeholder="Medicine, batch or user..."
                   value="{{ request('search') }}">
        </div>

        <div class="col-md-2">
            <label class="form-label">Movement Type</label>

            <select name="type" class="form-select">

                <option value="">All Types</option>

                @foreach($movementTypes as $type)

                    <option value="{{ $type }}"
                        {{ request('type') == $type ? 'selected' : '' }}>

                        {{ $type }}

                    </option>

                @endforeach

            </select>
        </div>

        <div class="col-md-2">
            <label class="form-label">Start Date</label>

            <input type="date"
                   name="start_date"
                   class="form-control"
                   value="{{ request('start_date') }}">
        </div>

        <div class="col-md-2">
            <label class="form-label">End Date</label>

            <input type="date"
                   name="end_date"
                   class="form-control"
                   value="{{ request('end_date') }}">
        </div>

        <div class="col-md-2 d-flex gap-2">

            <button type="submit"
                    class="btn btn-primary">

                <i class="bi bi-funnel"></i>
                Filter

            </button>

            <a href="{{ route('stockmovements.index') }}"
               class="btn btn-outline-secondary">

                Reset

            </a>

        </div>

    </form>

    {{-- Table --}}

    <div class="table-responsive">

        <table class="table align-middle">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Medicine</th>
                    <th>Batch Number</th>
                    <th>Type</th>
                    <th>Quantity</th>
                    <th>Reference</th>
                    <th>Movement Date</th>
                    <th>User</th>
                    <th>Remarks</th>
                </tr>
            </thead>

            <tbody>

                @forelse($movements as $movement)

                    <tr>

                        <td>
                            {{ $movement->StockMovementID }}
                        </td>

                        <td>
                            {{ $movement->batch?->medicine?->MedicineName ?? '-' }}
                        </td>

                        <td>
                            {{ $movement->batch?->BatchNumber ?? '-' }}
                        </td>

                        <td>

                            @if($movement->MovementType == 'IN')

                                <span class="badge bg-success">
                                    <i class="bi bi-arrow-down"></i>
                                    Stock In
                                </span>

                            @elseif($movement->MovementType == 'OUT')

                                <span class="badge bg-danger">
                                    <i class="bi bi-arrow-up"></i>
                                    Stock Out
                                </span>

                            @else

                                <span class="badge bg-secondary">
                                    {{ $movement->MovementType }}
                                </span>

                            @endif

                        </td>

                        <td>
                            {{ number_format($movement->Quantity) }}
                        </td>

                        <td>
                            {{ $movement->ReferenceType ?? '-' }}

                            @if($movement->ReferenceID)
                                #{{ $movement->ReferenceID }}
                            @endif
                        </td>

                        <td>
                            {{ $movement->MovementDate?->format('d M Y H:i') ?? '-' }}
                        </td>

                        <td>
                            {{ $movement->user?->Username ?? '-' }}
                        </td>

                        <td>
                            {{ $movement->Remarks ?? '-' }}
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="9"
                            class="text-center text-muted py-4">

                            No stock movements found.

                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="mt-3">
        {{ $movements->links('pagination::bootstrap-5') }}
    </div>

</div>

@endsection