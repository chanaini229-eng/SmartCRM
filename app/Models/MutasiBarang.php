<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MutasiBarang extends Model
{
    protected $table = 'mutasi_barangs';

    protected $fillable = [
        'bisnis_id',
        'produk_id',
        'pembeli_id',
        'transaksi_id',
        'jenis',
        'jumlah',
        'harga_satuan',
        'total_nominal',
        'tanggal',
        'sumber_tujuan',
        'metode_pembayaran',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'jumlah' => 'integer',
            'harga_satuan' => 'decimal:2',
            'total_nominal' => 'decimal:2',
        ];
    }

    public function bisnis(): BelongsTo
    {
        return $this->belongsTo(Bisnis::class);
    }

    public function produk(): BelongsTo
    {
        return $this->belongsTo(Produk::class);
    }

    public function pembeli(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pembeli_id');
    }

    public function transaksi(): BelongsTo
    {
        return $this->belongsTo(Transaksi::class, 'transaksi_id');
    }
}
