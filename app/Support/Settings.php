<?php

namespace App\Support;

use App\Models\Setting;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Cache;

/**
 * Satu-satunya tempat aplikasi membaca pengaturan situs.
 *
 * Kunci di database datar dan bertitik (contact.phone). Di sini dijadikan pohon
 * (contact.phone → ['contact' => ['phone' => ...]]) supaya tampilan cukup
 * menulis $site['contact']['phone'] atau Settings::get('contact.phone').
 *
 * Nilai yang belum pernah disimpan memakai DEFAULTS, sehingga aplikasi tetap
 * tampil benar sebelum seeder dijalankan atau admin membuka halaman pengaturan.
 *
 * Yang dicache adalah array biasa, bukan model. Invalidasi memakai stempel
 * versi, bukan cache tag (driver file dan database tidak mendukung tag):
 * SettingObserver menaikkan nomor versi sehingga kunci lama tidak terjangkau
 * dan kedaluwarsa sendiri.
 */
final class Settings
{
    /**
     * Nilai bawaan tiap kunci. Kunci yang tidak ada di sini tidak akan dibaca
     * oleh kode mana pun, jadi menambah kunci baru berarti menambahkannya di
     * sini, di SettingController, dan di form pengaturan.
     *
     * @var array<string, string>
     */
    public const DEFAULTS = [
        'brand.name' => 'PT. Solusi Teknologi Unggul',
        'brand.short' => 'SIMA',
        'brand.tagline' => 'Sistem Informasi Manajemen Aset',
        'contact.address' => '',
        'contact.email' => '',
        'contact.phone' => '',
        // Kosong berarti disusun otomatis: "© <tahun> <nama perusahaan>".
        'labels.footer_copyright' => '',

        // Latar halaman masuk; lihat App\Support\LoginBackground.
        'login.bg_mode' => 'gradient',
        'login.bg_from' => '#eef1fc',
        'login.bg_to' => '#c7cff5',
        'login.bg_angle' => '135',
        'login.bg_overlay' => '60',
    ];

    private const TTL_DAYS = 7;

    public static function flush(): void
    {
        Cache::forever('settings:version', self::version() + 1);
    }

    /**
     * Seluruh pengaturan, bersarang.
     *
     * @return array<string, mixed>
     */
    public static function all(): array
    {
        return Cache::remember(self::key(), now()->addDays(self::TTL_DAYS), function (): array {
            $tree = [];

            foreach (self::DEFAULTS as $key => $default) {
                Arr::set($tree, $key, $default);
            }

            foreach (Setting::all() as $setting) {
                Arr::set($tree, $setting->key, $setting->value);
            }

            // Alamat boleh berformat dan dicetak sebagai HTML, jadi disaring
            // lagi di sini walau sudah disaring saat disimpan.
            Arr::set($tree, 'contact.address', RichText::clean((string) Arr::get($tree, 'contact.address')));

            return $tree;
        });
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        return Arr::get(self::all(), $key, $default);
    }

    /**
     * Baris hak cipta: teks dari admin dengan :year diganti tahun berjalan,
     * atau susunan bawaan bila dikosongkan.
     */
    public static function copyright(): string
    {
        $custom = trim((string) self::get('labels.footer_copyright', ''));
        $year = (string) now()->year;

        if ($custom !== '') {
            return str_replace(':year', $year, $custom);
        }

        return '© '.$year.' '.self::get('brand.name', '');
    }

    private static function key(): string
    {
        return 'settings:v'.self::version();
    }

    private static function version(): int
    {
        $version = Cache::get('settings:version');

        if (! is_int($version)) {
            $version = 1;
            Cache::forever('settings:version', $version);
        }

        return $version;
    }
}
