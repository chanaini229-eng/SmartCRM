<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $produk->nama_produk }} | {{ $bisnis->nama_bisnis ?? 'Noura Hijab' }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --text-main: #1C1917;
            --text-muted: #78716C;
            --border-soft: #EAE6E1;
            --cream: #FAF9F7;
        }
        * { box-sizing: border-box; }
        body { margin: 0; font-family: 'Plus Jakarta Sans', sans-serif; background: #FFFFFF; color: var(--text-main); }
        a { text-decoration: none; color: inherit; }

        .top-announcement {
            background: #1C1917;
            color: #FAF9F7;
            font-size: 11px;
            letter-spacing: 1.8px;
            text-transform: uppercase;
            text-align: center;
            padding: 9px 16px;
            font-weight: 500;
        }

        .site-header {
            background: #FFFFFF;
            border-bottom: 1px solid var(--border-soft);
            padding: 18px 36px;
        }
        .header-inner {
            max-width: 1280px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .brand-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 26px;
            font-weight: 600;
            letter-spacing: 5px;
            text-transform: uppercase;
        }

        .detail-wrap {
            max-width: 1200px;
            margin: 36px auto 72px;
            padding: 0 24px;
            display: grid;
            grid-template-columns: 1.05fr 1fr;
            gap: 48px;
        }

        .main-photo-box {
            width: 100%;
            aspect-ratio: 3 / 4;
            background: var(--cream);
            border: 1px solid var(--border-soft);
            border-radius: 6px;
            overflow: hidden;
        }
        .main-photo-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .thumb-grid {
            display: grid;
            grid-template-columns: repeat(6, 1fr);
            gap: 8px;
            margin-top: 12px;
        }
        .thumb-item {
            aspect-ratio: 1 / 1;
            border: 1.5px solid var(--border-soft);
            border-radius: 4px;
            overflow: hidden;
            cursor: pointer;
            background: var(--cream);
            padding: 0;
        }
        .thumb-item.active { border-color: var(--text-main); }
        .thumb-item img { width: 100%; height: 100%; object-fit: cover; }

        .badge-tag {
            display: inline-block;
            background: #1C1917;
            color: #FFFFFF;
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            padding: 4px 10px;
            border-radius: 3px;
            margin-right: 6px;
        }
        .badge-tag.sold { background: #991B1B; }

        .product-title {
            font-size: 24px;
            font-weight: 700;
            margin: 12px 0 6px;
        }
        .product-price {
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 20px;
        }

        .variant-label {
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 10px;
            color: var(--text-main);
        }

        .color-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(86px, 1fr));
            gap: 10px;
            margin-bottom: 22px;
        }
        .color-card {
            border: 1.5px solid var(--border-soft);
            border-radius: 6px;
            padding: 6px;
            text-align: center;
            cursor: pointer;
            background: #FFFFFF;
            transition: .15s;
            position: relative;
        }
        .color-card.active { border-color: #1C1917; box-shadow: 0 0 0 1px #1C1917; }
        .color-card.habis { opacity: 0.52; }
        .color-card-img {
            width: 100%;
            aspect-ratio: 1 / 1;
            object-fit: cover;
            border-radius: 4px;
            background: var(--cream);
            margin-bottom: 5px;
        }
        .color-dot {
            display: inline-block;
            width: 11px;
            height: 11px;
            border-radius: 50%;
            border: 1px solid rgba(0,0,0,0.18);
            vertical-align: middle;
            margin-right: 3px;
        }
        .color-name {
            font-size: 11px;
            font-weight: 600;
            line-height: 1.25;
            display: block;
            margin-top: 2px;
        }
        .color-status {
            font-size: 9.5px;
            font-weight: 700;
            text-transform: uppercase;
            color: #991B1B;
            display: block;
            margin-top: 2px;
        }
        .color-status.ready { color: #166534; }

        .size-row {
            display: flex;
            gap: 10px;
            margin-bottom: 22px;
        }
        .size-btn {
            min-width: 54px;
            padding: 9px 14px;
            border: 1.5px solid var(--border-soft);
            background: #FFFFFF;
            border-radius: 4px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            text-align: center;
        }
        .size-btn.active { border-color: #1C1917; background: #1C1917; color: #FFFFFF; }
        .size-btn:disabled { opacity: 0.4; cursor: not-allowed; text-decoration: line-through; }

        .btn-add-bag {
            width: 100%;
            padding: 13px 20px;
            background: #1C1917;
            color: #FFFFFF;
            border: none;
            border-radius: 4px;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            cursor: pointer;
        }
        .btn-add-bag:hover { background: #332E2B; }
        .btn-add-bag:disabled { background: #A8A29E; cursor: not-allowed; }

        @media (max-width: 900px) {
            .detail-wrap { grid-template-columns: 1fr; gap: 28px; }
        }
    </style>
</head>
<body>

<div class="top-announcement">
    {{ $bisnis->nama_bisnis ?? 'Noura Hijab' }} &bull; Koleksi Hijab &amp; Modest Fashion
</div>

<header class="site-header">
    <div class="header-inner">
        <a href="{{ route('toko.etalase') }}" style="font-size: 12px; font-weight: 600; color: var(--text-muted);">&larr; Kembali ke Etalase</a>
        <a href="{{ route('toko.etalase') }}" class="brand-title">{{ $bisnis->nama_bisnis ?? 'NOURA HIJAB' }}</a>
        <div style="font-size: 12px; font-weight: 600;">Tas ({{ $totalItemKeranjang }})</div>
    </div>
</header>

<div class="detail-wrap">
    <div>
        @php
            $varians = $produk->varians;
            $groupedColors = $varians->groupBy('warna');
            $firstPhoto = $produk->gambar ? asset($produk->gambar) : ($varians->first()?->gambar ? asset($varians->first()->gambar) : 'https://placehold.co/600x800/FAF9F7/78716C?text=Hijab');
        @endphp

        <div class="main-photo-box">
            <img id="mainProductImg" src="{{ $firstPhoto }}" alt="{{ $produk->nama_produk }}">
        </div>

        <div class="thumb-grid">
            @if($produk->gambar)
                <button type="button" class="thumb-item active" onclick="setMainPhoto('{{ asset($produk->gambar) }}', this)">
                    <img src="{{ asset($produk->gambar) }}" alt="{{ $produk->nama_produk }}">
                </button>
            @endif
            @foreach($groupedColors as $warnaNama => $items)
                @php $fotoWarna = $items->firstWhere('gambar', '!=', null)?->gambar; @endphp
                @if($fotoWarna)
                    <button type="button" class="thumb-item" onclick="setMainPhoto('{{ asset($fotoWarna) }}', this)">
                        <img src="{{ asset($fotoWarna) }}" alt="{{ $warnaNama }}">
                    </button>
                @endif
            @endforeach
        </div>
    </div>

    <div>
        @if (session('success'))
            <div class="alert alert-success py-2 px-3 mb-3" style="font-size: 13px;">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger py-2 px-3 mb-3" style="font-size: 13px;">{{ session('error') }}</div>
        @endif

        <div>
            <span class="badge-tag">{{ $produk->kategori }}</span>
            <span class="badge-tag {{ $produk->stok > 0 ? '' : 'sold' }}">
                {{ $produk->stok > 0 ? 'Ada Stok (' . $produk->stok . ')' : 'Stok Habis' }}
            </span>
        </div>

        <h1 class="product-title">{{ $produk->nama_produk }}</h1>
        <div class="product-price">Rp {{ number_format($produk->harga, 0, ',', '.') }}</div>

        <form action="{{ route('toko.keranjang.tambah', $produk->id) }}" method="POST">
            @csrf
            <input type="hidden" name="warna" id="selectedWarnaInput" value="{{ $groupedColors->keys()->first() ?? $produk->warna }}">
            <input type="hidden" name="ukuran" id="selectedUkuranInput" value="M">

            @if($groupedColors->count() > 0)
                <div class="variant-label">Warna: <span id="selectedWarnaLabel" style="font-weight: 500; text-transform: none;">{{ $groupedColors->keys()->first() }}</span></div>
                <div class="color-grid">
                    @foreach($groupedColors as $warnaNama => $items)
                        @php
                            $stokWarna = $items->sum('stok');
                            $kodeWarna = $items->first()->kode_warna ?? '#1C1917';
                            $fotoWarna = $items->firstWhere('gambar', '!=', null)?->gambar;
                            $fotoUrl = $fotoWarna ? asset($fotoWarna) : $firstPhoto;
                        @endphp
                        <div class="color-card {{ $loop->first ? 'active' : '' }} {{ $stokWarna <= 0 ? 'habis' : '' }}"
                             onclick="selectColor(this, '{{ addslashes($warnaNama) }}', '{{ $fotoUrl }}', {{ $stokWarna }})">
                            <img src="{{ $fotoUrl }}" class="color-card-img" alt="{{ $warnaNama }}">
                            <span class="color-name">
                                <span class="color-dot" style="background: {{ $kodeWarna }};"></span>{{ $warnaNama }}
                            </span>
                            <span class="color-status {{ $stokWarna > 0 ? 'ready' : '' }}">
                                {{ $stokWarna > 0 ? 'Stok: ' . $stokWarna : 'Habis' }}
                            </span>
                        </div>
                    @endforeach
                </div>
            @endif

            <div class="variant-label">Ukuran</div>
            <div class="size-row">
                @php
                    $daftarUkuran = \App\Models\Ukuran::where('bisnis_id', $produk->bisnis_id)->orderBy('id')->pluck('nama');
                    if ($daftarUkuran->isEmpty()) {
                        $daftarUkuran = collect(['S', 'M', 'XL']);
                    }
                @endphp
                @foreach($daftarUkuran as $uk)
                    @php
                        $stokUk = $varians->count() > 0 ? $varians->where('ukuran', $uk)->sum('stok') : $produk->stok;
                    @endphp
                    <button type="button"
                            class="size-btn {{ $loop->first ? 'active' : '' }}"
                            {{ $stokUk <= 0 ? 'disabled' : '' }}
                            onclick="selectSize(this, '{{ $uk }}')">
                        {{ $uk }}
                    </button>
                @endforeach
            </div>

            <div class="d-flex align-items-center gap-3 mb-3">
                <div class="variant-label mb-0">Jumlah</div>
                <input type="number" name="jumlah" value="1" min="1" max="{{ max(1, $produk->stok) }}" class="form-control" style="width: 90px; border-radius: 4px;">
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn-add-bag" style="background: #FFFFFF; color: #1C1917; border: 1.5px solid #1C1917;" {{ $produk->stok <= 0 ? 'disabled' : '' }}>
                    {{ $produk->stok > 0 ? 'Tambah ke Keranjang' : 'Stok Habis' }}
                </button>
                @if($produk->stok > 0)
                    <button type="submit" name="beli_sekarang" value="1" class="btn-add-bag">
                        Beli Sekarang
                    </button>
                @endif
            </div>
        </form>

        @if($produk->deskripsi)
            <div class="mt-4 pt-4 border-top" style="border-color: var(--border-soft) !important;">
                <div class="variant-label">Deskripsi Produk</div>
                <p style="font-size: 13.5px; line-height: 1.7; color: var(--text-muted); white-space: pre-line;">{{ $produk->deskripsi }}</p>
            </div>
        @endif
    </div>
</div>

<script>
    function setMainPhoto(url, btn) {
        document.getElementById('mainProductImg').src = url;
        document.querySelectorAll('.thumb-item').forEach(el => el.classList.remove('active'));
        if (btn) btn.classList.add('active');
    }

    function selectColor(card, warna, fotoUrl, stok) {
        document.querySelectorAll('.color-card').forEach(el => el.classList.remove('active'));
        card.classList.add('active');
        document.getElementById('selectedWarnaInput').value = warna;
        const label = document.getElementById('selectedWarnaLabel');
        if (label) label.textContent = warna + (stok <= 0 ? ' (Habis)' : '');
        if (fotoUrl) document.getElementById('mainProductImg').src = fotoUrl;
    }

    function selectSize(btn, uk) {
        document.querySelectorAll('.size-btn').forEach(el => el.classList.remove('active'));
        btn.classList.add('active');
        document.getElementById('selectedUkuranInput').value = uk;
    }
</script>

</body>
</html>