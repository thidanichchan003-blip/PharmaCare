
@extends('layouts.app')

@section('title', 'Units')

@section('content')

@php
    $user = auth()->user();

    $canManage = $user->hasRole('Admin')
        || $user->hasRole('Inventory Manager');
@endphp

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>

        <h2 class="fw-bold">Unit Management</h2>

        <p class="text-muted">
            {{ $canManage
                ? 'Manage medicine measurement units'
                : 'View medicine measurement units' }}
        </p>

    </div>

    @if($canManage)

        <a href="{{ route('units.create') }}"
           class="btn btn-primary">

            <i class="bi bi-plus-lg"></i> Add Unit

        </a>

    @endif

</div>

@if(session('success'))

    <div class="alert alert-success">
        {{ session('success') }}
    </div>

@endif

<div class="card shadow-sm p-4">

    <form action="{{ route('units.index') }}"
          method="GET"
          class="d-flex gap-2 mb-4">

        <input type="text"
               name="search"
               class="form-control"
               placeholder="Search unit..."
               value="{{ request('search') }}">

        <button class="btn btn-primary">

            <i class="bi bi-search me-1"></i>
            Search

        </button>

        <a href="{{ route('units.index') }}"
           class="btn btn-outline-secondary">

            Reset

        </a>

    </form>

    <div class="table-responsive">

        <table class="table table-hover align-middle">

            <thead>

                <tr>

                    <th>ID</th>
                    <th>Unit Name</th>
                    <th>Symbol</th>
                    <th>Description</th>
                    <th>Status</th>

                    @if($canManage)
                        <th>Actions</th>
                    @endif

                </tr>

            </thead>

            <tbody>

                @forelse($units as $unit)

                    <tr>

                        <td>{{ $unit->UnitID }}</td>

                        <td>{{ $unit->UnitName }}</td>

                        <td>{{ $unit->UnitSymbol }}</td>

                        <td>{{ $unit->Description ?? '-' }}</td>

                        <td>

                            @if($unit->IsActive)

                                <span class="badge bg-success">
                                    Active
                                </span>

                            @else

                                <span class="badge bg-secondary">
                                    Inactive
                                </span>

                            @endif

                        </td>

                        @if($canManage)

                            <td>

                                <div class="d-flex gap-2">

                                    <a href="{{ route('units.edit', $unit->UnitID) }}"
                                       class="btn btn-sm btn-outline-primary">

                                        Edit

                                    </a>

                                    @if($unit->IsActive)

                                        <form action="{{ route('units.destroy', $unit->UnitID) }}"
                                              method="POST">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-danger"
                                                    onclick="return confirm('Deactivate this unit?')">

                                                Deactivate

                                            </button>

                                        </form>

                                    @else

                                        <form action="{{ route('units.activate', $unit->UnitID) }}"
                                              method="POST">

                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-success">

                                                Activate

                                            </button>

                                        </form>

                                    @endif

                                </div>

                            </td>

                        @endif

                    </tr>

                @empty

                    <tr>

                        <td colspan="{{ $canManage ? 6 : 5 }}"
                            class="text-center text-muted py-4">

                            No units found.

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection
