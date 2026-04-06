<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Maintenance extends Model
{
    use HasUuids;
    use HasFactory;

    protected $table = 'maintenance';

    protected $fillable = [
        'aset_id',
        'teknisi_id',
        'jenis',
        'deskripsi',
        'jadwal',
        'selesai_pada',
        'estimasi_biaya',
        'realisasi_biaya',
        'status',
        'catatan',
        'dokumen',
        'created_by',
    ];

    protected $casts = [
        'jadwal'          => 'date',
        'selesai_pada'    => 'date',
        'estimasi_biaya'  => 'decimal:2',
        'realisasi_biaya' => 'decimal:2',
    ];

    public function aset(): BelongsTo
    {
        return $this->belongsTo(Aset::class, 'aset_id');
    }

    public function teknisi(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teknisi_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // ── Scopes ─────────────────────────────────────────────

    public function scopeUpcoming(Builder $query): Builder
    {
        return $query->where('status', 'Upcoming')->orderBy('jadwal');
    }

    public function scopeJatuhTempo(Builder $query, int $hari = 7): Builder
    {
        return $query->where('status', 'Upcoming')
                     ->whereBetween('jadwal', [
                         now()->toDateString(),
                         now()->addDays($hari)->toDateString(),
                     ]);
    }
}
