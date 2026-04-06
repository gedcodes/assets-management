<?php

namespace App\Providers;

use App\Models\Aset;
use App\Observers\AsetObserver;
use App\Services\DepresiasiService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Bind DepresiasiService sebagai singleton
        $this->app->singleton(DepresiasiService::class);
    }

    public function boot(): void
    {
        // Daftarkan observer — otomatis hitung depresiasi saat aset dibuat/diupdate
        Aset::observe(AsetObserver::class);
    }
}
