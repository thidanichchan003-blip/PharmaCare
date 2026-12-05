@extends('layouts.app')

@section('title', 'Sale Details')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>

        <h2 class="fw-bold">Sale Details</h2>

        <p class="text-muted">
            Sale #{{ $sale->SaleID }}
        </p>

    </div>

    <a href="{{ route('sales.index') }}"
       class="btn btn-outline-secondary">

        <i class="bi bi-arrow-left"></i> Back

    </a>

</div>

<div class="card shadow-sm p-4 mb-4">

    <div class="row">

        <div class="col-md-4">

            <p class="text-muted mb-1">Customer</p>

            <h5>
                {{ $sale->customer->CustomerName ?? 'Walk-in Customer' }}
            </h5>

        </div>

        <div class="col-md-4">

            <p class="text-muted mb-1">Sale Date</p>

            <h5>{{ $sale->SaleDate }}</h5>

        </div>

        <div class="col-md-4">

            <p class="text-muted mb-1">Payment Status</p>

            <h5>{{ $sale->PaymentStatus }}</h5>

        </div>

    </div>

</div>

<div class="card shadow-sm p-4">

    <h5 class="fw-bold mb-3">Sale Items</h5>

    <div class="table-responsive">

        <table class="table align-middle">

            <thead>

                <tr>
                    <th>Medicine</th>
                    <th>Batch ID</th>
                    <th>Quantity</th>
                    <th>Unit Price</th>
                    <th>Subtotal</th>
                </tr>

            </thead>

            <tbody>

                @foreach($sale->details as $detail)

                <tr>

                    <td>
                        {{ $detail->medicine->MedicineName ?? '-' }}
                    </td>

                    <td>{{ $detail->BatchID }}</td>

                    <td>{{ $detail->Quantity }}</td>

                    <td>
                        {{ number_format($detail->UnitPrice, 2) }}
                    </td>

                    <td>
                        {{ number_format($detail->Subtotal, 2) }}
                    </td>

                </tr>

                @endforeach

            </tbody>

        </table>

    </div>

    <div class="text-end mt-4">

        <p>
            Subtotal:
            {{ number_format($sale->SubTotal, 2) }}
        </p>

        <p>
            Discount:
            {{ number_format($sale->DiscountAmount ?? 0, 2) }}
        </p>

        <h4>
            Total Amount:
            {{ number_format($sale->TotalAmount, 2) }}
        </h4>

    </div>

</div>

@endsection