@extends('layouts.app')

@section('title', 'Add Unit')

@section('content')

<div class="mb-4">
    <h2 class="fw-bold">Add Unit</h2>
    <p class="text-muted">
        Create a new medicine measurement unit
    </p>
</div>

<div class="card shadow-sm p-4">

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('units.store') }}"
          method="POST">

        @csrf

        <div class="row">

            <div class="col-md-6 mb-3">

                <label class="form-label">
                    Unit Name
                </label>

                <input type="text"
                       name="UnitName"
                       class="form-control"
                       placeholder="Example: Tablet"
                       value="{{ old('UnitName') }}"
                       required>

            </div>

            <div class="col-md-6 mb-3">

                <label class="form-label">
                    Unit Symbol
                </label>

                <input type="text"
                       name="UnitSymbol"
                       class="form-control"
                       placeholder="Example: tab"
                       value="{{ old('UnitSymbol') }}"
                       required>

            </div>

        </div>

        <div class="mb-4">

            <label class="form-label">
                Description
            </label>

            <textarea name="Description"
                      class="form-control"
                      rows="4"
                      placeholder="Enter unit description">{{ old('Description') }}</textarea>

        </div>

        <button type="submit" class="btn btn-primary">
            <i class="bi bi-check-lg me-1"></i>
            Save Unit
        </button>

        <a href="{{ route('units.index') }}"
           class="btn btn-outline-secondary">
            Cancel
        </a>

    </form>

</div>

@endsection