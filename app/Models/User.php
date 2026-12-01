<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'name',
    'email',
    'password',
    'role',
    'is_active',
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    // Relasi dengan tabel penjualan
    public function penjualans(): HasMany
    {
        return $this->hasMany(Penjualan::class, 'user_id');
    }

    // Relasi dengan tabel stok masuk
    public function stokMasuks(): HasMany
    {
        return $this->hasMany(StokMasuk::class, 'user_id');
    }

    // Relasi dengan tabel stok keluar
    public function stokKeluars(): HasMany
    {
        return $this->hasMany(StokKeluar::class, 'user_id');
    }

    // Memeriksa apakah pengguna adalah Admin
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    // Memeriksa apakah pengguna adalah Kasir
    public function isKasir(): bool
    {
        return $this->role === 'kasir';
    }
}
