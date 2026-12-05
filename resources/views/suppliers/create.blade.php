@extends('layouts.app')

@section('title', 'Add Supplier')

@section('content')

<div class="mb-4">
    <h2 class="fw-bold">Add Supplier</h2>
    <p class="text-muted">
        Register a new pharmacy supplier
    </p>
</div>

<div class="card shadow-sm p-4">

    <form method="POST"
          action="{{ route('suppliers.store') }}">

        @csrf

        @include('suppliers.form')

    </form>

</div>

@endsection