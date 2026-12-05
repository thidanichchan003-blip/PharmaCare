
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>PharmaCare | @yield('title')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: #f4fbfa;
            font-family: 'Segoe UI', sans-serif;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            background: #ffffff;
            border-right: 1px solid #e5eeee;
            padding: 25px 15px;
            overflow-y: auto;
        }

        .brand {
            color: #3ebbb1;
            font-size: 26px;
            font-weight: 700;
            margin-bottom: 35px;
        }

        .sidebar a {
            display: block;
            padding: 12px 15px;
            color: #526461;
            text-decoration: none;
            border-radius: 8px;
            margin-bottom: 6px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #3ebbb1;
            color: white;
        }

        .main-content {
            margin-left: 250px;
            padding: 30px;
        }

        .card {
            border: none;
            border-radius: 12px;
        }

        .table thead th {
            background: #3ebbb1;
            color: white;
        }

        .btn-primary {
            background: #3ebbb1;
            border-color: #3ebbb1;
        }

        .btn-primary:hover {
            background: #299e95;
            border-color: #299e95;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 12px;
            background: #f0faf9;
            padding: 14px;
            border-radius: 10px;
            margin-bottom: 25px;
        }

        .user-avatar {
            font-size: 32px;
            color: #3ebbb1;
        }

        .user-name {
            font-size: 14px;
            font-weight: 600;
            color: #263b39;
        }

        .user-role {
            font-size: 12px;
            color: #299e95;
        }
    </style>
</head>

<body>

    <aside class="sidebar">

        <div class="brand">
            <i class="bi bi-capsule"></i>
            PharmaCare
        </div>

        @auth
        <div class="user-profile">
            <div class="user-avatar">
                <i class="bi bi-person-circle"></i>
            </div>

            <div>
                <div class="user-name">
                    {{ auth()->user()->FullName }}
                </div>

                <div class="user-role">
                    {{ auth()->user()->roles->pluck('RoleName')->implode(', ') ?: 'No role assigned' }}
                </div>
            </div>
        </div>
    @endauth

        <a href="{{ url('/') }}"
           class="{{ request()->is('/') ? 'active' : '' }}">
            <i class="bi bi-grid me-2"></i> Dashboard
        </a>

        <a href="{{ url('/medicines') }}"
           class="{{ request()->is('medicines*') ? 'active' : '' }}">
            <i class="bi bi-capsule-pill me-2"></i> Medicines
        </a>

        @auth
            @if(auth()->user()->hasRole('Admin'))

                <a href="{{ route('categories.index') }}"
                class="{{ request()->is('categories*') ? 'active' : '' }}">

                    <i class="bi bi-tags me-2"></i>
                    Categories

                </a>

            @endif
        @endauth

        @auth
            @if(auth()->user()->hasRole('Admin'))

                <a href="{{ route('units.index') }}"
                class="{{ request()->is('units*') ? 'active' : '' }}">

                    <i class="bi bi-rulers me-2"></i>
                    Units

                </a>

            @endif
        @endauth


       <a href="{{ route('inventory.index') }}"
            class="{{ request()->routeIs('inventory.*') ? 'active' : '' }}">
                <i class="bi bi-box-seam me-2"></i> Inventory
        </a>

        @auth
            @if(auth()->user()->hasRole('Admin'))

                <a href="{{ route('stockmovements.index') }}"
                class="{{ request()->is('stockmovements*') ? 'active' : '' }}">

                    <i class="bi bi-arrow-left-right me-2"></i>
                    Stock Movements

                </a>

            @endif
        @endauth

        <a href="{{ route('suppliers.index') }}"
            class="{{ request()->routeIs('suppliers.*') ? 'active' : '' }}">
                <i class="bi bi-truck me-2"></i> Suppliers
        </a>

        <a href="{{ route('purchases.index') }}"
            class="{{ request()->is('purchases*') ? 'active' : '' }}">

                <i class="bi bi-cart me-2"></i> Purchases
        </a>

        <a href="{{ route('sales.index') }}"
            class="{{ request()->is('sales*') ? 'active' : '' }}">

                <i class="bi bi-receipt me-2"></i> Sales
        </a>
        <a href="{{ route('customers.index') }}"
            class="{{ request()->is('customers*') ? 'active' : '' }}">

                <i class="bi bi-people me-2"></i> Customers
        </a>

        <a href="{{ route('doctors.index') }}"
        class="{{ request()->is('doctors*') ? 'active' : '' }}">

            <i class="bi bi-person-vcard me-2"></i> Doctors

        </a>

        <a href="{{ route('prescriptions.index') }}"
            class="{{ request()->is('prescriptions*') ? 'active' : '' }}">

                <i class="bi bi-file-medical me-2"></i> Prescriptions
        </a>

        <a href="{{ route('payments.index') }}"
            class="{{ request()->is('payments*') ? 'active' : '' }}">

                <i class="bi bi-credit-card me-2"></i> Payments
        </a>

        @auth
            @if(auth()->user()->hasRole('Admin'))

                <a href="{{ route('paymentmethods.index') }}"
                class="{{ request()->is('paymentmethods*') ? 'active' : '' }}">

                    <i class="bi bi-wallet2 me-2"></i>
                    Payment Methods

                </a>

            @endif
        @endauth

        <a href="{{ route('reports.index') }}"
            class="{{ request()->is('reports*') ? 'active' : '' }}">

                <i class="bi bi-bar-chart me-2"></i> Reports
        </a>

        @auth
        @if(auth()->user()->hasRole('Admin'))

            <hr>

            <small class="text-muted px-3">
                ADMINISTRATION
            </small>

            <a href="{{ route('users.index') }}"
            class="{{ request()->is('users*') ? 'active' : '' }}">

                <i class="bi bi-person-gear me-2"></i>
                User Management

            </a>

        <a href="{{ route('roles.index') }}"
    class="{{ request()->is('roles*') ? 'active' : '' }}">

        <i class="bi bi-shield-check me-2"></i>
        Role Management

    </a>

            @endif
            @endauth
    
    <a href="{{ route('auditlogs.index') }}"
    class="{{ request()->is('auditlogs*') ? 'active' : '' }}">

        <i class="bi bi-clock-history me-2"></i>
        Audit Logs

    </a>
    

                @auth

                <hr class="mt-4">

                <div class="px-3 py-2">

                    <div class="d-flex align-items-center gap-3 mb-3">

                        <i class="bi bi-person-circle fs-2"
                        style="color: #3ebbb1;"></i>

                        <div>
                            <div class="fw-bold">
                                {{ Auth::user()->FullName }}
                            </div>

                            <small class="text-muted">
                                {{ Auth::user()->Username }}
                            </small>
                        </div>

                    </div>

                    <form action="{{ route('logout') }}" method="POST">

                        @csrf

                        <button type="submit"
                                class="btn btn-outline-danger w-100">

                            <i class="bi bi-box-arrow-right me-2"></i>
                            Logout

                        </button>

                    </form>

                </div>
    `
            @endauth

    </aside>

    <main class="main-content">
        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
