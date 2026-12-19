
@extends('layouts.app')

@section('title', 'Sales')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h2 class="fw-bold">Sales Management</h2>

        <p class="text-muted">
            Manage pharmacy sales transactions
        </p>
    </div>

    <a href="{{ route('sales.create') }}"
       class="btn btn-primary">

        <i class="bi bi-plus-lg"></i> New Sale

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
               placeholder="Search customer..."
               value="{{ request('search') }}">

        <button class="btn btn-primary">
            Search
        </button>

        <a href="{{ route('sales.index') }}"
           class="btn btn-outline-secondary">

            Reset

        </a>

    </form>

    <div class="table-responsive">

        <table class="table align-middle">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Customer</th>
                    <th>Sale Date</th>
                    <th>Subtotal</th>
                    <th>Discount</th>
                    <th>Total Amount</th>
                    <th>Payment Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                @forelse($sales as $sale)

                <tr>

                    <td>{{ $sale->SaleID }}</td>

                    <td>
                        {{ $sale->customer->CustomerName ?? 'Walk-in Customer' }}
                    </td>

                    <td>
                        {{ $sale->SaleDate }}
                    </td>

                    <td>
                        {{ number_format($sale->SubTotal, 2) }}
                    </td>

                    <td>
                        {{ number_format($sale->DiscountAmount ?? 0, 2) }}
                    </td>

                    <td>
                        {{ number_format($sale->TotalAmount, 2) }}
                    </td>

                    {{-- Payment Status --}}
                    <td>

                        @if($sale->PaymentStatus == 'Paid')

                            <span class="badge bg-success">
                                Paid
                            </span>

                        @elseif($sale->PaymentStatus == 'Partial')

                            <span class="badge bg-warning text-dark">
                                Partial
                            </span>

                        @elseif($sale->PaymentStatus == 'Unpaid')

                            <span class="badge bg-danger">
                                Unpaid
                            </span>

                        @else

                            <span class="badge bg-secondary">
                                {{ $sale->PaymentStatus ?? 'Unknown' }}
                            </span>

                        @endif

                    </td>

                    {{-- Actions --}}
                    <td>

                        <div class="d-flex gap-2">

                            <a href="{{ route('sales.show', $sale->SaleID) }}"
                               class="btn btn-sm btn-outline-primary">

                                <i class="bi bi-eye"></i> View

                            </a>

                            @if(in_array($sale->PaymentStatus, ['Unpaid', 'Partial']))

                                <a href="{{ route('payments.create', ['SaleID' => $sale->SaleID]) }}"
                                   class="btn btn-sm btn-success">

                                    <i class="bi bi-wallet2"></i> Pay

                                </a>

                            @endif

                        </div>

                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="8" class="text-center text-muted">
                        No sales found.
                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection
