<?php

namespace App\Providers;

use Carbon\Carbon;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        // Nama hari dan bulan dalam Bahasa Melayu (contoh: "Isnin, 23 November 2026")
        Carbon::setLocale(config('app.locale'));
    }
}