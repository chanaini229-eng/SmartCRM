<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barang Keluar | {{ $bisnis->nama_bisnis }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    @include('layouts.partials.theme')
</head>
<body>

<div class="app-shell">
    @include('layouts.partials.sidebar')

    <main class="main-area">
        <header class="topbar">
            <div>
                <h1 class="page-title">Barang Keluar</h1>
                <div class="page-subtitle">Tercatat otomatis setiap kali pembeli melakukan checkout & pembelian produk</div>
            </div>
            <div class="d-flex gap-2 flex-wrap">
                <a href="{{ route('penjualan.grafik') }}" class="btn-indigo">Lihat Grafik Penjualan</a>
                <a href="{{ route('mutasi.laporan') }}" class="btn-soft">Lihat Laporan Lengkap</a>
            </div>
        </header>

        @if(session('success'))
            <div class="alert alert-success border-0 rounded-3 shadow-sm py-3 px-4 mb-4">{{ session('success') }}</div>
        @endif

        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="clean-card py-3">
                    <div style="font-size: 11px; color: var(--text-muted); font-weight: 700; text-transform: uppercase;">Barang Keluar (Bulan Ini)</div>
                    <div style="font-size: 26px; font-weight: 800; color: var(--maroon); margin-top: 4px;">
                        -{{ number_format($totalUnitKeluar) }} pcs
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="clean-card py-3">
                    <div style="font-size: 11px; color: var(--text-muted); font-weight: 700; text-transform: uppercase;">Omset Penjualan (Bulan Ini)</div>
                    <div style="font-size: 24px; font-weight: 800; color: var(--maroon); margin-top: 6px;">
                        Rp {{ number_format($omsetBulanIni, 0, ',', '.') }}
                    </div>
                </div>
            </div>
        </div>

        <div class="clean-card">
            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                <div>
                    <h2 style="font-size: 17px; font-weight: 700; margin: 0;">Riwayat Barang Keluar Otomatis</h2>
                    <small class="text-muted">Daftar produk yang terjual melalui transaksi pembeli</small>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table-modern">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Produk Hijab</th>
                            <th>Jumlah</th>
                            <th>Total Omset</th>
                            <th>Pembeli & Pembayaran</th>
                            <th>Kode Struk</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($riwayatKeluar as $item)
                            <tr>
                                <td>{{ $item->tanggal->format('d M Y') }}</td>
                                <td class="fw-bold">{{ $item->produk->nama_produk ?? '-' }}</td>
                                <td><span class="badge-pill rose">-{{ $item->jumlah }} pcs</span></td>
                                <td class="fw-bold" style="color: var(--maroon);">Rp {{ number_format($item->total_nominal, 0, ',', '.') }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $item->pembeli ? $item->pembeli->name : ($item->sumber_tujuan ?? '-') }}</div>
                                    @if($item->metode_pembayaran)
                                        <small class="text-muted">{{ $item->metode_pembayaran }}</small>
                                    @endif
                                </td>
                                <td>
                                    @if($item->transaksi)
                                        <div class="d-flex flex-column gap-1 align-items-start">
                                            <a href="{{ route('pembeli.struk', $item->transaksi->kode_transaksi) }}" target="_blank" class="badge-pill indigo">
                                                {{ $item->transaksi->kode_transaksi }}
                                            </a>
                                            @if($item->transaksi->bukti_pembayaran)
                                                <button type="button"
                                                        class="btn btn-sm btn-outline-dark rounded-3 py-0 px-2"
                                                        style="font-size: 11px;"
                                                        onclick="bukaModalBukti('{{ asset($item->transaksi->bukti_pembayaran) }}')">
                                                    Lihat Bukti TF
                                                </button>
                                            @endif
                                        </div>
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <form action="{{ route('mutasi.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus catatan ini? Stok akan dikembalikan.')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-3" style="font-size: 11px;">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    Belum ada barang keluar. Catatan otomatis muncul saat pembeli checkout produk.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">{{ $riwayatKeluar->links('pagination::bootstrap-5') }}</div>
        </div>
    </main>
</div>

<div id="modalBuktiTf" onclick="this.style.display='none'" style="display: none; position: fixed; inset: 0; background: rgba(28, 25, 23, 0.78); z-index: 2000; align-items: center; justify-content: center; padding: 24px; cursor: zoom-out;">
    <img id="modalBuktiTfImg" src="" alt="Bukti Transfer" style="max-width: 90vw; max-height: 88vh; border-radius: 10px; box-shadow: 0 20px 50px rgba(0,0,0,0.4); object-fit: contain; background: #fff;">
</div>

<script>
    function bukaModalBukti(src) {
        if (!src) return;
        document.getElementById('modalBuktiTfImg').src = src;
        document.getElementById('modalBuktiTf').style.display = 'flex';
    }
</script>
</body>
</html>
