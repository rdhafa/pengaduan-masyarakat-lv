<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable {
    protected $fillable = [
        'nik',
        'nama',
        'username',
        'password',
        'telp',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'password' => 'hashed',
    ];

    // Relasi: seorang user bisa punya banyak pengaduan
    public function pengaduans(): HasMany {
        return $this->hasMany(Pengaduan::class, 'user_id');
    }

    // Relasi: seorang petugas bisa menangani banyak pengaduan
    public function penanganan(): HasMany {
        return $this->hasMany(Pengaduan::class, 'petugas_id');
    }

    public function isMasyarakat(): bool {
        return $this->role === 'masyarakat';
    }

    public function isPetugas(): bool {
        return $this->role === 'petugas';
    }
}
