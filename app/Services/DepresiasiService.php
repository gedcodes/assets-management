<?php

namespace App\Services;

use App\Models\Aset;
use App\Models\Depresiasi;
use Illuminate\Support\Str;

class DepresiasiService
{
    /**
     * Hitung dan simpan baris depresiasi untuk satu aset.
     * Dipanggil otomatis via AsetObserver, atau manual dari controller/command.
     */
    public function hitung(Aset $aset): void
    {
        $kategori   = $aset->kategori;
        $nilaiAwal  = (float) $aset->nilai_perolehan;
        $nilaiSisa  = (float) $aset->nilai_sisa;
        $umur       = (int)   $aset->umur_manfaat;
        $metode     = $kategori->metode_depresiasi;       // 'garis_lurus' | 'saldo_menurun'
        $tarif      = (float) $kategori->tarif_depresiasi / 100;
        $tahunMulai = (int)   $aset->tanggal_perolehan->year + 1;

        // Hapus record lama sebelum insert ulang
        Depresiasi::where('aset_id', $aset->id)->delete();

        $nilaiBuku = $nilaiAwal;
        $akum      = 0.0;
        $rows      = [];
        $now       = now()->toDateTimeString();

        for ($i = 0; $i < $umur; $i++) {
            $tahun = $tahunMulai + $i;

            $beban = $metode === 'garis_lurus'
                ? ($nilaiAwal - $nilaiSisa) / $umur
                : $nilaiBuku * $tarif;

            // Pastikan tidak melampaui nilai sisa
            $beban     = min($beban, max($nilaiBuku - $nilaiSisa, 0));
            $akum     += $beban;
            $nilaiBuku -= $beban;

            $rows[] = [
                'id'                   => (string) Str::uuid(),
                'aset_id'              => $aset->id,
                'tahun'                => $tahun,
                'metode'               => $metode,
                'nilai_awal'           => $nilaiAwal,
                'beban_depresiasi'     => round($beban, 2),
                'akumulasi_depresiasi' => round($akum, 2),
                'nilai_buku'           => round($nilaiBuku, 2),
                'created_at'           => $now,
            ];
        }

        // Bulk insert — lebih efisien daripada insert satu per satu
        if (!empty($rows)) {
            Depresiasi::insert($rows);
        }
    }

    /**
     * Hitung ulang semua aset aktif.
     * Dipanggil dari Artisan command: php artisan sima:depresiasi:hitung-ulang
     */
    public function hitungSemua(): int
    {
        $count = 0;

        Aset::with('kategori')
            ->where('is_aktif', true)
            ->chunkById(100, function ($asets) use (&$count) {
                foreach ($asets as $aset) {
                    $this->hitung($aset);
                    $count++;
                }
            });

        return $count;
    }
}
