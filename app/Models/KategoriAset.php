<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KategoriAset extends Model
{
    use HasUuids;

    protected $table    = 'kategori_aset';
    protected $fillable = ['kode', 'nama', 'metode_depresiasi', 'tarif_depresiasi', 'keterangan'];
    protected $casts    = ['tarif_depresiasi' => 'decimal:2'];

    public function aset(): HasMany
    {
        return $this->hasMany(Aset::class, 'kategori_id');
    }

    public function getMetodeLabelAttribute(): string
    {
        return match ($this->metode_depresiasi) {
            'garis_lurus'   => 'Garis Lurus (Straight-Line)',
            'saldo_menurun' => 'Saldo Menurun (Declining Balance)',
            default         => $this->metode_depresiasi,
        };
    }
}
