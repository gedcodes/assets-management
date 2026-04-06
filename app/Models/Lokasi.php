<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Lokasi extends Model
{
    use HasUuids;
    use HasFactory;

    protected $table = 'lokasi';

    protected $fillable = ['kode', 'nama', 'gedung', 'lantai', 'ruangan', 'alamat'];

    public function aset(): HasMany
    {
        return $this->hasMany(Aset::class, 'lokasi_id');
    }

    public function mutasiDari(): HasMany
    {
        return $this->hasMany(MutasiAset::class, 'dari_lokasi_id');
    }

    public function mutasiKe(): HasMany
    {
        return $this->hasMany(MutasiAset::class, 'ke_lokasi_id');
    }

    public function getAlamatLengkapAttribute(): string
    {
        return collect([$this->gedung, $this->lantai, $this->ruangan])
            ->filter()
            ->implode(' / ');
    }
}
