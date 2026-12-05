@extends('layouts.app')

@section('title', 'Add Prescription')

@section('content')

<h2 class="fw-bold">Add Prescription</h2>

<p class="text-muted mb-4">
    Create a new customer prescription
</p>

@if($errors->any())

    <div class="alert alert-danger">

        @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach

    </div>

@endif

<form method="POST"
      action="{{ route('prescriptions.store') }}">

    @csrf

    <div class="card shadow-sm p-4 mb-4">

        <h5 class="fw-bold mb-4">
            Prescription Information
        </h5>

        <div class="row">

            <div class="col-md-4 mb-3">

                <label class="form-label">Customer *</label>

                <select name="CustomerID"
                        class="form-select"
                        required>

                    <option value="">Select Customer</option>

                    @foreach($customers as $customer)

                        <option value="{{ $customer->CustomerID }}"
                            @selected(old('CustomerID') == $customer->CustomerID)>

                            {{ $customer->CustomerName }}

                        </option>

                    @endforeach

                </select>

            </div>

            <div class="col-md-4 mb-3">

                <label class="form-label">Doctor *</label>

                <select name="DoctorID"
                        class="form-select"
                        required>

                    <option value="">Select Doctor</option>

                    @foreach($doctors as $doctor)

                        <option value="{{ $doctor->DoctorID }}"
                            @selected(old('DoctorID') == $doctor->DoctorID)>

                            {{ $doctor->DoctorName }}

                        </option>

                    @endforeach

                </select>

            </div>

            <div class="col-md-4 mb-3">

                <label class="form-label">
                    Prescription Date *
                </label>

                <input type="date"
                       name="PrescriptionDate"
                       class="form-control"
                       value="{{ old('PrescriptionDate', date('Y-m-d')) }}"
                       required>

            </div>

            <div class="col-12">

                <label class="form-label">Notes</label>

                <textarea name="Notes"
                          class="form-control"
                          rows="3">{{ old('Notes') }}</textarea>

            </div>

        </div>

    </div>

    <div class="card shadow-sm p-4 mb-4">

        <div class="d-flex justify-content-between mb-4">

            <h5 class="fw-bold">Prescribed Medicines</h5>

            <button type="button"
                    class="btn btn-primary btn-sm"
                    onclick="addMedicine()">

                <i class="bi bi-plus-lg"></i> Add Medicine

            </button>

        </div>

        <div class="table-responsive">

            <table class="table align-middle">

                <thead>
                    <tr>
                        <th>Medicine</th>
                        <th>Quantity</th>
                        <th>Dosage</th>
                        <th>Instructions</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody id="medicineRows">

                    @foreach(old('items', [[]]) as $index => $item)

                    <tr>

                        <td style="min-width:220px">

                            <select name="items[{{ $index }}][MedicineID]"
                                    class="form-select"
                                    required>

                                <option value="">
                                    Select Medicine
                                </option>

                                @foreach($medicines as $medicine)

                                    <option value="{{ $medicine->MedicineID }}"
                                        @selected(($item['MedicineID'] ?? '') == $medicine->MedicineID)>

                                        {{ $medicine->MedicineName }}

                                    </option>

                                @endforeach

                            </select>

                        </td>

                        <td>

                            <input type="number"
                                   name="items[{{ $index }}][Quantity]"
                                   class="form-control"
                                   min="1"
                                   value="{{ $item['Quantity'] ?? 1 }}"
                                   required>

                        </td>

                        <td>

                            <input type="text"
                                   name="items[{{ $index }}][Dosage]"
                                   class="form-control"
                                   value="{{ $item['Dosage'] ?? '' }}"
                                   placeholder="Prescribed dosage">

                        </td>

                        <td>

                            <input type="text"
                                   name="items[{{ $index }}][Instructions]"
                                   class="form-control"
                                   value="{{ $item['Instructions'] ?? '' }}"
                                   placeholder="Doctor's instructions">

                        </td>

                        <td>

                            <button type="button"
                                    class="btn btn-outline-danger"
                                    onclick="removeMedicine(this)">

                                <i class="bi bi-trash"></i>

                            </button>

                        </td>

                    </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    </div>

    <div class="d-flex justify-content-end gap-2">

        <a href="{{ route('prescriptions.index') }}"
           class="btn btn-secondary">

            Cancel

        </a>

        <button type="submit" class="btn btn-primary">

            <i class="bi bi-check-lg"></i> Save Prescription

        </button>

    </div>

</form>

<template id="medicineTemplate">

    <tr>

        <td style="min-width:220px">

            <select data-field="MedicineID"
                    class="form-select"
                    required>

                <option value="">Select Medicine</option>

                @foreach($medicines as $medicine)

                    <option value="{{ $medicine->MedicineID }}">
                        {{ $medicine->MedicineName }}
                    </option>

                @endforeach

            </select>

        </td>

        <td>
            <input type="number"
                   data-field="Quantity"
                   class="form-control"
                   value="1"
                   min="1"
                   required>
        </td>

        <td>
            <input type="text"
                   data-field="Dosage"
                   class="form-control"
                   placeholder="Prescribed dosage">
        </td>

        <td>
            <input type="text"
                   data-field="Instructions"
                   class="form-control"
                   placeholder="Doctor's instructions">
        </td>

        <td>
            <button type="button"
                    class="btn btn-outline-danger"
                    onclick="removeMedicine(this)">

                <i class="bi bi-trash"></i>

            </button>
        </td>

    </tr>

</template>

<script>

    let rowIndex = Math.max(
        -1,
        ...Array.from(
            document.querySelectorAll('#medicineRows select')
        ).map(select => Number(select.name.match(/\d+/)[0]))
    ) + 1;

    function addMedicine() {

        const template = document.getElementById('medicineTemplate');

        const row = template.content.cloneNode(true);

        row.querySelectorAll('[data-field]').forEach(input => {

            input.name = `items[${rowIndex}][${input.dataset.field}]`;

        });

        document.getElementById('medicineRows').appendChild(row);

        rowIndex++;
    }

    function removeMedicine(button) {

        const rows = document.querySelectorAll('#medicineRows tr');

        if (rows.length > 1) {

            button.closest('tr').remove();

        } else {

            alert('At least one medicine is required.');

        }
    }

</script>

@endsection