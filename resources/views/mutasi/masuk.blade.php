<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barang Masuk | {{ $bisnis->nama_bisnis }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    @include('layouts.partials.theme')
</head>
<body>

<div class="app-shell">
    @include('layouts.partials.sidebar')

    <main class="main-area">
        <header class="topbar">
            <div>
                <h1 class="page-title">Barang Masuk</h1>
                <div class="page-subtitle">Tercatat otomatis setiap kali Anda menambahkan produk baru atau menambah stok produk</div>
            </div>
            <div class="d-flex gap-2 flex-wrap">
                <a href="{{ route('produk.create') }}" class="btn-indigo">+ Tambah Produk</a>
                <a href="{{ route('mutasi.laporan') }}" class="btn-soft">Lihat Laporan Lengkap</a>
            </div>
        </header>

        @if(session('success'))
            <div class="alert alert-success border-0 rounded-3 shadow-sm py-3 px-4 mb-4">{{ session('success') }}</div>
        @endif

        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="clean-card py-3">
                    <div style="font-size: 11px; color: var(--text-muted); font-weight: 700; text-transform: uppercase;">Total Barang Masuk (Bulan Ini)</div>
                    <div style="font-size: 26px; font-weight: 800; color: var(--mint-accent); margin-top: 4px;">
                        +{{ number_format($totalUnitMasuk) }} pcs
                    </div>
                </div>
            </div>
        </div>

        <div class="clean-card">
            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                <div>
                    <h2 style="font-size: 17px; font-weight: 700; margin: 0;">Riwayat Barang Masuk Otomatis</h2>
                    <small class="text-muted">Daftar produk & penambahan stok yang masuk ke toko</small>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table-modern">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Produk Hijab</th>
                            <th>Jumlah</th>
                            <th>Harga Satuan</th>
                            <th>Total Nilai</th>
                            <th>Keterangan / Sumber</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($riwayatMasuk as $item)
                            <tr>
                                <td>{{ $item->tanggal->format('d M Y') }}</td>
                                <td class="fw-bold">{{ $item->produk->nama_produk ?? '-' }}</td>
                                <td><span class="badge-pill mint">+{{ $item->jumlah }} pcs</span></td>
                                <td>Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}</td>
                                <td class="fw-bold">Rp {{ number_format($item->total_nominal, 0, ',', '.') }}</td>
                                <td>
                                    <div>{{ $item->sumber_tujuan ?? '-' }}</div>
                                    @if($item->catatan)
                                        <small class="text-muted">{{ $item->catatan }}</small>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <form action="{{ route('mutasi.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus catatan ini? Stok produk akan ikut disesuaikan.')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-3" style="font-size: 11px;">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    Belum ada catatan barang masuk. Tambahkan produk baru untuk mencatat stok masuk otomatis.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">{{ $riwayatMasuk->links('pagination::bootstrap-5') }}</div>
        </div>
    </main>
</div>

</body>
</html>
