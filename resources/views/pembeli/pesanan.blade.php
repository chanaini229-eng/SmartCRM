<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan & Struk | {{ $bisnis->nama_bisnis ?? 'Toko Hijab' }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --rose-header: #D5A6B1;
            --maroon: #7A2E3A;
            --cream: #FAF6F3;
            --text-main: #3D2E32;
            --text-muted: #8C7A7E;
            --border-soft: #EEDFE3;
        }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--cream);
            color: var(--text-main);
        }
        .lozy-bar {
            background: var(--rose-header);
            padding: 18px 32px;
            color: #FFFFFF;
        }
        .lozy-brand {
            font-family: 'Cormorant Garamond', serif;
            font-size: 28px;
            font-weight: 700;
            letter-spacing: 4px;
            color: #FFFFFF;
            text-decoration: none;
            text-transform: uppercase;
        }
        .card-clean {
            background: #FFFFFF;
            border: 1px solid var(--border-soft);
            border-radius: 18px;
            padding: 24px;
        }
    </style>
</head>
<body>

<header class="lozy-bar d-flex justify-content-between align-items-center">
    <a href="{{ route('toko.etalase') }}" class="lozy-brand">{{ $bisnis->nama_bisnis ?? 'NOURA' }}</a>

    <div class="d-flex align-items-center gap-3">
        <a href="{{ route('toko.etalase') }}" class="btn btn-sm btn-light rounded-3 fw-bold px-3">Belanja Lagi</a>
        <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
            @csrf
            <button type="submit" class="btn btn-sm btn-outline-light rounded-3 px-3">Keluar</button>
        </form>
    </div>
</header>

<div class="container py-5" style="max-width: 1050px;">

    <div class="mb-4">
        <h1 style="font-family: 'Cormorant Garamond', serif; font-size: 34px; font-weight: 700; color: var(--maroon); margin: 0;">
            Akun & Riwayat Pesanan Saya
        </h1>
        <p style="font-size: 13px; color: var(--text-muted);">Halo, {{ $user->name }} — lihat poin loyalitas dan cetak struk pembelian Anda</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 rounded-3 shadow-sm py-3 px-4 mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card-clean">
                <div style="font-size: 12px; color: var(--text-muted); font-weight: 700; text-transform: uppercase;">Poin Loyalty Rewards</div>
                <div style="font-size: 28px; font-weight: 800; color: var(--maroon); margin-top: 4px;">
                    {{ number_format($user->poin_loyalitas) }} Poin
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card-clean">
                <div style="font-size: 12px; color: var(--text-muted); font-weight: 700; text-transform: uppercase;">Total Hijab Dibeli</div>
                <div style="font-size: 28px; font-weight: 800; margin-top: 4px;">
                    {{ $totalItem }} pcs
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card-clean">
                <div style="font-size: 12px; color: var(--text-muted); font-weight: 700; text-transform: uppercase;">Total Pembelanjaan</div>
                <div style="font-size: 24px; font-weight: 800; margin-top: 6px;">
                    Rp {{ number_format($totalBelanja, 0, ',', '.') }}
                </div>
            </div>
        </div>
    </div>

    <div class="card-clean">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 style="font-size: 17px; font-weight: 700; margin: 0;">Riwayat Transaksi & Struk</h2>
        </div>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr style="font-size: 12px; color: var(--text-muted);">
                        <th>No. Struk</th>
                        <th>Tanggal</th>
                        <th>Produk Dibeli</th>
                        <th>Pembayaran</th>
                        <th>Total</th>
                        <th class="text-end">Struk</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($riwayatTransaksi as $trx)
                        <tr style="font-size: 13px;">
                            <td class="fw-bold">{{ $trx->kode_transaksi }}</td>
                            <td>{{ $trx->created_at->format('d M Y, H:i') }}</td>
                            <td>
                                @foreach($trx->items as $it)
                                    <div>{{ $it->produk->nama_produk ?? 'Produk' }} ({{ $it->jumlah }} pcs)</div>
                                @endforeach
                            </td>
                            <td>
                                <span class="badge {{ $trx->metode_pembayaran === 'Cashless' ? 'bg-primary' : 'bg-success' }} bg-opacity-10 {{ $trx->metode_pembayaran === 'Cashless' ? 'text-primary' : 'text-success' }} px-2 py-1 rounded-pill">
                                    {{ $trx->metode_pembayaran }}
                                </span>
                                <div style="font-size: 11px; color: var(--text-muted);">{{ $trx->detail_pembayaran }}</div>
                            </td>
                            <td class="fw-bold" style="color: var(--maroon);">Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</td>
                            <td class="text-end">
                                <a href="{{ route('pembeli.struk', $trx->kode_transaksi) }}" class="btn btn-sm btn-outline-secondary rounded-3" style="font-size: 12px; font-weight: 600;">
                                    Cetak Struk
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">
                                Anda belum memiliki riwayat transaksi. <a href="{{ route('toko.etalase') }}" style="color: var(--maroon); font-weight: 700;">Mulai belanja sekarang</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $riwayatTransaksi->links('pagination::bootstrap-5') }}
        </div>
    </div>

</div>

</body>
</html>
