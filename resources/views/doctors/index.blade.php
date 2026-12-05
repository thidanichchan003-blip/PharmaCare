@extends('layouts.app')

@section('title', 'Doctors')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold">Doctor Management</h2>
        <p class="text-muted">
            Manage doctors and medical specialists
        </p>
    </div>

    <a href="{{ route('doctors.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Add Doctor
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="card shadow-sm p-4">

    <form action="{{ route('doctors.index') }}"
          method="GET" class="d-flex gap-2 mb-4">

        <input type="text"
               name="search"
               class="form-control"
               placeholder="Search doctor..."
               value="{{ $search ?? '' }}">

        <button class="btn btn-primary">Search</button>

        <a href="{{ route('doctors.index') }}"
           class="btn btn-outline-secondary">
            Reset
        </a>

    </form>

    <div class="table-responsive">

        <table class="table align-middle">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Doctor Name</th>
                    <th>Specialization</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                @forelse($doctors as $doctor)

                <tr>
                    <td>{{ $doctor->DoctorID }}</td>
                    <td>{{ $doctor->DoctorName }}</td>
                    <td>{{ $doctor->Specialization ?? '-' }}</td>
                    <td>{{ $doctor->Phone ?? '-' }}</td>
                    <td>{{ $doctor->Email ?? '-' }}</td>

                    <td>
                        @if($doctor->Status == 'Active')
                            <span class="badge bg-success">
                                Active
                            </span>
                        @else
                            <span class="badge bg-secondary">
                                Inactive
                            </span>
                        @endif
                    </td>

                    <td>
                        <div class="d-flex gap-2">

                            <a href="{{ route('doctors.edit', $doctor->DoctorID) }}"
                               class="btn btn-sm btn-outline-primary">
                                Edit
                            </a>

                            <form action="{{ route('doctors.destroy', $doctor->DoctorID) }}"
                                  method="POST">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                    class="btn btn-sm {{ $doctor->Status == 'Active' ? 'btn-outline-danger' : 'btn-outline-success' }}"
                                    onclick="return confirm('Change doctor status?')">

                                    {{ $doctor->Status == 'Active' ? 'Deactivate' : 'Activate' }}

                                </button>

                            </form>

                        </div>
                    </td>
                </tr>

                @empty

                <tr>
                    <td colspan="7" class="text-center text-muted py-4">
                        No doctors found.
                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection