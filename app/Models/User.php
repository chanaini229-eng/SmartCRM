<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password'])]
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
        ];
    }

    // Satu pengguna dapat memiliki banyak bisnis
    public function bisnis(): HasMany
    {
        return $this->hasMany(Bisnis::class);
    }

    // Satu pengguna dapat membuat banyak balasan
    public function balasanKomplain(): HasMany
    {
        return $this->hasMany(BalasanKomplain::class);
    }

    // Satu pengguna dapat memiliki banyak riwayat perubahan status
    public function riwayatKomplain(): HasMany
    {
        return $this->hasMany(RiwayatKomplain::class);
    }
}
