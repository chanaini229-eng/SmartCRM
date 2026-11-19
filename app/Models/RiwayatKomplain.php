<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiwayatKomplain extends Model
{
    protected $table = 'riwayat_komplain';

    public $timestamps = false;

    protected $fillable = [
        'komplain_id',
        'user_id',
        'status_sebelumnya',
        'status_baru',
        'catatan',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
        ];
    }

    public function komplain(): BelongsTo
    {
        return $this->belongsTo(Komplain::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
