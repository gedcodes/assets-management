<?php

namespace App\Providers;

use App\Models\Aset;
use App\Models\Setting;
use App\Observers\AsetObserver;
use App\Observers\SettingObserver;
use App\Support\Branding;
use App\Support\LoginBackground;
use App\Support\Settings;
use Illuminate\Contracts\View\View as ViewContract;
use Illuminate\Support\Facades\View;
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
        Setting::observe(SettingObserver::class);

        $this->configureView();
    }

    /**
     * Pengaturan situs untuk setiap tampilan yang memuat identitas aplikasi:
     *
     *   $site      pengaturan bersarang (App\Support\Settings::all())
     *   $branding  URL logo unggahan {onDark, onLight}; null = lambang bawaan
     *   $favicon   URL ikon tab peramban
     *
     * Laporan PDF dirender dompdf tanpa akses jaringan, jadi untuknya logo
     * dikirim juga sebagai jalur berkas ($logoPath).
     */
    protected function configureView(): void
    {
        View::composer([
            'layouts.app',
            'admin.settings.edit',
            'auth.login',
            'aset.public',
            'aset.qr-bulk',
            'mutasi.print',
            'laporan.pdf.*',
        ], function (ViewContract $view): void {
            $view->with('site', Settings::all());
            $view->with('branding', Branding::logos());
            $view->with('favicon', Branding::faviconUrl());
        });

        View::composer('auth.login', function (ViewContract $view): void {
            $view->with('loginBackground', LoginBackground::current());
        });

        View::composer('laporan.pdf.*', function (ViewContract $view): void {
            $view->with('logoPath', Branding::filePath(Branding::ON_LIGHT));
        });
    }
}
