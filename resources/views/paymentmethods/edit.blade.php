@extends('layouts.app')

@section('title', 'Edit Payment Method')

@section('content')

<div class="mb-4">

    <h2 class="fw-bold">Edit Payment Method</h2>

    <p class="text-muted">
        Update payment method information
    </p>

</div>

<div class="card shadow-sm p-4">

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('paymentmethods.update', $paymentMethod->PaymentMethodID) }}"
          method="POST">

        @csrf
        @method('PUT')

        <div class="mb-3">

            <label class="form-label">
                Method Name
            </label>

            <input type="text"
                   name="MethodName"
                   class="form-control"
                   value="{{ old('MethodName', $paymentMethod->MethodName) }}"
                   required>

        </div>

        <div class="mb-4">

            <label class="form-label">
                Description
            </label>

            <textarea name="Description"
                      class="form-control"
                      rows="4">{{ old('Description', $paymentMethod->Description) }}</textarea>

        </div>

        <button type="submit" class="btn btn-primary">

            <i class="bi bi-check-lg me-1"></i>
            Update Payment Method

        </button>

        <a href="{{ route('paymentmethods.index') }}"
           class="btn btn-outline-secondary">

            Cancel

        </a>

    </form>

</div>

@endsection