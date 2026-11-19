<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Komplain extends Model
{
    protected $table = 'komplain';

    protected $fillable = [
        'bisnis_id',
        'produk_id',
        'nama_pelanggan',
        'jenis_komentar',
        'isi_komplain',
        'status',
        'token_hash',
    ];

    public function bisnis(): BelongsTo
    {
        return $this->belongsTo(Bisnis::class);
    }

    public function produk(): BelongsTo
    {
        return $this->belongsTo(Produk::class);
    }

    public function balasan(): HasMany
    {
        return $this->hasMany(BalasanKomplain::class);
    }

    public function riwayat(): HasMany
    {
        return $this->hasMany(RiwayatKomplain::class);
    }
}
