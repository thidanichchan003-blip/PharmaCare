@extends('layouts.app')

@section('title', 'Reports')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold">Reports Management</h2>
        <p class="text-muted">
            Monitor pharmacy performance and inventory
        </p>
    </div>

    <button onclick="window.print()" class="btn btn-primary">
        <i class="bi bi-printer"></i> Print Report
    </button>
</div>

@if($errors->any())
    <div class="alert alert-danger">
        {{ $errors->first() }}
    </div>
@endif

<div class="card shadow-sm p-4 mb-4">

    <form method="GET" action="{{ route('reports.index') }}">

        <div class="row align-items-end">

            <div class="col-md-4">
                <label class="form-label">Start Date</label>
                <input type="date"
                       name="start_date"
                       class="form-control"
                       value="{{ $startDate }}">
            </div>

            <div class="col-md-4">
                <label class="form-label">End Date</label>
                <input type="date"
                       name="end_date"
                       class="form-control"
                       value="{{ $endDate }}">
            </div>

            <div class="col-md-4">
                <button class="btn btn-primary">
                    <i class="bi bi-funnel"></i> Filter
                </button>

                <a href="{{ route('reports.index') }}"
                   class="btn btn-outline-secondary">
                    Reset
                </a>
            </div>

        </div>

    </form>

</div>

<div class="row g-4 mb-4">

    <div class="col-md-3">
        <div class="card shadow-sm p-4 h-100">
            <i class="bi bi-cash-stack fs-3"
               style="color:#3ebbb1"></i>
            <p class="text-muted mt-3">Total Sales</p>
            <h3 class="fw-bold">
                {{ number_format($totalSales, 2) }}
            </h3>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm p-4 h-100">
            <i class="bi bi-cart fs-3"
               style="color:#3ebbb1"></i>
            <p class="text-muted mt-3">Total Purchases</p>
            <h3 class="fw-bold">
                {{ number_format($totalPurchases, 2) }}
            </h3>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm p-4 h-100">
            <i class="bi bi-credit-card fs-3"
               style="color:#3ebbb1"></i>
            <p class="text-muted mt-3">Total Payments</p>
            <h3 class="fw-bold">
                {{ number_format($totalPayments, 2) }}
            </h3>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm p-4 h-100">
            <i class="bi bi-box-seam fs-3"
               style="color:#3ebbb1"></i>
            <p class="text-muted mt-3">Available Stock</p>
            <h3 class="fw-bold">
                {{ number_format($totalStock) }}
            </h3>
        </div>
    </div>

</div>

<!-- Sales Report -->

<div class="card shadow-sm p-4 mb-4">

    <h5 class="fw-bold mb-3">
        <i class="bi bi-receipt"></i> Sales Report
    </h5>

    <div class="table-responsive">

        <table class="table align-middle">

            <thead>
                <tr>
                    <th>Sale ID</th>
                    <th>Customer</th>
                    <th>Sale Date</th>
                    <th>Subtotal</th>
                    <th>Discount</th>
                    <th>Total Amount</th>
                    <th>Payment Status</th>
                </tr>
            </thead>

            <tbody>

                @forelse($sales as $sale)

                <tr>
                    <td>{{ $sale->SaleID }}</td>

                    <td>
                        {{ $sale->CustomerName ?? 'Walk-in Customer' }}
                    </td>

                    <td>{{ $sale->SaleDate }}</td>

                    <td>
                        {{ number_format($sale->SubTotal, 2) }}
                    </td>

                    <td>
                        {{ number_format($sale->DiscountAmount ?? 0, 2) }}
                    </td>

                    <td>
                        {{ number_format($sale->TotalAmount, 2) }}
                    </td>

                    <td>
                        <span class="badge {{ $sale->PaymentStatus == 'Paid' ? 'bg-success' : 'bg-warning text-dark' }}">
                            {{ $sale->PaymentStatus ?? 'Unknown' }}
                        </span>
                    </td>
                </tr>

                @empty

                <tr>
                    <td colspan="7"
                        class="text-center text-muted">
                        No sales found.
                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

<!-- Low Stock Report -->

<div class="card shadow-sm p-4 mb-4">

    <h5 class="fw-bold mb-3">
        <i class="bi bi-exclamation-triangle text-warning"></i>
        Low Stock Report
    </h5>

    <div class="table-responsive">

        <table class="table align-middle">

            <thead>
                <tr>
                    <th>Medicine ID</th>
                    <th>Medicine Name</th>
                    <th>Current Stock</th>
                    <th>Reorder Level</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>

                @forelse($lowStock as $medicine)

                <tr>
                    <td>{{ $medicine->MedicineID }}</td>

                    <td>{{ $medicine->MedicineName }}</td>

                    <td>{{ $medicine->CurrentStock }}</td>

                    <td>{{ $medicine->ReorderLevel }}</td>

                    <td>
                        <span class="badge bg-warning text-dark">
                            Low Stock
                        </span>
                    </td>
                </tr>

                @empty

                <tr>
                    <td colspan="5"
                        class="text-center text-muted">
                        No low-stock medicines found.
                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

<!-- Expired Medicine Report -->

<div class="card shadow-sm p-4 mb-4">

    <h5 class="fw-bold mb-3">
        <i class="bi bi-calendar-x text-danger"></i>
        Expired Medicine Report
    </h5>

    <div class="table-responsive">

        <table class="table align-middle">

            <thead>
                <tr>
                    <th>Batch ID</th>
                    <th>Medicine</th>
                    <th>Batch Number</th>
                    <th>Expiry Date</th>
                    <th>Quantity</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>

                @forelse($expiredBatches as $batch)

                <tr>
                    <td>{{ $batch->BatchID }}</td>

                    <td>{{ $batch->MedicineName }}</td>

                    <td>{{ $batch->BatchNumber }}</td>

                    <td>{{ $batch->ExpiryDate }}</td>

                    <td>{{ $batch->QuantityAvailable }}</td>

                    <td>
                        <span class="badge bg-danger">
                            Expired
                        </span>
                    </td>
                </tr>

                @empty

                <tr>
                    <td colspan="6"
                        class="text-center text-muted">
                        No expired medicines found.
                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

<style>
    @media print {
        .sidebar,
        form,
        button {
            display: none !important;
        }

        .main-content {
            margin-left: 0 !important;
            padding: 0 !important;
        }

        body {
            background: white;
        }

        .card {
            box-shadow: none !important;
            border: 1px solid #ddd;
            break-inside: avoid;
        }
    }
</style>

@endsection