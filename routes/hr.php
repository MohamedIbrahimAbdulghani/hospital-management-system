<?php

use App\Http\Controllers\Dashboard\HrDashboardController;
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
    // بوابة الموارد البشرية (HR Portal)
    // ==========================================
    Route::middleware(['auth', 'role:hr'])
        ->prefix('hr')
        ->name('hr.')
        ->group(function () {
            Route::get('/dashboard', [HrDashboardController::class, 'index'])->name('dashboard');
        });

    // تحويل المسار القديم لبوابة الموارد البشرية
    Route::get('/dashboard/hr', fn () => redirect()->route('hr.dashboard'))
        ->middleware(['auth', 'role:hr']);
});
