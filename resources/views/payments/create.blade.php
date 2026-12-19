@extends('layouts.app')

@section('title', 'Add Payment')

@section('content')

<div class="mb-4">
    <h2 class="fw-bold">Add Payment</h2>
    <p class="text-muted">Record a new sale payment</p>
</div>

<div class="card shadow-sm p-4">

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('payments.store') }}"
          method="POST">

        @csrf

        <div class="row">

            <div class="col-md-6 mb-3">

                <label class="form-label">Sale</label>

                <select name="SaleID"
                        id="SaleID"
                        class="form-select"
                        required>

                    <option value="">Select Sale</option>

                    @foreach($sales as $sale)

                    <option value="{{ $sale->SaleID }}"
                        data-amount="{{ number_format($sale->RemainingAmount, 2, '.', '') }}"
                        @selected(old('SaleID', request('SaleID')) == $sale->SaleID)>

                        Sale #{{ $sale->SaleID }}
                        - {{ number_format($sale->RemainingAmount, 2) }}
                        - {{ $sale->PaymentStatus }}

                    </option>

                    @endforeach

                </select>

            </div>

            <div class="col-md-6 mb-3">

                <label class="form-label">
                    Payment Method
                </label>

                <select name="PaymentMethodID"
                        class="form-select"
                        required>

                    <option value="">
                        Select Payment Method
                    </option>

                    @foreach($methods as $method)

                    <option value="{{ $method->PaymentMethodID }}"
                        @selected(old('PaymentMethodID') == $method->PaymentMethodID)>

                        {{ $method->MethodName }}

                    </option>

                    @endforeach

                </select>

            </div>

            <div class="col-md-6 mb-3">

                <label class="form-label">Amount</label>

                <input type="number"
                       name="Amount"
                       id="Amount"
                       class="form-control"
                       min="0.01"
                       step="0.01"
                       value="{{ old('Amount') }}"
                       required>

                <small class="text-muted"
                       id="remainingBalance">
                </small>

            </div>

            <div class="col-md-6 mb-3">

                <label class="form-label">
                    Payment Date
                </label>

                <input type="datetime-local"
                       name="PaymentDate"
                       class="form-control"
                       value="{{ old('PaymentDate', now()->format('Y-m-d\TH:i')) }}"
                       required>

            </div>

            <div class="col-md-12 mb-3">

                <label class="form-label">
                    Reference Number
                </label>

                <input type="text"
                       name="ReferenceNo"
                       class="form-control"
                       value="{{ old('ReferenceNo') }}"
                       placeholder="Transaction reference (optional)">

            </div>

        </div>

        <hr>

        <button type="submit"
                class="btn btn-primary">

            <i class="bi bi-check-lg"></i>
            Save Payment

        </button>

        <a href="{{ route('payments.index') }}"
           class="btn btn-outline-secondary">

            Cancel

        </a>

    </form>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {

        const sale = document.getElementById('SaleID');
        const amount = document.getElementById('Amount');
        const balance = document.getElementById('remainingBalance');

        function updateAmount(fillAmount = true) {

            const selected = sale.options[sale.selectedIndex];
            const remaining = selected?.dataset.amount;

            if (remaining) {

                if (fillAmount) {
                    amount.value = remaining;
                }

                amount.max = remaining;

                balance.textContent =
                    'Outstanding balance: $' + remaining;

            } else {

                amount.value = '';
                amount.removeAttribute('max');
                balance.textContent = '';

            }
        }

        sale.addEventListener('change', function () {
            updateAmount();
        });

        updateAmount(amount.value === '');

    });
</script>

@endsection