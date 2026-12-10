<?php

namespace App\Observers;

use App\Support\Settings;
use Illuminate\Database\Eloquent\Model;

/**
 * Membatalkan cache pengaturan setiap kali satu kunci berubah, supaya
 * perubahan langsung terlihat di panel, halaman publik, dan dokumen cetak.
 */
class SettingObserver
{
    public function saved(Model $model): void
    {
        Settings::flush();
    }

    public function deleted(Model $model): void
    {
        Settings::flush();
    }
}
