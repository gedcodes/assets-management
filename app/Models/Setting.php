<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Pengaturan situs, satu baris per kunci (mis. brand.name, contact.phone).
 *
 * Jangan dibaca langsung dari tampilan: pakai App\Support\Settings, yang
 * menyusunnya bersarang, mengisi nilai bawaan, dan menyimpannya di cache.
 *
 * @property string $key
 * @property mixed $value
 */
class Setting extends Model
{
    /**
     * Tabel ini hanya punya updated_at.
     */
    public const CREATED_AT = null;

    protected $primaryKey = 'key';

    protected $keyType = 'string';

    public $incrementing = false;

    protected $fillable = ['key', 'value'];

    protected $casts = [
        'value' => 'json',
    ];
}
