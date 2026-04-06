<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Depresiasi extends Model
{
    use HasUuids;
    use HasFactory;

    protected $table = 'depresiasi';

    public $timestamps = false;

    protected $fillable = [
        'aset_id',
        'tahun',
        'metode',
        'nilai_awal',
        'beban_depresiasi',
        'akumulasi_depresiasi',
        'nilai_buku',
    ];

    protected $casts = [
        'nilai_awal'           => 'decimal:2',
        'beban_depresiasi'     => 'decimal:2',
        'akumulasi_depresiasi' => 'decimal:2',
        'nilai_buku'           => 'decimal:2',
    ];

    public function aset(): BelongsTo
    {
        return $this->belongsTo(Aset::class, 'aset_id');
    }
}
