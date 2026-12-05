@extends('layouts.app')

@section('title', 'Users')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold">User Management</h2>
        <p class="text-muted">
            Manage system users and access permissions
        </p>
    </div>

    <a href="{{ route('users.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Add User
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

<div class="card shadow-sm p-4">

    <form method="GET" action="{{ route('users.index') }}"
          class="d-flex gap-2 mb-4">

        <input type="text"
               name="search"
               class="form-control"
               placeholder="Search user..."
               value="{{ $search }}">

        <button class="btn btn-primary">Search</button>

        <a href="{{ route('users.index') }}"
           class="btn btn-outline-secondary">Reset</a>
    </form>

    <div class="table-responsive">
        <table class="table align-middle">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Username</th>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($users as $user)
                    <tr>
                        <td>{{ $user->UserID }}</td>
                        <td>{{ $user->Username }}</td>
                        <td>{{ $user->FullName }}</td>
                        <td>{{ $user->Email ?? '-' }}</td>
                        <td>{{ $user->Phone ?? '-' }}</td>

                        <td>
                            @foreach($user->roles as $role)
                                <span class="badge bg-info text-dark">
                                    {{ $role->RoleName }}
                                </span>
                            @endforeach
                        </td>

                        <td>
                            @if($user->Status)
                                <span class="badge bg-success">
                                    Active
                                </span>
                            @else
                                <span class="badge bg-secondary">
                                    Inactive
                                </span>
                            @endif
                        </td>

                        <td class="text-nowrap">

                            <a href="{{ route('users.edit', $user->UserID) }}"
                               class="btn btn-sm btn-outline-primary">
                                Edit
                            </a>

                            @if($user->Status && $user->UserID != auth()->id())

                                <form action="{{ route('users.destroy', $user->UserID) }}"
                                      method="POST"
                                      class="d-inline">

                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-sm btn-outline-danger"
                                        onclick="return confirm('Deactivate this user?')">
                                        Deactivate
                                    </button>

                                </form>

                            @endif

                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted">
                            No users found.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>
</div>

@endsection