@if($errors->any())
    <div class="alert alert-danger">
        @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

<div class="row g-3">

    <div class="col-md-6">
        <label class="form-label">Username *</label>
        <input type="text"
               name="Username"
               class="form-control"
               value="{{ old('Username', $user->Username ?? '') }}"
               required>
    </div>

    <div class="col-md-6">
        <label class="form-label">Full Name *</label>
        <input type="text"
               name="FullName"
               class="form-control"
               value="{{ old('FullName', $user->FullName ?? '') }}"
               required>
    </div>

    <div class="col-md-6">
        <label class="form-label">Email</label>
        <input type="email"
               name="Email"
               class="form-control"
               value="{{ old('Email', $user->Email ?? '') }}">
    </div>

    <div class="col-md-6">
        <label class="form-label">Phone</label>
        <input type="text"
               name="Phone"
               class="form-control"
               value="{{ old('Phone', $user->Phone ?? '') }}">
    </div>

    <div class="col-md-6">
        <label class="form-label">Password</label>
        <input type="password"
               name="Password"
               class="form-control"
               minlength="8"
               {{ isset($user) ? '' : 'required' }}>

        @if(isset($user))
            <small class="text-muted">
                Leave blank to keep current password.
            </small>
        @endif
    </div>

    <div class="col-md-6">
        <label class="form-label">Confirm Password</label>
        <input type="password"
               name="Password_confirmation"
               class="form-control"
               {{ isset($user) ? '' : 'required' }}>
    </div>

    <div class="col-md-6">
        <label class="form-label">Role *</label>

        <select name="RoleID" class="form-select" required>

            <option value="">Select Role</option>

            @foreach($roles as $role)
                <option value="{{ $role->RoleID }}"
                    @selected(
                        old(
                            'RoleID',
                            isset($user)
                                ? $user->roles->first()?->RoleID
                                : ''
                        ) == $role->RoleID
                    )>
                    {{ $role->RoleName }}
                </option>
            @endforeach

        </select>
    </div>

    @if(isset($user))
        <div class="col-md-6">
            <label class="form-label">Status</label>

            <select name="Status" class="form-select">
                <option value="1"
                    @selected(old('Status', $user->Status) == 1)>
                    Active
                </option>

                <option value="0"
                    @selected(old('Status', $user->Status) == 0)>
                    Inactive
                </option>
            </select>
        </div>
    @endif

</div>

<div class="mt-4">

    <button type="submit" class="btn btn-primary">
        <i class="bi bi-check-lg"></i> Save User
    </button>

    <a href="{{ route('users.index') }}"
       class="btn btn-outline-secondary">
        Cancel
    </a>

</div>