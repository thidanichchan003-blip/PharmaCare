@csrf

@if ($errors->any())
    <div class="alert alert-danger">
        @foreach ($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

<div class="row g-3">

    <div class="col-md-6">
        <label class="form-label">Medicine Code</label>
        <input type="text" name="MedicineCode"
            class="form-control"
            value="{{ old('MedicineCode', $medicine->MedicineCode ?? '') }}"
            required>
    </div>

    <div class="col-md-6">
        <label class="form-label">Medicine Name</label>
        <input type="text" name="MedicineName"
            class="form-control"
            value="{{ old('MedicineName', $medicine->MedicineName ?? '') }}"
            required>
    </div>

    <div class="col-md-6">
        <label class="form-label">Category</label>
        <select name="CategoryID" class="form-select" required>
            <option value="">Select Category</option>

            @foreach ($categories as $category)
                <option value="{{ $category->CategoryID }}"
                    @selected(old('CategoryID', $medicine->CategoryID ?? '') == $category->CategoryID)>
                    {{ $category->CategoryName }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-6">
        <label class="form-label">Unit</label>
        <select name="UnitID" class="form-select" required>
            <option value="">Select Unit</option>

            @foreach ($units as $unit)
                <option value="{{ $unit->UnitID }}"
                    @selected(old('UnitID', $medicine->UnitID ?? '') == $unit->UnitID)>
                    {{ $unit->UnitName }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-6">
        <label class="form-label">Generic Name</label>
        <input type="text" name="GenericName"
            class="form-control"
            value="{{ old('GenericName', $medicine->GenericName ?? '') }}">
    </div>

    <div class="col-md-6">
        <label class="form-label">Brand Name</label>
        <input type="text" name="BrandName"
            class="form-control"
            value="{{ old('BrandName', $medicine->BrandName ?? '') }}">
    </div>

    <div class="col-md-6">
        <label class="form-label">Purchase Price</label>
        <input type="number" step="0.01" min="0"
            name="PurchasePrice" class="form-control"
            value="{{ old('PurchasePrice', $medicine->PurchasePrice ?? '') }}"
            required>
    </div>

    <div class="col-md-6">
        <label class="form-label">Selling Price</label>
        <input type="number" step="0.01" min="0"
            name="SellingPrice" class="form-control"
            value="{{ old('SellingPrice', $medicine->SellingPrice ?? '') }}"
            required>
    </div>

    <div class="col-md-6">
        <label class="form-label">Barcode</label>
        <input type="text" name="Barcode"
            class="form-control"
            value="{{ old('Barcode', $medicine->Barcode ?? '') }}">
    </div>

    <div class="col-md-6">
        <label class="form-label">Reorder Level</label>
        <input type="number" name="ReorderLevel"
            class="form-control" min="0"
            value="{{ old('ReorderLevel', $medicine->ReorderLevel ?? 0) }}">
    </div>

    <div class="col-md-12">
        <label class="form-label">Description</label>
        <textarea name="Description"
            class="form-control"
            rows="3">{{ old('Description', $medicine->Description ?? '') }}</textarea>
    </div>

    <div class="col-md-6">
        <label class="form-label">Status</label>

        <select name="IsActive" class="form-select">
            <option value="1"
                @selected(old('IsActive', $medicine->IsActive ?? 1) == 1)>
                Active
            </option>

            <option value="0"
                @selected(old('IsActive', $medicine->IsActive ?? 1) == 0)>
                Inactive
            </option>
        </select>
    </div>

</div>

<div class="mt-4">
    <button type="submit"
        class="btn text-white"
        style="background-color: #3ebbb1;">
        Save Medicine
    </button>

    <a href="{{ route('medicines.index') }}"
        class="btn btn-secondary">
        Cancel
    </a>
</div>