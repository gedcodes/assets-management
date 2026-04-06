<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Aset extends Model
{
    use HasUuids;
    use HasFactory;

    protected $table = 'aset';

    protected $fillable = [
        'kode',
        'nama',
        'deskripsi',
        'kategori_id',
        'lokasi_id',
        'kondisi_id',
        'pic_id',
        'nilai_perolehan',
        'nilai_sisa',
        'tanggal_perolehan',
        'umur_manfaat',
        'nomor_seri',
        'merek',
        'spesifikasi',
        'foto',
        'qr_code',
        'is_aktif',
        'created_by',
    ];

    protected $casts = [
        'nilai_perolehan'   => 'decimal:2',
        'nilai_sisa'        => 'decimal:2',
        'tanggal_perolehan' => 'date',
        'is_aktif'          => 'boolean',
    ];

    // ── Relations ──────────────────────────────────────────

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(KategoriAset::class, 'kategori_id');
    }

    public function lokasi(): BelongsTo
    {
        return $this->belongsTo(Lokasi::class, 'lokasi_id');
    }

    public function kondisi(): BelongsTo
    {
        return $this->belongsTo(MasterKondisi::class, 'kondisi_id');
    }

    public function pic(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pic_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function mutasi(): HasMany
    {
        return $this->hasMany(MutasiAset::class, 'aset_id')->latest('tanggal');
    }

    public function maintenance(): HasMany
    {
        return $this->hasMany(Maintenance::class, 'aset_id')->latest('jadwal');
    }

    public function depresiasi(): HasMany
    {
        return $this->hasMany(Depresiasi::class, 'aset_id')->orderBy('tahun');
    }

    // ── Computed Attributes ─────────────────────────────────

    public function getNilaiBukuAttribute(): float
    {
        $last = $this->depresiasi()->orderByDesc('tahun')->first();
        return (float) ($last?->nilai_buku ?? $this->nilai_perolehan);
    }

    // ── Scopes ─────────────────────────────────────────────

    public function scopeAktif($query)
    {
        return $query->where('is_aktif', true);
    }

    public function scopeSearch($query, string $keyword)
    {
        return $query->where(function ($q) use ($keyword) {
            $q->where('nama', 'like', "%{$keyword}%")
              ->orWhere('kode', 'like', "%{$keyword}%");
        });
    }
}
