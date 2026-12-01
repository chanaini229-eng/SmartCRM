<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role', 'nomor_wa', 'poin_loyalitas'])]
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
            'poin_loyalitas' => 'integer',
        ];
    }

    public function isPenjual(): bool
    {
        return $this->role === 'penjual';
    }

    public function isPembeli(): bool
    {
        return $this->role === 'pembeli';
    }

    public function bisnis(): HasMany
    {
        return $this->hasMany(Bisnis::class);
    }

    public function pembelian(): HasMany
    {
        return $this->hasMany(MutasiBarang::class, 'pembeli_id');
    }

    public function transaksis(): HasMany
    {
        return $this->hasMany(Transaksi::class, 'pembeli_id');
    }

    public function balasanKomplain(): HasMany
    {
        return $this->hasMany(BalasanKomplain::class);
    }

    public function riwayatKomplain(): HasMany
    {
        return $this->hasMany(RiwayatKomplain::class);
    }
}
