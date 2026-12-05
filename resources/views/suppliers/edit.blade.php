@extends('layouts.app')

@section('title', 'Edit Supplier')

@section('content')

<div class="mb-4">
    <h2 class="fw-bold">Edit Supplier</h2>
    <p class="text-muted">
        Update supplier information
    </p>
</div>

<div class="card shadow-sm p-4">

    <form method="POST"
          action="{{ route('suppliers.update', $supplier->SupplierID) }}">

        @csrf
        @method('PUT')

        @include('suppliers.form')

    </form>

</div>

@endsection