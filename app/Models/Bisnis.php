<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;


class Bisnis extends Model
{
    protected $table = 'bisnis';

    protected $fillable = [
        'user_id',
        'nama_bisnis',
        'slug',
        'jenis_bisnis',
        'alamat',
        'info_pembayaran_cashless',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function produks(): HasMany
    {
        return $this->hasMany(Produk::class);
    }

    public function komplains(): HasMany
    {
        return $this->hasMany(Komplain::class);
    }

    public function pelanggans(): HasMany
    {
        return $this->hasMany(Pelanggan::class);
    }

    public function rekapKomplainBulanan(): HasMany
    {
        return $this->hasMany(RekapKomplainBulanan::class);
    }

    public function mutasiBarangs(): HasMany
    {
        return $this->hasMany(MutasiBarang::class);
    }

    public function transaksis(): HasMany
    {
        return $this->hasMany(Transaksi::class);
    }
}
