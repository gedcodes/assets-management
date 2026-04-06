<?php
// ============================================================
//  CATATAN: Semua model menggunakan trait HasUuids bawaan
//  Laravel 9+. Pastikan kolom `id` di migration adalah uuid().
//
//  Jika Laravel < 9, ganti HasUuids dengan boot() manual:
//
//  protected static function boot() {
//      parent::boot();
//      static::creating(fn($m) => $m->id ??= (string) Str::uuid());
//  }
// ============================================================






















// ============================
//  app/Models/Laporan.php
// ============================
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Laporan extends Model
{
    use HasUuids;

    public $timestamps = false;

    protected $fillable = [
        'judul', 'tipe', 'format',
        'file_path', 'ukuran_file', 'parameter', 'dibuat_oleh',
    ];

    protected $casts = [
        'parameter'  => 'array',
        'created_at' => 'datetime',
    ];

    public function pembuatLaporan(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dibuat_oleh');
    }
}
