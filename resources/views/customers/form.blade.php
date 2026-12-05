@if($errors->any())

    <div class="alert alert-danger">

        @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach

    </div>

@endif

<div class="row">

    <div class="col-md-6 mb-3">

        <label class="form-label">Customer Name *</label>

        <input type="text"
               name="CustomerName"
               class="form-control"
               value="{{ old('CustomerName', $customer->CustomerName ?? '') }}"
               required>

    </div>

    <div class="col-md-6 mb-3">

        <label class="form-label">Phone</label>

        <input type="text"
               name="Phone"
               class="form-control"
               value="{{ old('Phone', $customer->Phone ?? '') }}">

    </div>

    <div class="col-md-12 mb-3">

        <label class="form-label">Email</label>

        <input type="email"
               name="Email"
               class="form-control"
               value="{{ old('Email', $customer->Email ?? '') }}">

    </div>

    <div class="col-md-12 mb-3">

        <label class="form-label">Address</label>

        <textarea name="Address"
                  class="form-control"
                  rows="3">{{ old('Address', $customer->Address ?? '') }}</textarea>

    </div>

</div>

<hr>

<div class="d-flex justify-content-end gap-2">

    <a href="{{ route('customers.index') }}"
       class="btn btn-secondary">

        Cancel

    </a>

    <button type="submit" class="btn btn-primary">

        <i class="bi bi-check-lg"></i> Save Customer

    </button>

</div>