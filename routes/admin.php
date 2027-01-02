<?php

use App\Http\Controllers\Dashboard\Admin\AdminDashboardController;
use App\Http\Controllers\Dashboard\Admin\AdminSettingsController;
use App\Http\Controllers\Dashboard\Admin\AmbulanceController;
use App\Http\Controllers\Dashboard\Admin\DoctorController;
use App\Http\Controllers\Dashboard\Admin\InsuranceController;
use App\Http\Controllers\Dashboard\Admin\PatientController;
use App\Http\Controllers\Dashboard\Admin\PaymentController;
use App\Http\Controllers\Dashboard\Admin\RayEmployeeController;
use App\Http\Controllers\Dashboard\Admin\ReceiptController;
use App\Http\Controllers\Dashboard\Admin\SectionController;
use App\Http\Controllers\Dashboard\Admin\SingleServiceController;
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
    // بوابة مدير النظام (Admin Portal)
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

            // الخدمات والتأمين والإسعاف
            Route::resource('services', SingleServiceController::class);
            Route::view('/group-services/create', 'Dashboard.Admin.Services.Group_Services.create')->name('group-services.create');
            Route::resource('insurances', InsuranceController::class);
            Route::resource('ambulances', AmbulanceController::class);

            // المرضى
            Route::resource('patients', PatientController::class);

            // الفواتير والحسابات
            Route::view('single-invoices', 'livewire.single_invoices.index')->name('single-invoices');
            Route::view('group-invoices', 'livewire.group_invoices.index')->name('group-invoices');
            Route::resource('receipts', ReceiptController::class);
            Route::resource('payments', PaymentController::class);
            Route::resource('ray_employees', RayEmployeeController::class);
            Route::get('/rays', [RayEmployeeController::class, 'rays'])->name('rays.index');
        });

    // تحويل المسار القديم للوحة تحكم الأدمن
    Route::get('/dashboard/admin', fn () => redirect()->route('admin.dashboard'))
        ->middleware(['auth', 'role:admin']);
});
