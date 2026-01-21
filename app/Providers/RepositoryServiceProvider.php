<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(
            \App\Interfaces\AuthRepositoryInterface::class,
            \App\Repositories\AuthRepository::class
        );
        $this->app->bind(
            \App\Interfaces\ResidentRepositoryInterface::class,
            \App\Repositories\ResidentRepository::class
        );
        $this->app->bind(
            \App\Interfaces\ReportCategoryRepositoryInterface::class,
            \App\Repositories\ReportCategoryRepository::class
        );
        $this->app->bind(
            \App\Interfaces\ReportRepositoryInterface::class,
            \App\Repositories\ReportRepository::class
        );
        $this->app->bind(
            \App\Interfaces\ReportStatusRepositoryInterface::class,
            \App\Repositories\ReportStatusRepository::class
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
