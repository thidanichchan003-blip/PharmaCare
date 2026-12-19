@extends('layouts.app')

@section('title', 'Customers')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h2 class="fw-bold">Customer Management</h2>

        <p class="text-muted">
            Manage pharmacy customers and contact information
        </p>
    </div>

    <a href="{{ route('customers.create') }}"
       class="btn btn-primary">

        <i class="bi bi-plus-lg"></i> Add Customer

    </a>

</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

<div class="card shadow-sm p-4">

    <form method="GET" class="d-flex gap-2 mb-4">

        <input type="text"
               name="search"
               class="form-control"
               placeholder="Search by name, phone or email..."
               value="{{ request('search') }}">

        <button class="btn btn-primary">
            Search
        </button>

        <a href="{{ route('customers.index') }}"
           class="btn btn-outline-secondary">

            Reset

        </a>

    </form>

    <div class="table-responsive">

        <table class="table align-middle">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Customer Name</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th>Address</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                @forelse($customers as $customer)

                <tr>

                    <td>{{ $customer->CustomerID }}</td>

                    <td class="fw-semibold">
                        {{ $customer->CustomerName }}
                    </td>

                    <td>{{ $customer->Phone ?? '-' }}</td>

                    <td>{{ $customer->Email ?? '-' }}</td>

                    <td>{{ $customer->Address ?? '-' }}</td>

                    <td>

                        <div class="d-flex gap-2">

                            {{-- View Customer --}}

                            <a href="{{ route('customers.show', $customer->CustomerID) }}"
                               class="btn btn-sm text-white"
                               style="background-color: #3ebbb1;">

                                <i class="bi bi-eye"></i> View

                            </a>

                            {{-- Edit Customer --}}

                            <a href="{{ route('customers.edit', $customer->CustomerID) }}"
                               class="btn btn-sm btn-outline-primary">

                                Edit

                            </a>

                            {{-- Delete Customer --}}

                            <form method="POST"
                                  action="{{ route('customers.destroy', $customer->CustomerID) }}"
                                  onsubmit="return confirm('Delete this customer?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="btn btn-sm btn-outline-danger">

                                    Delete

                                </button>

                            </form>

                        </div>

                    </td>

                </tr>

                @empty

                <tr>
                    <td colspan="6" class="text-center text-muted">
                        No customers found.
                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection