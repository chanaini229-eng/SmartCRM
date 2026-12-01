<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RekapKomplainBulanan extends Model
{
    protected $table = 'rekap_komplain_bulanan';

    protected $fillable = [
        'bisnis_id',
        'tahun',
        'bulan',
        'status_progres',
        'catatan_progres',
    ];

    public function bisnis(): BelongsTo
    {
        return $this->belongsTo(Bisnis::class);
    }
}
