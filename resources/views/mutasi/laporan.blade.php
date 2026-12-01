<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Barang Masuk & Keluar | {{ $bisnis->nama_bisnis }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    @include('layouts.partials.theme')
</head>
<body>

<div class="app-shell">
    @include('layouts.partials.sidebar')

    <main class="main-area">
        <header class="topbar">
            <div>
                <h1 class="page-title">Laporan Barang Masuk & Keluar</h1>
                <div class="page-subtitle">Rekapitulasi mutasi stok hijab dan nilai transaksi pada {{ $bisnis->nama_bisnis }}</div>
            </div>

            <button type="button" onclick="window.print()" class="btn-indigo no-print">
                Cetak Laporan
            </button>
        </header>

        <!-- FILTER -->
        <div class="clean-card mb-4 no-print">
            <form method="GET" action="{{ route('mutasi.laporan') }}" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label">Tahun</label>
                    <select name="tahun" class="form-select">
                        @foreach($daftarTahun as $th)
                            <option value="{{ $th }}" {{ $tahun == $th ? 'selected' : '' }}>{{ $th }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Bulan</label>
                    <select name="bulan" class="form-select">
                        <option value="semua" {{ $bulan === 'semua' ? 'selected' : '' }}>Semua Bulan</option>
                        @for($b = 1; $b <= 12; $b++)
                            <option value="{{ $b }}" {{ (string)$bulan === (string)$b ? 'selected' : '' }}>
                                {{ \Carbon\Carbon::create(null, $b, 1)->translatedFormat('F') }}
                            </option>
                        @endfor
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Jenis Mutasi</label>
                    <select name="jenis" class="form-select">
                        <option value="semua" {{ $jenis === 'semua' ? 'selected' : '' }}>Masuk & Keluar</option>
                        <option value="masuk" {{ $jenis === 'masuk' ? 'selected' : '' }}>Hanya Barang Masuk</option>
                        <option value="keluar" {{ $jenis === 'keluar' ? 'selected' : '' }}>Hanya Barang Keluar</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <button type="submit" class="btn-indigo w-100 justify-content-center">Terapkan Filter</button>
                </div>
            </form>
        </div>

        <!-- RINGKASAN -->
        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="clean-card py-3">
                    <div style="font-size: 11px; color: var(--text-muted); font-weight: 700; text-transform: uppercase;">Total Barang Masuk</div>
                    <div style="font-size: 24px; font-weight: 800; color: var(--mint-accent); margin-top: 4px;">
                        +{{ number_format($totalMasukQty) }} pcs
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="clean-card py-3">
                    <div style="font-size: 11px; color: var(--text-muted); font-weight: 700; text-transform: uppercase;">Nilai Barang Masuk</div>
                    <div style="font-size: 20px; font-weight: 800; margin-top: 6px;">
                        Rp {{ number_format($totalMasukNilai, 0, ',', '.') }}
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="clean-card py-3">
                    <div style="font-size: 11px; color: var(--text-muted); font-weight: 700; text-transform: uppercase;">Total Barang Keluar</div>
                    <div style="font-size: 24px; font-weight: 800; color: var(--maroon); margin-top: 4px;">
                        -{{ number_format($totalKeluarQty) }} pcs
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="clean-card py-3">
                    <div style="font-size: 11px; color: var(--text-muted); font-weight: 700; text-transform: uppercase;">Omset Barang Keluar</div>
                    <div style="font-size: 20px; font-weight: 800; color: var(--maroon); margin-top: 6px;">
                        Rp {{ number_format($totalKeluarNilai, 0, ',', '.') }}
                    </div>
                </div>
            </div>
        </div>

        <!-- TABEL LAPORAN -->
        <div class="clean-card">
            <div class="table-responsive">
                <table class="table-modern">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Jenis</th>
                            <th>Produk Hijab</th>
                            <th>Jumlah</th>
                            <th>Harga Satuan</th>
                            <th>Total Nominal</th>
                            <th>Sumber / Tujuan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($mutasis as $m)
                            <tr>
                                <td>{{ $m->tanggal->format('d M Y') }}</td>
                                <td>
                                    @if($m->jenis === 'masuk')
                                        <span class="badge-pill mint">Barang Masuk</span>
                                    @else
                                        <span class="badge-pill rose">Barang Keluar</span>
                                    @endif
                                </td>
                                <td class="fw-bold">{{ $m->produk->nama_produk ?? '-' }}</td>
                                <td class="fw-bold">{{ $m->jumlah }} pcs</td>
                                <td>Rp {{ number_format($m->harga_satuan, 0, ',', '.') }}</td>
                                <td class="fw-bold" style="color: {{ $m->jenis === 'keluar' ? 'var(--maroon)' : 'var(--text-main)' }};">
                                    Rp {{ number_format($m->total_nominal, 0, ',', '.') }}
                                </td>
                                <td>{{ $m->pembeli ? 'Pembeli: ' . $m->pembeli->name : ($m->sumber_tujuan ?? '-') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">Tidak ada data mutasi barang pada periode yang dipilih.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3 no-print">{{ $mutasis->links('pagination::bootstrap-5') }}</div>
        </div>
    </main>
</div>

</body>
</html>
