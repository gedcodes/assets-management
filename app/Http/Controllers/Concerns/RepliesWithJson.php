<?php

namespace App\Http\Controllers\Concerns;

use Illuminate\Http\JsonResponse;

/**
 * Bentuk balasan JSON untuk aksi yang dikirim lewat AJAX: {status, message, ...}.
 *
 * Galat validasi tidak lewat sini: Laravel sendiri membalas 422 berisi
 * `errors` untuk permintaan AJAX.
 */
trait RepliesWithJson
{
    /**
     * @param  array<string, mixed>  $extra
     */
    protected function ok(string $message, array $extra = []): JsonResponse
    {
        return response()->json(['status' => true, 'message' => $message, ...$extra]);
    }

    /**
     * Aksi ditolak aturan bisnis.
     */
    protected function fail(string $message, int $status = 422): JsonResponse
    {
        return response()->json(['status' => false, 'message' => $message], $status);
    }
}
