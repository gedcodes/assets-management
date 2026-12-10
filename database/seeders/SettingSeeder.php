<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

/**
 * Pengaturan situs. Satu tempat untuk identitas aplikasi dan data perusahaan,
 * supaya tidak ada yang tertanam di markup.
 *
 * Logo tidak ada di sini: selama belum ada unggahan dari halaman Pengaturan
 * Situs, App\Support\Branding memakai lambang bawaan aplikasi.
 *
 * Kunci yang sudah ada tidak ditimpa, jadi seeder aman dijalankan ulang tanpa
 * menghapus isian admin.
 */
class SettingSeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->settings() as $key => $value) {
            Setting::firstOrCreate(['key' => $key], ['value' => $value]);
        }
    }

    /**
     * @return array<string, string>
     */
    private function settings(): array
    {
        return [
            'brand.name' => 'PT. Solusi Teknologi Unggul',
            'brand.short' => 'SIMA',
            'brand.tagline' => 'Sistem Informasi Manajemen Aset',
            'contact.address' => '',
            'contact.email' => '',
            'contact.phone' => '',
            'labels.footer_copyright' => '',
            'login.bg_mode' => 'gradient',
            'login.bg_from' => '#eef1fc',
            'login.bg_to' => '#c7cff5',
            'login.bg_angle' => '135',
            'login.bg_overlay' => '60',
        ];
    }
}
