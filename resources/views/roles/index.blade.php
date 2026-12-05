@extends('layouts.app')

@section('title', 'Roles')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold">Role Management</h2>
        <p class="text-muted">
            Manage system roles and access permissions
        </p>
    </div>

    <button class="btn btn-primary"
            data-bs-toggle="modal"
            data-bs-target="#addRoleModal">
        <i class="bi bi-plus-lg"></i> Add Role
    </button>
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

@if($errors->any())
    <div class="alert alert-danger">
        @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

<div class="card shadow-sm p-4">

    <div class="table-responsive">

        <table class="table align-middle">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Role Name</th>
                    <th>Description</th>
                    <th>Total Users</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                @forelse($roles as $role)

                    <tr>
                        <td>{{ $role->RoleID }}</td>

                        <td>{{ $role->RoleName }}</td>

                        <td>{{ $role->Description ?? '-' }}</td>

                        <td>{{ $role->users_count }}</td>

                        <td>
                            @if($role->IsActive)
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

                            @if($role->RoleName !== 'Admin')

                                <button class="btn btn-sm btn-outline-primary"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editRole{{ $role->RoleID }}">
                                    Edit
                                </button>

                                @if($role->IsActive)
                                    <form method="POST"
                                          action="{{ route('roles.destroy', $role->RoleID) }}"
                                          class="d-inline">

                                        @csrf
                                        @method('DELETE')

                                        <button class="btn btn-sm btn-outline-danger"
                                                onclick="return confirm('Deactivate this role?')">
                                            Deactivate
                                        </button>

                                    </form>
                                @endif

                            @else
                                <span class="text-muted">
                                    <i class="bi bi-shield-lock"></i>
                                    Protected
                                </span>
                            @endif

                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="6" class="text-center text-muted">
                            No roles found.
                        </td>
                    </tr>

                @endforelse

            </tbody>
        </table>

    </div>
</div>

{{-- Add Role Modal --}}

<div class="modal fade" id="addRoleModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <form method="POST" action="{{ route('roles.store') }}">

                @csrf

                <div class="modal-header">
                    <h5 class="modal-title">Add Role</h5>
                    <button type="button" class="btn-close"
                            data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label class="form-label">Role Name</label>
                        <input type="text"
                               name="RoleName"
                               class="form-control"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="Description"
                                  class="form-control"
                                  rows="3"></textarea>
                    </div>

                </div>

                <div class="modal-footer">

                    <button type="button"
                            class="btn btn-outline-secondary"
                            data-bs-dismiss="modal">
                        Cancel
                    </button>

                    <button type="submit" class="btn btn-primary">
                        Save Role
                    </button>

                </div>

            </form>
        </div>
    </div>
</div>

{{-- Edit Role Modals --}}

@foreach($roles as $role)

    @if($role->RoleName !== 'Admin')

        <div class="modal fade"
             id="editRole{{ $role->RoleID }}"
             tabindex="-1">

            <div class="modal-dialog">
                <div class="modal-content">

                    <form method="POST"
                          action="{{ route('roles.update', $role->RoleID) }}">

                        @csrf
                        @method('PUT')

                        <div class="modal-header">
                            <h5 class="modal-title">Edit Role</h5>

                            <button type="button"
                                    class="btn-close"
                                    data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body">

                            <div class="mb-3">
                                <label class="form-label">Role Name</label>

                                <input type="text"
                                       name="RoleName"
                                       class="form-control"
                                       value="{{ $role->RoleName }}"
                                       required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Description</label>

                                <textarea name="Description"
                                          class="form-control"
                                          rows="3">{{ $role->Description }}</textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Status</label>

                                <select name="IsActive" class="form-select">

                                    <option value="1"
                                        @selected($role->IsActive == 1)>
                                        Active
                                    </option>

                                    <option value="0"
                                        @selected($role->IsActive == 0)>
                                        Inactive
                                    </option>

                                </select>
                            </div>

                        </div>

                        <div class="modal-footer">

                            <button type="button"
                                    class="btn btn-outline-secondary"
                                    data-bs-dismiss="modal">
                                Cancel
                            </button>

                            <button class="btn btn-primary">
                                Update Role
                            </button>

                        </div>

                    </form>
                </div>
            </div>
        </div>

    @endif

@endforeach

@endsection