
@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

@php
    $user = auth()->user();

    $isAdmin = $user->hasRole('Admin');
    $isPharmacist = $user->hasRole('Pharmacist');
    $isCashier = $user->hasRole('Cashier');
    $isInventory = $user->hasRole('Inventory Manager');

    $canViewFinance = $isAdmin || $isCashier;
    $canViewSales = $isAdmin || $isCashier;
    $canViewTodaySales = $isAdmin || $isCashier || $isPharmacist;
    $canViewInventory = $isAdmin || $isPharmacist || $isInventory;
    $canViewPurchases = $isAdmin || $isInventory;
    $canViewCustomers = $isAdmin || $isCashier || $isPharmacist;

    $dashboardTitle = 'Dashboard';

    if (!$isAdmin) {
        if ($isInventory) {
            $dashboardTitle = 'Inventory Dashboard';
        } elseif ($isPharmacist) {
            $dashboardTitle = 'Pharmacist Dashboard';
        } elseif ($isCashier) {
            $dashboardTitle = 'Cashier Dashboard';
        }
    }
@endphp

<style>
    .stat-card {
        padding: 22px;
        height: 100%;
        border: 1px solid transparent !important;
        transition: 0.2s;
    }

    .stat-card:hover {
        transform: translateY(-3px);
        border-color: #3ebbb1 !important;
    }

    .stat-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        background: #e8f8f6;
        color: #3ebbb1;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        margin-bottom: 12px;
    }

    .stat-label {
        color: #6c757d;
        font-size: 14px;
        margin-bottom: 8px;
    }

    .stat-value {
        font-size: 26px;
        font-weight: 700;
        color: #263b39;
        margin: 0;
    }

    .section-title {
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 20px;
    }

    .dashboard-table thead th {
        background: #3ebbb1;
        color: white;
        white-space: nowrap;
    }

    .dashboard-table td {
        vertical-align: middle;
    }

    .alert-item {
        background: #f7fbfa;
        padding: 14px;
        border-radius: 8px;
        margin-bottom: 12px;
    }

    .dashboard-link {
        text-decoration: none;
        color: inherit;
        display: block;
        height: 100%;
    }

    .dashboard-link:hover {
        color: inherit;
    }

    .chart-container {
        position: relative;
        height: 280px;
    }

    .payment-summary {
        background: #f0faf9;
        border-radius: 10px;
        padding: 15px;
    }

    .dashboard-card {
        border: 0;
        border-radius: 12px;
    }

    .role-label {
        display: inline-block;
        background: #e8f8f6;
        color: #299e95;
        padding: 5px 12px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
    }
</style>

{{-- Page Header --}}

<div class="d-flex justify-content-between
            align-items-center flex-wrap mb-4">

    <div>

        <h2 class="fw-bold">
            {{ $dashboardTitle }}
        </h2>

        <p class="text-muted mb-2">
            Welcome back, {{ $user->FullName }}
        </p>

        <span class="role-label">

            <i class="bi bi-shield-check me-1"></i>

            {{ $user->roles->pluck('RoleName')->implode(', ') }}

        </span>

    </div>

    <div class="text-muted">

        <i class="bi bi-calendar3 me-2"></i>

        {{ now()->format('d F Y') }}

    </div>

</div>

{{-- Summary Cards --}}

@php

    $cards = [];

    if ($canViewFinance) {

        $cards[] = [
            'Total Sales',
            '$' . number_format($totalSales, 2),
            'bi-cash-stack',
            '#3ebbb1',
            route('sales.index')
        ];

        $cards[] = [
            'Payments Received',
            '$' . number_format($totalPayments, 2),
            'bi-credit-card',
            '#198754',
            route('payments.index')
        ];

        $cards[] = [
            'Outstanding Balance',
            '$' . number_format($outstandingBalance, 2),
            'bi-wallet2',
            '#dc3545',
            route('sales.index')
        ];

    }

    if ($canViewTodaySales) {

        $cards[] = [
            "Today's Sales",
            '$' . number_format($todaySales, 2),
            'bi-graph-up-arrow',
            '#3ebbb1',
            route('sales.index')
        ];

        $cards[] = [
            "Today's Transactions",
            number_format($todayTransactions),
            'bi-receipt',
            '#3ebbb1',
            route('sales.index')
        ];

    }

    if ($isAdmin || $isPharmacist || $isCashier || $isInventory) {

        $cards[] = [
            'Total Medicines',
            number_format($totalMedicines),
            'bi-capsule',
            '#3ebbb1',
            route('medicines.index')
        ];

    }

    if ($canViewCustomers) {

        $cards[] = [
            'Total Customers',
            number_format($totalCustomers),
            'bi-people',
            '#3ebbb1',
            route('customers.index')
        ];

    }

    if ($canViewPurchases) {

        $cards[] = [
            'Total Suppliers',
            number_format($totalSuppliers),
            'bi-truck',
            '#3ebbb1',
            route('suppliers.index')
        ];

    }

    if ($canViewInventory) {

        $cards[] = [
            'Available Stock',
            number_format($availableStock),
            'bi-box-seam',
            '#198754',
            route('inventory.index')
        ];

        $cards[] = [
            'Low Stock Medicines',
            $lowStock->count(),
            'bi-exclamation-triangle',
            '#e0a800',
            '#lowStockSection'
        ];

        $cards[] = [
            'Expiring Soon',
            $expiringSoon->count(),
            'bi-calendar-event',
            '#e0a800',
            route('inventory.index', [
                'status' => 'expiring_soon'
            ])
        ];

        $cards[] = [
            'Expired Batches',
            $expiredBatches->count(),
            'bi-calendar-x',
            '#dc3545',
            route('inventory.index', [
                'status' => 'expired'
            ])
        ];

    }

    if ($isAdmin) {

        $cards[] = [
            'Total Purchases',
            '$' . number_format($totalPurchases, 2),
            'bi-cart',
            '#3ebbb1',
            route('purchases.index')
        ];

    }

    if ($canViewPurchases && isset($pendingPurchases)) {

        $cards[] = [
            'Pending Purchases',
            number_format($pendingPurchases),
            'bi-hourglass-split',
            '#e0a800',
            route('purchases.index')
        ];

    }

    if ($canViewFinance) {

        $cards[] = [
            'Current Month Sales',
            '$' . number_format($currentMonthSales, 2),
            'bi-calendar-month',
            '#3ebbb1',
            route('sales.index')
        ];

    }

@endphp

<div class="row g-3 mb-4">

    @foreach($cards as $item)

        <div class="col-xl-3 col-md-6 col-12">

            <a href="{{ $item[4] }}"
               class="dashboard-link">

                <div class="card shadow-sm stat-card dashboard-card">

                    <div class="stat-icon"
                         style="color:{{ $item[3] }}">

                        <i class="bi {{ $item[2] }}"></i>

                    </div>

                    <div class="stat-label">
                        {{ $item[0] }}
                    </div>

                    <h3 class="stat-value"
                        style="color:{{ $item[3] }}">

                        {{ $item[1] }}

                    </h3>

                </div>

            </a>

        </div>

    @endforeach

</div>

{{-- Monthly Charts --}}

@if($canViewFinance)

    <div class="row g-4 mb-4">

        {{-- Monthly Sales --}}

        <div class="{{ $isAdmin ? 'col-lg-6' : 'col-12' }}">

            <div class="card shadow-sm p-4 dashboard-card h-100">

                <h5 class="section-title">

                    <i class="bi bi-graph-up me-2"
                       style="color:#3ebbb1"></i>

                    Monthly Sales

                    <small class="text-muted">
                        ({{ now()->year }})
                    </small>

                </h5>

                <div class="chart-container">

                    <canvas id="salesChart"></canvas>

                </div>

            </div>

        </div>

        {{-- Monthly Purchases: Admin Only --}}

        @if($isAdmin)

            <div class="col-lg-6">

                <div class="card shadow-sm p-4 dashboard-card h-100">

                    <h5 class="section-title">

                        <i class="bi bi-cart me-2"
                           style="color:#3ebbb1"></i>

                        Monthly Purchases

                        <small class="text-muted">
                            ({{ now()->year }})
                        </small>

                    </h5>

                    <div class="chart-container">

                        <canvas id="purchaseChart"></canvas>

                    </div>

                </div>

            </div>

        @endif

    </div>

@endif

{{-- Payment Collection and Inventory Alerts --}}

@if($canViewFinance || $canViewInventory)

    <div class="row g-4 mb-4">

        {{-- Payment Collection --}}

        @if($canViewFinance)

            <div class="{{ $canViewInventory ? 'col-lg-6' : 'col-12' }}">

                <div class="card shadow-sm p-4 dashboard-card h-100">

                    <h5 class="section-title">

                        <i class="bi bi-pie-chart me-2"
                           style="color:#3ebbb1"></i>

                        Payment Collection

                    </h5>

                    <div style="height:220px; position:relative">

                        <canvas id="paymentChart"></canvas>

                    </div>

                    <div class="text-center my-3">

                        <h2 class="fw-bold"
                            style="color:#3ebbb1">

                            {{ number_format($collectionRate, 1) }}%

                        </h2>

                        <small class="text-muted">
                            Payment Collection Rate
                        </small>

                    </div>

                    <div class="payment-summary">

                        <div class="d-flex justify-content-between mb-3">

                            <span>Payments Received</span>

                            <strong class="text-success">

                                ${{ number_format($totalPayments, 2) }}

                            </strong>

                        </div>

                        <div class="d-flex justify-content-between">

                            <span>Outstanding Balance</span>

                            <strong class="text-danger">

                                ${{ number_format($outstandingBalance, 2) }}

                            </strong>

                        </div>

                    </div>

                    <div class="row text-center mt-4">

                        <div class="col-4">

                            <h4 class="fw-bold text-success">
                                {{ $paidSales }}
                            </h4>

                            <small class="text-muted">
                                Paid Sales
                            </small>

                        </div>

                        <div class="col-4">

                            <h4 class="fw-bold text-warning">
                                {{ $partialSales }}
                            </h4>

                            <small class="text-muted">
                                Partial Sales
                            </small>

                        </div>

                        <div class="col-4">

                            <h4 class="fw-bold text-danger">
                                {{ $unpaidSales }}
                            </h4>

                            <small class="text-muted">
                                Unpaid Sales
                            </small>

                        </div>

                    </div>

                </div>

            </div>

        @endif

        {{-- Inventory Alerts --}}

        @if($canViewInventory)

            <div class="{{ $canViewFinance ? 'col-lg-6' : 'col-12' }}">

                <div class="card shadow-sm p-4 dashboard-card h-100">

                    <h5 class="section-title">

                        <i class="bi bi-bell me-2"
                           style="color:#3ebbb1"></i>

                        Inventory Alerts

                    </h5>

                    <a href="#lowStockSection"
                       class="text-decoration-none text-dark">

                        <div class="alert-item d-flex
                                    justify-content-between align-items-center">

                            <div>

                                <i class="bi bi-exclamation-triangle
                                          text-warning me-2"></i>

                                Low Stock Medicines

                            </div>

                            <h4 class="fw-bold text-warning mb-0">

                                {{ $lowStock->count() }}

                            </h4>

                        </div>

                    </a>

                    <a href="#lowStockSection"
                       class="text-decoration-none text-dark">

                        <div class="alert-item d-flex
                                    justify-content-between align-items-center">

                            <div>

                                <i class="bi bi-box-seam
                                          text-danger me-2"></i>

                                Out of Stock Medicines

                            </div>

                            <h4 class="fw-bold text-danger mb-0">

                                {{ $outOfStock }}

                            </h4>

                        </div>

                    </a>

                    <a href="{{ route('inventory.index', [
                        'status' => 'expiring_soon'
                    ]) }}"
                       class="text-decoration-none text-dark">

                        <div class="alert-item d-flex
                                    justify-content-between align-items-center">

                            <div>

                                <i class="bi bi-calendar-event
                                          text-warning me-2"></i>

                                Expiring Soon

                            </div>

                            <h4 class="fw-bold text-warning mb-0">

                                {{ $expiringSoon->count() }}

                            </h4>

                        </div>

                    </a>

                    <a href="{{ route('inventory.index', [
                        'status' => 'expired'
                    ]) }}"
                       class="text-decoration-none text-dark">

                        <div class="alert-item d-flex
                                    justify-content-between align-items-center">

                            <div>

                                <i class="bi bi-calendar-x
                                          text-danger me-2"></i>

                                Expired Batches

                            </div>

                            <h4 class="fw-bold text-danger mb-0">

                                {{ $expiredBatches->count() }}

                            </h4>

                        </div>

                    </a>

                    <div class="alert-item d-flex
                                justify-content-between align-items-center">

                        <div>

                            <i class="bi bi-trash text-danger me-2"></i>

                            Expired Stock Units

                        </div>

                        <h4 class="fw-bold text-danger mb-0">

                            {{ number_format($expiredStock) }}

                        </h4>

                    </div>

                    <a href="{{ route('inventory.index') }}"
                       class="btn text-white mt-3"
                       style="background:#3ebbb1">

                        <i class="bi bi-box-seam me-1"></i>

                        View Inventory

                    </a>

                </div>

            </div>

        @endif

    </div>

@endif

{{-- Best Selling Medicines --}}

@if($canViewSales)

    <div class="card shadow-sm p-4 dashboard-card mb-4">

        <h5 class="section-title">

            <i class="bi bi-trophy me-2"
               style="color:#3ebbb1"></i>

            Best-Selling Medicines

        </h5>

        <div class="row g-4">

            <div class="col-lg-5">

                <div class="chart-container">

                    <canvas id="bestSellingChart"></canvas>

                </div>

            </div>

            <div class="col-lg-7">

                <div class="table-responsive">

                    <table class="table table-hover
                                  align-middle dashboard-table">

                        <thead>

                            <tr>
                                <th>Rank</th>
                                <th>Medicine</th>
                                <th>Quantity Sold</th>
                                <th>Gross Item Sales</th>
                            </tr>

                        </thead>

                        <tbody>

                            @forelse($bestSellingMedicines as $item)

                                <tr>

                                    <td>

                                        <span class="badge"
                                              style="background:#3ebbb1">

                                            #{{ $loop->iteration }}

                                        </span>

                                    </td>

                                    <td class="fw-semibold">

                                        {{ $item->MedicineName }}

                                    </td>

                                    <td>

                                        {{ number_format($item->TotalQuantity) }}

                                    </td>

                                    <td class="text-success fw-semibold">

                                        ${{ number_format($item->TotalRevenue, 2) }}

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="4"
                                        class="text-center text-muted py-4">

                                        No sales records found.

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

                <small class="text-muted">

                    Top 5 medicines by quantity sold.
                    Gross item sales exclude sale-level discounts.

                </small>

            </div>

        </div>

    </div>

@endif

{{-- Inventory Tables --}}

@if($canViewInventory)

    <div class="row g-4 mb-4">

        {{-- Low Stock --}}

        <div class="col-lg-6" id="lowStockSection">

            <div class="card shadow-sm p-4 dashboard-card h-100">

                <h5 class="section-title">

                    <i class="bi bi-exclamation-triangle
                              text-warning me-2"></i>

                    Low Stock Alerts

                </h5>

                <div class="table-responsive">

                    <table class="table align-middle dashboard-table">

                        <thead>

                            <tr>
                                <th>Medicine</th>
                                <th>Stock</th>
                                <th>Reorder Level</th>
                                <th>Status</th>
                            </tr>

                        </thead>

                        <tbody>

                            @forelse($lowStock as $item)

                                <tr>

                                    <td>
                                        {{ $item->MedicineName }}
                                    </td>

                                    <td class="fw-bold text-danger">
                                        {{ $item->Stock }}
                                    </td>

                                    <td>
                                        {{ $item->ReorderLevel ?? 0 }}
                                    </td>

                                    <td>

                                        @if($item->Stock <= 0)

                                            <span class="badge bg-danger">
                                                Out of Stock
                                            </span>

                                        @else

                                            <span class="badge bg-warning text-dark">
                                                Low Stock
                                            </span>

                                        @endif

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="4"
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

        {{-- Expiring Soon --}}

        <div class="col-lg-6">

            <div class="card shadow-sm p-4 dashboard-card h-100">

                <h5 class="section-title">

                    <i class="bi bi-calendar-event
                              text-warning me-2"></i>

                    Expiring Soon

                </h5>

                <div class="table-responsive">

                    <table class="table align-middle dashboard-table">

                        <thead>

                            <tr>
                                <th>Medicine</th>
                                <th>Batch</th>
                                <th>Expiry Date</th>
                                <th>Stock</th>
                            </tr>

                        </thead>

                        <tbody>

                            @forelse($expiringSoon as $item)

                                <tr>

                                    <td>
                                        {{ $item->MedicineName }}
                                    </td>

                                    <td>
                                        {{ $item->BatchNumber }}
                                    </td>

                                    <td>

                                        <span class="badge bg-warning text-dark">

                                            {{ \Carbon\Carbon::parse(
                                                $item->ExpiryDate
                                            )->format('d M Y') }}

                                        </span>

                                    </td>

                                    <td>
                                        {{ $item->QuantityAvailable }}
                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="4"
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

    {{-- Expired Medicine Batches --}}

    <div class="card shadow-sm p-4 dashboard-card mb-4">

        <div class="d-flex justify-content-between
                    align-items-center mb-3">

            <h5 class="fw-bold mb-0">

                <i class="bi bi-calendar-x text-danger me-2"></i>

                Expired Medicine Batches

            </h5>

            <a href="{{ route('inventory.index', [
                'status' => 'expired'
            ]) }}"
               class="btn btn-sm btn-outline-secondary">

                View All

            </a>

        </div>

        <div class="table-responsive">

            <table class="table align-middle dashboard-table">

                <thead>

                    <tr>
                        <th>Medicine</th>
                        <th>Batch Number</th>
                        <th>Expiry Date</th>
                        <th>Remaining Stock</th>
                        <th>Status</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse($expiredBatches as $item)

                        <tr>

                            <td>
                                {{ $item->MedicineName }}
                            </td>

                            <td>
                                {{ $item->BatchNumber }}
                            </td>

                            <td>

                                {{ \Carbon\Carbon::parse(
                                    $item->ExpiryDate
                                )->format('d M Y') }}

                            </td>

                            <td class="text-danger fw-bold">

                                {{ $item->QuantityAvailable }}

                            </td>

                            <td>

                                <span class="badge bg-danger">
                                    Expired
                                </span>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="5"
                                class="text-center text-muted py-4">

                                No expired medicine batches.

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

@endif

{{-- Recent Sales --}}

@if($canViewSales)

    <div class="card shadow-sm p-4 dashboard-card mb-4">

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

            <table class="table table-hover
                          align-middle dashboard-table">

                <thead>

                    <tr>
                        <th>Sale ID</th>
                        <th>Customer</th>
                        <th>Date</th>
                        <th>Total Amount</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse($recentSales as $sale)

                        <tr>

                            <td>
                                #{{ $sale->SaleID }}
                            </td>

                            <td>

                                {{ $sale->CustomerName ?? 'Walk-in Customer' }}

                            </td>

                            <td>

                                {{ $sale->SaleDate
                                    ? \Carbon\Carbon::parse(
                                        $sale->SaleDate
                                    )->format('d M Y')
                                    : '-' }}

                            </td>

                            <td class="fw-semibold">

                                ${{ number_format($sale->TotalAmount, 2) }}

                            </td>

                            <td>

                                @if($sale->PaymentStatus == 'Paid')

                                    <span class="badge bg-success">
                                        Paid
                                    </span>

                                @elseif($sale->PaymentStatus == 'Partial')

                                    <span class="badge bg-warning text-dark">
                                        Partial
                                    </span>

                                @else

                                    <span class="badge bg-danger">

                                        {{ $sale->PaymentStatus ?? 'Unknown' }}

                                    </span>

                                @endif

                            </td>

                            <td>

                                <a href="{{ route('sales.show', $sale->SaleID) }}"
                                   class="btn btn-sm text-white"
                                   style="background:#3ebbb1">

                                    <i class="bi bi-eye"></i>

                                    View

                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="6"
                                class="text-center text-muted py-4">

                                No sales found.

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

@endif

{{-- Recent System Activities: Admin Only --}}

@if($isAdmin)

    <div class="card shadow-sm p-4 dashboard-card mb-4">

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

            <table class="table align-middle dashboard-table">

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

                            <td>

                                {{ $activity->Username ?? 'Not recorded' }}

                            </td>

                            <td>

                                {{ $activity->TableName }}

                            </td>

                            <td>

                                @if(strtoupper($activity->ActionType) == 'INSERT')

                                    <span class="badge bg-success">

                                        {{ $activity->ActionType }}

                                    </span>

                                @elseif(strtoupper($activity->ActionType) == 'UPDATE')

                                    <span class="badge bg-warning text-dark">

                                        {{ $activity->ActionType }}

                                    </span>

                                @elseif(strtoupper($activity->ActionType) == 'DELETE')

                                    <span class="badge bg-danger">

                                        {{ $activity->ActionType }}

                                    </span>

                                @else

                                    <span class="badge bg-info text-dark">

                                        {{ $activity->ActionType }}

                                    </span>

                                @endif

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
                                class="text-center text-muted py-4">

                                No recent activities.

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

@endif

{{-- Chart.js --}}

@if($canViewFinance || $canViewSales)

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>

    <script>

        if (typeof Chart !== 'undefined') {

            const months = [
                'Jan', 'Feb', 'Mar', 'Apr',
                'May', 'Jun', 'Jul', 'Aug',
                'Sep', 'Oct', 'Nov', 'Dec'
            ];

            // Monthly Sales Chart

            @if($canViewFinance)

                new Chart(document.getElementById('salesChart'), {

                    type: 'bar',

                    data: {

                        labels: months,

                        datasets: [{

                            label: 'Sales ($)',

                            data: @json($salesChart),

                            backgroundColor: '#3ebbb1',

                            borderRadius: 6,

                            maxBarThickness: 40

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

            @endif

            // Monthly Purchases Chart

            @if($isAdmin)

                new Chart(document.getElementById('purchaseChart'), {

                    type: 'bar',

                    data: {

                        labels: months,

                        datasets: [{

                            label: 'Purchases ($)',

                            data: @json($purchaseChart),

                            backgroundColor: '#80cbc4',

                            borderRadius: 6,

                            maxBarThickness: 40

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

            @endif

            // Payment Collection Chart

            @if($canViewFinance)

                const totalPaid = Number(@json($totalPayments));

                const outstanding = Number(@json($outstandingBalance));

                const hasPayments = totalPaid + outstanding > 0;

                new Chart(document.getElementById('paymentChart'), {

                    type: 'doughnut',

                    data: {

                        labels: hasPayments
                            ? ['Received', 'Outstanding']
                            : ['No Sales'],

                        datasets: [{

                            data: hasPayments
                                ? [totalPaid, outstanding]
                                : [1],

                            backgroundColor: hasPayments
                                ? ['#3ebbb1', '#f1b5b5']
                                : ['#e9ecef'],

                            borderWidth: 0,

                            hoverOffset: 5

                        }]

                    },

                    options: {

                        responsive: true,

                        maintainAspectRatio: false,

                        cutout: '75%',

                        plugins: {

                            legend: {

                                position: 'bottom'

                            },

                            tooltip: {

                                enabled: hasPayments,

                                callbacks: {

                                    label: function(context) {

                                        return context.label + ': $' +
                                            Number(context.raw).toFixed(2);

                                    }

                                }

                            }

                        }

                    }

                });

            @endif

            // Best Selling Medicines Chart

            @if($canViewSales)

                const medicineNames = @json(
                    $bestSellingMedicines->pluck('MedicineName')->values()
                );

                const medicineQuantities = @json(
                    $bestSellingMedicines->pluck('TotalQuantity')->values()
                );

                new Chart(document.getElementById('bestSellingChart'), {

                    type: 'bar',

                    data: {

                        labels: medicineNames,

                        datasets: [{

                            label: 'Quantity Sold',

                            data: medicineQuantities,

                            backgroundColor: [
                                '#3ebbb1',
                                '#58c5bc',
                                '#80cbc4',
                                '#9edbd5',
                                '#bce8e4'
                            ],

                            borderRadius: 6,

                            maxBarThickness: 30

                        }]

                    },

                    options: {

                        indexAxis: 'y',

                        responsive: true,

                        maintainAspectRatio: false,

                        plugins: {

                            legend: {
                                display: false
                            }

                        },

                        scales: {

                            x: {

                                beginAtZero: true,

                                ticks: {
                                    precision: 0
                                }

                            },

                            y: {

                                grid: {
                                    display: false
                                }

                            }

                        }

                    }

                });

            @endif

        }

    </script>

@endif

@endsection
