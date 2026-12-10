<?php

namespace App\Support;

use BaconQrCode\Common\ErrorCorrectionLevel;
use BaconQrCode\Encoder\Encoder;

/**
 * Matriks modul QR Code untuk dicetak printer thermal Bluetooth.
 *
 * Printer thermal tidak membaca SVG: halaman cetak stiker menggambar QR
 * sebagai raster ESC/POS (public/js/sima-escpos.js). Matriksnya dihitung di
 * sini, dengan pustaka yang sama dengan simple-qrcode, supaya browser cukup
 * memperbesar tiap modul menjadi kotak titik bulat tanpa resampling yang
 * membuat tepinya kabur.
 *
 * Tiap baris berupa string '0'/'1' (1 = modul hitam), tanpa zona tenang:
 * kertas di sekelilingnya sudah putih.
 */
final class QrMatrix
{
    /**
     * Koreksi galat M (±15%): stiker aset mudah tergores, dan ukurannya
     * masih kecil untuk URL halaman publik aset.
     *
     * @return list<string>
     */
    public static function rows(string $text): array
    {
        $matrix = Encoder::encode($text, ErrorCorrectionLevel::M(), Encoder::DEFAULT_BYTE_MODE_ECODING)->getMatrix();

        $rows = [];

        for ($y = 0; $y < $matrix->getHeight(); $y++) {
            $row = '';

            for ($x = 0; $x < $matrix->getWidth(); $x++) {
                $row .= $matrix->get($x, $y) === 1 ? '1' : '0';
            }

            $rows[] = $row;
        }

        return $rows;
    }
}
