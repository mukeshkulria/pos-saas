<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Stancl\Tenancy\Middleware\InitializeTenancyByDomain;
use Stancl\Tenancy\Middleware\PreventAccessFromCentralDomains;
use App\Http\Controllers\Tenant\TenantDashboardController;
use App\Http\Controllers\Tenant\StoreController;
use App\Http\Controllers\Tenant\ProductController;
use App\Http\Controllers\Tenant\POSController;
use App\Http\Controllers\Tenant\InventoryController;
use App\Http\Controllers\Tenant\ReportController;
use App\Http\Controllers\Tenant\SettingsController;

/*
|--------------------------------------------------------------------------
| Tenant Routes
|--------------------------------------------------------------------------
|
| Here you can register the tenant routes for your application.
| These routes are loaded by the TenantServiceProvider.
|
*/

Route::middleware([
    'web',
    InitializeTenancyByDomain::class,
    PreventAccessFromCentralDomains::class,
    \App\Http\Middleware\PreventSuspendedTenants::class,
])->group(function () {
    
    // Auth Routes in Tenant Context
    require __DIR__.'/auth.php';

    Route::middleware('auth')->group(function () {
        
        // Tenant Dashboard
        Route::get('/', [TenantDashboardController::class, 'index'])->name('tenant.dashboard');
        Route::get('/dashboard', [TenantDashboardController::class, 'index'])->name('dashboard');

        // Stores Management (CRUD)
        Route::resource('stores', StoreController::class)->names('tenant.stores');

        // Products Management (CRUD)
        Route::resource('products', ProductController::class)->names('tenant.products');

        // POS Module
        Route::get('/pos', [POSController::class, 'index'])->name('tenant.pos.index');
        Route::post('/pos/create-razorpay-order', [POSController::class, 'createRazorpayOrder'])->name('tenant.pos.create-razorpay-order');
        Route::post('/pos/checkout', [POSController::class, 'checkout'])->name('tenant.pos.checkout');
        Route::get('/pos/receipt/{id}', [POSController::class, 'receipt'])->name('tenant.pos.receipt');
        Route::get('/pos/history', [POSController::class, 'history'])->name('tenant.pos.history');

        // Inventory Management
        Route::get('/inventory', [InventoryController::class, 'index'])->name('tenant.inventory.index');
        Route::get('/inventory/adjust', [InventoryController::class, 'showAdjustForm'])->name('tenant.inventory.adjust-form');
        Route::post('/inventory/adjust', [InventoryController::class, 'adjust'])->name('tenant.inventory.adjust');
        Route::get('/inventory/transfer', [InventoryController::class, 'showTransferForm'])->name('tenant.inventory.transfer-form');
        Route::post('/inventory/transfer', [InventoryController::class, 'transfer'])->name('tenant.inventory.transfer');
        Route::get('/inventory/adjustments-log', [InventoryController::class, 'adjustmentsLog'])->name('tenant.inventory.adjustments-log');
        Route::get('/inventory/transfers-log', [InventoryController::class, 'transfersLog'])->name('tenant.inventory.transfers-log');

        // Reports
        Route::get('/reports', [ReportController::class, 'index'])->name('tenant.reports.index');

        // Settings
        Route::get('/settings/payment', [SettingsController::class, 'payment'])->name('tenant.settings.payment');
        Route::post('/settings/payment', [SettingsController::class, 'updatePayment'])->name('tenant.settings.payment.update');
    });
});
