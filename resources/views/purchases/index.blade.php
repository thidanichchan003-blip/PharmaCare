
@extends('layouts.app')

@section('title', 'Purchases')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold">Purchase Management</h2>
        <p class="text-muted">
            Manage pharmacy purchase orders
        </p>
    </div>

    <a href="{{ route('purchases.create') }}"
       class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Add Purchase
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger">
        {{ $errors->first() }}
    </div>
@endif

<div class="card shadow-sm p-4">

    <form method="GET" class="d-flex gap-2 mb-4">

        <input type="text"
               name="search"
               class="form-control"
               placeholder="Search supplier..."
               value="{{ request('search') }}">

        <button class="btn btn-primary">
            Search
        </button>

        <a href="{{ route('purchases.index') }}"
           class="btn btn-outline-secondary">
            Reset
        </a>

    </form>

    <div class="table-responsive">

        <table class="table align-middle">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Supplier</th>
                    <th>Purchase Date</th>
                    <th>Total Amount</th>
                    <th>Purchase Status</th>
                    <th>Payment Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                @forelse($purchases as $purchase)

                <tr>
                    <td>{{ $purchase->PurchaseID }}</td>

                    <td>
                        {{ $purchase->supplier->SupplierName ?? '-' }}
                    </td>

                    <td>
                        {{ $purchase->PurchaseDate }}
                    </td>

                    <td>
                        {{ number_format($purchase->TotalAmount, 2) }}
                    </td>

                    {{-- Purchase Status --}}
                    <td>
                        <span class="badge
                            {{ $purchase->PurchaseStatus == 'Received'
                                ? 'bg-success'
                                : 'bg-warning text-dark' }}">

                            {{ $purchase->PurchaseStatus }}

                        </span>
                    </td>

                    {{-- Payment Status --}}
                    <td>
                        @if($purchase->PaymentStatus == 'Paid')

                            <span class="badge bg-success">
                                Paid
                            </span>

                        @elseif($purchase->PaymentStatus == 'Partial')

                            <span class="badge bg-warning text-dark">
                                Partial
                            </span>

                        @else

                            <span class="badge bg-danger">
                                Unpaid
                            </span>

                        @endif
                    </td>

                    {{-- Actions --}}
                    <td>
                        <div class="d-flex gap-2 align-items-center">

                            <a href="{{ route('purchases.show', $purchase->PurchaseID) }}"
                               class="btn btn-sm btn-outline-primary">

                                <i class="bi bi-eye"></i> View

                            </a>

                            <form action="{{ route('purchases.payment-status', $purchase->PurchaseID) }}"
                                  method="POST">

                                @csrf
                                @method('PATCH')

                                <select name="PaymentStatus"
                                        class="form-select form-select-sm"
                                        onchange="if(confirm('Update payment status?')) { this.form.submit(); } else { this.value = '{{ $purchase->PaymentStatus }}'; }">

                                    @foreach(['Unpaid', 'Partial', 'Paid'] as $status)

                                        <option value="{{ $status }}"
                                            {{ $purchase->PaymentStatus == $status ? 'selected' : '' }}>

                                            {{ $status }}

                                        </option>

                                    @endforeach

                                </select>

                            </form>

                        </div>
                    </td>

                </tr>

                @empty

                <tr>
                    <td colspan="7" class="text-center text-muted">
                        No purchases found.
                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection
