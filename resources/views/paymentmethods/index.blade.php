@extends('layouts.app')

@section('title', 'Payment Methods')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h2 class="fw-bold">Payment Method Management</h2>

        <p class="text-muted">
            Manage pharmacy payment methods
        </p>
    </div>

    <a href="{{ route('paymentmethods.create') }}"
       class="btn btn-primary">

        <i class="bi bi-plus-lg"></i> Add Method

    </a>

</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="card shadow-sm p-4">

    <form method="GET"
          action="{{ route('paymentmethods.index') }}"
          class="d-flex gap-2 mb-4">

        <input type="text"
               name="search"
               class="form-control"
               placeholder="Search payment method..."
               value="{{ request('search') }}">

        <button class="btn btn-primary">
            Search
        </button>

        <a href="{{ route('paymentmethods.index') }}"
           class="btn btn-outline-secondary">
            Reset
        </a>

    </form>

    <div class="table-responsive">

        <table class="table table-hover align-middle">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Method Name</th>
                    <th>Description</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                @forelse($paymentMethods as $method)

                <tr>

                    <td>{{ $method->PaymentMethodID }}</td>

                    <td>{{ $method->MethodName }}</td>

                    <td>{{ $method->Description ?? '-' }}</td>

                    <td>
                        @if($method->IsActive)
                            <span class="badge bg-success">
                                Active
                            </span>
                        @else
                            <span class="badge bg-secondary">
                                Inactive
                            </span>
                        @endif
                    </td>

                    <td>

                        <div class="d-flex gap-2">

                            <a href="{{ route('paymentmethods.edit', $method->PaymentMethodID) }}"
                               class="btn btn-sm btn-outline-primary">
                                Edit
                            </a>

                            @if($method->IsActive)

                                <form action="{{ route('paymentmethods.destroy', $method->PaymentMethodID) }}"
                                      method="POST">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-sm btn-outline-danger"
                                            onclick="return confirm('Deactivate this payment method?')">

                                        Deactivate

                                    </button>

                                </form>

                            @else

                                <form action="{{ route('paymentmethods.activate', $method->PaymentMethodID) }}"
                                      method="POST">

                                    @csrf
                                    @method('PATCH')

                                    <button type="submit"
                                            class="btn btn-sm btn-outline-success">

                                        Activate

                                    </button>

                                </form>

                            @endif

                        </div>

                    </td>

                </tr>

                @empty

                <tr>
                    <td colspan="5"
                        class="text-center text-muted py-4">

                        No payment methods found.

                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    {{ $paymentMethods->links('pagination::bootstrap-5') }}

</div>

@endsection