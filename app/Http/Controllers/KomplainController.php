<?php

namespace App\Http\Controllers;

use App\Models\Bisnis;
use App\Models\Komplain;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;

class KomplainController extends Controller
{
    // Menampilkan formulir komentar pelanggan
    public function form(string $slug)
    {
        $bisnis = Bisnis::where('slug', $slug)->firstOrFail();

        $produks = $bisnis->produks()
            ->where('aktif', true)
            ->get();

        return view('komplain.form', compact('bisnis', 'produks'));
    }

    // Menyimpan komentar pelanggan
    public function store(Request $request, string $slug)
    {
        $bisnis = Bisnis::where('slug', $slug)->firstOrFail();

        $data = $request->validate([
            'jenis_komentar' => [
                'required',
                Rule::in(['Kritik', 'Keluhan', 'Saran']),
            ],

            'produk_id' => [
                'nullable',
                'integer',
                Rule::exists('produks', 'id')
                    ->where('bisnis_id', $bisnis->id)
                    ->where('aktif', true),
            ],

            'isi_komplain' => [
                'required',
                'string',
                'max:5000',
            ],
        ]);

        // Membuat token rahasia untuk pelanggan
        $token = Str::random(64);

        // Menyimpan komentar ke database
        Komplain::create([
            'bisnis_id' => $bisnis->id,
            'produk_id' => $data['produk_id'] ?? null,
            'nama_pelanggan' => 'Anonim',
            'jenis_komentar' => $data['jenis_komentar'],
            'isi_komplain' => $data['isi_komplain'],
            'status' => 'Baru',
            'token_hash' => hash('sha256', $token),
        ]);

        // Membuat tautan rahasia pelanggan
        $urlPercakapan = url('/percakapan/' . $token);

        // Menampilkan halaman setelah komentar berhasil dikirim
        return view('komplain.terkirim', compact(
            'bisnis',
            'urlPercakapan'
        ));
    }

    // Menampilkan percakapan pelanggan melalui tautan rahasia
    public function percakapan(string $token)
    {
        // Mengubah token menjadi hash SHA-256
        $tokenHash = hash('sha256', $token);

        // Mencari komentar berdasarkan token rahasia
        $komplain = Komplain::with([
            'bisnis',
            'produk',
            'balasan.user',
            'riwayat.user'
        ])
        ->where('token_hash', $tokenHash)
        ->firstOrFail();

        // Menampilkan halaman percakapan pelanggan
        return view('komplain.percakapan', compact('komplain'));
    }
}
