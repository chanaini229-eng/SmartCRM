<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pelanggan extends Model
{
    protected $table = 'pelanggans';

    protected $fillable = [
        'bisnis_id',
        'nama',
        'nomor_wa',
        'pesanan_favorit',
        'email',
        'catatan',
    ];

    public function bisnis(): BelongsTo
    {
        return $this->belongsTo(Bisnis::class);
    }

    /**
     * Format nomor WA ke format internasional untuk tautan WhatsApp (wa.me/62...)
     */
    public function getWaLinkAttribute(): ?string
    {
        if (!$this->nomor_wa) {
            return null;
        }

        // Hapus karakter non-digit
        $nomor = preg_replace('/[^0-9]/', '', $this->nomor_wa);

        // Jika diawali dengan 0, ubah ke 62
        if (str_starts_with($nomor, '0')) {
            $nomor = '62' . substr($nomor, 1);
        }

        return "https://wa.me/{$nomor}";
    }
}
