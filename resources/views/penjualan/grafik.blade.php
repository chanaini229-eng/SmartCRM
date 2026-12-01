<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grafik Penjualan Bulanan | {{ $bisnis->nama_bisnis }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    @include('layouts.partials.theme')
</head>
<body>

<div class="app-shell">
    @include('layouts.partials.sidebar')

    <main class="main-area">
        <header class="topbar">
            <div>
                <h1 class="page-title">Grafik Penjualan Per Bulan</h1>
                <div class="page-subtitle">Analisis omset dan jumlah hijab terjual setiap bulan pada {{ $bisnis->nama_bisnis }}</div>
            </div>

            <form method="GET" action="{{ route('penjualan.grafik') }}" class="d-flex align-items-center gap-2 bg-white px-3 py-2 rounded-3 border" style="border-color: var(--rose-border) !important;">
                <label class="text-muted small fw-bold mb-0">Tahun:</label>
                <select name="tahun" class="form-select form-select-sm border-0 fw-bold p-0 ps-2 pe-4" style="width: auto;" onchange="this.form.submit()">
                    @foreach($daftarTahun as $th)
                        <option value="{{ $th }}" {{ $tahunDipilih == $th ? 'selected' : '' }}>{{ $th }}</option>
                    @endforeach
                </select>
            </form>
        </header>

        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="clean-card py-3">
                    <div style="font-size: 11px; color: var(--text-muted); font-weight: 700; text-transform: uppercase;">Omset Bulan Ini</div>
                    <div style="font-size: 20px; font-weight: 800; color: var(--maroon); margin-top: 6px;">
                        Rp {{ number_format($omsetBulanIni, 0, ',', '.') }}
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="clean-card py-3">
                    <div style="font-size: 11px; color: var(--text-muted); font-weight: 700; text-transform: uppercase;">Terjual Bulan Ini</div>
                    <div style="font-size: 24px; font-weight: 800; margin-top: 4px;">
                        {{ number_format($qtyBulanIni) }} pcs
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="clean-card py-3">
                    <div style="font-size: 11px; color: var(--text-muted); font-weight: 700; text-transform: uppercase;">Total Omset ({{ $tahunDipilih }})</div>
                    <div style="font-size: 20px; font-weight: 800; color: var(--maroon); margin-top: 6px;">
                        Rp {{ number_format($totalOmsetTahun, 0, ',', '.') }}
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="clean-card py-3">
                    <div style="font-size: 11px; color: var(--text-muted); font-weight: 700; text-transform: uppercase;">Total Hijab Terjual ({{ $tahunDipilih }})</div>
                    <div style="font-size: 24px; font-weight: 800; margin-top: 4px;">
                        {{ number_format($totalQtyTahun) }} pcs
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="clean-card">
                    <h2 style="font-size: 16px; font-weight: 700; margin-bottom: 4px;">Tren Omset & Volume Terjual ({{ $tahunDipilih }})</h2>
                    <p style="font-size: 12px; color: var(--text-muted); margin-bottom: 18px;">Dihitung otomatis dari transaksi barang keluar & checkout pembeli</p>
                    <div style="position: relative; height: 330px; width: 100%;">
                        <canvas id="grafikPenjualanBulanan"></canvas>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="clean-card h-100">
                    <h2 style="font-size: 16px; font-weight: 700; margin-bottom: 4px;">Hijab Terlaris ({{ $tahunDipilih }})</h2>
                    <p style="font-size: 12px; color: var(--text-muted); margin-bottom: 16px;">Top 5 produk dengan penjualan tertinggi</p>

                    @forelse($produkTerlaris as $idx => $top)
                        <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                            <div>
                                <div class="fw-bold" style="font-size: 13px;">
                                    {{ $idx + 1 }}. {{ $top->produk->nama_produk ?? 'Produk' }}
                                </div>
                                <small class="text-muted">{{ $top->total_terjual }} pcs terjual</small>
                            </div>
                            <span class="fw-bold" style="font-size: 13px; color: var(--maroon);">
                                Rp {{ number_format($top->total_omset, 0, ',', '.') }}
                            </span>
                        </div>
                    @empty
                        <div class="text-center py-5 text-muted" style="font-size: 13px;">
                            Belum ada data penjualan pada tahun {{ $tahunDipilih }}.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </main>
</div>

<script>
    const ctx = document.getElementById('grafikPenjualanBulanan').getContext('2d');
    const grad = ctx.createLinearGradient(0, 0, 0, 310);
    grad.addColorStop(0, 'rgba(122, 46, 58, 0.25)');
    grad.addColorStop(1, 'rgba(213, 166, 177, 0.03)');

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: @json($labels),
            datasets: [
                {
                    type: 'line',
                    label: 'Omset (Rp)',
                    data: @json($chartOmset),
                    borderColor: '#7A2E3A',
                    backgroundColor: grad,
                    borderWidth: 3,
                    fill: true,
                    tension: 0.35,
                    yAxisID: 'yOmset',
                    pointBackgroundColor: '#7A2E3A',
                    pointRadius: 4
                },
                {
                    type: 'bar',
                    label: 'Unit Terjual (pcs)',
                    data: @json($chartQty),
                    backgroundColor: 'rgba(213, 166, 177, 0.7)',
                    borderColor: '#BA8492',
                    borderWidth: 1,
                    borderRadius: 6,
                    yAxisID: 'yQty'
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            scales: {
                x: { grid: { display: false } },
                yOmset: {
                    type: 'linear',
                    position: 'left',
                    beginAtZero: true,
                    grid: { color: '#F6ECEF' },
                    ticks: {
                        callback: (v) => v >= 1000000 ? 'Rp ' + (v/1000000) + 'jt' : (v >= 1000 ? 'Rp ' + (v/1000) + 'rb' : 'Rp ' + v)
                    }
                },
                yQty: {
                    type: 'linear',
                    position: 'right',
                    beginAtZero: true,
                    grid: { display: false },
                    ticks: { precision: 0, callback: (v) => v + ' pcs' }
                }
            }
        }
    });
</script>

</body>
</html>
