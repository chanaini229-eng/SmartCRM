<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProdukVarian extends Model
{
    protected $fillable = [
        'produk_id',
        'ukuran',
        'warna',
        'kode_warna',
        'gambar',
        'stok',
    ];

    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }
}
