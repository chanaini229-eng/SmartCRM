<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Penjual | {{ $bisnis->nama_bisnis ?? 'Noura Hijab' }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    @include('layouts.partials.theme')

    <style>
        .dash-grid {
            display: grid;
            grid-template-columns: 270px 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }

        .summary-4-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
        }

        .mini-stat-card {
            background: #FFFFFF;
            border: 1px solid var(--rose-border);
            border-radius: 18px;
            padding: 20px;
            box-shadow: var(--card-shadow);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: .2s;
        }

        .mini-stat-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--card-shadow-hover);
        }

        @media (max-width: 1100px) {
            .dash-grid { grid-template-columns: 1fr; }
            .summary-4-grid { grid-template-columns: repeat(2, 1fr); }
        }

        @media (max-width: 576px) {
            .summary-4-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<div class="app-shell">

    @include('layouts.partials.sidebar')

    <main class="main-area">

        <header class="topbar">
            <div>
                <h1 class="page-title">Dashboard Toko Hijab</h1>
                <div class="page-subtitle">Selamat datang, {{ $user->name }} — pantau stok barang, penjualan, dan pelanggan terdaftar</div>
            </div>

            <div class="d-flex align-items-center gap-2 flex-wrap">
                <a href="{{ route('toko.etalase') }}" target="_blank" class="btn-soft">
                    <span>Lihat Etalase Toko</span>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="14" height="14">
                        <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path>
                        <polyline points="15 3 21 3 21 9"></polyline>
                        <line x1="10" y1="14" x2="21" y2="3"></line>
                    </svg>
                </a>
                <a href="{{ route('produk.index') }}" class="btn-soft">
                    <span>Kelola Produk</span>
                </a>
                <a href="{{ route('produk.create') }}" class="btn-indigo">
                    <span>+ Tambah Produk</span>
                </a>
            </div>
        </header>

        @if (session('success'))
            <div class="alert alert-success border-0 rounded-3 shadow-sm py-2 px-3 mb-3" style="font-size: 13px;">
                {{ session('success') }}
            </div>
        @endif

        <div class="dash-grid">

            <!-- KOLOM KIRI: PROFIL TOKO & AKSI CEPAT -->
            <div class="d-flex flex-column gap-3">

                <div class="accent-card-dark" style="padding: 20px;">
                    <div class="d-flex justify-content-between align-items-center">
                        <div style="font-size: 10px; text-transform: uppercase; letter-spacing: 1px; opacity: 0.85; font-weight: 700;">
                            Toko Hijab
                        </div>
                        <a href="{{ route('toko.pengaturan') }}" style="font-size: 11px; color: #FFFFFF; opacity: 0.9; text-decoration: underline; font-weight: 600;">
                            Ubah Nama Toko
                        </a>
                    </div>
                    <div style="font-family: 'Cormorant Garamond', serif; font-size: 25px; font-weight: 700; margin-top: 4px;">
                        {{ $bisnis->nama_bisnis ?? 'Noura Hijab' }}
                    </div>
                    <div style="font-size: 12px; opacity: 0.85; margin-top: 2px;">
                        {{ $bisnis->alamat ?? 'Modest Fashion Store' }}
                    </div>
                    <div class="mt-3 pt-2 d-flex justify-content-between align-items-center" style="border-top: 1px solid rgba(255,255,255,0.2); font-size: 12px;">
                        <span>{{ $jumlahProduk }} Produk</span>
                        <span style="font-weight: 700;">Stok: {{ number_format($totalStok) }} pcs</span>
                    </div>
                </div>

                <a href="{{ route('mutasi.masuk') }}" class="dashed-card gap-2" style="padding: 13px 16px;">
                    <span style="font-size: 13px; font-weight: 700;">Riwayat Barang Masuk</span>
                </a>

                <a href="{{ route('mutasi.keluar') }}" class="dashed-card gap-2" style="padding: 13px 16px;">
                    <span style="font-size: 13px; font-weight: 700;">Riwayat Barang Keluar</span>
                </a>

                <a href="{{ route('mutasi.laporan') }}" class="btn-soft justify-content-center" style="padding: 12px;">
                    Laporan Masuk & Keluar →
                </a>

            </div>

            <!-- KOLOM TENGAH: GRAFIK PENJUALAN PER BULAN -->
            <div class="clean-card d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h2 style="font-size: 17px; font-weight: 700; margin: 0;">Grafik Penjualan Tahun {{ now()->year }}</h2>
                        <div style="font-size: 12px; color: var(--text-muted);">Tren omset penjualan hijab tiap bulan</div>
                    </div>
                    <a href="{{ route('penjualan.grafik') }}" style="font-size: 12px; font-weight: 700; color: var(--maroon);">
                        Detail Grafik →
                    </a>
                </div>

                <div style="position: relative; height: 270px; width: 100%;">
                    <canvas id="dashChartPenjualan"></canvas>
                </div>
            </div>

        </div>

        <!-- 4 KARTU RINGKASAN BAWAH -->
        <div class="summary-4-grid">
            <a href="{{ route('mutasi.masuk') }}" class="mini-stat-card" style="color: inherit;">
                <div style="font-size: 11px; color: var(--text-muted); font-weight: 700; text-transform: uppercase;">Barang Masuk (Bulan Ini)</div>
                <div style="font-size: 26px; font-weight: 800; color: var(--mint-accent); margin-top: 4px;">{{ number_format($masukBulanIni) }} pcs</div>
                <div style="font-size: 11px; color: var(--text-muted);">Restock supplier</div>
            </a>

            <a href="{{ route('mutasi.keluar') }}" class="mini-stat-card" style="color: inherit;">
                <div style="font-size: 11px; color: var(--text-muted); font-weight: 700; text-transform: uppercase;">Barang Keluar (Bulan Ini)</div>
                <div style="font-size: 26px; font-weight: 800; color: var(--maroon); margin-top: 4px;">{{ number_format($keluarBulanIni) }} pcs</div>
                <div style="font-size: 11px; color: var(--text-muted);">Terjual ke pembeli</div>
            </a>

            <a href="{{ route('penjualan.grafik') }}" class="mini-stat-card" style="color: inherit;">
                <div style="font-size: 11px; color: var(--text-muted); font-weight: 700; text-transform: uppercase;">Omset Bulan Ini</div>
                <div style="font-size: 22px; font-weight: 800; color: var(--text-main); margin-top: 6px;">Rp {{ number_format($omsetBulanIni, 0, ',', '.') }}</div>
                <div style="font-size: 11px; color: var(--text-muted);">Total penjualan</div>
            </a>

            <a href="{{ route('pelanggan.index') }}" class="mini-stat-card" style="color: inherit;">
                <div style="font-size: 11px; color: var(--text-muted); font-weight: 700; text-transform: uppercase;">Pelanggan Terdaftar</div>
                <div style="font-size: 26px; font-weight: 800; color: var(--maroon); margin-top: 4px;">{{ number_format($jumlahPelangganTerdaftar) }} akun</div>
                <div style="font-size: 11px; color: var(--text-muted);">Pembeli terdaftar di toko</div>
            </a>
        </div>

    </main>

</div>

<script>
    const ctxDash = document.getElementById('dashChartPenjualan').getContext('2d');
    const gradRose = ctxDash.createLinearGradient(0, 0, 0, 260);
    gradRose.addColorStop(0, 'rgba(122, 46, 58, 0.25)');
    gradRose.addColorStop(1, 'rgba(213, 166, 177, 0.02)');

    new Chart(ctxDash, {
        type: 'line',
        data: {
            labels: @json($labels),
            datasets: [{
                label: 'Omset (Rp)',
                data: @json($chartOmset),
                borderColor: '#7A2E3A',
                backgroundColor: gradRose,
                borderWidth: 2.5,
                fill: true,
                tension: 0.35,
                pointBackgroundColor: '#7A2E3A',
                pointRadius: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                x: { grid: { display: false }, ticks: { font: { size: 11 } } },
                y: {
                    beginAtZero: true,
                    grid: { color: '#F6ECEF' },
                    ticks: {
                        font: { size: 11 },
                        callback: (v) => v >= 1000000 ? 'Rp ' + (v/1000000) + 'jt' : (v >= 1000 ? 'Rp ' + (v/1000) + 'rb' : 'Rp ' + v)
                    }
                }
            }
        }
    });
</script>

</body>
</html>
