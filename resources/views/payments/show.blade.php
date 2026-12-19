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

<div class="card border-0 shadow-sm p-4">

    <div class="row">

        <div class="col-md-6 mb-4">
            <label class="text-muted">Payment ID</label>
            <h5>#{{ $payment->PaymentID }}</h5>
        </div>

        <div class="col-md-6 mb-4">
            <label class="text-muted">Sale ID</label>

            <h5>
                <a href="{{ route('sales.show', $payment->SaleID) }}"
                   class="text-decoration-none"
                   style="color:#3ebbb1">

                    #{{ $payment->SaleID }}
                    <i class="bi bi-box-arrow-up-right"></i>

                </a>
            </h5>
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
                {{ $payment->PaymentDate?->format('d M Y, H:i') ?? '-' }}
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

    {{-- Employee Information --}}

    <div class="rounded p-4 mb-4"
         style="background:#f0faf9; border:1px solid #d5efec;">

        <h6 class="fw-bold mb-3" style="color:#258e87">

            <i class="bi bi-person-circle me-2"></i>
            Employee Information

        </h6>

        <div class="row">

            <div class="col-md-6">

                <label class="text-muted">Received By</label>

                <h5 class="mt-1">
                    {{ $payment->user->FullName
                        ?? $payment->user->Username
                        ?? 'Not recorded' }}
                </h5>

            </div>

            <div class="col-md-6">

                <label class="text-muted">Employee ID</label>

                <h5 class="mt-1">
                    {{ $payment->UserID
                        ? '#' . $payment->UserID
                        : 'Not recorded' }}
                </h5>

            </div>

        </div>

    </div>

    <hr>

    <div class="text-end">

        <p class="text-muted mb-1">Total Payment</p>

        <h2 class="fw-bold" style="color:#3ebbb1;">

            ${{ number_format($payment->Amount, 2) }}

        </h2>

    </div>

</div>

@endsection