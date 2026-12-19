
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MedicineController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\PrescriptionController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\StockMovementController;
use App\Http\Controllers\PaymentMethodController;
use App\Http\Controllers\UnitController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\RoleController;


// Authentication

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.submit');

});


// Protected Pages

Route::middleware(['auth', 'audit'])->group(function () {


    // ========================================
    // ALL EMPLOYEE ROLES
    // ========================================

    Route::middleware(
        'role:Admin,Pharmacist,Cashier,Inventory Manager'
    )->group(function () {

        // Dashboard

        Route::get('/', [DashboardController::class, 'index'])
            ->name('dashboard');

        // View Medicines

        Route::resource('medicines', MedicineController::class)
            ->only(['index']);

        // View Inventory

        Route::get('/inventory',
            [InventoryController::class, 'index'])
            ->name('inventory.index');

    });


    // ========================================
    // ADMIN, PHARMACIST, INVENTORY MANAGER
    // ========================================

    Route::middleware(
        'role:Admin,Pharmacist,Inventory Manager'
    )->group(function () {

        // Manage Medicines

        Route::resource('medicines', MedicineController::class)
            ->except(['index', 'show']);

        // View Categories

        Route::resource('categories', CategoryController::class)
            ->only(['index']);

        // View Units

        Route::resource('units', UnitController::class)
            ->only(['index']);

        // Stock Movements

        Route::get('/stockmovements',
            [StockMovementController::class, 'index'])
            ->name('stockmovements.index');

    });


    // ========================================
    // ADMIN AND INVENTORY MANAGER
    // ========================================

    Route::middleware(
        'role:Admin,Inventory Manager'
    )->group(function () {

        // Manage Categories

        Route::resource('categories', CategoryController::class)
            ->except(['index', 'show']);

        Route::patch('/categories/{id}/activate',
            [CategoryController::class, 'activate'])
            ->name('categories.activate');

        // Manage Units

        Route::resource('units', UnitController::class)
            ->except(['index', 'show']);

        Route::patch('/units/{id}/activate',
            [UnitController::class, 'activate'])
            ->name('units.activate');

        // Suppliers

        Route::resource('suppliers', SupplierController::class);

        // Purchases - Protected Transaction Records

        Route::resource('purchases', PurchaseController::class)
            ->only(['index', 'create', 'store', 'show']);

        // Update Purchase Payment Status

        Route::patch('/purchases/{id}/payment-status',
            [PurchaseController::class, 'updatePaymentStatus'])
            ->name('purchases.payment-status');

    });


    // ========================================
    // ADMIN, PHARMACIST AND CASHIER
    // ========================================

    Route::middleware(
        'role:Admin,Pharmacist,Cashier'
    )->group(function () {

        // Sales - Protected Transaction Records

        Route::resource('sales', SaleController::class)
            ->only(['index', 'create', 'store', 'show']);

        // Customers

        Route::resource('customers', CustomerController::class);

    });


    // ========================================
    // ADMIN AND PHARMACIST
    // ========================================

    Route::middleware(
        'role:Admin,Pharmacist'
    )->group(function () {

        // Doctors

        Route::resource('doctors', DoctorController::class)
            ->except(['show']);

        // Process Prescription

        Route::get('/prescriptions/{id}/process',
            [PrescriptionController::class, 'process'])
            ->name('prescriptions.process');

        // Prescriptions

        Route::resource(
            'prescriptions',
            PrescriptionController::class
        );

    });


    // ========================================
    // ADMIN AND CASHIER
    // ========================================

    Route::middleware(
        'role:Admin,Cashier'
    )->group(function () {

       // Payments - Protected Transaction Records

        Route::resource('payments', PaymentController::class)
    ->only(['index', 'create', 'store', 'show']);

        // View Payment Methods

        Route::resource(
            'paymentmethods',
            PaymentMethodController::class
        )->only(['index']);

    });


    // ========================================
    // ADMINISTRATOR ONLY
    // ========================================

    Route::middleware('role:Admin')->group(function () {

        // Manage Payment Methods

        Route::resource(
            'paymentmethods',
            PaymentMethodController::class
        )->except(['index', 'show']);

        Route::patch('/paymentmethods/{id}/activate',
            [PaymentMethodController::class, 'activate'])
            ->name('paymentmethods.activate');

        // Reports

        Route::get('/reports',
            [ReportController::class, 'index'])
            ->name('reports.index');

        // User Management

        Route::resource('users', UserController::class)
            ->except(['show']);

        // Role Management

        Route::resource('roles', RoleController::class)
            ->only(['index', 'store', 'update', 'destroy']);

        // Audit Logs

        Route::get('/auditlogs',
            [AuditLogController::class, 'index'])
            ->name('auditlogs.index');

    });


    // Logout

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

});
