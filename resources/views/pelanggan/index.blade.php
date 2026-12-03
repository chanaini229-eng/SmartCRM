<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pelanggan Terdaftar | {{ $bisnis->nama_bisnis }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    @include('layouts.partials.theme')
</head>
<body>

<div class="app-shell">
    @include('layouts.partials.sidebar')

    <main class="main-area">
        <header class="topbar">
            <div>
                <h1 class="page-title">Pelanggan Terdaftar</h1>
                <div class="page-subtitle">Daftar pembeli yang telah mendaftar akun di toko hijab {{ $bisnis->nama_bisnis }}</div>
            </div>
        </header>

        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="clean-card py-3">
                    <div style="font-size: 11px; color: var(--text-muted); font-weight: 700; text-transform: uppercase;">Total Pelanggan Terdaftar</div>
                    <div style="font-size: 24px; font-weight: 800; color: var(--maroon); margin-top: 4px;">{{ $totalPelanggan }} akun</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="clean-card py-3">
                    <div style="font-size: 11px; color: var(--text-muted); font-weight: 700; text-transform: uppercase;">Kontak WhatsApp Tersedia</div>
                    <div style="font-size: 24px; font-weight: 800; color: var(--mint-accent); margin-top: 4px;">{{ $pelangganDenganWa }} akun</div>
                </div>
            </div>
        </div>

        <div class="clean-card">
            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-3">
                <div>
                    <h2 style="font-size: 17px; font-weight: 700; margin: 0;">Daftar Akun Pembeli</h2>
                    <small class="text-muted">Otomatis tercatat setiap ada pembeli mendaftar</small>
                </div>

                <form method="GET" action="{{ route('pelanggan.index') }}" class="d-flex gap-2" style="max-width: 340px; width: 100%;">
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari nama, email, atau nomor WA...">
                    <button type="submit" class="btn-soft">Cari</button>
                </form>
            </div>

            <div class="table-responsive">
                <table class="table-modern">
                    <thead>
                        <tr>
                            <th>Nama Pelanggan</th>
                            <th>Nomor WhatsApp</th>
                            <th>Poin Loyalty</th>
                            <th>Total Pesanan</th>
                            <th>Total Belanja</th>
                            <th>Tanggal Daftar</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pelanggans as $cust)
                            @php
                                $waDigits = $cust->nomor_wa ? preg_replace('/[^0-9]/', '', $cust->nomor_wa) : null;
                                if ($waDigits && str_starts_with($waDigits, '0')) {
                                    $waDigits = '62' . substr($waDigits, 1);
                                }
                            @endphp
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <div style="width: 36px; height: 36px; border-radius: 10px; background: var(--rose-soft); color: var(--maroon); display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 14px;">
                                            {{ strtoupper(substr($cust->name, 0, 1)) }}
                                        </div>
                                        <div>
                                            <div class="fw-bold">{{ $cust->name }}</div>
                                            <small class="text-muted">{{ $cust->email }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @if($waDigits)
                                        <a href="https://wa.me/{{ $waDigits }}" target="_blank" class="badge-pill mint">
                                            {{ $cust->nomor_wa }}
                                        </a>
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                                <td>
                                    <form action="{{ route('pelanggan.poin.update', $cust->id) }}" method="POST" class="d-flex align-items-center gap-1">
                                        @csrf
                                        @method('PUT')
                                        <input type="number" name="poin_loyalitas" value="{{ $cust->poin_loyalitas }}" min="0" class="form-control form-control-sm" style="width: 78px;" required>
                                        <button type="submit" class="btn btn-sm btn-outline-dark" style="font-size: 11px; white-space: nowrap;">Simpan</button>
                                    </form>
                                </td>
                                <td class="fw-bold">{{ $cust->pembelian_count }} transaksi</td>
                                <td class="fw-bold" style="color: var(--maroon);">
                                    Rp {{ number_format($cust->pembelian_sum_total_nominal ?? 0, 0, ',', '.') }}
                                </td>
                                <td class="text-muted small">{{ $cust->created_at->format('d M Y') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    Belum ada pelanggan yang mendaftar akun.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">{{ $pelanggans->links('pagination::bootstrap-5') }}</div>
        </div>
    </main>
</div>

</body>
</html>
