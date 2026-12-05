@extends('layouts.app')

@section('title', 'Add Purchase')

@section('content')

<h2 class="fw-bold">Add Purchase</h2>

<p class="text-muted mb-4">
    Create a new pharmacy purchase order
</p>

@if($errors->any())
    <div class="alert alert-danger">
        @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

<div class="card shadow-sm p-4">

    <form action="{{ route('purchases.store') }}" method="POST">

        @csrf

        <div class="row mb-4">

            <div class="col-md-6">

                <label class="form-label">Supplier</label>

                <select name="SupplierID"
                        class="form-select" required>

                    <option value="">Select Supplier</option>

                    @foreach($suppliers as $supplier)

                        <option value="{{ $supplier->SupplierID }}">
                            {{ $supplier->SupplierName }}
                        </option>

                    @endforeach

                </select>

            </div>

            <div class="col-md-6">

                <label class="form-label">Purchase Date</label>

                <input type="date"
                       name="PurchaseDate"
                       class="form-control"
                       value="{{ date('Y-m-d') }}"
                       required>

            </div>

        </div>

        <h5 class="fw-bold mb-3">Purchase Items</h5>

        <div class="table-responsive">

            <table class="table align-middle">

                <thead>
                    <tr>
                        <th>Medicine</th>
                        <th>Quantity</th>
                        <th>Unit Cost</th>
                        <th>Subtotal</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody id="purchaseItems">

                    <tr class="purchase-row">

                        <td>
                            <select name="MedicineID[]"
                                    class="form-select medicine"
                                    required>

                                <option value="">Select Medicine</option>

                                @foreach($medicines as $medicine)

                                    <option
                                        value="{{ $medicine->MedicineID }}"
                                        data-price="{{ $medicine->PurchasePrice }}">

                                        {{ $medicine->MedicineName }}

                                    </option>

                                @endforeach

                            </select>
                        </td>

                        <td>
                            <input type="number"
                                   name="Quantity[]"
                                   class="form-control quantity"
                                   min="1"
                                   value="1"
                                   required>
                        </td>

                        <td>
                            <input type="number"
                                   name="UnitCost[]"
                                   class="form-control cost"
                                   min="0"
                                   step="0.01"
                                   value="0"
                                   required>
                        </td>

                        <td>
                            <span class="subtotal">0.00</span>
                        </td>

                        <td>
                            <button type="button"
                                    class="btn btn-outline-danger remove-row">

                                <i class="bi bi-trash"></i>

                            </button>
                        </td>

                    </tr>

                </tbody>

            </table>

        </div>

        <button type="button"
                id="addRow"
                class="btn btn-outline-secondary">

            <i class="bi bi-plus-lg"></i> Add Item

        </button>

        <div class="text-end mt-4">

            <h4>
                Total Amount:
                <span id="grandTotal">0.00</span>
            </h4>

        </div>

        <hr>

        <div class="d-flex justify-content-end gap-2">

            <a href="{{ route('purchases.index') }}"
               class="btn btn-secondary">

                Cancel

            </a>

            <button type="submit" class="btn btn-primary">

                <i class="bi bi-check-lg"></i> Save Purchase

            </button>

        </div>

    </form>

</div>

<script>

    const items = document.getElementById('purchaseItems');

    function calculateTotal() {

        let total = 0;

        document.querySelectorAll('.purchase-row').forEach(row => {

            const quantity =
                parseFloat(row.querySelector('.quantity').value) || 0;

            const cost =
                parseFloat(row.querySelector('.cost').value) || 0;

            const subtotal = quantity * cost;

            row.querySelector('.subtotal').textContent =
                subtotal.toFixed(2);

            total += subtotal;
        });

        document.getElementById('grandTotal').textContent =
            total.toFixed(2);
    }

    document.getElementById('addRow').addEventListener('click', () => {

        const row = items.querySelector('.purchase-row').cloneNode(true);

        row.querySelector('.medicine').value = '';
        row.querySelector('.quantity').value = 1;
        row.querySelector('.cost').value = 0;
        row.querySelector('.subtotal').textContent = '0.00';

        items.appendChild(row);

        calculateTotal();
    });

    items.addEventListener('change', event => {

        if (event.target.classList.contains('medicine')) {

            const option = event.target.selectedOptions[0];

            const row = event.target.closest('.purchase-row');

            row.querySelector('.cost').value =
                option.dataset.price || 0;
        }

        calculateTotal();
    });

    items.addEventListener('input', calculateTotal);

    items.addEventListener('click', event => {

        const button = event.target.closest('.remove-row');

        if (button && items.children.length > 1) {

            button.closest('.purchase-row').remove();

            calculateTotal();
        }
    });

    calculateTotal();

</script>

@endsection