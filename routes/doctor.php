<?php

use App\Http\Controllers\Dashboard\Doctor\DiagnosisController;
use App\Http\Controllers\Dashboard\Doctor\DoctorController;
use App\Http\Controllers\Dashboard\Doctor\InvoiceController;
use App\Http\Controllers\Dashboard\Doctor\LaboratoryController;
use App\Http\Controllers\Dashboard\Doctor\RayController;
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
    // بوابة الأطباء (Doctor Portal)
    // ==========================================
    Route::middleware(['auth', 'role:doctor'])
        ->prefix('doctor')
        ->name('doctor.')
        ->group(function () {
            Route::get('/dashboard', [DoctorController::class, 'index'])->name('dashboard');
            Route::resource('invoices', InvoiceController::class);
            Route::get('/completed_invoices', [InvoiceController::class, 'completedInvoices'])->name('completed_invoices');
            Route::get('/review_invoices', [InvoiceController::class, 'reviewInvoices'])->name('review_invoices');
            Route::resource('diagnostics', DiagnosisController::class);
            Route::post('/add-review', [DiagnosisController::class, 'addReview'])->name('add_review');
            Route::resource('rays', RayController::class);
            Route::resource('laboratories', LaboratoryController::class);
        });

    // تحويل المسار القديم لبوابة الطبيب
    Route::get('/dashboard/doctor', fn () => redirect()->route('doctor.dashboard'))
        ->middleware(['auth', 'role:doctor']);
});