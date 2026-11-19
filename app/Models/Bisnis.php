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
}
