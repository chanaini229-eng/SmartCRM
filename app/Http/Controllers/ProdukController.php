<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Produk;
use App\Models\Ukuran;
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

    private function kategorisSaya(int $bisnisId)
    {
        if (Kategori::where('bisnis_id', $bisnisId)->count() === 0) {
            foreach (['Syari', 'Pashmina'] as $default) {
                Kategori::create(['bisnis_id' => $bisnisId, 'nama' => $default]);
            }
        }

        return Kategori::where('bisnis_id', $bisnisId)->orderBy('nama')->get();
    }

    private function ukuransSaya(int $bisnisId)
    {
        if (Ukuran::where('bisnis_id', $bisnisId)->count() === 0) {
            foreach (['S', 'M', 'XL'] as $default) {
                Ukuran::create(['bisnis_id' => $bisnisId, 'nama' => $default]);
            }
        }

        return Ukuran::where('bisnis_id', $bisnisId)->orderBy('id')->get();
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
        $kategoris = $this->kategorisSaya($bisnis->id);
        $ukurans = $this->ukuransSaya($bisnis->id);

        return view('produk.index', compact('produks', 'semuaProduk', 'bisnis', 'kategoris', 'ukurans'));
    }

    public function create()
    {
        $bisnisId = $this->bisnisSaya()->id;
        $kategoris = $this->kategorisSaya($bisnisId);
        $ukurans = $this->ukuransSaya($bisnisId);

        return view('produk.create', compact('kategoris', 'ukurans'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_produk' => 'required|string|max:255',
            'kategori' => ['required', 'string', 'max:60'],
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

        DB::transaction(function () use ($bisnis, $data, $request) {
            $produk = $bisnis->produks()->create($data);
            $this->simpanVarians($produk, $request);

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
        $produk->load('varians');
        $kategoris = $this->kategorisSaya($produk->bisnis_id);
        $ukurans = $this->ukuransSaya($produk->bisnis_id);

        return view('produk.edit', compact('produk', 'kategoris', 'ukurans'));
    }

    public function update(Request $request, Produk $produk)
    {
        abort_unless($produk->bisnis_id === $this->bisnisSaya()->id, 404);

        $data = $request->validate([
            'nama_produk' => 'required|string|max:255',
            'kategori' => ['required', 'string', 'max:60'],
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

        DB::transaction(function () use ($produk, $data, $stokLama, $stokBaru, $request) {
            $produk->update($data);
            $this->simpanVarians($produk, $request);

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

    private function simpanVarians(Produk $produk, Request $request): void
    {
        $variansInput = $request->input('varians', []);
        if (!is_array($variansInput) || count($variansInput) === 0) {
            return;
        }

        $produk->varians()->delete();

        $totalStok = 0;
        $tujuan = public_path('uploads/produk/varian');
        if (!is_dir($tujuan)) {
            mkdir($tujuan, 0755, true);
        }

        foreach ($variansInput as $idx => $item) {
            $warna = trim($item['warna'] ?? '');
            if ($warna === '') {
                continue;
            }

            $gambarPath = $item['existing_gambar'] ?? null;
            if ($request->hasFile("varians.{$idx}.gambar")) {
                $file = $request->file("varians.{$idx}.gambar");
                $namaFile = time() . '_' . $idx . '_' . Str::slug($warna) . '.' . $file->getClientOriginalExtension();
                $file->move($tujuan, $namaFile);
                $gambarPath = 'uploads/produk/varian/' . $namaFile;
            }

            $stokVarian = max(0, (int) ($item['stok'] ?? 0));
            $totalStok += $stokVarian;

            $produk->varians()->create([
                'ukuran' => trim($item['ukuran'] ?? 'M') ?: 'M',
                'warna' => $warna,
                'kode_warna' => $item['kode_warna'] ?? '#1C1917',
                'gambar' => $gambarPath,
                'stok' => $stokVarian,
            ]);
        }
    }

    public function storeKategori(Request $request)
    {
        $bisnis = $this->bisnisSaya();

        $data = $request->validate([
            'nama' => [
                'required',
                'string',
                'max:60',
                Rule::unique('kategoris', 'nama')->where('bisnis_id', $bisnis->id),
            ],
        ]);

        Kategori::create([
            'bisnis_id' => $bisnis->id,
            'nama' => trim($data['nama']),
        ]);

        return redirect()
            ->back()
            ->with('success', 'Kategori "' . trim($data['nama']) . '" berhasil ditambahkan.');
    }

    public function destroyKategori(Kategori $kategori)
    {
        abort_unless($kategori->bisnis_id === $this->bisnisSaya()->id, 404);

        $kategori->delete();

        return redirect()
            ->back()
            ->with('success', 'Kategori berhasil dihapus.');
    }

    public function storeUkuran(Request $request)
    {
        $bisnis = $this->bisnisSaya();

        $data = $request->validate([
            'nama' => [
                'required',
                'string',
                'max:30',
                Rule::unique('ukurans', 'nama')->where('bisnis_id', $bisnis->id),
            ],
        ]);

        Ukuran::create([
            'bisnis_id' => $bisnis->id,
            'nama' => trim($data['nama']),
        ]);

        return redirect()
            ->back()
            ->with('success', 'Ukuran "' . trim($data['nama']) . '" berhasil ditambahkan.');
    }

    public function updateUkuran(Request $request, Ukuran $ukuran)
    {
        abort_unless($ukuran->bisnis_id === $this->bisnisSaya()->id, 404);

        $data = $request->validate([
            'nama' => [
                'required',
                'string',
                'max:30',
                Rule::unique('ukurans', 'nama')->where('bisnis_id', $ukuran->bisnis_id)->ignore($ukuran->id),
            ],
        ]);

        $ukuran->update(['nama' => trim($data['nama'])]);

        return redirect()
            ->back()
            ->with('success', 'Ukuran berhasil diperbarui.');
    }

    public function destroyUkuran(Ukuran $ukuran)
    {
        abort_unless($ukuran->bisnis_id === $this->bisnisSaya()->id, 404);

        $ukuran->delete();

        return redirect()
            ->back()
            ->with('success', 'Ukuran berhasil dihapus.');
    }
}
