<?php

use App\Http\Controllers\Dashboard\PatientDashboardController;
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
    // بوابة المرضى (Patient Portal)
    // ==========================================
    Route::middleware(['auth', 'role:patient'])
        ->prefix('patient')
        ->name('patient.')
        ->group(function () {
            Route::get('/dashboard', [PatientDashboardController::class, 'index'])->name('dashboard');
        });

    // تحويل المسار القديم لبوابة المريض
    Route::get('/dashboard/patient', fn () => redirect()->route('patient.dashboard'))
        ->middleware(['auth', 'role:patient']);
});
