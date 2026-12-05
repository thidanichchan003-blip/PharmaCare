@extends('layouts.app')

@section('title', 'Add User')

@section('content')

<h2 class="fw-bold">Add User</h2>

<p class="text-muted">Create a new system account</p>

<div class="card shadow-sm p-4">

    <form action="{{ route('users.store') }}" method="POST">

        @csrf

        @include('users.form')

    </form>

</div>

@endsection