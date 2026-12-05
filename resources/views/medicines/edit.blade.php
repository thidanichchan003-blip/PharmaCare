@extends('layouts.app')

@section('title', 'Edit Medicine')

@section('content')

<h2 class="fw-bold">Edit Medicine</h2>

<p class="text-muted">Update medicine information</p>

<div class="card border-0 shadow-sm p-4">

    <form action="{{ route('medicines.update', $medicine->MedicineID) }}"
        method="POST">

        @method('PUT')

        @include('medicines.form')

    </form>

</div>

@endsection