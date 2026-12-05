@extends('layouts.app')

@section('title', 'Payment Details')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h2 class="fw-bold">Payment Details</h2>
        <p class="text-muted">
            Payment #{{ $payment->PaymentID }}
        </p>
    </div>

    <a href="{{ route('payments.index') }}"
       class="btn btn-outline-secondary">

        <i class="bi bi-arrow-left"></i> Back

    </a>

</div>

<div class="card shadow-sm p-4">

    <div class="row">

        <div class="col-md-6 mb-4">
            <label class="text-muted">Payment ID</label>
            <h5>#{{ $payment->PaymentID }}</h5>
        </div>

        <div class="col-md-6 mb-4">
            <label class="text-muted">Sale ID</label>
            <h5>#{{ $payment->SaleID }}</h5>
        </div>

        <div class="col-md-6 mb-4">
            <label class="text-muted">Payment Method</label>
            <h5>
                {{ $payment->paymentMethod->MethodName ?? '-' }}
            </h5>
        </div>

        <div class="col-md-6 mb-4">
            <label class="text-muted">Payment Date</label>
            <h5>
                {{ $payment->PaymentDate?->format('Y-m-d H:i') ?? '-' }}
            </h5>
        </div>

        <div class="col-md-6 mb-4">
            <label class="text-muted">Reference Number</label>
            <h5>{{ $payment->ReferenceNo ?? '-' }}</h5>
        </div>

        <div class="col-md-6 mb-4">
            <label class="text-muted">Status</label>

            <div>
                <span class="badge {{ in_array($payment->Status, ['Completed', 'Paid']) ? 'bg-success' : 'bg-secondary' }}">
                    {{ $payment->Status ?? 'Unknown' }}
                </span>
            </div>
        </div>

    </div>

    <hr>

    <div class="text-end">

        <p class="text-muted mb-1">Total Payment</p>

        <h2 class="fw-bold" style="color: #3ebbb1;">
            {{ number_format($payment->Amount, 2) }}
        </h2>

    </div>

</div>

@endsection