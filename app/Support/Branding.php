<?php

namespace App\Support;

use App\Models\Setting;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/**
 * Logo dan ikon yang bisa diganti dari halaman Pengaturan Situs.
 *
 *   onLight  logo untuk latar terang: sidebar panel, halaman masuk, kop
 *            dokumen cetak dan laporan PDF
 *   onDark   logo untuk latar gelap/berwarna: header halaman publik aset
 *   favicon  ikon tab peramban
 *   loginBg  gambar latar halaman masuk (dipakai App\Support\LoginBackground)
 *
 * Berkas unggahan disimpan di disk `uploads` (public/uploads/branding) dan
 * jalurnya di tabel settings. Selama belum ada unggahan, logo bernilai null
 * dan tampilan memakai lambang bawaan aplikasi (ikon kotak + nama singkat).
 * Nama berkas unggahan acak, jadi mengganti logo otomatis melewati cache
 * peramban tanpa parameter versi.
 */
final class Branding
{
    public const ON_DARK = 'brand.logo_on_dark';

    public const ON_LIGHT = 'brand.logo_on_light';

    public const FAVICON = 'brand.favicon';

    /** Gambar latar halaman masuk (mode "gambar" pada LoginBackground). */
    public const LOGIN_BG = 'login.bg_image';

    private const DIRECTORY = 'branding';

    private const DEFAULT_FAVICON = '/favicon.ico';

    /**
     * @return array<int, string>
     */
    public static function keys(): array
    {
        return [self::ON_DARK, self::ON_LIGHT, self::FAVICON, self::LOGIN_BG];
    }

    /**
     * URL logo unggahan, atau null bila memakai lambang bawaan.
     *
     * @return array{onDark: string|null, onLight: string|null}
     */
    public static function logos(): array
    {
        return [
            'onDark' => self::url(self::ON_DARK),
            'onLight' => self::url(self::ON_LIGHT),
        ];
    }

    /**
     * URL relatif terhadap host supaya tidak terikat APP_URL, atau null bila
     * belum ada unggahan.
     */
    public static function url(string $key): ?string
    {
        $path = self::uploadedPath($key);

        return $path === null ? null : self::publicUrl($path);
    }

    public static function faviconUrl(): string
    {
        return self::url(self::FAVICON) ?? self::DEFAULT_FAVICON;
    }

    /**
     * Jalur berkas di disk, untuk dompdf: laporan PDF dirender tanpa akses
     * jaringan, jadi gambar harus dirujuk sebagai berkas lokal.
     */
    public static function filePath(string $key): ?string
    {
        $path = self::uploadedPath($key);

        return $path === null ? null : Storage::disk('uploads')->path($path);
    }

    public static function isCustom(string $key): bool
    {
        return self::uploadedPath($key) !== null;
    }

    public static function store(string $key, UploadedFile $file): void
    {
        $previous = self::uploadedPath($key);

        $path = Storage::disk('uploads')->putFile(self::DIRECTORY, $file);

        if ($path === false) {
            return;
        }

        // Lewat model, bukan query builder, supaya cache pengaturan dibatalkan.
        Setting::query()->updateOrCreate(['key' => $key], ['value' => $path]);

        if ($previous !== null) {
            Storage::disk('uploads')->delete($previous);
        }
    }

    /**
     * Kembali ke lambang bawaan dan hapus berkas unggahannya.
     */
    public static function reset(string $key): void
    {
        $previous = self::uploadedPath($key);

        Setting::query()->find($key)?->delete();

        if ($previous !== null) {
            Storage::disk('uploads')->delete($previous);
        }
    }

    private static function publicUrl(string $path): string
    {
        $base = parse_url((string) config('filesystems.disks.uploads.url'), PHP_URL_PATH);

        return '/'.trim(is_string($base) ? $base : 'uploads', '/').'/'.$path;
    }

    /**
     * Jalur berkas unggahan, atau null kalau belum ada atau berkasnya hilang.
     */
    private static function uploadedPath(string $key): ?string
    {
        $path = Settings::get($key);

        if (! is_string($path) || $path === '' || ! Storage::disk('uploads')->exists($path)) {
            return null;
        }

        return $path;
    }
}
