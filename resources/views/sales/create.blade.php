@extends('layouts.app')

@section('title', 'New Sale')

@section('content')

<h2 class="fw-bold">New Sale</h2>

<p class="text-muted mb-4">
    Create a new pharmacy sales transaction
</p>

@if($errors->any())

    <div class="alert alert-danger">

        @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach

    </div>

@endif

<div class="card shadow-sm p-4">

    <form method="POST" action="{{ route('sales.store') }}">

        @csrf

        <div class="mb-4">

            <label class="form-label">Customer</label>

            <select name="CustomerID" class="form-select">

                <option value="">Walk-in Customer</option>

                @foreach($customers as $customer)

                    <option value="{{ $customer->CustomerID }}">

                        {{ $customer->CustomerName }}

                    </option>

                @endforeach

            </select>

        </div>

        <h5 class="fw-bold mb-3">Sale Items</h5>

        <div class="table-responsive">

            <table class="table align-middle">

                <thead>

                    <tr>
                        <th>Medicine / Batch</th>
                        <th>Available Stock</th>
                        <th>Quantity</th>
                        <th>Unit Price</th>
                        <th>Subtotal</th>
                        <th>Action</th>
                    </tr>

                </thead>

                <tbody id="saleItems">

                    <tr class="sale-row">

                        <td>

                            <select name="items[0][BatchID]"
                                    class="form-select batch"
                                    required>

                                <option value="">Select Medicine</option>

                                @foreach($batches as $batch)

                                    <option
                                        value="{{ $batch->BatchID }}"
                                        data-price="{{ $batch->SellingPrice }}"
                                        data-stock="{{ $batch->QuantityAvailable }}">

                                        {{ $batch->MedicineName }}
                                        - {{ $batch->BatchNumber }}

                                    </option>

                                @endforeach

                            </select>

                        </td>

                        <td class="stock">0</td>

                        <td>

                            <input type="number"
                                   name="items[0][Quantity]"
                                   class="form-control quantity"
                                   min="1"
                                   value="1"
                                   required>

                        </td>

                        <td class="price">0.00</td>

                        <td class="subtotal">0.00</td>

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

        <div class="row justify-content-end mt-4">

            <div class="col-md-4">

                <div class="d-flex justify-content-between mb-3">

                    <strong>Subtotal:</strong>

                    <span id="subtotal">0.00</span>

                </div>

                <label class="form-label">Discount Amount</label>

                <input type="number"
                       name="DiscountAmount"
                       id="discount"
                       class="form-control mb-3"
                       min="0"
                       step="0.01"
                       value="0">

                <hr>

                <div class="d-flex justify-content-between">

                    <h5>Total Amount:</h5>

                    <h5 id="grandTotal">0.00</h5>

                </div>

            </div>

        </div>

        <hr>

        <div class="d-flex justify-content-end gap-2">

            <a href="{{ route('sales.index') }}"
               class="btn btn-secondary">

                Cancel

            </a>

            <button type="submit" class="btn btn-primary">

                <i class="bi bi-check-lg"></i> Save Sale

            </button>

        </div>

    </form>

</div>

<script>

    const items = document.getElementById('saleItems');

    let rowIndex = 1;

    function calculateTotal() {

        let subtotal = 0;

        document.querySelectorAll('.sale-row').forEach(row => {

            const batch = row.querySelector('.batch');

            const option = batch.selectedOptions[0];

            const price = Number(option.dataset.price || 0);

            const stock = Number(option.dataset.stock || 0);

            const quantityInput = row.querySelector('.quantity');

            const quantity = Number(quantityInput.value || 0);

            quantityInput.max = stock;

            row.querySelector('.stock').textContent = stock;

            row.querySelector('.price').textContent =
                price.toFixed(2);

            const lineTotal = price * quantity;

            row.querySelector('.subtotal').textContent =
                lineTotal.toFixed(2);

            subtotal += lineTotal;
        });

        const discountInput = document.getElementById('discount');

        discountInput.max = subtotal.toFixed(2);

        const discount = Number(discountInput.value || 0);

        document.getElementById('subtotal').textContent =
            subtotal.toFixed(2);

        document.getElementById('grandTotal').textContent =
            Math.max(0, subtotal - discount).toFixed(2);
    }

    document.getElementById('addRow').addEventListener('click', () => {

        const row = items.querySelector('.sale-row').cloneNode(true);

        const batch = row.querySelector('.batch');

        const quantity = row.querySelector('.quantity');

        batch.name = `items[${rowIndex}][BatchID]`;

        quantity.name = `items[${rowIndex}][Quantity]`;

        batch.value = '';

        quantity.value = 1;

        rowIndex++;

        items.appendChild(row);

        calculateTotal();
    });

    items.addEventListener('change', calculateTotal);

    items.addEventListener('input', calculateTotal);

    document.getElementById('discount')
        .addEventListener('input', calculateTotal);

    items.addEventListener('click', event => {

        const button = event.target.closest('.remove-row');

        if (button && items.children.length > 1) {

            button.closest('.sale-row').remove();

            calculateTotal();
        }
    });

    calculateTotal();

</script>

@endsection