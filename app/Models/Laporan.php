<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Laporan extends Model
{
    use HasUuids;

    public $timestamps = false;

    protected $fillable = [
        'judul',
        'tipe',
        'format',
        'file_path',
        'ukuran_file',
        'parameter',
        'dibuat_oleh',
    ];

    protected $casts = [
        'parameter'  => 'array',
        'created_at' => 'datetime',
    ];

    public function pembuat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dibuat_oleh');
    }
}
