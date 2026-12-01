<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProdukController extends Controller
{
    private function bisnisSaya()
    {
        return Auth::user()->bisnis()->firstOrFail();
    }

    public function index(Request $request)
    {
        $bisnis = $this->bisnisSaya();

        $query = Produk::where('bisnis_id', $bisnis->id);

        if ($kategori = $request->input('kategori')) {
            if ($kategori !== 'Semua') {
                $query->where('kategori', $kategori);
            }
        }

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_produk', 'like', "%{$search}%")
                  ->orWhere('warna', 'like', "%{$search}%")
                  ->orWhere('kategori', 'like', "%{$search}%");
            });
        }

        $produks = $query->latest()->get();
        $semuaProduk = Produk::where('bisnis_id', $bisnis->id)->get();

        return view('produk.index', compact('produks', 'semuaProduk', 'bisnis'));
    }

    public function create()
    {
        return view('produk.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_produk' => 'required|string|max:255',
            'kategori' => ['required', Rule::in(['Syari', 'Pashmina'])],
            'warna' => 'nullable|string|max:100',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'deskripsi' => 'nullable|string',
            'aktif' => 'required|boolean',
            'best_seller' => 'nullable|boolean',
        ]);

        $data['best_seller'] = $request->boolean('best_seller');

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $namaFile = time() . '_' . Str::slug($data['nama_produk']) . '.' . $file->getClientOriginalExtension();
            $tujuan = public_path('uploads/produk');
            if (!is_dir($tujuan)) {
                mkdir($tujuan, 0755, true);
            }
            $file->move($tujuan, $namaFile);
            $data['gambar'] = 'uploads/produk/' . $namaFile;
        }

        $bisnis = $this->bisnisSaya();

        DB::transaction(function () use ($bisnis, $data) {
            $produk = $bisnis->produks()->create($data);

            if ($produk->stok > 0) {
                $bisnis->mutasiBarangs()->create([
                    'produk_id' => $produk->id,
                    'jenis' => 'masuk',
                    'jumlah' => $produk->stok,
                    'harga_satuan' => $produk->harga,
                    'total_nominal' => $produk->stok * $produk->harga,
                    'tanggal' => now()->toDateString(),
                    'sumber_tujuan' => 'Stok Awal Produk',
                    'catatan' => 'Pencatatan otomatis stok awal saat tambah produk',
                ]);
            }
        });

        return redirect()
            ->route('produk.index')
            ->with('success', 'Produk hijab berhasil ditambahkan.');
    }

    public function edit(Produk $produk)
    {
        abort_unless($produk->bisnis_id === $this->bisnisSaya()->id, 404);

        return view('produk.edit', compact('produk'));
    }

    public function update(Request $request, Produk $produk)
    {
        abort_unless($produk->bisnis_id === $this->bisnisSaya()->id, 404);

        $data = $request->validate([
            'nama_produk' => 'required|string|max:255',
            'kategori' => ['required', Rule::in(['Syari', 'Pashmina'])],
            'warna' => 'nullable|string|max:100',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'deskripsi' => 'nullable|string',
            'aktif' => 'required|boolean',
            'best_seller' => 'nullable|boolean',
        ]);

        $data['best_seller'] = $request->boolean('best_seller');

        if ($request->hasFile('gambar')) {
            if ($produk->gambar && file_exists(public_path($produk->gambar))) {
                @unlink(public_path($produk->gambar));
            }
            $file = $request->file('gambar');
            $namaFile = time() . '_' . Str::slug($data['nama_produk']) . '.' . $file->getClientOriginalExtension();
            $tujuan = public_path('uploads/produk');
            if (!is_dir($tujuan)) {
                mkdir($tujuan, 0755, true);
            }
            $file->move($tujuan, $namaFile);
            $data['gambar'] = 'uploads/produk/' . $namaFile;
        }

        $stokLama = (int) $produk->stok;
        $stokBaru = (int) $data['stok'];

        DB::transaction(function () use ($produk, $data, $stokLama, $stokBaru) {
            $produk->update($data);

            // Jika stok bertambah saat edit produk, otomatis catat sebagai Barang Masuk
            if ($stokBaru > $stokLama) {
                $selisih = $stokBaru - $stokLama;
                $produk->bisnis->mutasiBarangs()->create([
                    'produk_id' => $produk->id,
                    'jenis' => 'masuk',
                    'jumlah' => $selisih,
                    'harga_satuan' => $produk->harga,
                    'total_nominal' => $selisih * $produk->harga,
                    'tanggal' => now()->toDateString(),
                    'sumber_tujuan' => 'Penambahan Stok Produk',
                    'catatan' => 'Pencatatan otomatis saat update stok produk',
                ]);
            }
        });

        return redirect()
            ->route('produk.index')
            ->with('success', 'Produk hijab berhasil diperbarui.');
    }

    public function destroy(Produk $produk)
    {
        abort_unless($produk->bisnis_id === $this->bisnisSaya()->id, 404);

        if ($produk->gambar && file_exists(public_path($produk->gambar))) {
            @unlink(public_path($produk->gambar));
        }

        $produk->delete();

        return redirect()
            ->route('produk.index')
            ->with('success', 'Produk berhasil dihapus.');
    }
}
