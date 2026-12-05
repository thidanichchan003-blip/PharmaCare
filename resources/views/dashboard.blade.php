@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<style>
    .stat-card {
        padding: 24px;
        height: 100%;
        transition: 0.2s;
    }

    .stat-card:hover {
        transform: translateY(-3px);
    }

    .stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        background: #e8f8f6;
        color: #3ebbb1;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 23px;
        margin-bottom: 15px;
    }

    .stat-label {
        color: #6c757d;
        font-size: 14px;
        margin-bottom: 8px;
    }

    .stat-value {
        font-size: 28px;
        font-weight: 700;
        color: #263b39;
        margin: 0;
    }

    .section-title {
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 20px;
    }
</style>

<!-- Header -->

<div class="d-flex justify-content-between
            align-items-center flex-wrap mb-4">

    <div>
        <h2 class="fw-bold">Dashboard</h2>

        <p class="text-muted mb-0">
            Welcome back, {{ auth()->user()->FullName }}
        </p>
    </div>

    <div class="text-muted">
        <i class="bi bi-calendar3 me-2"></i>
        {{ now()->format('d F Y') }}
    </div>

</div>

<!-- Summary Cards -->

@php

$cards = [
    [
        'Total Medicines',
        $totalMedicines,
        'bi-capsule'
    ],
    [
        'Total Customers',
        $totalCustomers,
        'bi-people'
    ],
    [
        'Total Suppliers',
        $totalSuppliers,
        'bi-truck'
    ],
    [
        'Available Stock',
        number_format($availableStock),
        'bi-box-seam'
    ],
    [
        'Total Sales',
        '$' . number_format($totalSales, 2),
        'bi-cash-stack'
    ],
    [
        'Total Purchases',
        '$' . number_format($totalPurchases, 2),
        'bi-cart'
    ],
    [
        'Total Payments',
        '$' . number_format($totalPayments, 2),
        'bi-credit-card'
    ],
    [
        'Low Stock Medicines',
        $lowStock->count(),
        'bi-exclamation-triangle'
    ]
];

@endphp

<div class="row g-4 mb-4">

    @foreach($cards as $item)

    <div class="col-xl-3 col-md-6">

        <div class="card shadow-sm stat-card">

            <div class="stat-icon">
                <i class="bi {{ $item[2] }}"></i>
            </div>

            <div class="stat-label">
                {{ $item[0] }}
            </div>

            <h3 class="stat-value">
                {{ $item[1] }}
            </h3>

        </div>

    </div>

    @endforeach

</div>

<!-- Monthly Sales Chart -->

<div class="card shadow-sm p-4 mb-4">

    <h5 class="section-title">

        <i class="bi bi-graph-up me-2"
           style="color:#3ebbb1"></i>

        Monthly Sales Overview

        <small class="text-muted">
            ({{ now()->year }})
        </small>

    </h5>

    <div style="height:300px">
        <canvas id="salesChart"></canvas>
    </div>

</div>

<!-- Stock Alerts -->

<div class="row g-4 mb-4">

    <!-- Low Stock -->

    <div class="col-lg-6">

        <div class="card shadow-sm p-4 h-100">

            <h5 class="section-title">

                <i class="bi bi-exclamation-triangle
                          text-warning me-2"></i>

                Low Stock Alerts

            </h5>

            <div class="table-responsive">

                <table class="table align-middle">

                    <thead>
                        <tr>
                            <th>Medicine</th>
                            <th>Stock</th>
                            <th>Reorder Level</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($lowStock as $item)

                        <tr>

                            <td>{{ $item->MedicineName }}</td>

                            <td>
                                <span class="badge bg-danger">
                                    {{ $item->Stock }}
                                </span>
                            </td>

                            <td>
                                {{ $item->ReorderLevel ?? 0 }}
                            </td>

                        </tr>

                        @empty

                        <tr>
                            <td colspan="3"
                                class="text-center text-muted py-4">

                                No low stock medicines.

                            </td>
                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

    <!-- Expiring Medicines -->

    <div class="col-lg-6">

        <div class="card shadow-sm p-4 h-100">

            <h5 class="section-title">

                <i class="bi bi-calendar-x
                          text-danger me-2"></i>

                Expiring Soon

            </h5>

            <div class="table-responsive">

                <table class="table align-middle">

                    <thead>
                        <tr>
                            <th>Medicine</th>
                            <th>Batch</th>
                            <th>Expiry Date</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($expiringSoon as $item)

                        <tr>

                            <td>{{ $item->MedicineName }}</td>

                            <td>{{ $item->BatchNumber }}</td>

                            <td>
                                <span class="badge bg-warning text-dark">

                                    {{ \Carbon\Carbon::parse(
                                        $item->ExpiryDate
                                    )->format('d M Y') }}

                                </span>
                            </td>

                        </tr>

                        @empty

                        <tr>
                            <td colspan="3"
                                class="text-center text-muted py-4">

                                No medicines expiring within 30 days.

                            </td>
                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

<!-- Recent Sales -->

<div class="card shadow-sm p-4 mb-4">

    <div class="d-flex justify-content-between
                align-items-center mb-3">

        <h5 class="fw-bold mb-0">

            <i class="bi bi-receipt me-2"
               style="color:#3ebbb1"></i>

            Recent Sales

        </h5>

        <a href="{{ route('sales.index') }}"
           class="btn btn-sm btn-outline-secondary">

            View All

        </a>

    </div>

    <div class="table-responsive">

        <table class="table table-hover align-middle">

            <thead>
                <tr>
                    <th>Sale ID</th>
                    <th>Customer</th>
                    <th>Date</th>
                    <th>Total Amount</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>

                @forelse($recentSales as $sale)

                <tr>

                    <td>#{{ $sale->SaleID }}</td>

                    <td>
                        {{ $sale->CustomerName ?? 'Walk-in Customer' }}
                    </td>

                    <td>
                        {{ $sale->SaleDate
                            ? \Carbon\Carbon::parse($sale->SaleDate)
                                ->format('d M Y')
                            : '-' }}
                    </td>

                    <td>
                        ${{ number_format($sale->TotalAmount, 2) }}
                    </td>

                    <td>

                        <span class="badge
                            {{ $sale->PaymentStatus == 'Paid'
                                ? 'bg-success'
                                : 'bg-warning text-dark' }}">

                            {{ $sale->PaymentStatus ?? 'Unknown' }}

                        </span>

                    </td>

                </tr>

                @empty

                <tr>
                    <td colspan="5"
                        class="text-center text-muted">

                        No sales found.

                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

<!-- Recent Activities: Admin Only -->

@if(auth()->user()->hasRole('Admin'))

<div class="card shadow-sm p-4 mb-4">

    <div class="d-flex justify-content-between
                align-items-center mb-3">

        <h5 class="fw-bold mb-0">

            <i class="bi bi-clock-history me-2"
               style="color:#3ebbb1"></i>

            Recent System Activities

        </h5>

        <a href="{{ route('auditlogs.index') }}"
           class="btn btn-sm btn-outline-secondary">

            View All

        </a>

    </div>

    <div class="table-responsive">

        <table class="table align-middle">

            <thead>
                <tr>
                    <th>User</th>
                    <th>Table</th>
                    <th>Action</th>
                    <th>Date</th>
                </tr>
            </thead>

            <tbody>

                @forelse($recentActivities as $activity)

                <tr>

                    <td>{{ $activity->Username ?? 'System' }}</td>

                    <td>{{ $activity->TableName }}</td>

                    <td>
                        <span class="badge bg-info text-dark">
                            {{ $activity->ActionType }}
                        </span>
                    </td>

                    <td>
                        {{ $activity->ActionDate
                            ? \Carbon\Carbon::parse(
                                $activity->ActionDate
                            )->format('d M Y H:i')
                            : '-' }}
                    </td>

                </tr>

                @empty

                <tr>
                    <td colspan="4"
                        class="text-center text-muted">

                        No recent activities.

                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endif

<!-- Chart.js -->

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>

<script>

    const ctx = document.getElementById('salesChart');

    new Chart(ctx, {

        type: 'bar',

        data: {

            labels: [
                'Jan', 'Feb', 'Mar', 'Apr',
                'May', 'Jun', 'Jul', 'Aug',
                'Sep', 'Oct', 'Nov', 'Dec'
            ],

            datasets: [{

                label: 'Sales Revenue ($)',

                data: @json($salesChart),

                backgroundColor: '#3ebbb1',

                borderRadius: 6,

                maxBarThickness: 45

            }]

        },

        options: {

            responsive: true,

            maintainAspectRatio: false,

            plugins: {
                legend: {
                    display: false
                }
            },

            scales: {

                y: {

                    beginAtZero: true,

                    ticks: {
                        callback: function(value) {
                            return '$' + value;
                        }
                    }

                },

                x: {
                    grid: {
                        display: false
                    }
                }

            }

        }

    });

</script>

@endsection