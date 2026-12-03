<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Transaksi extends Model
{
    protected $table = 'transaksis';

    protected $fillable = [
        'bisnis_id',
        'pembeli_id',
        'kode_transaksi',
        'metode_pembayaran',
        'detail_pembayaran',
        'bukti_pembayaran',
        'total_harga',
        'poin_didapat',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'total_harga' => 'decimal:2',
            'poin_didapat' => 'integer',
        ];
    }

    public function bisnis(): BelongsTo
    {
        return $this->belongsTo(Bisnis::class);
    }

    public function pembeli(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pembeli_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(MutasiBarang::class, 'transaksi_id');
    }
}
