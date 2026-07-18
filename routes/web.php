<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VehicleCategoryController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\DriverController;
use App\Http\Controllers\RentalController;
use App\Http\Controllers\FuelLogController;
use App\Http\Controllers\MaintenanceRecordController;
use App\Http\Controllers\DamageReportController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\InsuranceRecordController;
use App\Http\Controllers\DriverPortalController;
use App\Http\Controllers\NotificationController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'index'])->name('login');
    Route::post('/login', [LoginController::class, 'authenticate'])->name('login.authenticate');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::post('/switch-user', [LoginController::class, 'switchUser'])->name('login.switch_user');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');
    Route::get('/dashboard/show', [DashboardController::class, 'show'])->name('dashboard.show');
    Route::get('/dashboard/edit', [DashboardController::class, 'edit'])->name('dashboard.edit');
    Route::put('/dashboard/update', [DashboardController::class, 'update'])->name('dashboard.update');
    Route::get('/report', [DashboardController::class, 'report'])->name('report.index');

    Route::resource('/user', UserController::class)->middleware('role:Superadmin');

    Route::resource('/vehicle-category', VehicleCategoryController::class)->middleware('role:Superadmin,Admin');
    Route::resource('/vehicle', VehicleController::class)->middleware('role:Superadmin,Admin');

    Route::resource('/driver', DriverController::class)->middleware('role:Superadmin,Admin');

    Route::resource('/rental', RentalController::class)
        ->only(['index', 'create', 'store', 'show'])
        ->middleware('role:Superadmin,Admin');
    Route::patch('/rental/{rental}/approve', [RentalController::class, 'approve'])->name('rental.approve')->middleware('role:Superadmin,Admin');
    Route::patch('/rental/{rental}/checkout', [RentalController::class, 'checkout'])->name('rental.checkout')->middleware('role:Superadmin,Admin');
    Route::patch('/rental/{rental}/checkin', [RentalController::class, 'checkin'])->name('rental.checkin')->middleware('role:Superadmin,Admin');
    Route::patch('/rental/{rental}/cancel', [RentalController::class, 'cancel'])->name('rental.cancel')->middleware('role:Superadmin,Admin');

    Route::resource('/fuel-log', FuelLogController::class)->middleware('role:Superadmin,Admin');

    Route::resource('/maintenance-record', MaintenanceRecordController::class)->middleware('role:Superadmin,Admin');
    Route::patch('/maintenance-record/{maintenance_record}/start', [MaintenanceRecordController::class, 'start'])->name('maintenance-record.start')->middleware('role:Superadmin,Admin');
    Route::patch('/maintenance-record/{maintenance_record}/complete', [MaintenanceRecordController::class, 'complete'])->name('maintenance-record.complete')->middleware('role:Superadmin,Admin');

    Route::resource('/damage-report', DamageReportController::class)->middleware('role:Superadmin,Admin');
    Route::patch('/damage-report/{damage_report}/status', [DamageReportController::class, 'updateStatus'])->name('damage-report.status')->middleware('role:Superadmin,Admin');

    Route::resource('/payment', PaymentController::class)->only(['index', 'create', 'store', 'show', 'destroy'])->middleware('role:Superadmin,Admin');
    Route::patch('/payment/{payment}/verify', [PaymentController::class, 'verify'])->name('payment.verify')->middleware('role:Superadmin,Admin');
    Route::patch('/payment/{payment}/refund', [PaymentController::class, 'refund'])->name('payment.refund')->middleware('role:Superadmin,Admin');

    Route::resource('/insurance-record', InsuranceRecordController::class)->middleware('role:Superadmin,Admin');

    // Driver Portal — accessible only to Driver role
    Route::middleware('role:Driver')->prefix('driver-portal')->name('driver.')->group(function () {
        Route::get('/kendaraan', [DriverPortalController::class, 'vehicles'])->name('vehicles');
        Route::get('/pesan', [DriverPortalController::class, 'createOrder'])->name('create-order');
        Route::post('/pesan', [DriverPortalController::class, 'storeOrder'])->name('store-order');
        Route::get('/pesanan-saya', [DriverPortalController::class, 'myOrders'])->name('my-orders');
        Route::get('/pesanan-saya/{rental}', [DriverPortalController::class, 'showOrder'])->name('show-order');
        Route::get('/pesanan-saya/{rental}/bayar', [DriverPortalController::class, 'uploadPayment'])->name('upload-payment');
        Route::post('/pesanan-saya/{rental}/bayar', [DriverPortalController::class, 'storePayment'])->name('store-payment');
    });

    // Notifications — accessible to all authenticated users
    Route::prefix('notifications')->name('notifications.')->group(function () {
        Route::get('/', [NotificationController::class, 'index'])->name('index');
        Route::patch('/{notification}/read', [NotificationController::class, 'markRead'])->name('read');
        Route::patch('/mark-all-read', [NotificationController::class, 'markAllRead'])->name('read-all');
    });

    Route::get('/setting', [SettingController::class, 'index'])->name('setting.index')->middleware('role:Superadmin,Admin');
    Route::put('/setting/{setting}/update', [SettingController::class, 'update'])->name('setting.update')->middleware('role:Superadmin,Admin');
});
