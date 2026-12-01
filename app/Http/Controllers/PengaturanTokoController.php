<?php

namespace App\Http\Controllers;

use App\Models\Bisnis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class PengaturanTokoController extends Controller
{
    public function edit()
    {
        $user = Auth::user();
        $bisnis = $user->bisnis()->firstOrFail();

        return view('pengaturan.toko', compact('bisnis'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        $bisnis = $user->bisnis()->firstOrFail();

        $data = $request->validate([
            'nama_bisnis' => ['required', 'string', 'max:255'],
            'jenis_bisnis' => ['required', 'string', 'max:100'],
            'alamat' => ['nullable', 'string', 'max:255'],
            'info_pembayaran_cashless' => ['nullable', 'string', 'max:500'],
        ]);

        if ($data['nama_bisnis'] !== $bisnis->nama_bisnis) {
            $slugDasar = Str::slug($data['nama_bisnis']);
            $slug = $slugDasar;
            $nomor = 1;

            while (Bisnis::where('slug', $slug)->where('id', '!=', $bisnis->id)->exists()) {
                $slug = $slugDasar . '-' . $nomor;
                $nomor++;
            }

            $data['slug'] = $slug;
        }

        $bisnis->update($data);

        return redirect()->route('toko.pengaturan')
            ->with('success', 'Nama dan profil toko berhasil diperbarui!');
    }
}
