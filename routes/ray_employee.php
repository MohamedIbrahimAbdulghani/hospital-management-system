<?php

use App\Http\Controllers\Dashboard\RayEmployee\DashboardController;
use App\Http\Controllers\Dashboard\RayEmployee\InvoiceController;
use Illuminate\Support\Facades\Route;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

Route::group([
    'prefix' => LaravelLocalization::setLocale(),
    'middleware' => [
        'localeSessionRedirect',
        'localizationRedirect',
        'localeViewPath',
    ],
], function () {
    // ==========================================
    // بوابة موظفي الأشعة (Ray Employee Portal)
    // ==========================================
    Route::middleware(['auth', 'role:ray_employee'])
        ->prefix('ray_employee')
        ->name('ray_employee.')
        ->group(function () {
            Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
            Route::resource('invoices', InvoiceController::class)->only(['index', 'edit', 'update']);
            Route::get('/completed-invoices', [InvoiceController::class, 'completedInvoices'])->name('completed_invoices');
        });

    // تحويل المسار القديم لبوابة موظف الأشعة
    Route::get('/dashboard/ray_employee', fn () => redirect()->route('ray_employee.dashboard'))
        ->middleware(['auth', 'role:ray_employee']);
});
