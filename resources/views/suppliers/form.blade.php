@if($errors->any())
    <div class="alert alert-danger">
        @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

<div class="row g-3">

    <div class="col-md-6">
        <label class="form-label">Supplier Name *</label>

        <input type="text"
               name="SupplierName"
               class="form-control"
               value="{{ old('SupplierName', $supplier->SupplierName) }}"
               required>
    </div>

    <div class="col-md-6">
        <label class="form-label">Contact Person</label>

        <input type="text"
               name="ContactPerson"
               class="form-control"
               value="{{ old('ContactPerson', $supplier->ContactPerson) }}">
    </div>

    <div class="col-md-6">
        <label class="form-label">Phone</label>

        <input type="tel"
               name="Phone"
               class="form-control"
               value="{{ old('Phone', $supplier->Phone) }}">
    </div>

    <div class="col-md-6">
        <label class="form-label">Email</label>

        <input type="email"
               name="Email"
               class="form-control"
               value="{{ old('Email', $supplier->Email) }}">
    </div>

    <div class="col-12">
        <label class="form-label">Address</label>

        <textarea name="Address"
                  class="form-control"
                  rows="3">{{ old('Address', $supplier->Address) }}</textarea>
    </div>

    @if($supplier->exists)

    <div class="col-md-6">
        <label class="form-label">Status</label>

        <select name="Status" class="form-select" required>

            <option value="Active"
                @selected(old('Status', $supplier->Status) === 'Active')>
                Active
            </option>

            <option value="Inactive"
                @selected(old('Status', $supplier->Status) === 'Inactive')>
                Inactive
            </option>

        </select>
    </div>

    @endif

</div>

<div class="mt-4">

    <button type="submit" class="btn btn-primary">
        <i class="bi bi-check-lg"></i> Save Supplier
    </button>

    <a href="{{ route('suppliers.index') }}"
       class="btn btn-outline-secondary">
        Cancel
    </a>

</div>