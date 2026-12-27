<?php

namespace App\Providers;

use App\Repositories\Ambulances\AmbulanceRepository;
use App\Repositories\Ambulances\AmbulanceRepositoryInterface;
use App\Repositories\Doctors\DoctorRepository;
use App\Repositories\Doctors\DoctorRepositoryInterface;
use App\Repositories\Finances\PaymentRepository;
use App\Repositories\Finances\PaymentRepositoryInterface;
use App\Repositories\Finances\ReceiptRepository;
use App\Repositories\Finances\ReceiptRepositoryInterface;
use App\Repositories\Insurances\InsuranceRepository;
use App\Repositories\Insurances\InsuranceRepositoryInterface;
use App\Repositories\Patients\PatientRepository;
use App\Repositories\Patients\PatientRepositoryInterface;
use Illuminate\Support\ServiceProvider;
use App\Repositories\Sections\SectionRepositoryInterface;
use App\Repositories\Sections\SectionRepository;
use App\Repositories\Services\ServicesRepository;
use App\Repositories\Services\ServicesRepositoryInterface;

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
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}