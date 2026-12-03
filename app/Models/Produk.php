<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Produk extends Model
{
    protected $table = 'produks';

    protected $fillable = [
        'bisnis_id',
        'nama_produk',
        'kategori',
        'warna',
        'gambar',
        'harga',
        'stok',
        'deskripsi',
        'aktif',
        'best_seller',
    ];

    protected function casts(): array
    {
        return [
            'harga' => 'decimal:2',
            'stok' => 'integer',
            'aktif' => 'boolean',
            'best_seller' => 'boolean',
        ];
    }

    public function bisnis(): BelongsTo
    {
        return $this->belongsTo(Bisnis::class);
    }

    public function komplains(): HasMany
    {
        return $this->hasMany(Komplain::class);
    }

    public function mutasiBarangs(): HasMany
    {
        return $this->hasMany(MutasiBarang::class);
    }

    public function varians(): HasMany
    {
        return $this->hasMany(ProdukVarian::class);
    }
}
