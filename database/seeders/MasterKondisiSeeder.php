<?php

// ============================================================
//  database/seeders/MasterKondisiSeeder.php
// ============================================================

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class MasterKondisiSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['kode' => 'BAIK',   'label' => 'Baik',   'warna' => 'bg-success', 'urutan' => 1],
            ['kode' => 'RUSAK',  'label' => 'Rusak',  'warna' => 'bg-danger',  'urutan' => 2],
            ['kode' => 'HILANG', 'label' => 'Hilang', 'warna' => 'bg-warning', 'urutan' => 3],
        ];

        foreach ($data as $item) {
            DB::table('master_kondisi')->updateOrInsert(
                ['kode' => $item['kode']],
                array_merge($item, [
                    'id'         => (string) Str::uuid(),
                    'created_at' => now(),
                ])
            );
        }
    }
}