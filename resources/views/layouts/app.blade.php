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

        {{-- Brand --}}

        <div class="brand">
            <i class="bi bi-capsule"></i>
            PharmaCare
        </div>

        @auth

            @php

                $user = auth()->user();

                // Get active employee roles

                $activeRoles = $user->Status
                    ? $user->roles()
                        ->where('IsActive', 1)
                        ->pluck('RoleName')
                        ->toArray()
                    : [];

                // Check whether employee has an allowed role

                $canAccess = function (array $allowedRoles) use ($activeRoles) {
                    return count(
                        array_intersect($activeRoles, $allowedRoles)
                    ) > 0;
                };

                // Role groups

                $allRoles = [
                    'Admin',
                    'Pharmacist',
                    'Cashier',
                    'Inventory Manager'
                ];

                $medicineRoles = [
                    'Admin',
                    'Pharmacist',
                    'Inventory Manager'
                ];

                $inventoryRoles = [
                    'Admin',
                    'Inventory Manager'
                ];

                $salesRoles = [
                    'Admin',
                    'Pharmacist',
                    'Cashier'
                ];

                $prescriptionRoles = [
                    'Admin',
                    'Pharmacist'
                ];

                $paymentRoles = [
                    'Admin',
                    'Cashier'
                ];

                // Main navigation configuration

                $menus = [

                    [
                        'name' => 'Dashboard',
                        'route' => 'dashboard',
                        'active' => 'dashboard',
                        'icon' => 'bi-grid',
                        'roles' => $allRoles
                    ],

                    [
                        'name' => 'Medicines',
                        'route' => 'medicines.index',
                        'active' => 'medicines.*',
                        'icon' => 'bi-capsule-pill',
                        'roles' => $allRoles
                    ],

                    [
                        'name' => 'Categories',
                        'route' => 'categories.index',
                        'active' => 'categories.*',
                        'icon' => 'bi-tags',
                        'roles' => $medicineRoles
                    ],

                    [
                        'name' => 'Units',
                        'route' => 'units.index',
                        'active' => 'units.*',
                        'icon' => 'bi-rulers',
                        'roles' => $medicineRoles
                    ],

                    [
                        'name' => 'Inventory',
                        'route' => 'inventory.index',
                        'active' => 'inventory.*',
                        'icon' => 'bi-box-seam',
                        'roles' => $allRoles
                    ],

                    [
                        'name' => 'Stock Movements',
                        'route' => 'stockmovements.index',
                        'active' => 'stockmovements.*',
                        'icon' => 'bi-arrow-left-right',
                        'roles' => $medicineRoles
                    ],

                    [
                        'name' => 'Suppliers',
                        'route' => 'suppliers.index',
                        'active' => 'suppliers.*',
                        'icon' => 'bi-truck',
                        'roles' => $inventoryRoles
                    ],

                    [
                        'name' => 'Purchases',
                        'route' => 'purchases.index',
                        'active' => 'purchases.*',
                        'icon' => 'bi-cart',
                        'roles' => $inventoryRoles
                    ],

                    [
                        'name' => 'Sales',
                        'route' => 'sales.index',
                        'active' => 'sales.*',
                        'icon' => 'bi-receipt',
                        'roles' => $salesRoles
                    ],

                    [
                        'name' => 'Customers',
                        'route' => 'customers.index',
                        'active' => 'customers.*',
                        'icon' => 'bi-people',
                        'roles' => $salesRoles
                    ],

                    [
                        'name' => 'Doctors',
                        'route' => 'doctors.index',
                        'active' => 'doctors.*',
                        'icon' => 'bi-person-vcard',
                        'roles' => $prescriptionRoles
                    ],

                    [
                        'name' => 'Prescriptions',
                        'route' => 'prescriptions.index',
                        'active' => 'prescriptions.*',
                        'icon' => 'bi-file-medical',
                        'roles' => $prescriptionRoles
                    ],

                    [
                        'name' => 'Payments',
                        'route' => 'payments.index',
                        'active' => 'payments.*',
                        'icon' => 'bi-credit-card',
                        'roles' => $paymentRoles
                    ],

                    [
                        'name' => 'Payment Methods',
                        'route' => 'paymentmethods.index',
                        'active' => 'paymentmethods.*',
                        'icon' => 'bi-wallet2',
                        'roles' => $paymentRoles
                    ],

                    [
                        'name' => 'Reports',
                        'route' => 'reports.index',
                        'active' => 'reports.*',
                        'icon' => 'bi-bar-chart',
                        'roles' => ['Admin']
                    ]

                ];

                // Administrator navigation

                $adminMenus = [

                    [
                        'name' => 'User Management',
                        'route' => 'users.index',
                        'active' => 'users.*',
                        'icon' => 'bi-person-gear'
                    ],

                    [
                        'name' => 'Role Management',
                        'route' => 'roles.index',
                        'active' => 'roles.*',
                        'icon' => 'bi-shield-check'
                    ],

                    [
                        'name' => 'Audit Logs',
                        'route' => 'auditlogs.index',
                        'active' => 'auditlogs.*',
                        'icon' => 'bi-clock-history'
                    ]

                ];

            @endphp

            {{-- User Profile --}}

            <div class="user-profile">

                <div class="user-avatar">
                    <i class="bi bi-person-circle"></i>
                </div>

                <div>

                    <div class="user-name">
                        {{ $user->FullName }}
                    </div>

                    <div class="user-role">
                        {{ implode(', ', $activeRoles) ?: 'No active role' }}
                    </div>

                </div>

            </div>

            {{-- Dynamic Navigation --}}

            @foreach($menus as $menu)

                @if($canAccess($menu['roles']))

                    <a href="{{ route($menu['route']) }}"
                       class="{{ request()->routeIs($menu['active']) ? 'active' : '' }}">

                        <i class="bi {{ $menu['icon'] }} me-2"></i>

                        {{ $menu['name'] }}

                    </a>

                @endif

            @endforeach

            {{-- Administrator Only --}}

            @if($canAccess(['Admin']))

                <hr>

                <small class="text-muted px-3">
                    ADMINISTRATION
                </small>

                @foreach($adminMenus as $menu)

                    <a href="{{ route($menu['route']) }}"
                       class="{{ request()->routeIs($menu['active']) ? 'active' : '' }}">

                        <i class="bi {{ $menu['icon'] }} me-2"></i>

                        {{ $menu['name'] }}

                    </a>

                @endforeach

            @endif

            {{-- User Information and Logout --}}

            <hr class="mt-4">

            <div class="px-3 py-2">

                <div class="d-flex align-items-center gap-3 mb-3">

                    <i class="bi bi-person-circle fs-2"
                       style="color: #3ebbb1;"></i>

                    <div>

                        <div class="fw-bold">
                            {{ $user->FullName }}
                        </div>

                        <small class="text-muted">
                            {{ $user->Username }}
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

        @endauth

    </aside>

    {{-- Main Content --}}

    <main class="main-content">

        @yield('content')

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>