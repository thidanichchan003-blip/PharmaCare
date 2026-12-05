@extends('layouts.app')

@section('title', 'Add Medicine')

@section('content')

<h2 class="fw-bold">Add Medicine</h2>

<p class="text-muted">Register a new medicine</p>

<div class="card border-0 shadow-sm p-4">

    <form action="{{ route('medicines.store') }}"
        method="POST">

        @include('medicines.form')

    </form>

</div>

@endsection