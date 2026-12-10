<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            MasterKondisiSeeder::class,
            KategoriAsetSeeder::class,
            LokasiSeeder::class,
            SettingSeeder::class,
        ]);
    }
}