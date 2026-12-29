<?php

use App\Http\Controllers\Dashboard\Admin\AdminDashboardController;
use App\Http\Controllers\Dashboard\Admin\AdminSettingsController;
use App\Http\Controllers\Dashboard\Admin\AmbulanceController;
use App\Http\Controllers\Dashboard\Admin\DoctorController;
use App\Http\Controllers\Dashboard\HrDashboardController;
use App\Http\Controllers\Dashboard\Admin\InsuranceController;
use App\Http\Controllers\Dashboard\Admin\PatientController;
use App\Http\Controllers\Dashboard\PatientDashboardController;
use App\Http\Controllers\Dashboard\Admin\PaymentController;
use App\Http\Controllers\Dashboard\Admin\ReceiptController;
use App\Http\Controllers\Dashboard\Admin\SectionController;
use App\Http\Controllers\Dashboard\Admin\SingleServiceController;
use App\Http\Controllers\Dashboard\Doctor\DoctorController as DoctorDoctorController;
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
    // 1. بوابة مدير النظام (Admin Portal)
    // ==========================================
    Route::middleware(['auth', 'role:admin'])
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {
            // لوحة التحكم والإعدادات
            Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
            Route::get('/settings', [AdminSettingsController::class, 'index'])->name('settings.index');
            Route::post('/settings', [AdminSettingsController::class, 'update'])->name('settings.update');

            // إدارة الأقسام الطبية
            Route::resource('sections', SectionController::class);
            // إدارة الأطباء
            Route::resource('doctors', DoctorController::class);

            Route::post('doctors/{doctor}/change_status', [DoctorController::class, 'change_status'])->name('doctors.change_status');
            Route::post('doctors/{doctor}/update_password', [DoctorController::class, 'update_password'])->name('doctors.update_password');


            Route::resource('services', SingleServiceController::class);

            Route::view('/group-services/create', 'Dashboard.Admin.Services.Group_Services.create')->name('group-services.create');

            Route::resource('insurances', InsuranceController::class);

            Route::resource('ambulances', AmbulanceController::class);

            Route::resource('patients', PatientController::class);

            Route::view('single-invoices', 'livewire.single_invoices.index')->name('single-invoices');

            Route::view('group-invoices', 'livewire.group_invoices.index')->name('group-invoices');

            Route::resource('receipts', ReceiptController::class);

            Route::resource('payments', PaymentController::class);
        });

    // تحويل المسار القديم للوحة تحكم الأدمن
    Route::get('/dashboard/admin', fn () => redirect()->route('admin.dashboard'))
        ->middleware(['auth', 'role:admin']);


    // ==========================================
    // 2. بوابة الأطباء (Doctor Portal)
    // ==========================================
    Route::middleware(['auth', 'role:doctor'])
        ->prefix('doctor')
        ->name('doctor.')
        ->group(function () {
            Route::get('/dashboard', [DoctorDoctorController::class, 'index'])->name('dashboard');
        });

    // تحويل المسار القديم لبوابة الطبيب
    Route::get('/dashboard/doctor', fn () => redirect()->route('doctor.dashboard'))
        ->middleware(['auth', 'role:doctor']);


    // ==========================================
    // 3. بوابة الموارد البشرية (HR Portal)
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


    // ==========================================
    // 4. بوابة المرضى (Patient Portal)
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