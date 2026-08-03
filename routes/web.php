<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Central\TenantManagementController;
use Illuminate\Support\Facades\Route;

// Map central routes only on central domains to avoid matching/overwriting tenant routes
$centralDomains = ['localhost', '127.0.0.1'];

foreach ($centralDomains as $domain) {
    Route::domain($domain)->group(function () {
        Route::get('/', function () {
            return redirect()->route('login');
        });

        Route::middleware(['auth'])->group(function () {
            // Central Tenant Management System
            Route::get('/dashboard', [TenantManagementController::class, 'index'])->name('dashboard');
            
            Route::get('/tenants', [TenantManagementController::class, 'index'])->name('central.tenants.index');
            Route::get('/tenants/create', [TenantManagementController::class, 'create'])->name('central.tenants.create');
            Route::post('/tenants', [TenantManagementController::class, 'store'])->name('central.tenants.store');
            Route::post('/tenants/{id}/toggle-suspension', [TenantManagementController::class, 'toggleSuspension'])->name('central.tenants.toggle-suspension');
            Route::delete('/tenants/{id}', [TenantManagementController::class, 'destroy'])->name('central.tenants.destroy');

            // Central Profile
            Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
            Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
            Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
        });

        require __DIR__.'/auth.php';
    });
}
