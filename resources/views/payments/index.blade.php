@extends('layouts.app')

@section('title', 'Payments')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold">Payment Management</h2>
        <p class="text-muted">
            Manage pharmacy payments and transactions
        </p>
    </div>

    <a href="{{ route('payments.create') }}"
       class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Add Payment
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="card shadow-sm p-4">

    <form action="{{ route('payments.index') }}"
          method="GET"
          class="d-flex gap-2 mb-4">

        <input type="text"
               name="search"
               class="form-control"
               placeholder="Search payment..."
               value="{{ request('search') }}">

        <button class="btn btn-primary">
            Search
        </button>

        <a href="{{ route('payments.index') }}"
           class="btn btn-outline-secondary">
            Reset
        </a>
    </form>

    <div class="table-responsive">

        <table class="table align-middle table-hover">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Sale ID</th>
                    <th>Payment Method</th>
                    <th>Amount</th>
                    <th>Payment Date</th>
                    <th>Reference No.</th>
                    <th>Received By</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                @forelse($payments as $payment)

                <tr>
                    <td>{{ $payment->PaymentID }}</td>

                    <td>#{{ $payment->SaleID }}</td>

                    <td>
                        {{ $payment->paymentMethod->MethodName ?? '-' }}
                    </td>

                    <td class="fw-semibold">
                        ${{ number_format($payment->Amount, 2) }}
                    </td>

                    <td>
                        {{ $payment->PaymentDate?->format('d M Y, H:i') ?? '-' }}
                    </td>

                    <td>{{ $payment->ReferenceNo ?? '-' }}</td>

                    {{-- Employee responsible for payment --}}

                    <td>
                        @if($payment->user)

                            <span style="color:#258e87">
                                <i class="bi bi-person-circle me-1"></i>

                                {{ $payment->user->FullName
                                    ?? $payment->user->Username }}
                            </span>

                        @else

                            <span class="text-muted">
                                Not recorded
                            </span>

                        @endif
                    </td>

                    <td>
                        <span class="badge {{ in_array($payment->Status, ['Completed', 'Paid']) ? 'bg-success' : 'bg-secondary' }}">
                            {{ $payment->Status ?? 'Unknown' }}
                        </span>
                    </td>

                    <td>
                        <a href="{{ route('payments.show', $payment->PaymentID) }}"
                           class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-eye"></i> View
                        </a>
                    </td>
                </tr>

                @empty

                <tr>
                    <td colspan="9"
                        class="text-center text-muted py-4">
                        No payments found.
                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection