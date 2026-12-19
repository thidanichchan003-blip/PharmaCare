@extends('layouts.app')

@section('title', 'Inventory')

@section('content')

<style>
    .inventory-card {
        transition: 0.2s;
        border: 1px solid transparent !important;
        height: 100%;
    }

    .inventory-card:hover {
        transform: translateY(-3px);
        border-color: #3ebbb1 !important;
    }

    .inventory-card.active {
        border-color: #3ebbb1 !important;
        background: #f0faf9;
    }

    .inventory-icon {
        font-size: 24px;
        margin-bottom: 12px;
    }

    .inventory-table thead th {
        background: #3ebbb1;
        color: white;
        white-space: nowrap;
    }

    .inventory-table td {
        vertical-align: middle;
        white-space: nowrap;
    }
</style>

{{-- Page Header --}}

<div class="mb-4">

    <h2 class="fw-bold">Inventory Management</h2>

    <p class="text-muted">
        Monitor medicine stock, batches and expiry dates
    </p>

</div>

{{-- Summary Cards --}}

@php

    $cards = [
        [
            'title' => 'Total Batches',
            'value' => $totalBatches,
            'icon' => 'bi-boxes',
            'color' => '#3ebbb1',
            'filter' => ''
        ],
        [
            'title' => 'Total Stock',
            'value' => $totalStock,
            'icon' => 'bi-box-seam',
            'color' => '#3ebbb1',
            'filter' => null
        ],
        [
            'title' => 'Unexpired Stock',
            'value' => $availableStock,
            'icon' => 'bi-check-circle',
            'color' => '#198754',
            'filter' => null
        ],
        [
            'title' => 'Available Batches',
            'value' => $availableBatches,
            'icon' => 'bi-shield-check',
            'color' => '#198754',
            'filter' => 'available'
        ],
        [
            'title' => 'Low Stock',
            'value' => $lowStock,
            'icon' => 'bi-graph-down-arrow',
            'color' => '#e0a800',
            'filter' => 'low_stock'
        ],
        [
            'title' => 'Out of Stock',
            'value' => $outOfStock,
            'icon' => 'bi-box-seam',
            'color' => '#6c757d',
            'filter' => 'out_of_stock'
        ],
        [
            'title' => 'Expiring Soon',
            'value' => $expiringSoon,
            'icon' => 'bi-calendar-event',
            'color' => '#fd7e14',
            'filter' => 'expiring_soon'
        ],
        [
            'title' => 'Expired Batches',
            'value' => $expiredBatches,
            'icon' => 'bi-exclamation-triangle',
            'color' => '#dc3545',
            'filter' => 'expired'
        ]
    ];

@endphp

<div class="row g-3 mb-4">

    @foreach($cards as $card)

        <div class="col-6 col-md-3">

            @if($card['filter'] !== null)

                <a href="{{ route('inventory.index', [
                    'status' => $card['filter']
                ]) }}"
                   class="text-decoration-none d-block h-100">

            @endif

            <div class="card border-0 shadow-sm p-4 inventory-card
                {{ $card['filter'] !== null && ($status ?? '') === $card['filter'] ? 'active' : '' }}">

                <i class="bi {{ $card['icon'] }} inventory-icon"
                   style="color:{{ $card['color'] }}">
                </i>

                <h6 class="text-muted">

                    {{ $card['title'] }}

                </h6>

                <h2 class="fw-bold mb-0"
                    style="color:{{ $card['color'] }}">

                    {{ number_format($card['value']) }}

                </h2>

            </div>

            @if($card['filter'] !== null)

                </a>

            @endif

        </div>

    @endforeach

</div>

{{-- Inventory Table --}}

<div class="card border-0 shadow-sm p-4">

    {{-- Search and Filter --}}

    <form method="GET"
          action="{{ route('inventory.index') }}"
          class="row g-2 mb-4">

        <div class="col-md-7">

            <input type="text"
                   name="search"
                   class="form-control"
                   placeholder="Search medicine or batch number..."
                   value="{{ $search }}">

        </div>

        <div class="col-md-3">

            <select name="status" class="form-select">

                <option value="">
                    All Status
                </option>

                <option value="available"
                    @selected($status == 'available')>

                    Available

                </option>

                <option value="low_stock"
                    @selected($status == 'low_stock')>

                    Low Stock

                </option>

                <option value="out_of_stock"
                    @selected($status == 'out_of_stock')>

                    Out of Stock

                </option>

                <option value="expiring_soon"
                    @selected($status == 'expiring_soon')>

                    Expiring Soon

                </option>

                <option value="expired"
                    @selected($status == 'expired')>

                    Expired

                </option>

            </select>

        </div>

        <div class="col-md-2 d-flex gap-2">

            <button type="submit"
                    class="btn text-white flex-fill"
                    style="background:#3ebbb1">

                <i class="bi bi-search"></i>
                Search

            </button>

            <a href="{{ route('inventory.index') }}"
               class="btn btn-outline-secondary">

                Reset

            </a>

        </div>

    </form>

    {{-- Alert Information --}}

    <div class="rounded p-3 mb-4"
         style="background:#f0faf9">

        <small style="color:#258e87">

            <i class="bi bi-info-circle me-1"></i>

            Low stock: {{ $lowStockLimit }} units or less per batch.
            Expiry warning: within 30 days.

        </small>

    </div>

    {{-- Inventory Records --}}

    <div class="table-responsive">

        <table class="table align-middle table-hover inventory-table">

            <thead>

                <tr>
                    <th>ID</th>
                    <th>Medicine</th>
                    <th>Batch Number</th>
                    <th>Manufacture Date</th>
                    <th>Expiry Date</th>
                    <th>Days Left</th>
                    <th>Received</th>
                    <th>Available</th>
                    <th>Selling Price</th>
                    <th>Status</th>
                </tr>

            </thead>

            <tbody>

                @forelse($batches as $batch)

                    @php

                        $quantity = $batch->QuantityAvailable;

                        $expiry = \Carbon\Carbon::parse(
                            $batch->ExpiryDate
                        )->startOfDay();

                        $daysLeft = (int) today()->diffInDays(
                            $expiry,
                            false
                        );

                        $isExpired = $daysLeft <= 0;

                        $isExpiringSoon =
                            $daysLeft > 0 &&
                            $daysLeft <= 30;

                        $isLowStock =
                            $quantity > 0 &&
                            $quantity <= $lowStockLimit;

                    @endphp

                    <tr>

                        <td>{{ $batch->BatchID }}</td>

                        <td class="fw-semibold">

                            {{ $batch->medicine->MedicineName ?? 'Unknown' }}

                        </td>

                        <td>{{ $batch->BatchNumber }}</td>

                        <td>

                            {{ $batch->ManufactureDate?->format('d M Y') ?? '-' }}

                        </td>

                        <td>

                            {{ $expiry->format('d M Y') }}

                        </td>

                        {{-- Expiry Countdown --}}

                        <td>

                            @if($isExpired)

                                <span class="text-danger fw-semibold">

                                    @if($daysLeft == 0)

                                        Expires Today

                                    @else

                                        {{ abs($daysLeft) }} days overdue

                                    @endif

                                </span>

                            @elseif($isExpiringSoon)

                                <span class="text-warning fw-semibold">

                                    {{ $daysLeft }} days

                                </span>

                            @else

                                <span class="text-success">

                                    {{ $daysLeft }} days

                                </span>

                            @endif

                        </td>

                        <td>

                            {{ $batch->QuantityReceived }}

                        </td>

                        {{-- Available Quantity --}}

                        <td>

                            @if($quantity <= 0)

                                <span class="fw-bold text-danger">

                                    {{ $quantity }}

                                </span>

                            @elseif($isLowStock)

                                <span class="fw-bold text-warning">

                                    {{ $quantity }}

                                </span>

                            @else

                                <span class="fw-semibold">

                                    {{ $quantity }}

                                </span>

                            @endif

                        </td>

                        <td>

                            ${{ number_format($batch->SellingPrice, 2) }}

                        </td>

                        {{-- Inventory Status --}}

                        <td>

                            @if($quantity <= 0)

                                <span class="badge bg-secondary">

                                    Out of Stock

                                </span>

                            @elseif($isExpired)

                                <span class="badge bg-danger">

                                    Expired

                                </span>

                            @else

                                @if($isExpiringSoon)

                                    <span class="badge bg-warning text-dark">

                                        Expiring Soon

                                    </span>

                                @endif

                                @if($isLowStock)

                                    <span class="badge bg-warning text-dark">

                                        Low Stock

                                    </span>

                                @endif

                                @if(!$isExpiringSoon && !$isLowStock)

                                    <span class="badge bg-success">

                                        In Stock

                                    </span>

                                @endif

                            @endif

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="10"
                            class="text-center text-muted py-5">

                            <i class="bi bi-inbox fs-2"></i>

                            <p class="mt-2 mb-0">

                                No inventory records found.

                            </p>

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    {{-- Table Footer --}}

    <div class="text-muted mt-3">

        <small>

            Showing {{ $batches->count() }}
            of {{ $totalBatches }} batches

        </small>

    </div>

</div>

@endsection