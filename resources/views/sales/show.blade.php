@extends('layouts.app')

@section('title', 'Sale Invoice')

@section('content')

<style>
    .invoice-container {
        max-width: 1000px;
        margin: auto;
        background: white;
        border-radius: 12px;
        padding: 35px;
    }

    .invoice-brand {
        color: #3ebbb1;
        font-weight: bold;
    }

    .invoice-line {
        border: 0;
        border-top: 3px solid #3ebbb1;
        opacity: 1;
    }

    .invoice-table {
        width: 100%;
        border-collapse: collapse;
    }

    .invoice-table th {
        background-color: #3ebbb1 !important;
        color: white !important;
        padding: 12px;
    }

    .invoice-table td {
        padding: 12px;
        border-bottom: 1px solid #dee2e6;
    }

    .invoice-summary {
        background-color: #f5fbfa;
        border-radius: 8px;
        padding: 20px;
    }
</style>

{{-- Page Header --}}

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h2 class="fw-bold">Sale Invoice</h2>

        <p class="text-muted">
            View and print sales invoice
        </p>
    </div>

    <div class="d-flex gap-2">

        <a href="{{ route('sales.index') }}"
           class="btn btn-outline-secondary">

            <i class="bi bi-arrow-left"></i> Back

        </a>

        <button type="button"
                onclick="printInvoice()"
                class="btn btn-primary">

            <i class="bi bi-printer"></i> Print Invoice

        </button>

    </div>

</div>

{{-- Invoice --}}

<div id="invoice" class="invoice-container shadow-sm">

    {{-- Invoice Header --}}

    <div class="d-flex justify-content-between align-items-start">

        <div>

            <h2 class="invoice-brand">

                <i class="bi bi-capsule"></i> PharmaCare

            </h2>

            <p class="text-muted mb-1">
                Pharmacy Management System
            </p>

            <p class="text-muted">
                Phnom Penh, Cambodia
            </p>

        </div>

        <div class="text-end">

            <h2 class="fw-bold">INVOICE</h2>

            <h6 class="text-muted">

                INV-{{ str_pad($sale->SaleID, 6, '0', STR_PAD_LEFT) }}

            </h6>

        </div>

    </div>

    <hr class="invoice-line">

    {{-- Customer Information --}}

    <div class="row my-4">

        <div class="col-6">

            <small class="text-muted">BILL TO</small>

            <h5 class="fw-bold mt-2">

                {{ $sale->customer->CustomerName ?? 'Walk-in Customer' }}

            </h5>

            @if($sale->customer)

                <p class="mb-1">
                    Phone: {{ $sale->customer->Phone ?? '-' }}
                </p>

                @if($sale->customer->Email)

                    <p class="mb-1">
                        Email: {{ $sale->customer->Email }}
                    </p>

                @endif

                @if($sale->customer->Address)

                    <p class="mb-1">
                        Address: {{ $sale->customer->Address }}
                    </p>

                @endif

            @endif

        </div>

        <div class="col-6 text-end">

            <small class="text-muted">INVOICE DATE</small>

            <h6 class="fw-bold mt-2">

                {{ \Carbon\Carbon::parse($sale->SaleDate)->format('d M Y') }}

            </h6>

            <p class="mb-2">

                Sale #{{ $sale->SaleID }}

            </p>

            @if($sale->PaymentStatus == 'Paid')

                <span class="badge bg-success px-3 py-2">

                    Paid

                </span>

            @elseif($sale->PaymentStatus == 'Partial')

                <span class="badge bg-warning text-dark px-3 py-2">

                    Partial Payment

                </span>

            @else

                <span class="badge bg-danger px-3 py-2">

                    {{ $sale->PaymentStatus }}

                </span>

            @endif

        </div>

    </div>

    {{-- Medicine Details --}}

    <h5 class="fw-bold mb-3">Medicine Details</h5>

    <div class="table-responsive">

        <table class="table invoice-table align-middle">

            <thead>

                <tr>
                    <th>No.</th>
                    <th>Medicine</th>
                    <th>Batch ID</th>
                    <th class="text-center">Qty</th>
                    <th class="text-end">Unit Price</th>
                    <th class="text-end">Subtotal</th>
                </tr>

            </thead>

            <tbody>

                @forelse($sale->details as $detail)

                    <tr>

                        <td>{{ $loop->iteration }}</td>

                        <td class="fw-semibold">

                            {{ $detail->medicine->MedicineName ?? '-' }}

                        </td>

                        <td>{{ $detail->BatchID }}</td>

                        <td class="text-center">

                            {{ $detail->Quantity }}

                        </td>

                        <td class="text-end">

                            ${{ number_format($detail->UnitPrice, 2) }}

                        </td>

                        <td class="text-end fw-semibold">

                            ${{ number_format($detail->Subtotal, 2) }}

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="6"
                            class="text-center text-muted">

                            No sale items found.

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    {{-- Payment Summary --}}

    <div class="row justify-content-end mt-4">

        <div class="col-7 col-md-5">

            <div class="invoice-summary">

                <div class="d-flex justify-content-between mb-3">

                    <span>Subtotal</span>

                    <strong>

                        ${{ number_format($sale->SubTotal, 2) }}

                    </strong>

                </div>

                <div class="d-flex justify-content-between mb-3">

                    <span>Discount</span>

                    <strong>

                        -${{ number_format($sale->DiscountAmount ?? 0, 2) }}

                    </strong>

                </div>

                <hr>

                <div class="d-flex justify-content-between mb-3">

                    <h5 class="fw-bold">Total Amount</h5>

                    <h5 class="fw-bold" style="color: #3ebbb1;">

                        ${{ number_format($sale->TotalAmount, 2) }}

                    </h5>

                </div>

                <div class="d-flex justify-content-between mb-3">

                    <span>Amount Paid</span>

                    <strong class="text-success">

                        ${{ number_format($totalPaid, 2) }}

                    </strong>

                </div>

                <div class="d-flex justify-content-between">

                    <span>Balance Due</span>

                    <strong class="{{ $outstanding > 0 ? 'text-danger' : 'text-success' }}">

                        ${{ number_format($outstanding, 2) }}

                    </strong>

                </div>

            </div>

        </div>

    </div>

    {{-- Invoice Footer --}}

    <hr class="mt-5">

    <div class="text-center py-3">

        <h5 class="fw-bold" style="color: #3ebbb1;">

            Thank you for choosing PharmaCare!

        </h5>

        <p class="text-muted mb-1">

            Wishing you good health.

        </p>

        <small class="text-muted">

            Generated by PharmaCare Management System.

        </small>

    </div>

</div>

{{-- Print Invoice --}}

<script>

    function printInvoice() {

        const invoice = document.getElementById('invoice');

        const printWindow = window.open(
            '',
            '_blank',
            'width=1000,height=800'
        );

        if (!printWindow) {

            alert('Please allow pop-ups to print the invoice.');

            return;
        }

        printWindow.document.open();

        printWindow.document.write(`
            <!DOCTYPE html>
            <html>

            <head>

                <meta charset="UTF-8">

                <title>PharmaCare Invoice</title>

                <style>

                    @page {
                        size: A4;
                        margin: 15mm;
                    }

                    * {
                        box-sizing: border-box;
                    }

                    body {
                        margin: 0;
                        background: white;
                        font-family: Arial, sans-serif;
                        font-size: 13px;
                        color: #212529;
                        -webkit-print-color-adjust: exact;
                        print-color-adjust: exact;
                    }

                    .invoice-container {
                        width: 100%;
                        padding: 10px;
                    }

                    .invoice-brand {
                        color: #3ebbb1;
                        font-weight: bold;
                    }

                    .invoice-line {
                        border: 0;
                        border-top: 3px solid #3ebbb1;
                    }

                    .invoice-table {
                        width: 100%;
                        border-collapse: collapse;
                    }

                    .invoice-table th {
                        background: #3ebbb1;
                        color: white;
                        padding: 12px;
                        text-align: left;
                    }

                    .invoice-table td {
                        padding: 12px;
                        border-bottom: 1px solid #ddd;
                    }

                    .invoice-summary {
                        background: #f5fbfa;
                        padding: 20px;
                        border-radius: 8px;
                        break-inside: avoid;
                    }

                    .d-flex {
                        display: flex;
                    }

                    .justify-content-between {
                        justify-content: space-between;
                    }

                    .justify-content-end {
                        justify-content: flex-end;
                    }

                    .align-items-start {
                        align-items: flex-start;
                    }

                    .row {
                        display: flex;
                        flex-wrap: wrap;
                    }

                    .col-6 {
                        width: 50%;
                    }

                    .col-7 {
                        width: 58.333%;
                    }

                    .text-end {
                        text-align: right !important;
                    }

                    .text-center {
                        text-align: center !important;
                    }

                    .text-muted {
                        color: #6c757d;
                    }

                    .text-success {
                        color: #198754;
                    }

                    .text-danger {
                        color: #dc3545;
                    }

                    .text-dark {
                        color: #212529 !important;
                    }

                    .fw-bold,
                    .fw-semibold {
                        font-weight: bold;
                    }

                    .badge {
                        display: inline-block;
                        padding: 7px 12px;
                        border-radius: 5px;
                        color: white;
                    }

                    .bg-success {
                        background: #198754;
                    }

                    .bg-warning {
                        background: #ffc107;
                    }

                    .bg-danger {
                        background: #dc3545;
                    }

                    .mb-1 {
                        margin-bottom: 4px;
                    }

                    .mb-2 {
                        margin-bottom: 8px;
                    }

                    .mb-3 {
                        margin-bottom: 16px;
                    }

                    .mt-2 {
                        margin-top: 8px;
                    }

                    .mt-4,
                    .my-4 {
                        margin-top: 24px;
                    }

                    .my-4 {
                        margin-bottom: 24px;
                    }

                    .mt-5 {
                        margin-top: 40px;
                    }

                    .py-3 {
                        padding: 16px 0;
                    }

                    h2 {
                        font-size: 26px;
                        margin: 0 0 10px;
                    }

                    h5 {
                        font-size: 16px;
                        margin: 0 0 10px;
                    }

                    h6 {
                        font-size: 14px;
                        margin: 0 0 10px;
                    }

                    p {
                        margin-top: 0;
                        margin-bottom: 10px;
                    }

                    hr {
                        border: 0;
                        border-top: 1px solid #ddd;
                        margin: 16px 0;
                    }

                    tr {
                        break-inside: avoid;
                    }

                    thead {
                        display: table-header-group;
                    }

                </style>

            </head>

            <body>

                <div class="invoice-container">

                    ${invoice.innerHTML}

                </div>

            </body>

            </html>
        `);

        printWindow.document.close();

        function startPrint() {

            printWindow.focus();

            printWindow.print();

        }

        if (printWindow.document.readyState === 'complete') {

            startPrint();

        } else {

            printWindow.addEventListener(
                'load',
                startPrint,
                { once: true }
            );

        }

    }

</script>

@endsection