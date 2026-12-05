@extends('layouts.app')

@section('title', 'Inventory')

@section('content')

<div class="mb-4">
    <h2 class="fw-bold">Inventory Management</h2>
    <p class="text-muted">
        Monitor medicine stock, batches and expiry dates
    </p>
</div>

<div class="row g-3 mb-4">

    <div class="col-md-3">
        <div class="card border-0 shadow-sm p-4">
            <h6 class="text-muted">Total Batches</h6>
            <h2 class="fw-bold" style="color:#3ebbb1">
                {{ $totalBatches }}
            </h2>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card border-0 shadow-sm p-4">
            <h6 class="text-muted">Available Stock</h6>
            <h2 class="fw-bold text-success">
                {{ $totalStock }}
            </h2>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card border-0 shadow-sm p-4">
            <h6 class="text-muted">Expiring Soon</h6>
            <h2 class="fw-bold text-warning">
                {{ $expiringSoon }}
            </h2>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card border-0 shadow-sm p-4">
            <h6 class="text-muted">Expired Batches</h6>
            <h2 class="fw-bold text-danger">
                {{ $expiredBatches }}
            </h2>
        </div>
    </div>

</div>

<div class="card border-0 shadow-sm p-4">

    <form method="GET"
          action="{{ route('inventory.index') }}"
          class="d-flex gap-2 mb-4">

        <input type="text"
               name="search"
               class="form-control"
               placeholder="Search medicine or batch number..."
               value="{{ $search }}">

        <button class="btn text-white"
                style="background:#3ebbb1">
            Search
        </button>

        <a href="{{ route('inventory.index') }}"
           class="btn btn-outline-secondary">
            Reset
        </a>

    </form>

    <div class="table-responsive">

        <table class="table align-middle table-hover">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Medicine</th>
                    <th>Batch Number</th>
                    <th>Manufacture Date</th>
                    <th>Expiry Date</th>
                    <th>Received</th>
                    <th>Available</th>
                    <th>Selling Price</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>

                @forelse($batches as $batch)

                <tr>
                    <td>{{ $batch->BatchID }}</td>

                    <td>
                        {{ $batch->medicine->MedicineName ?? 'Unknown' }}
                    </td>

                    <td>{{ $batch->BatchNumber }}</td>

                    <td>
                        {{ $batch->ManufactureDate?->format('d M Y') ?? '-' }}
                    </td>

                    <td>
                        {{ $batch->ExpiryDate->format('d M Y') }}
                    </td>

                    <td>{{ $batch->QuantityReceived }}</td>

                    <td>{{ $batch->QuantityAvailable }}</td>

                    <td>
                        ${{ number_format($batch->SellingPrice, 2) }}
                    </td>

                    <td>
                        @if($batch->ExpiryDate->lt(today()))

                            <span class="badge bg-danger">
                                Expired
                            </span>

                        @elseif($batch->QuantityAvailable <= 0)

                            <span class="badge bg-secondary">
                                Out of Stock
                            </span>

                        @elseif($batch->ExpiryDate->lte(today()->addDays(30)))

                            <span class="badge bg-warning text-dark">
                                Expiring Soon
                            </span>

                        @elseif($batch->QuantityAvailable <= ($batch->medicine->ReorderLevel ?? 0))

                            <span class="badge bg-warning text-dark">
                                Low Stock
                            </span>

                        @else

                            <span class="badge bg-success">
                                In Stock
                            </span>

                        @endif
                    </td>
                </tr>

                @empty

                <tr>
                    <td colspan="9" class="text-center text-muted py-4">
                        No inventory records found.
                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection