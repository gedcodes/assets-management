<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, HasUuids, Notifiable;

    protected $fillable = ['name', 'email', 'password', 'role', 'avatar', 'is_active'];
    protected $hidden   = ['password', 'remember_token'];
    protected $casts    = ['is_active' => 'boolean', 'password' => 'hashed'];

    public function isSuperAdmin(): bool   { return $this->role === 'superadmin'; }
    public function isUser(): bool         { return $this->role === 'user'; }

    public function aset(): HasMany        { return $this->hasMany(Aset::class, 'pic_id'); }
    public function mutasi(): HasMany      { return $this->hasMany(MutasiAset::class, 'created_by'); }
    public function maintenance(): HasMany { return $this->hasMany(Maintenance::class, 'teknisi_id'); }
}
