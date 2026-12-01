<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Pembelian {{ $transaksi->kode_transaksi }} | {{ $transaksi->bisnis->nama_bisnis }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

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
            padding: 32px 16px;
        }

        .receipt-card {
            max-width: 480px;
            margin: 0 auto;
            background: #FFFFFF;
            border-radius: 20px;
            border: 1px solid var(--border-soft);
            box-shadow: 0 20px 50px rgba(122, 46, 58, 0.1);
            overflow: hidden;
        }

        .receipt-header {
            background: linear-gradient(145deg, #D5A6B1 0%, #7A2E3A 100%);
            color: #FFFFFF;
            padding: 28px 24px;
            text-align: center;
        }

        .receipt-brand {
            font-family: 'Cormorant Garamond', serif;
            font-size: 30px;
            font-weight: 700;
            letter-spacing: 3px;
            text-transform: uppercase;
        }

        .receipt-body {
            padding: 26px 26px 28px;
        }

        .dashed-line {
            border-top: 1.5px dashed #DEC4CB;
            margin: 16px 0;
        }

        .btn-maroon {
            background: var(--maroon);
            color: #FFFFFF;
            border: none;
            padding: 11px 18px;
            border-radius: 10px;
            font-weight: 700;
            font-size: 13px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            cursor: pointer;
        }

        .btn-maroon:hover { background: #62222C; color: #FFFFFF; }

        .btn-soft {
            background: #F6ECEF;
            color: var(--maroon);
            border: 1px solid var(--border-soft);
            padding: 10px 18px;
            border-radius: 10px;
            font-weight: 700;
            font-size: 13px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        @media print {
            body { background: #FFFFFF; padding: 0; }
            .receipt-card { box-shadow: none; border: 1px solid #ddd; max-width: 100%; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body>

<div class="container">
    @if(session('success'))
        <div class="alert alert-success border-0 rounded-3 shadow-sm py-2 px-3 mx-auto mb-3 text-center no-print" style="max-width: 480px; font-size: 13px;">
            {{ session('success') }}
        </div>
    @endif

    <div class="receipt-card">
        <div class="receipt-header">
            <div class="receipt-brand">{{ $transaksi->bisnis->nama_bisnis }}</div>
            <div style="font-size: 12px; opacity: 0.9; margin-top: 2px;">
                {{ $transaksi->bisnis->alamat ?? 'Hijab & Modest Fashion Store' }}
            </div>
            <div class="mt-3 d-inline-block px-3 py-1 rounded-pill" style="background: rgba(255,255,255,0.2); font-size: 11px; font-weight: 700; letter-spacing: 0.8px;">
                STRUK PEMBAYARAN RESMI
            </div>
        </div>

        <div class="receipt-body">
            <div class="d-flex justify-content-between mb-2" style="font-size: 12px;">
                <span class="text-muted">No. Struk</span>
                <span class="fw-bold">{{ $transaksi->kode_transaksi }}</span>
            </div>
            <div class="d-flex justify-content-between mb-2" style="font-size: 12px;">
                <span class="text-muted">Tanggal</span>
                <span class="fw-semibold">{{ $transaksi->created_at->format('d M Y, H:i') }} WIB</span>
            </div>
            <div class="d-flex justify-content-between mb-2" style="font-size: 12px;">
                <span class="text-muted">Pembeli</span>
                <span class="fw-bold">{{ $transaksi->pembeli->name }}</span>
            </div>
            <div class="d-flex justify-content-between mb-2" style="font-size: 12px;">
                <span class="text-muted">Metode Pembayaran</span>
                <span class="badge {{ $transaksi->metode_pembayaran === 'Cashless' ? 'bg-primary' : 'bg-success' }} bg-opacity-10 {{ $transaksi->metode_pembayaran === 'Cashless' ? 'text-primary' : 'text-success' }} px-2 py-1 rounded-pill">
                    {{ $transaksi->metode_pembayaran }} · {{ $transaksi->detail_pembayaran }}
                </span>
            </div>
            <div class="d-flex justify-content-between" style="font-size: 12px;">
                <span class="text-muted">Status</span>
                <span class="fw-bold text-success">{{ $transaksi->status }}</span>
            </div>

            <div class="dashed-line"></div>

            <div style="font-size: 11px; font-weight: 700; text-transform: uppercase; color: var(--text-muted); margin-bottom: 10px;">
                Rincian Item Hijab
            </div>

            @foreach($transaksi->items as $item)
                <div class="d-flex justify-content-between align-items-start mb-2" style="font-size: 13px;">
                    <div>
                        <div class="fw-bold">{{ $item->produk->nama_produk ?? 'Produk' }}</div>
                        <div style="font-size: 11px; color: var(--text-muted);">
                            {{ $item->jumlah }} pcs × Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}
                        </div>
                    </div>
                    <div class="fw-bold">
                        Rp {{ number_format($item->total_nominal, 0, ',', '.') }}
                    </div>
                </div>
            @endforeach

            <div class="dashed-line"></div>

            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="fw-bold" style="font-size: 15px;">Total Pembayaran</span>
                <span class="fw-bold" style="font-size: 20px; color: var(--maroon);">
                    Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}
                </span>
            </div>

            <div class="d-flex justify-content-between align-items-center p-2 px-3 rounded-3 mt-3" style="background: #F6ECEF; font-size: 12px;">
                <span style="color: var(--maroon); font-weight: 600;">Poin Loyalitas Didapat</span>
                <span class="fw-bold" style="color: var(--maroon);">+{{ $transaksi->poin_didapat }} Poin</span>
            </div>

            <div class="text-center mt-4" style="font-size: 11px; color: var(--text-muted);">
                Terima kasih telah berbelanja di {{ $transaksi->bisnis->nama_bisnis }}.<br>
                Simpan struk ini sebagai bukti pembayaran yang sah.
            </div>

            <div class="d-flex flex-column gap-2 mt-4 no-print">
                <button type="button" onclick="window.print()" class="btn-maroon w-100">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16">
                        <polyline points="6 9 6 2 18 2 18 9"></polyline>
                        <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
                        <rect x="6" y="14" width="12" height="8"></rect>
                    </svg>
                    <span>Cetak Struk</span>
                </button>
                <div class="d-flex gap-2">
                    <a href="{{ route('pembeli.pesanan') }}" class="btn-soft w-100">Riwayat Pesanan</a>
                    <a href="{{ route('toko.etalase') }}" class="btn-soft w-100">Belanja Lagi</a>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
