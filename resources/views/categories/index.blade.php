
@extends('layouts.app')

@section('title', 'Categories')

@section('content')

@php
    $user = auth()->user();

    $canManage = $user->hasRole('Admin')
        || $user->hasRole('Inventory Manager');
@endphp

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h2 class="fw-bold">Category Management</h2>

        <p class="text-muted">
            {{ $canManage
                ? 'Manage medicine categories and classifications'
                : 'View medicine categories and classifications' }}
        </p>
    </div>

    @if($canManage)

        <a href="{{ route('categories.create') }}"
           class="btn btn-primary">

            <i class="bi bi-plus-lg"></i> Add Category

        </a>

    @endif

</div>

@if(session('success'))

    <div class="alert alert-success">
        {{ session('success') }}
    </div>

@endif

<div class="card shadow-sm">

    <div class="card-body p-4">

        <form action="{{ route('categories.index') }}"
              method="GET"
              class="d-flex gap-2 mb-4">

            <input type="text"
                   name="search"
                   class="form-control"
                   placeholder="Search category..."
                   value="{{ request('search') }}">

            <button class="btn btn-primary">

                <i class="bi bi-search"></i> Search

            </button>

            <a href="{{ route('categories.index') }}"
               class="btn btn-outline-secondary">

                Reset

            </a>

        </form>

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead>

                    <tr>
                        <th>ID</th>
                        <th>Category Name</th>
                        <th>Description</th>
                        <th>Created Date</th>
                        <th>Status</th>

                        @if($canManage)
                            <th>Actions</th>
                        @endif

                    </tr>

                </thead>

                <tbody>

                    @forelse($categories as $category)

                        <tr>

                            <td>
                                {{ $category->CategoryID }}
                            </td>

                            <td>
                                {{ $category->CategoryName }}
                            </td>

                            <td>
                                {{ $category->Description ?? '-' }}
                            </td>

                            <td>
                                {{ $category->CreatedAt?->format('d M Y') ?? '-' }}
                            </td>

                            <td>

                                @if($category->IsActive)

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

                                        <a href="{{ route('categories.edit', $category->CategoryID) }}"
                                           class="btn btn-sm btn-outline-primary">

                                            Edit

                                        </a>

                                        @if($category->IsActive)

                                            <form action="{{ route('categories.destroy', $category->CategoryID) }}"
                                                  method="POST">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="btn btn-sm btn-outline-danger"
                                                        onclick="return confirm('Deactivate this category?')">

                                                    Deactivate

                                                </button>

                                            </form>

                                        @else

                                            <form action="{{ route('categories.activate', $category->CategoryID) }}"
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

                                No categories found.

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection
