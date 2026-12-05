@extends('layouts.app')

@section('title', 'Edit User')

@section('content')

<h2 class="fw-bold">Edit User</h2>

<p class="text-muted">Update user information and permissions</p>

<div class="card shadow-sm p-4">

    <form action="{{ route('users.update', $user->UserID) }}"
          method="POST">

        @csrf
        @method('PUT')

        @include('users.form')

    </form>

</div>

@endsection