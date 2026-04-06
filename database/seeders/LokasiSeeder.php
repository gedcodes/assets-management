<?php
// ============================================================
//  database/seeders/LokasiSeeder.php
// ============================================================

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class LokasiSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['kode' => 'GDG-A1',   'nama' => 'Gedung A Lantai 1',    'gedung' => 'Gedung A', 'lantai' => 'Lantai 1', 'ruangan' => 'Area Umum'],
            ['kode' => 'GDG-A2',   'nama' => 'Gedung A Lantai 2',    'gedung' => 'Gedung A', 'lantai' => 'Lantai 2', 'ruangan' => 'Ruang Kerja'],
            ['kode' => 'GDG-A3',   'nama' => 'Gedung A Lantai 3',    'gedung' => 'Gedung A', 'lantai' => 'Lantai 3', 'ruangan' => 'R. Direksi'],
            ['kode' => 'GDG-B1',   'nama' => 'Gedung B Ruang Rapat', 'gedung' => 'Gedung B', 'lantai' => 'Lantai 1', 'ruangan' => 'Ruang Rapat'],
            ['kode' => 'GDG-C-SR', 'nama' => 'Server Room',          'gedung' => 'Gedung C', 'lantai' => 'Lantai 1', 'ruangan' => 'Server Room'],
            ['kode' => 'GARASI',   'nama' => 'Garasi Basement',      'gedung' => null,        'lantai' => 'Basement', 'ruangan' => 'Garasi'],
            ['kode' => 'GUDANG',   'nama' => 'Gudang Pusat',         'gedung' => null,        'lantai' => null,       'ruangan' => 'Gudang'],
        ];

        foreach ($data as $item) {
            DB::table('lokasi')->updateOrInsert(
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