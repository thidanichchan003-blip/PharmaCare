@extends('layouts.app')

@section('title', 'New Sale')

@section('content')

@php
    $isPrescription = isset($prescription) && $prescription !== null;
@endphp

<style>
    #saleItems .batch {
        min-width: 150px;
        color: #212529 !important;
        background-color: #ffffff !important;
    }

    #saleItems .batch option {
        color: #212529 !important;
        background-color: #ffffff !important;
    }

    #saleItems .quantity {
        min-width: 80px;
    }

    .sale-summary {
        background: #f5fbfa;
        border-radius: 8px;
        padding: 20px;
    }
</style>

<h2 class="fw-bold">
    {{ $isPrescription ? 'Process Prescription' : 'New Sale' }}
</h2>

<p class="text-muted mb-4">
    {{ $isPrescription
        ? 'Dispense prescribed medicines'
        : 'Create a new pharmacy sales transaction' }}
</p>

@if($errors->any())
    <div class="alert alert-danger">
        @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

<div class="card shadow-sm p-4">

    <form method="POST"
          action="{{ route('sales.store') }}"
          id="saleForm">

        @csrf

        @if($isPrescription)

            {{-- Prescription Information --}}

            <input type="hidden"
                   name="PrescriptionID"
                   value="{{ $prescription->PrescriptionID }}">

            <input type="hidden"
                   name="CustomerID"
                   value="{{ $prescription->CustomerID }}">

            <div class="border rounded-3 p-4 mb-4"
                 style="background:#f0faf9">

                <h5 class="fw-bold mb-3"
                    style="color:#258e87">

                    <i class="bi bi-clipboard-check"></i>

                    Prescription #{{ $prescription->PrescriptionID }}

                </h5>

                <div class="row">

                    <div class="col-md-4 mb-3">

                        <label class="text-muted">Customer</label>

                        <h5>
                            {{ $prescription->customer->CustomerName ?? '-' }}
                        </h5>

                    </div>

                    <div class="col-md-4 mb-3">

                        <label class="text-muted">Doctor</label>

                        <h5>
                            {{ $prescription->doctor->DoctorName ?? '-' }}
                        </h5>

                    </div>

                    <div class="col-md-4 mb-3">

                        <label class="text-muted">Status</label>

                        <div>

                            <span class="badge {{ $prescription->Status == 'Partial'
                                ? 'bg-info text-dark'
                                : 'bg-warning text-dark' }}">

                                {{ $prescription->Status }}

                            </span>

                        </div>

                    </div>

                </div>

                <small class="text-muted">

                    The customer is automatically selected from
                    this prescription.

                </small>

            </div>

        @else

            {{-- Normal Customer Information --}}

            <div class="border rounded-3 p-3 mb-4"
                 style="background:#f5fbfa">

                <div class="d-flex justify-content-between
                            align-items-center mb-3">

                    <h5 class="fw-bold mb-0"
                        style="color:#3ebbb1">

                        <i class="bi bi-person-circle"></i>
                        Customer Information

                    </h5>

                    <button type="button"
                            class="btn btn-primary btn-sm"
                            data-bs-toggle="modal"
                            data-bs-target="#customerModal">

                        <i class="bi bi-plus-lg"></i>
                        New Customer

                    </button>

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Search Customer
                    </label>

                    <div class="input-group">

                        <span class="input-group-text bg-white">
                            <i class="bi bi-search"></i>
                        </span>

                        <input type="text"
                               id="customerSearch"
                               class="form-control"
                               placeholder="Enter customer name or phone number">

                    </div>

                </div>

                <div class="mb-2">

                    <label class="form-label">
                        Select Customer
                    </label>

                    <select name="CustomerID"
                            id="CustomerID"
                            class="form-select">

                        <option value="">
                            Walk-in Customer
                        </option>

                        @foreach($customers as $customer)

                            <option value="{{ $customer->CustomerID }}"
                                @selected(old('CustomerID') == $customer->CustomerID)>

                                {{ $customer->CustomerName }}
                                - {{ $customer->Phone ?? 'No phone' }}

                            </option>

                        @endforeach

                    </select>

                </div>

                <small id="customerMessage" class="text-muted">

                    Select an existing customer or continue as walk-in.

                </small>

            </div>

        @endif


        {{-- Sale Items --}}

        <h5 class="fw-bold mb-3">

            {{ $isPrescription
                ? 'Prescribed Medicines'
                : 'Sale Items' }}

        </h5>

        @if($isPrescription)

            <div class="alert alert-info">

                <i class="bi bi-info-circle"></i>

                Available batches and quantities are automatically
                selected. Review the medicines before dispensing.

            </div>

        @endif

        <div class="table-responsive">

            <table class="table align-middle">

                <thead>

                    <tr>

                        @if($isPrescription)

                            <th>Dispense</th>
                            <th>Prescribed Medicine</th>
                            <th>Remaining</th>

                        @endif

                        <th>Medicine / Batch</th>
                        <th>Available Stock</th>
                        <th>Quantity</th>
                        <th>Unit Price</th>
                        <th>Subtotal</th>

                        @unless($isPrescription)

                            <th>Action</th>

                        @endunless

                    </tr>

                </thead>

                <tbody id="saleItems">

                    @if($isPrescription)

                        {{-- Prescription Sale Items --}}

                        @foreach($prescriptionItems as $index => $item)

                            @php

                                $availableBatches = $batches
                                    ->where('MedicineID', $item['MedicineID'])
                                    ->sortBy('ExpiryDate');

                                $hasStock = $availableBatches->isNotEmpty();

                                $defaultBatch = $availableBatches->first();

                                $oldItems = collect(old('items', []));

                                $oldItem = $oldItems->firstWhere(
                                    'PrescriptionDetailID',
                                    $item['PrescriptionDetailID']
                                );

                                $selectedBatchId = $oldItem['BatchID']
                                    ?? $defaultBatch?->BatchID;

                                $selectedBatch = $availableBatches
                                    ->firstWhere('BatchID', $selectedBatchId);

                                if (!$selectedBatch) {
                                    $selectedBatch = $defaultBatch;
                                    $selectedBatchId = $defaultBatch?->BatchID;
                                }

                                $defaultQuantity = min(
                                    $item['RemainingQuantity'],
                                    $selectedBatch?->QuantityAvailable ?? 0
                                );

                                $checked = $hasStock &&
                                    (!session()->hasOldInput() || $oldItem);

                            @endphp

                            <tr class="sale-row"
                                data-remaining="{{ $item['RemainingQuantity'] }}">

                                <td>

                                    <input type="checkbox"
                                           class="form-check-input dispense-check"
                                           @checked($checked)
                                           @disabled(!$hasStock)>

                                    <input type="hidden"
                                           class="prescription-detail"
                                           name="items[{{ $index }}][PrescriptionDetailID]"
                                           value="{{ $item['PrescriptionDetailID'] }}"
                                           @disabled(!$checked)>

                                </td>

                                <td>

                                    <strong>
                                        {{ $item['MedicineName'] }}
                                    </strong>

                                    <div class="small text-muted">

                                        Dosage:
                                        {{ $item['Dosage'] ?? '-' }}

                                    </div>

                                    <div class="small text-muted">

                                        {{ $item['Instructions'] ?? '' }}

                                    </div>

                                </td>

                                <td>

                                    <span class="badge bg-warning text-dark">

                                        {{ $item['RemainingQuantity'] }}

                                    </span>

                                </td>

                                <td>

                                    <select name="items[{{ $index }}][BatchID]"
                                            class="form-select batch"
                                            required
                                            @disabled(!$checked)>

                                        <option value="">

                                            {{ $hasStock
                                                ? 'Select Batch'
                                                : 'No Available Stock' }}

                                        </option>

                                        @foreach($availableBatches as $batch)

                                            <option
                                                value="{{ $batch->BatchID }}"
                                                data-price="{{ $batch->SellingPrice }}"
                                                data-stock="{{ $batch->QuantityAvailable }}"
                                                @selected($selectedBatchId == $batch->BatchID)>

                                                {{ trim($batch->BatchNumber ?? '')
                                                    ?: 'Batch #' . $batch->BatchID }}

                                                

                                            </option>

                                        @endforeach

                                    </select>

                                    @unless($hasStock)

                                        <small class="text-danger">
                                            Medicine unavailable
                                        </small>

                                    @endunless

                                </td>

                                <td class="stock">0</td>

                                <td>

                                    <input type="number"
                                           name="items[{{ $index }}][Quantity]"
                                           class="form-control quantity"
                                           min="1"
                                           max="{{ $item['RemainingQuantity'] }}"
                                           value="{{ $oldItem['Quantity'] ?? $defaultQuantity }}"
                                           required
                                           @disabled(!$checked)>

                                </td>

                                <td class="price">0.00</td>

                                <td class="subtotal">0.00</td>

                            </tr>

                        @endforeach

                    @else

                        {{-- Normal Sale Items --}}

                        @foreach(old('items', [
                            ['BatchID' => '', 'Quantity' => 1]
                        ]) as $index => $item)

                            <tr class="sale-row">

                                <td>

                                    <select name="items[{{ $index }}][BatchID]"
                                            class="form-select batch"
                                            required>

                                        <option value="">
                                            Select Medicine
                                        </option>

                                        @foreach($batches as $batch)

                                            <option
                                                value="{{ $batch->BatchID }}"
                                                data-price="{{ $batch->SellingPrice }}"
                                                data-stock="{{ $batch->QuantityAvailable }}"
                                                @selected(($item['BatchID'] ?? '') == $batch->BatchID)>

                                                {{ $batch->MedicineName }}
                                                -
                                                {{ trim($batch->BatchNumber ?? '')
                                                    ?: 'Batch #' . $batch->BatchID }}

                                            </option>

                                        @endforeach

                                    </select>

                                </td>

                                <td class="stock">0</td>

                                <td>

                                    <input type="number"
                                           name="items[{{ $index }}][Quantity]"
                                           class="form-control quantity"
                                           min="1"
                                           value="{{ $item['Quantity'] ?? 1 }}"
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

                        @endforeach

                    @endif

                </tbody>

            </table>

        </div>

        @unless($isPrescription)

            <button type="button"
                    id="addRow"
                    class="btn btn-outline-secondary">

                <i class="bi bi-plus-lg"></i>
                Add Item

            </button>

        @endunless


        {{-- Sale Summary --}}

        <div class="row justify-content-end mt-4">

            <div class="col-md-4">

                <div class="sale-summary">

                    <div class="d-flex justify-content-between mb-3">

                        <strong>Subtotal:</strong>

                        <span>
                            $<span id="subtotal">0.00</span>
                        </span>

                    </div>

                    <label class="form-label">
                        Discount Amount
                    </label>

                    <input type="number"
                           name="DiscountAmount"
                           id="discount"
                           class="form-control mb-3"
                           min="0"
                           step="0.01"
                           value="{{ old('DiscountAmount', 0) }}">

                    <hr>

                    <div class="d-flex justify-content-between">

                        <h5>Total Amount:</h5>

                        <h5 class="fw-bold"
                            style="color:#258e87">

                            $<span id="grandTotal">0.00</span>

                        </h5>

                    </div>

                </div>

            </div>

        </div>

        <hr>

        <div class="d-flex justify-content-end gap-2">

            <a href="{{ $isPrescription
                ? route('prescriptions.show', $prescription->PrescriptionID)
                : route('sales.index') }}"

               class="btn btn-secondary">

                Cancel

            </a>

            <button type="submit"
                    id="saveSaleBtn"
                    class="btn text-white"
                    style="background:#3ebbb1">

                <i class="bi bi-check-lg"></i>

                {{ $isPrescription
                    ? 'Save Sale & Dispense'
                    : 'Save Sale' }}

            </button>

        </div>

    </form>

</div>


{{-- New Customer Modal --}}

@unless($isPrescription)

<div class="modal fade"
     id="customerModal"
     tabindex="-1"
     aria-labelledby="customerModalLabel"
     aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content border-0 shadow">

            <div class="modal-header text-white"
                 style="background:#3ebbb1">

                <h5 class="modal-title"
                    id="customerModalLabel">

                    <i class="bi bi-person-plus"></i>
                    Register New Customer

                </h5>

                <button type="button"
                        class="btn-close btn-close-white"
                        data-bs-dismiss="modal"
                        aria-label="Close">

                </button>

            </div>

            <form id="newCustomerForm"
                  method="POST"
                  action="{{ route('customers.store') }}">

                @csrf

                <div class="modal-body p-4">

                    <div id="customerError"
                         class="alert alert-danger d-none"
                         role="alert">

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Customer Name *
                        </label>

                        <input type="text"
                               name="CustomerName"
                               class="form-control"
                               maxlength="100"
                               placeholder="Enter customer name"
                               required>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Phone Number *
                        </label>

                        <input type="tel"
                               name="Phone"
                               class="form-control"
                               maxlength="20"
                               placeholder="Enter phone number"
                               required>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Email (Optional)
                        </label>

                        <input type="email"
                               name="Email"
                               class="form-control"
                               maxlength="100"
                               placeholder="Enter email address">

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Address (Optional)
                        </label>

                        <textarea name="Address"
                                  class="form-control"
                                  maxlength="255"
                                  rows="3"
                                  placeholder="Enter address"></textarea>

                    </div>

                </div>

                <div class="modal-footer">

                    <button type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal">

                        Cancel

                    </button>

                    <button type="submit"
                            id="saveCustomerBtn"
                            class="btn text-white"
                            style="background:#3ebbb1">

                        <i class="bi bi-check-lg"></i>
                        Save Customer

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endunless


<script>

    const isPrescription = @json($isPrescription);


    // Customer Search

    if (!isPrescription) {

        const customerSearch =
            document.getElementById('customerSearch');

        const customerSelect =
            document.getElementById('CustomerID');

        const customerMessage =
            document.getElementById('customerMessage');

        const customerOptions = Array.from(customerSelect.options)
            .map(option => option.cloneNode(true));

        customerSearch.addEventListener('input', function () {

            const keyword = this.value.toLowerCase().trim();

            const selected = customerSelect.value;

            let matches = 0;

            customerSelect.innerHTML = '';

            customerOptions.forEach(option => {

                if (option.value === '') {

                    customerSelect.appendChild(
                        option.cloneNode(true)
                    );

                } else if (
                    option.textContent.toLowerCase().includes(keyword)
                ) {

                    customerSelect.appendChild(
                        option.cloneNode(true)
                    );

                    matches++;
                }
            });

            if (Array.from(customerSelect.options)
                .some(option => option.value === selected)) {

                customerSelect.value = selected;

            } else {

                customerSelect.value = '';
            }

            if (keyword && matches === 0) {

                customerMessage.textContent =
                    'No customer found. Please check the name or phone number.';

                customerMessage.className = 'text-danger';

            } else if (keyword) {

                customerMessage.textContent =
                    matches + ' customer(s) found. Please select a customer.';

                customerMessage.className = 'text-success';

            } else {

                customerMessage.textContent =
                    'Select an existing customer or continue as walk-in.';

                customerMessage.className = 'text-muted';
            }
        });

        customerSelect.addEventListener('change', function () {

            if (this.value !== '') {

                customerMessage.textContent =
                    'Existing customer selected successfully.';

                customerMessage.className = 'text-success';

            } else {

                customerMessage.textContent =
                    'Walk-in customer selected.';

                customerMessage.className = 'text-muted';
            }
        });


        // Register New Customer

        const newCustomerForm =
            document.getElementById('newCustomerForm');

        const customerError =
            document.getElementById('customerError');

        const saveCustomerBtn =
            document.getElementById('saveCustomerBtn');

        newCustomerForm.addEventListener('submit', async function (event) {

            event.preventDefault();

            customerError.classList.add('d-none');

            saveCustomerBtn.disabled = true;

            saveCustomerBtn.textContent = 'Saving...';

            try {

                const response = await fetch(newCustomerForm.action, {

                    method: 'POST',

                    headers: {
                        'Accept': 'application/json'
                    },

                    body: new FormData(newCustomerForm)

                });

                const data = await response.json();

                if (!response.ok) {

                    const messages = data.errors
                        ? Object.values(data.errors).flat()
                        : [data.message || 'Unable to register customer.'];

                    customerError.textContent = messages.join(' ');

                    customerError.classList.remove('d-none');

                    return;
                }

                const customer = data.customer;

                if (!customer || !customer.CustomerID) {

                    throw new Error('Missing customer ID');
                }

                const option = new Option(

                    customer.CustomerName + ' - ' +
                    (customer.Phone || 'No phone'),

                    customer.CustomerID

                );

                customerOptions.push(option.cloneNode(true));

                customerSearch.value = '';

                customerSearch.dispatchEvent(new Event('input'));

                customerSelect.value = String(customer.CustomerID);

                customerMessage.textContent =
                    'New customer registered and selected successfully.';

                customerMessage.className = 'text-success';

                newCustomerForm.reset();

                const modal = bootstrap.Modal.getOrCreateInstance(
                    document.getElementById('customerModal')
                );

                modal.hide();

            } catch (error) {

                customerError.textContent =
                    'Unable to confirm registration. Check the Customers page before trying again.';

                customerError.classList.remove('d-none');

            } finally {

                saveCustomerBtn.disabled = false;

                saveCustomerBtn.innerHTML =
                    '<i class="bi bi-check-lg"></i> Save Customer';
            }

        });

    }


    // Sale Items

    const items = document.getElementById('saleItems');

    let rowIndex = Math.max(
        -1,
        ...Array.from(items.querySelectorAll('.batch')).map(
            input => Number(input.name.match(/\[(\d+)\]/)[1])
        )
    ) + 1;


    // Calculate Total Amount

    function calculateTotal() {

        let subtotal = 0;

        let selectedCount = 0;

        document.querySelectorAll('.sale-row').forEach(row => {

            const batch = row.querySelector('.batch');

            const quantityInput = row.querySelector('.quantity');

            const checkbox = row.querySelector('.dispense-check');

            const prescriptionDetail =
                row.querySelector('.prescription-detail');


            // Enable or Disable Prescription Item

            if (checkbox) {

                const enabled =
                    checkbox.checked && !checkbox.disabled;

                batch.disabled = !enabled;

                quantityInput.disabled = !enabled;

                prescriptionDetail.disabled = !enabled;

                row.style.opacity = enabled ? '1' : '0.5';

                if (!enabled) {

                    row.querySelector('.stock').textContent = '0';

                    row.querySelector('.price').textContent = '0.00';

                    row.querySelector('.subtotal').textContent = '0.00';

                    return;
                }
            }

            selectedCount++;

            const option = batch.selectedOptions[0];

            const price = Number(option?.dataset.price || 0);

            const stock = Number(option?.dataset.stock || 0);

            let maxQuantity = stock;


            // Limit Quantity by Prescription and Stock

            if (isPrescription) {

                const remaining = Number(row.dataset.remaining);

                maxQuantity = Math.min(stock, remaining);
            }

            if (batch.value) {

                quantityInput.max = maxQuantity;

                if (Number(quantityInput.value) > maxQuantity) {

                    quantityInput.value = maxQuantity;
                }

            } else {

                if (isPrescription) {

                    quantityInput.max = row.dataset.remaining;

                } else {

                    quantityInput.removeAttribute('max');
                }
            }

            const quantity = Number(quantityInput.value || 0);

            row.querySelector('.stock').textContent = stock;

            row.querySelector('.price').textContent =
                price.toFixed(2);

            const lineTotal =
                Math.round(price * quantity * 100) / 100;

            row.querySelector('.subtotal').textContent =
                lineTotal.toFixed(2);

            subtotal += lineTotal;

        });

        const discountInput =
            document.getElementById('discount');

        discountInput.max = subtotal.toFixed(2);

        const discount = Number(discountInput.value || 0);

        document.getElementById('subtotal').textContent =
            subtotal.toFixed(2);

        document.getElementById('grandTotal').textContent =
            Math.max(0, subtotal - discount).toFixed(2);

        document.getElementById('saveSaleBtn').disabled =
            selectedCount === 0;
    }


    // Automatically Fill Quantity When Batch Changes

    items.addEventListener('change', function (event) {

        if (isPrescription && event.target.classList.contains('batch')) {

            const row = event.target.closest('.sale-row');

            const option = event.target.selectedOptions[0];

            const stock = Number(option?.dataset.stock || 0);

            const remaining = Number(row.dataset.remaining);

            if (event.target.value) {

                row.querySelector('.quantity').value =
                    Math.min(stock, remaining);
            }
        }

        calculateTotal();

    });


    // Add New Sale Item

    const addRowButton =
        document.getElementById('addRow');

    if (addRowButton) {

        addRowButton.addEventListener('click', () => {

            const row = items.querySelector('.sale-row')
                .cloneNode(true);

            const batch = row.querySelector('.batch');

            const quantity = row.querySelector('.quantity');

            batch.name = `items[${rowIndex}][BatchID]`;

            quantity.name = `items[${rowIndex}][Quantity]`;

            batch.value = '';

            quantity.value = 1;

            quantity.removeAttribute('max');

            rowIndex++;

            items.appendChild(row);

            calculateTotal();

        });
    }


    // Remove Sale Item

    items.addEventListener('click', event => {

        const button = event.target.closest('.remove-row');

        if (button && items.children.length > 1) {

            button.closest('.sale-row').remove();

            calculateTotal();
        }

    });


    // Automatic Calculation

    items.addEventListener('input', calculateTotal);

    document.getElementById('discount')
        .addEventListener('input', calculateTotal);


    // Validate Before Saving

    document.getElementById('saleForm')
        .addEventListener('submit', function (event) {

            const selectedBatches = [];

            const rows = document.querySelectorAll('.sale-row');

            let validItems = 0;

            for (const row of rows) {

                const batch = row.querySelector('.batch');

                if (batch.disabled) {
                    continue;
                }

                if (!batch.value) {

                    event.preventDefault();

                    alert('Please select a medicine batch.');

                    return;
                }

                if (selectedBatches.includes(batch.value)) {

                    event.preventDefault();

                    alert('The same batch cannot be selected twice.');

                    return;
                }

                selectedBatches.push(batch.value);

                validItems++;
            }

            if (validItems === 0) {

                event.preventDefault();

                alert('Please select at least one medicine.');

                return;
            }

            document.getElementById('saveSaleBtn').disabled = true;

        });


    // Calculate Total When Page Loads

    calculateTotal();

</script>

@endsection