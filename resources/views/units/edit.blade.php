@extends('layouts.app')

@section('title', 'Edit Unit')

@section('content')

<div class="mb-4">
    <h2 class="fw-bold">Edit Unit</h2>
    <p class="text-muted">
        Update medicine measurement unit information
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

    <form action="{{ route('units.update', $unit->UnitID) }}"
          method="POST">

        @csrf
        @method('PUT')

        <div class="row">

            <div class="col-md-6 mb-3">

                <label class="form-label">
                    Unit Name
                </label>

                <input type="text"
                       name="UnitName"
                       class="form-control"
                       value="{{ old('UnitName', $unit->UnitName) }}"
                       required>

            </div>

            <div class="col-md-6 mb-3">

                <label class="form-label">
                    Unit Symbol
                </label>

                <input type="text"
                       name="UnitSymbol"
                       class="form-control"
                       value="{{ old('UnitSymbol', $unit->UnitSymbol) }}"
                       required>

            </div>

        </div>

        <div class="mb-4">

            <label class="form-label">
                Description
            </label>

            <textarea name="Description"
                      class="form-control"
                      rows="4">{{ old('Description', $unit->Description) }}</textarea>

        </div>

        <button type="submit" class="btn btn-primary">
            <i class="bi bi-check-lg me-1"></i>
            Update Unit
        </button>

        <a href="{{ route('units.index') }}"
           class="btn btn-outline-secondary">
            Cancel
        </a>

    </form>

</div>

@endsection