<?php

namespace App\Providers;

use App\Models\Aset;
use App\Observers\AsetObserver;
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
        Aset::observe(AsetObserver::class);
    }
}
