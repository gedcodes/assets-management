<?php

namespace App\Support;

/**
 * Latar halaman masuk, diatur dari Pengaturan Situs.
 *
 *   gradient  dua warna (login.bg_from → login.bg_to) dengan arah login.bg_angle
 *   image     gambar unggahan (Branding::LOGIN_BG), dilapisi gradient yang sama
 *             dengan kepekatan login.bg_overlay persen supaya teks tetap terbaca
 *
 * Nilai warna sudah divalidasi saat disimpan, tetapi disaring lagi di sini
 * karena hasilnya dicetak langsung ke atribut style: nilai yang tidak sah
 * diganti bawaan, bukan diteruskan.
 */
final class LoginBackground
{
    public const MODES = ['gradient', 'image'];

    public const ANGLES = [
        '135' => 'Diagonal (kiri atas → kanan bawah)',
        '45' => 'Diagonal (kiri bawah → kanan atas)',
        '180' => 'Vertikal (atas → bawah)',
        '90' => 'Horizontal (kiri → kanan)',
    ];

    /**
     * Ambang kecerahan rata-rata (0–255) di bawahnya latar dianggap gelap.
     */
    private const DARK_THRESHOLD = 150;

    /**
     * @return array{mode: string, from: string, to: string, angle: int, overlay: int, image: string|null, css: string, dark: bool}
     */
    public static function current(): array
    {
        $from = self::color((string) Settings::get('login.bg_from'), Settings::DEFAULTS['login.bg_from']);
        $to = self::color((string) Settings::get('login.bg_to'), Settings::DEFAULTS['login.bg_to']);
        $angle = self::angle(Settings::get('login.bg_angle'));
        $overlay = max(0, min(90, (int) Settings::get('login.bg_overlay', Settings::DEFAULTS['login.bg_overlay'])));
        $image = Branding::url(Branding::LOGIN_BG);

        // Mode gambar tanpa gambar tersimpan jatuh ke gradient.
        $mode = Settings::get('login.bg_mode') === 'image' && $image !== null ? 'image' : 'gradient';

        return [
            'mode' => $mode,
            'from' => $from,
            'to' => $to,
            'angle' => $angle,
            'overlay' => $overlay,
            'image' => $image,
            'css' => self::css($mode, $from, $to, $angle, $overlay, $image),
            'dark' => self::isDark($from, $to),
        ];
    }

    public static function css(string $mode, string $from, string $to, int $angle, int $overlay, ?string $image): string
    {
        if ($mode === 'image' && $image !== null) {
            $alpha = round($overlay / 100, 2);

            return sprintf(
                'linear-gradient(%ddeg, %s, %s), url("%s") center / cover no-repeat',
                $angle,
                self::rgba($from, $alpha),
                self::rgba($to, $alpha),
                str_replace(['"', '\\', "\n", "\r"], '', $image),
            );
        }

        return sprintf('linear-gradient(%ddeg, %s, %s)', $angle, $from, $to);
    }

    /**
     * Latar gelap membuat teks di luar kartu (slogan, hak cipta) berwarna terang.
     */
    public static function isDark(string $from, string $to): bool
    {
        return (self::brightness($from) + self::brightness($to)) / 2 < self::DARK_THRESHOLD;
    }

    private static function color(string $value, string $default): string
    {
        return preg_match('/^#[0-9a-fA-F]{6}$/', $value) === 1 ? strtolower($value) : $default;
    }

    private static function angle(mixed $value): int
    {
        $value = (string) $value;

        return array_key_exists($value, self::ANGLES) ? (int) $value : (int) Settings::DEFAULTS['login.bg_angle'];
    }

    /**
     * @return array{0: int, 1: int, 2: int}
     */
    private static function rgb(string $hex): array
    {
        return [
            (int) hexdec(substr($hex, 1, 2)),
            (int) hexdec(substr($hex, 3, 2)),
            (int) hexdec(substr($hex, 5, 2)),
        ];
    }

    private static function rgba(string $hex, float $alpha): string
    {
        [$r, $g, $b] = self::rgb($hex);

        return "rgba({$r}, {$g}, {$b}, {$alpha})";
    }

    private static function brightness(string $hex): float
    {
        [$r, $g, $b] = self::rgb($hex);

        return 0.299 * $r + 0.587 * $g + 0.114 * $b;
    }
}
