<?php

namespace App\Providers;

use Carbon\Carbon;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Pagination memakai tampilan Bootstrap 5 (bukan Tailwind)
        Paginator::useBootstrapFive();

        // Nama hari & bulan tampil dalam Bahasa Indonesia
        Carbon::setLocale(config('app.locale'));
    }
}
