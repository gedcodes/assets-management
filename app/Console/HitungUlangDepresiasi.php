<?php

// ============================================================
//  app/Console/Commands/HitungUlangDepresiasi.php
//  Jalankan: php artisan sima:depresiasi:hitung-ulang
// ============================================================

namespace App\Console\Commands;

use App\Services\DepresiasiService;
use Illuminate\Console\Command;

class HitungUlangDepresiasi extends Command
{
    protected $signature   = 'sima:depresiasi:hitung-ulang';
    protected $description = 'Hitung ulang tabel depresiasi untuk semua aset aktif';

    public function __construct(private DepresiasiService $service)
    {
        parent::__construct();
    }

    public function handle(): int
    {
        $this->info('Memulai kalkulasi depresiasi...');

        $bar = $this->output->createProgressBar();
        $bar->start();

        \App\Models\Aset::with('kategori')
            ->where('is_aktif', true)
            ->chunkById(100, function ($asets) use ($bar) {
                foreach ($asets as $aset) {
                    $this->service->hitung($aset);
                    $bar->advance();
                }
            });

        $bar->finish();
        $this->newLine();
        $this->info('Kalkulasi selesai.');

        return Command::SUCCESS;
    }
}
