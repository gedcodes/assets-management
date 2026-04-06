<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MasterKondisi extends Model
{
    use HasUuids;

    protected $table      = 'master_kondisi';
    public    $timestamps = false;
    protected $fillable   = ['kode', 'label', 'warna', 'urutan'];

    public function aset(): HasMany
    {
        return $this->hasMany(Aset::class, 'kondisi_id');
    }
}
