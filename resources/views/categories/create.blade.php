@extends('layouts.app')

@section('title', 'Add Category')

@section('content')

<div class="mb-4">
    <h2 class="fw-bold">Add Category</h2>

    <p class="text-muted">
        Create a new medicine category
    </p>
</div>

<div class="card shadow-sm">

    <div class="card-body p-4">

        @if($errors->any())
            <div class="alert alert-danger">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('categories.store') }}"
              method="POST">

            @csrf

            <div class="mb-3">

                <label class="form-label">
                    Category Name
                    <span class="text-danger">*</span>
                </label>

                <input type="text"
                       name="CategoryName"
                       class="form-control"
                       value="{{ old('CategoryName') }}"
                       placeholder="Enter category name"
                       maxlength="100"
                       required>

            </div>

            <div class="mb-4">

                <label class="form-label">
                    Description
                </label>

                <textarea name="Description"
                          class="form-control"
                          rows="4"
                          placeholder="Enter category description">{{ old('Description') }}</textarea>

            </div>

            <button type="submit"
                    class="btn btn-primary">

                <i class="bi bi-check-lg me-1"></i>
                Save Category

            </button>

            <a href="{{ route('categories.index') }}"
               class="btn btn-outline-secondary">
                Cancel
            </a>

        </form>

    </div>

</div>

@endsection