@extends('layouts.app')

@section('title', 'Add Customer')

@section('content')

<h2 class="fw-bold">Add Customer</h2>

<p class="text-muted mb-4">
    Register a new pharmacy customer
</p>

<div class="card shadow-sm p-4">

    <form method="POST"
          action="{{ route('customers.store') }}">

        @csrf

        @include('customers.form')

    </form>

</div>

@endsection