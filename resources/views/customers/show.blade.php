@extends('layouts.app')

@section('title', 'Customer Details')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h2 class="fw-bold">Customer Details</h2>
        <p class="text-muted">
            View customer information and purchase history
        </p>
    </div>

    <a href="{{ route('customers.index') }}"
       class="btn btn-outline-secondary">

        <i class="bi bi-arrow-left"></i> Back

    </a>

</div>

{{-- Customer Information --}}

<div class="card shadow-sm border-0 p-4 mb-4">

    <div class="d-flex align-items-center gap-3">

        <div class="rounded-circle d-flex align-items-center justify-content-center"
             style="width: 65px; height: 65px; background-color: #3ebbb1;">

            <i class="bi bi-person-fill text-white fs-2"></i>

        </div>

        <div>
            <h4 class="fw-bold mb-1">
                {{ $customer->CustomerName }}
            </h4>

            <span class="text-muted">
                Customer #{{ $customer->CustomerID }}
            </span>
        </div>

    </div>

    <hr>

    <div class="row g-3">

        <div class="col-md-4">
            <small class="text-muted">Phone Number</small>
            <p class="fw-semibold">
                {{ $customer->Phone ?? '-' }}
            </p>
        </div>

        <div class="col-md-4">
            <small class="text-muted">Email</small>
            <p class="fw-semibold">
                {{ $customer->Email ?? '-' }}
            </p>
        </div>

        <div class="col-md-4">
            <small class="text-muted">Address</small>
            <p class="fw-semibold">
                {{ $customer->Address ?? '-' }}
            </p>
        </div>

    </div>

</div>

{{-- Customer Summary --}}

<div class="row g-3 mb-4">

    <div class="col-md-3">
        <div class="card shadow-sm border-0 p-3 h-100">

            <small class="text-muted">Total Purchases</small>

            <h3 class="fw-bold mt-2" style="color: #3ebbb1;">
                {{ $totalPurchases }}
            </h3>

        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm border-0 p-3 h-100">

            <small class="text-muted">Total Amount</small>

            <h3 class="fw-bold mt-2">
                ${{ number_format($totalAmount, 2) }}
            </h3>

        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm border-0 p-3 h-100">

            <small class="text-muted">Total Paid</small>

            <h3 class="fw-bold text-success mt-2">
                ${{ number_format($totalPaid, 2) }}
            </h3>

        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm border-0 p-3 h-100">

            <small class="text-muted">Outstanding Balance</small>

            <h3 class="fw-bold text-danger mt-2">
                ${{ number_format($outstanding, 2) }}
            </h3>

        </div>
    </div>

</div>

{{-- Purchase History --}}

<div class="card shadow-sm border-0 p-4">

    <h5 class="fw-bold mb-4">

        <i class="bi bi-clock-history"
           style="color: #3ebbb1;"></i>

        Purchase History

    </h5>

    <div class="table-responsive">

        <table class="table align-middle">

            <thead>
                <tr>
                    <th>Sale ID</th>
                    <th>Sale Date</th>
                    <th>Total Amount</th>
                    <th>Payment Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                @forelse($sales as $sale)

                    <tr>

                        <td>#{{ $sale->SaleID }}</td>

                        <td>
                            {{ \Carbon\Carbon::parse($sale->SaleDate)->format('d M Y') }}
                        </td>

                        <td class="fw-bold">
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
                                    {{ $sale->PaymentStatus }}
                                </span>

                            @endif

                        </td>

                        <td>

                            <a href="{{ route('sales.show', $sale->SaleID) }}"
                               class="btn btn-sm btn-outline-primary">

                                <i class="bi bi-eye"></i> View

                            </a>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="5"
                            class="text-center text-muted py-4">

                            No purchase history found.

                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection