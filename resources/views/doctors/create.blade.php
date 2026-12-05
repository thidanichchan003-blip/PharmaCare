@extends('layouts.app')

@section('title', 'Add Doctor')

@section('content')

<div class="mb-4">
    <h2 class="fw-bold">Add Doctor</h2>
    <p class="text-muted">Register a new doctor</p>
</div>

<div class="card shadow-sm p-4">

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('doctors.store') }}" method="POST">

        @csrf

        <div class="row">

            <div class="col-md-6 mb-3">
                <label class="form-label">Doctor Name *</label>
                <input type="text"
                       name="DoctorName"
                       class="form-control"
                       value="{{ old('DoctorName') }}"
                       required>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Specialization</label>
                <input type="text"
                       name="Specialization"
                       class="form-control"
                       value="{{ old('Specialization') }}">
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Phone</label>
                <input type="text"
                       name="Phone"
                       class="form-control"
                       value="{{ old('Phone') }}">
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Email</label>
                <input type="email"
                       name="Email"
                       class="form-control"
                       value="{{ old('Email') }}">
            </div>

        </div>

        <div class="mt-3">

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-lg"></i> Save Doctor
            </button>

            <a href="{{ route('doctors.index') }}"
               class="btn btn-outline-secondary">
                Cancel
            </a>

        </div>

    </form>

</div>

@endsection