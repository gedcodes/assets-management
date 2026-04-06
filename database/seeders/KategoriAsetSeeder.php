<?php

// ============================================================
//  database/seeders/KategoriAsetSeeder.php
// ============================================================

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class KategoriAsetSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['kode' => 'ELK', 'nama' => 'Elektronik', 'metode_depresiasi' => 'saldo_menurun', 'tarif_depresiasi' => 50.00],
            ['kode' => 'KND', 'nama' => 'Kendaraan',  'metode_depresiasi' => 'saldo_menurun', 'tarif_depresiasi' => 25.00],
            ['kode' => 'FRN', 'nama' => 'Furniture',  'metode_depresiasi' => 'garis_lurus',   'tarif_depresiasi' => 20.00],
            ['kode' => 'PRL', 'nama' => 'Peralatan',  'metode_depresiasi' => 'garis_lurus',   'tarif_depresiasi' => 20.00],
        ];

        foreach ($data as $item) {
            DB::table('kategori_aset')->updateOrInsert(
                ['kode' => $item['kode']],
                array_merge($item, [
                    'id'         => (string) Str::uuid(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ])
            );
        }
    }
}