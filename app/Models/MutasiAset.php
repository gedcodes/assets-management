<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MutasiAset extends Model
{
    use HasUuids;

    protected $table      = 'mutasi_aset';
    public    $timestamps = false;

    protected $fillable = [
        'aset_id',
        'dari_lokasi_id',
        'ke_lokasi_id',
        'pic_id',
        'jenis_mutasi',
        'tanggal',
        'keterangan',
        'dokumen_berita_acara',
        'created_by',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function aset(): BelongsTo
    {
        return $this->belongsTo(Aset::class, 'aset_id');
    }

    public function dariLokasi(): BelongsTo
    {
        return $this->belongsTo(Lokasi::class, 'dari_lokasi_id');
    }

    public function keLokasi(): BelongsTo
    {
        return $this->belongsTo(Lokasi::class, 'ke_lokasi_id');
    }

    public function pic(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pic_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
