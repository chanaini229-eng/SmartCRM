<?php

namespace App\Http\Controllers;

use App\Models\Bisnis;
use App\Models\Produk;
use App\Models\Transaksi;
use App\Models\Ukuran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class TokoPembeliController extends Controller
{
    public function etalase(Request $request)
    {
        $bisnis = Bisnis::first();
        $kategori = $request->input('kategori', 'Semua');
        $search = $request->input('search');

        $produks = collect();
        if ($bisnis) {
            $query = $bisnis->produks()->where('aktif', true);

            if ($kategori === 'Best Seller') {
                $query->where('best_seller', true);
            } elseif ($kategori !== 'Semua') {
                $query->where('kategori', $kategori);
            }

            if ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama_produk', 'like', "%{$search}%")
                      ->orWhere('warna', 'like', "%{$search}%")
                      ->orWhere('kategori', 'like', "%{$search}%");
                });
            }

            $produks = $query->with('varians')->latest()->get();
        }

        $keranjang = session('keranjang', []);
        $totalItemKeranjang = array_sum(array_column($keranjang, 'jumlah'));
        $ukurans = $bisnis ? Ukuran::where('bisnis_id', $bisnis->id)->pluck('nama') : collect();
        $produkMap = $bisnis ? $bisnis->produks()->with('varians')->get()->keyBy('id') : collect();

        return view('toko.etalase', compact(
            'bisnis',
            'produks',
            'kategori',
            'search',
            'keranjang',
            'totalItemKeranjang',
            'ukurans',
            'produkMap'
        ));
    }

    public function detail(Produk $produk)
    {
        abort_unless($produk->aktif, 404);
        $produk->load('varians', 'bisnis');
        $bisnis = $produk->bisnis;
        $keranjang = session('keranjang', []);
        $totalItemKeranjang = array_sum(array_column($keranjang, 'jumlah'));

        return view('toko.detail', compact('produk', 'bisnis', 'keranjang', 'totalItemKeranjang'));
    }

    public function tambahKeranjang(Request $request, $id)
    {
        $produk = Produk::where('aktif', true)->findOrFail($id);

        if ($produk->stok < 1) {
            return back()->with('error', 'Maaf, stok produk "' . $produk->nama_produk . '" sedang habis.');
        }

        $qty = max(1, (int) $request->input('jumlah', 1));
        $keranjang = session('keranjang', []);

        $qtySaatIni = $keranjang[$id]['jumlah'] ?? 0;
        if (($qtySaatIni + $qty) > $produk->stok) {
            return back()->with('error', 'Jumlah melebihi stok tersedia (' . $produk->stok . ' pcs).');
        }

        $keranjang[$id] = [
            'id' => $produk->id,
            'nama' => $produk->nama_produk,
            'kategori' => $produk->kategori,
            'warna' => $request->input('warna', $produk->warna),
            'ukuran' => $request->input('ukuran'),
            'harga' => (float) $produk->harga,
            'jumlah' => $qtySaatIni + $qty,
        ];

        session(['keranjang' => $keranjang]);

        if ($request->boolean('beli_sekarang')) {
            return redirect()->route('toko.etalase')->with('open_cart', true);
        }

        return back()->with('success', '"' . $produk->nama_produk . '" ditambahkan ke tas belanja.');
    }

    public function updateKeranjang(Request $request, $id)
    {
        $keranjang = session('keranjang', []);
        if (!isset($keranjang[$id])) {
            return back()->with('open_cart', true);
        }

        $produk = Produk::find($id);
        $aksi = $request->input('aksi');

        if ($aksi === 'tambah') {
            $newQty = $keranjang[$id]['jumlah'] + 1;
            if ($produk && $newQty > $produk->stok) {
                return back()->with('error', 'Jumlah melebihi stok tersedia (' . $produk->stok . ' pcs).')->with('open_cart', true);
            }
            $keranjang[$id]['jumlah'] = $newQty;
        } elseif ($aksi === 'kurang') {
            $newQty = $keranjang[$id]['jumlah'] - 1;
            if ($newQty <= 0) {
                unset($keranjang[$id]);
            } else {
                $keranjang[$id]['jumlah'] = $newQty;
            }
        }

        if (isset($keranjang[$id])) {
            if ($request->has('warna')) {
                $keranjang[$id]['warna'] = $request->input('warna');
            }
            if ($request->has('ukuran')) {
                $keranjang[$id]['ukuran'] = $request->input('ukuran');
            }
        }

        session(['keranjang' => $keranjang]);

        return back()->with('open_cart', true);
    }

    public function hapusKeranjang($id)
    {
        $keranjang = session('keranjang', []);
        unset($keranjang[$id]);
        session(['keranjang' => $keranjang]);

        return back()->with('success', 'Item dihapus dari tas belanja.');
    }

    public function checkout(Request $request)
    {
        $user = Auth::user();
        $keranjang = session('keranjang', []);

        if (empty($keranjang)) {
            return back()->with('error', 'Tas belanja Anda masih kosong.');
        }

        $validated = $request->validate([
            'item_dipilih' => ['required', 'array', 'min:1'],
            'item_dipilih.*' => ['required'],
            'metode_pembayaran' => ['required', Rule::in(['Cash', 'Cashless'])],
            'detail_pembayaran' => ['nullable', 'string', 'max:100'],
        ], [
            'item_dipilih.required' => 'Pilih minimal 1 produk di tas belanja untuk di-checkout.',
            'item_dipilih.min' => 'Pilih minimal 1 produk di tas belanja untuk di-checkout.',
        ]);

        $itemDipilihIds = array_map('strval', $validated['item_dipilih']);
        $itemsCheckout = array_filter($keranjang, function ($item, $key) use ($itemDipilihIds) {
            return in_array((string) $key, $itemDipilihIds, true) || in_array((string) $item['id'], $itemDipilihIds, true);
        }, ARRAY_FILTER_USE_BOTH);

        if (empty($itemsCheckout)) {
            return back()->with('error', 'Produk yang dipilih tidak ditemukan di tas belanja.');
        }

        $bisnis = Bisnis::firstOrFail();

        $detailPembayaran = $validated['detail_pembayaran']
            ?: ($validated['metode_pembayaran'] === 'Cash' ? 'Tunai / Bayar di Toko (COD)' : 'QRIS / Transfer Bank');

        $buktiPath = null;
        if ($validated['metode_pembayaran'] === 'Cashless' && !$request->hasFile('bukti_pembayaran')) {
            return back()->with('error', 'Silakan upload bukti transfer/pembayaran terlebih dahulu sebelum checkout.');
        }

        if ($request->hasFile('bukti_pembayaran')) {
            $request->validate(['bukti_pembayaran' => 'image|mimes:jpg,jpeg,png,webp|max:2048']);
            $file = $request->file('bukti_pembayaran');
            $namaFile = time() . '_bukti_' . Str::random(6) . '.' . $file->getClientOriginalExtension();
            $tujuan = public_path('uploads/bukti');
            if (!is_dir($tujuan)) {
                mkdir($tujuan, 0755, true);
            }
            $file->move($tujuan, $namaFile);
            $buktiPath = 'uploads/bukti/' . $namaFile;
        }

        $transaksiDibuat = null;

        try {
            $transaksiDibuat = DB::transaction(function () use ($itemsCheckout, $user, $bisnis, $validated, $detailPembayaran, $request, $buktiPath) {
                $totalBelanja = 0;

                foreach ($itemsCheckout as $item) {
                    $produk = Produk::lockForUpdate()->findOrFail($item['id']);
                    if ($produk->stok < $item['jumlah']) {
                        throw new \Exception('Stok "' . $produk->nama_produk . '" tidak mencukupi (tersisa ' . $produk->stok . ').');
                    }
                    $totalBelanja += $produk->harga * $item['jumlah'];
                }

                $poinTerpakai = 0;
                $diskonPoin = 0;
                if ($request->boolean('gunakan_poin') && $user->poin_loyalitas > 0) {
                    $poinTerpakai = min((int) $user->poin_loyalitas, (int) floor($totalBelanja / 1000));
                    $diskonPoin = $poinTerpakai * 1000;
                }

                $totalAkhir = max(0, $totalBelanja - $diskonPoin);
                $poinBaru = (int) floor($totalAkhir / 10000);
                $kode = 'INV-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4));
                $detailFinal = $detailPembayaran . ($diskonPoin > 0 ? ' | Diskon ' . $poinTerpakai . ' Poin (-Rp ' . number_format($diskonPoin, 0, ',', '.') . ')' : '');

                $transaksi = Transaksi::create([
                    'bisnis_id' => $bisnis->id,
                    'pembeli_id' => $user->id,
                    'kode_transaksi' => $kode,
                    'metode_pembayaran' => $validated['metode_pembayaran'],
                    'detail_pembayaran' => $detailFinal,
                    'bukti_pembayaran' => $buktiPath,
                    'total_harga' => $totalAkhir,
                    'poin_didapat' => $poinBaru,
                    'status' => 'Lunas',
                ]);

                foreach ($itemsCheckout as $item) {
                    $produk = Produk::lockForUpdate()->findOrFail($item['id']);
                    $subtotal = $produk->harga * $item['jumlah'];

                    // Kurangi stok
                    $produk->decrement('stok', $item['jumlah']);

                    // Otomatis tercatat sebagai Barang Keluar
                    $bisnis->mutasiBarangs()->create([
                        'produk_id' => $produk->id,
                        'pembeli_id' => $user->id,
                        'transaksi_id' => $transaksi->id,
                        'jenis' => 'keluar',
                        'jumlah' => $item['jumlah'],
                        'harga_satuan' => $produk->harga,
                        'total_nominal' => $subtotal,
                        'tanggal' => now()->toDateString(),
                        'sumber_tujuan' => 'Pembeli: ' . $user->name,
                        'metode_pembayaran' => $validated['metode_pembayaran'] . ' (' . $detailPembayaran . ')',
                        'catatan' => 'Checkout Struk ' . $kode,
                    ]);
                }

                if ($poinTerpakai > 0) {
                    $user->decrement('poin_loyalitas', $poinTerpakai);
                }

                if ($poinBaru > 0) {
                    $user->increment('poin_loyalitas', $poinBaru);
                }

                return $transaksi;
            });
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }

        // Hapus hanya item yang di-checkout, sisakan item yang tidak dipilih di keranjang
        foreach ($itemsCheckout as $key => $item) {
            unset($keranjang[$key]);
            unset($keranjang[$item['id']]);
        }
        session(['keranjang' => $keranjang]);

        return redirect()->route('pembeli.struk', $transaksiDibuat->kode_transaksi)
            ->with('success', 'Pembayaran berhasil diproses! Berikut struk pembelian Anda.');
    }

    public function struk(string $kode)
    {
        $user = Auth::user();
        $transaksi = Transaksi::with(['bisnis', 'pembeli', 'items.produk'])
            ->where('kode_transaksi', $kode)
            ->firstOrFail();

        if ($user->isPembeli() && $transaksi->pembeli_id !== $user->id) {
            abort(403);
        }

        return view('pembeli.struk', compact('transaksi'));
    }

    public function pesanan()
    {
        $user = Auth::user();
        $bisnis = Bisnis::first();

        $riwayatTransaksi = $user->transaksis()
            ->with('items.produk')
            ->latest()
            ->paginate(10);

        $totalBelanja = $user->transaksis()->sum('total_harga');
        $totalItem = $user->pembelian()->sum('jumlah');

        return view('pembeli.pesanan', compact(
            'user',
            'bisnis',
            'riwayatTransaksi',
            'totalBelanja',
            'totalItem'
        ));
    }

    public function asistenBelanja(Request $request)
    {
        $pesan = trim($request->input('pesan', ''));
        if ($pesan === '') {
            return response()->json(['jawaban' => 'Silakan tulis pertanyaan Anda seputar produk atau stok kami.']);
        }

        $bisnis = Bisnis::first();
        $produks = $bisnis
            ? $bisnis->produks()->where('aktif', true)->with('varians')->get()
            : collect();

        $katalog = $produks->map(function ($p) {
            $varian = $p->varians->pluck('warna')->filter()->implode(', ');
            return "- {$p->nama_produk} (Kategori: {$p->kategori}, Harga: Rp " . number_format($p->harga, 0, ',', '.') . ", Stok: {$p->stok} pcs" . ($varian ? ", Varian: {$varian}" : '') . ")";
        })->implode("\n");

        $apiKey = env('GEMINI_API_KEY');
        $jawaban = null;

        if ($apiKey) {
            try {
                $prompt = "Kamu adalah Asisten Belanja AI yang ramah dan membantu untuk toko hijab T&A. Jawab pertanyaan pelanggan dengan singkat, jelas, dan sopan dalam Bahasa Indonesia (tanpa emoji) berdasarkan daftar produk berikut:\n{$katalog}\n\nPertanyaan pelanggan: {$pesan}";
                $res = Http::timeout(15)->post(
                    "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key={$apiKey}",
                    [
                        'contents' => [
                            ['parts' => [['text' => $prompt]]],
                        ],
                    ]
                );

                if ($res->successful()) {
                    $jawaban = trim($res->json('candidates.0.content.parts.0.text', ''));
                }
            } catch (\Throwable $e) {
                $jawaban = null;
            }
        }

        if (!$jawaban) {
            $lower = mb_strtolower($pesan);
            $cocok = $produks->filter(function ($p) use ($lower) {
                return str_contains($lower, mb_strtolower($p->kategori))
                    || str_contains($lower, mb_strtolower($p->nama_produk));
            });

            if ($cocok->isEmpty()) {
                $cocok = $produks->where('best_seller', true);
            }
            if ($cocok->isEmpty()) {
                $cocok = $produks->take(3);
            }

            $daftar = $cocok->take(3)->map(function ($p) {
                $varian = $p->varians->pluck('warna')->filter()->implode(', ');
                return "{$p->nama_produk} (Rp " . number_format($p->harga, 0, ',', '.') . ($varian ? ", warna: {$varian}" : '') . ")";
            })->implode('; ');

            if (str_contains($lower, 'lebaran') || str_contains($lower, 'acara') || str_contains($lower, 'rekomendasi')) {
                $jawaban = "Untuk acara spesial seperti Lebaran, kami rekomendasikan: {$daftar}. Bahannya nyaman dan tampilannya elegan. Silakan klik Tambah ke Tas untuk memilih varian warnanya!";
            } elseif (str_contains($lower, 'harga') || str_contains($lower, 'murah')) {
                $termurah = $produks->sortBy('harga')->first();
                $jawaban = $termurah
                    ? "Pilihan paling terjangkau kami saat ini adalah {$termurah->nama_produk} dengan harga Rp " . number_format($termurah->harga, 0, ',', '.') . " (stok {$termurah->stok} pcs)."
                    : "Silakan cek katalog kami untuk melihat daftar harga terbaru.";
            } else {
                $jawaban = "Kami punya beberapa pilihan menarik untuk Anda: {$daftar}. Silakan pilih produk favorit Anda di etalase!";
            }
        }

        return response()->json(['jawaban' => $jawaban]);
    }
}
