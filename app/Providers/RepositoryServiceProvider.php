<?php

namespace App\Providers;

use App\Repositories\Doctors\DoctorRepository;
use App\Repositories\Doctors\DoctorRepositoryInterface;
use Illuminate\Support\ServiceProvider;
use App\Repositories\Sections\SectionRepositoryInterface;
use App\Repositories\Sections\SectionRepository;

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
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}