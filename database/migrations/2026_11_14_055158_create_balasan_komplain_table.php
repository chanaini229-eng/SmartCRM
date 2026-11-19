<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BalasanKomplain extends Model
{
    protected $table = 'balasan_komplain';

    protected $fillable = [
        'komplain_id',
        'user_id',
        'isi_balasan',
    ];

    public function komplain(): BelongsTo
    {
        return $this->belongsTo(Komplain::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
