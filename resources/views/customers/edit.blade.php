@extends('layouts.app')

@section('title', 'Edit Customer')

@section('content')

<h2 class="fw-bold">Edit Customer</h2>

<p class="text-muted mb-4">
    Update customer information
</p>

<div class="card shadow-sm p-4">

    <form method="POST"
          action="{{ route('customers.update', $customer->CustomerID) }}">

        @csrf
        @method('PUT')

        @include('customers.form')

    </form>

</div>

@endsection