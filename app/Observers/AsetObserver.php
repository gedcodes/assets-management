<?php

// ============================================================
//  app/Observers/AsetObserver.php
//
//  Daftarkan di AppServiceProvider::boot():
//  use App\Models\Aset;
//  use App\Observers\AsetObserver;
//  Aset::observe(AsetObserver::class);
// ============================================================

namespace App\Observers;

use App\Models\Aset;
use App\Services\DepresiasiService;

class AsetObserver
{
    public function __construct(private DepresiasiService $service) {}

    public function created(Aset $aset): void
    {
        $this->service->hitung($aset->load('kategori'));
    }

    public function updated(Aset $aset): void
    {
        // Hitung ulang hanya jika field yang relevan berubah
        $fieldsRelevan = ['nilai_perolehan', 'nilai_sisa', 'umur_manfaat', 'tanggal_perolehan', 'kategori_id'];

        if ($aset->wasChanged($fieldsRelevan)) {
            $this->service->hitung($aset->load('kategori'));
        }
    }
}
