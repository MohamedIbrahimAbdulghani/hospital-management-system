<?php

namespace App\Providers;

use App\Repositories\Admin\Ambulances\AmbulanceRepository;
use App\Repositories\Admin\Ambulances\AmbulanceRepositoryInterface;
use App\Repositories\Admin\Doctors\DoctorRepository;
use App\Repositories\Admin\Doctors\DoctorRepositoryInterface;
use App\Repositories\Admin\Finances\PaymentRepository;
use App\Repositories\Admin\Finances\PaymentRepositoryInterface;
use App\Repositories\Admin\Finances\ReceiptRepository;
use App\Repositories\Admin\Finances\ReceiptRepositoryInterface;
use App\Repositories\Admin\Insurances\InsuranceRepository;
use App\Repositories\Admin\Insurances\InsuranceRepositoryInterface;
use App\Repositories\Admin\Patients\PatientRepository;
use App\Repositories\Admin\Patients\PatientRepositoryInterface;
use App\Repositories\Admin\RayEmployees\RayEmployeeRepository;
use App\Repositories\Admin\RayEmployees\RayEmployeeRepositoryInterface;
use Illuminate\Support\ServiceProvider;
use App\Repositories\Admin\Sections\SectionRepositoryInterface;
use App\Repositories\Admin\Sections\SectionRepository;
use App\Repositories\Admin\Services\ServicesRepository;
use App\Repositories\Admin\Services\ServicesRepositoryInterface;

use App\Repositories\Doctor\DoctorRepository as DoctorPortalRepository;
use App\Repositories\Doctor\DoctorRepositoryInterface as DoctorPortalRepositoryInterface;

use App\Repositories\Doctor\DiagnosisRepository;
use App\Repositories\Doctor\DiagnosisRepositoryInterface;
use App\Repositories\Doctor\LaboratoryRepository;
use App\Repositories\Doctor\LaboratoryRepositoryInterface;
use App\Repositories\Doctor\DoctorInvoiceRepository as DoctorInvoiceRepository;
use App\Repositories\Doctor\DoctorInvoiceRepositoryInterface as DoctorInvoiceRepositoryInterface;
use App\Repositories\Doctor\RayRepository;
use App\Repositories\Doctor\RayRepositoryInterface;
use App\Repositories\RayEmployee\InvoicesRepository as RayEmployeeInvoicesRepository;
use App\Repositories\RayEmployee\InvoicesRepositoryInterface as RayEmployeeInvoicesRepositoryInterface;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        // Sections
        $this->app->bind(
            SectionRepositoryInterface::class,
            SectionRepository::class
        );

        // Doctors
        $this->app->bind(
            DoctorRepositoryInterface::class,
            DoctorRepository::class
        );

        // Services
        $this->app->bind(
            ServicesRepositoryInterface::class,
            ServicesRepository::class
        );

        // Insurance
        $this->app->bind(
            InsuranceRepositoryInterface::class,
            InsuranceRepository::class
        );

        // Ambulances
        $this->app->bind(
            AmbulanceRepositoryInterface::class,
            AmbulanceRepository::class
        );

        // Patients
        $this->app->bind(
            PatientRepositoryInterface::class,
            PatientRepository::class
        );

        // Ray Employees
        $this->app->bind(
            RayEmployeeRepositoryInterface::class,
            RayEmployeeRepository::class
        );

        // Receipt
        $this->app->bind(
            ReceiptRepositoryInterface::class,
            ReceiptRepository::class
        );

        // Payment
        $this->app->bind(
            PaymentRepositoryInterface::class,
            PaymentRepository::class
        );

        //--------------------------------  Doctor ------------------------------
        $this->app->bind(
            DoctorPortalRepositoryInterface::class,
            DoctorPortalRepository::class
        );

        $this->app->bind(
            DoctorInvoiceRepositoryInterface::class,
            DoctorInvoiceRepository::class
        );

        $this->app->bind(
            DiagnosisRepositoryInterface::class,
            DiagnosisRepository::class
        );

        $this->app->bind(
            RayRepositoryInterface::class,
            RayRepository::class
        );

        $this->app->bind(
            LaboratoryRepositoryInterface::class,
            LaboratoryRepository::class
        );

        //--------------------------------  Ray Employee Portal ------------------------------
        $this->app->bind(
            RayEmployeeInvoicesRepositoryInterface::class,
            RayEmployeeInvoicesRepository::class
        );

    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}