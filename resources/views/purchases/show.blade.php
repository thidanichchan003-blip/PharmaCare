@extends('layouts.app')

@section('title', 'Purchase Details')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h2 class="fw-bold">Purchase Details</h2>

        <p class="text-muted">
            Purchase #{{ $purchase->PurchaseID }}
        </p>
    </div>

    <a href="{{ route('purchases.index') }}"
       class="btn btn-outline-secondary">

        <i class="bi bi-arrow-left"></i> Back

    </a>

</div>

<div class="card shadow-sm p-4 mb-4">

    <div class="row">

        <div class="col-md-4">

            <p class="text-muted mb-1">Supplier</p>

            <h5>
                {{ $purchase->supplier->SupplierName ?? '-' }}
            </h5>

        </div>

        <div class="col-md-4">

            <p class="text-muted mb-1">Purchase Date</p>

            <h5>{{ $purchase->PurchaseDate }}</h5>

        </div>

        <div class="col-md-4">

            <p class="text-muted mb-1">Status</p>

            <h5>{{ $purchase->PurchaseStatus }}</h5>

        </div>

    </div>

</div>

<div class="card shadow-sm p-4">

    <h5 class="fw-bold mb-3">Purchase Items</h5>

    <div class="table-responsive">

        <table class="table align-middle">

            <thead>

                <tr>
                    <th>Medicine</th>
                    <th>Quantity</th>
                    <th>Unit Cost</th>
                    <th>Subtotal</th>
                </tr>

            </thead>

            <tbody>

                @foreach($purchase->details as $detail)

                <tr>

                    <td>
                        {{ $detail->medicine->MedicineName ?? '-' }}
                    </td>

                    <td>{{ $detail->Quantity }}</td>

                    <td>
                        {{ number_format($detail->UnitCost, 2) }}
                    </td>

                    <td>
                        {{ number_format(
                            $detail->Quantity * $detail->UnitCost, 2
                        ) }}
                    </td>

                </tr>

                @endforeach

            </tbody>

        </table>

    </div>

    <div class="text-end mt-3">

        <h4>
            Total Amount:
            {{ number_format($purchase->TotalAmount, 2) }}
        </h4>

    </div>

</div>

@endsection