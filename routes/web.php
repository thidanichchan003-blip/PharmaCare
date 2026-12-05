<?php
use App\Http\Controllers\UnitController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\RoleController;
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

// Authentication
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.submit');

});

// Protected pages
Route::middleware('auth')->group(function () {

    Route::get('/', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::resource('medicines', MedicineController::class)
        ->except(['show']);

    Route::get('/inventory', [InventoryController::class, 'index'])
        ->name('inventory.index');

    Route::resource('suppliers', SupplierController::class);

    Route::resource('purchases', PurchaseController::class);

    Route::resource('sales', SaleController::class);

    Route::resource('customers', CustomerController::class);

    Route::resource('prescriptions', PrescriptionController::class);

    Route::resource('payments', PaymentController::class);

    Route::get('/reports', [ReportController::class, 'index'])
        ->name('reports.index');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

});


Route::middleware(['auth', 'role:Admin'])->group(function () {

    Route::resource('users', UserController::class)
        ->except(['show']);

});

Route::resource('roles', RoleController::class)
    ->only(['index', 'store', 'update', 'destroy']);

Route::get('/auditlogs', [AuditLogController::class, 'index'])
    ->middleware(['auth', 'role:Admin'])
    ->name('auditlogs.index');

Route::resource('doctors', DoctorController::class)
    ->except(['show']);



Route::resource('categories', CategoryController::class)
    ->except(['show']);

Route::patch('/categories/{id}/activate',
    [CategoryController::class, 'activate']
)->name('categories.activate');


Route::resource('units', UnitController::class)
    ->except(['show']);

Route::patch('/units/{id}/activate',
    [UnitController::class, 'activate']
)->name('units.activate');


Route::get('/stockmovements', [
    StockMovementController::class,
    'index'
])->name('stockmovements.index');


Route::resource('paymentmethods', PaymentMethodController::class)
    ->except(['show']);

Route::patch(
    '/paymentmethods/{id}/activate',
    [PaymentMethodController::class, 'activate']
)->name('paymentmethods.activate');