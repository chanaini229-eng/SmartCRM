<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $bisnis->nama_bisnis ?? 'Noura Hijab' }} | Hijab & Modest Fashion</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,600;0,700;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --rose-header: #FFFFFF;
            --rose-dark: #F4F1EC;
            --rose-soft: #FAF9F7;
            --maroon: #1C1917;
            --maroon-hover: #332E2B;
            --cream: #FAF9F7;
            --text-main: #1C1917;
            --text-muted: #78716C;
            --border-soft: #EAE6E1;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #FFFFFF;
            color: var(--text-main);
        }

        a { text-decoration: none; }

        /* TOP ANNOUNCEMENT BAR (Minimalist Daissy style) */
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

        /* HEADER MINIMALIS PUTIH & ELEGAN */
        .lozy-header {
            background: #FFFFFF;
            color: var(--text-main);
            padding: 20px 36px 16px;
            border-bottom: 1px solid var(--border-soft);
        }

        .lozy-header-top {
            max-width: 1320px;
            margin: 0 auto 18px;
            display: grid;
            grid-template-columns: 1fr auto 1fr;
            align-items: center;
        }

        .lozy-brand {
            font-family: 'Cormorant Garamond', serif;
            font-size: 30px;
            font-weight: 600;
            letter-spacing: 6px;
            color: var(--text-main);
            text-transform: uppercase;
            grid-column: 2;
            text-align: center;
        }

        .lozy-icons {
            grid-column: 3;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 18px;
        }

        .header-icon-btn {
            color: var(--text-main);
            background: transparent;
            border: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            font-weight: 600;
            position: relative;
            cursor: pointer;
            padding: 4px;
        }

        .header-icon-btn:hover {
            opacity: 0.7;
            color: var(--text-main);
        }

        .cart-badge {
            position: absolute;
            top: -5px;
            right: -7px;
            background: var(--maroon);
            color: #FFFFFF;
            font-size: 10px;
            font-weight: 700;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .lozy-nav {
            max-width: 1180px;
            margin: 0 auto;
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 24px;
        }

        .lozy-nav a {
            color: var(--text-muted);
            font-size: 11.5px;
            font-weight: 600;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            padding-bottom: 4px;
            border-bottom: 1.5px solid transparent;
            transition: .2s;
        }

        .lozy-nav a:hover,
        .lozy-nav a.active {
            color: var(--text-main);
            border-bottom-color: var(--text-main);
        }

        /* HERO BANNER (Minimalist Daissy style) */
        .hero-banner {
            background: linear-gradient(125deg, #FAF9F7 0%, #F4F1EC 55%, #EAE6E1 100%);
            min-height: 380px;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
            padding: 50px 24px;
        }

        .hero-banner::before {
            content: "";
            position: absolute;
            left: -80px;
            bottom: -100px;
            width: 380px;
            height: 380px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.35);
        }

        .hero-inner {
            max-width: 900px;
            margin: 0 auto;
            width: 100%;
            text-align: center;
            position: relative;
            z-index: 2;
        }

        .hero-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(34px, 4.2vw, 54px);
            font-weight: 700;
            color: var(--maroon);
            line-height: 1.08;
            letter-spacing: 1px;
            margin-bottom: 10px;
        }

        .hero-subtitle {
            font-family: 'Cormorant Garamond', serif;
            font-style: italic;
            font-size: 22px;
            color: #6B444B;
            margin-bottom: 24px;
        }

        .btn-maroon {
            background: var(--maroon);
            color: #FFFFFF;
            border: none;
            padding: 12px 26px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: .2s;
            cursor: pointer;
        }

        .btn-maroon:hover {
            background: var(--maroon-hover);
            color: #FFFFFF;
        }

        .btn-outline-maroon {
            background: transparent;
            color: var(--maroon);
            border: 1.5px solid var(--maroon);
            padding: 10px 20px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: .2s;
        }

        .btn-outline-maroon:hover {
            background: var(--maroon);
            color: #FFFFFF;
        }

        /* KATALOG PRODUK HIJAB */
        .catalog-section {
            max-width: 1260px;
            margin: 0 auto;
            padding: 52px 24px;
        }

        .section-heading {
            font-family: 'Cormorant Garamond', serif;
            font-size: 32px;
            font-weight: 700;
            color: var(--text-main);
            text-align: center;
            margin-bottom: 6px;
        }

        .product-card {
            background: #FFFFFF;
            border: 1px solid var(--border-soft);
            border-radius: 16px;
            overflow: hidden;
            transition: .25s;
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .product-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 18px 36px rgba(122, 46, 58, 0.08);
        }

        .product-preview {
            height: 200px;
            background: linear-gradient(145deg, #F6ECEF 0%, #EAD6DC 100%);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            position: relative;
            padding: 20px;
        }

        .product-tag {
            position: absolute;
            top: 12px;
            left: 12px;
            background: var(--maroon);
            color: #FFFFFF;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            padding: 4px 10px;
            border-radius: 20px;
        }

        .product-body {
            padding: 18px;
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .loyalty-banner {
            background: var(--cream);
            border-top: 1px solid var(--border-soft);
            border-bottom: 1px solid var(--border-soft);
            padding: 48px 24px;
        }

        footer {
            background: var(--rose-header);
            color: #FFFFFF;
            padding: 28px 24px;
            text-align: center;
            font-size: 12px;
            letter-spacing: 0.5px;
        }

        @media (max-width: 900px) {
            .hero-inner { grid-template-columns: 1fr; text-align: center; }
            .lozy-header-top { grid-template-columns: auto 1fr; }
            .lozy-brand { grid-column: 1; font-size: 24px; letter-spacing: 3px; text-align: left; }
            .lozy-icons { grid-column: 2; }
        }
    </style>
</head>
<body>

<!-- TOP ANNOUNCEMENT -->
<div class="top-announcement">
    EXCLUSIVE LOYALTY REWARD &nbsp;|&nbsp; DAPATKAN POIN SETIAP PEMBELIAN HIJAB FAVORITMU
</div>

<!-- HEADER DUSTY ROSE -->
<header class="lozy-header">
    <div class="lozy-header-top">
        <div class="d-none d-md-block" style="font-size: 11px; letter-spacing: 1px; opacity: 0.9;">
            {{ $bisnis->alamat ?? 'Modest Fashion Store' }}
        </div>

        <a href="{{ route('toko.etalase') }}" class="lozy-brand">
            {{ $bisnis->nama_bisnis ?? 'NOURA' }}
        </a>

        <div class="lozy-icons">
            @auth
                @if(auth()->user()->isPenjual())
                    <a href="{{ route('dashboard') }}" class="header-icon-btn">
                        <span>Dashboard Penjual</span>
                    </a>
                @else
                    <a href="{{ route('pembeli.pesanan') }}" class="header-icon-btn" title="Akun & Pesanan Saya">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" width="19" height="19">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                            <circle cx="12" cy="7" r="4"></circle>
                        </svg>
                        <span class="d-none d-sm-inline">{{ auth()->user()->name }} ({{ auth()->user()->poin_loyalitas }} Poin)</span>
                    </a>
                @endif
                <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                    @csrf
                    <button type="submit" class="header-icon-btn" style="font-size: 11px; opacity: 0.9;">Keluar</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="header-icon-btn" title="Masuk">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" width="19" height="19">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                        <circle cx="12" cy="7" r="4"></circle>
                    </svg>
                    <span class="d-none d-sm-inline">Masuk</span>
                </a>
            @endauth

            <button type="button" class="header-icon-btn" data-bs-toggle="modal" data-bs-target="#modalKeranjang" title="Tas Belanja">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" width="20" height="20">
                    <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                    <line x1="3" y1="6" x2="21" y2="6"></line>
                    <path d="M16 10a4 4 0 0 1-8 0"></path>
                </svg>
                @if($totalItemKeranjang > 0)
                    <span class="cart-badge">{{ $totalItemKeranjang }}</span>
                @endif
            </button>
        </div>
    </div>

    <nav class="lozy-nav align-items-center">
        <a href="{{ route('toko.etalase', ['kategori' => 'Semua']) }}" class="{{ $kategori === 'Semua' ? 'active' : '' }}">Semua</a>
        <a href="{{ route('toko.etalase', ['kategori' => 'Best Seller']) }}" class="{{ $kategori === 'Best Seller' ? 'active' : '' }}">Best Seller</a>
        @php
            $daftarKategoriNav = $bisnis
                ? \App\Models\Kategori::where('bisnis_id', $bisnis->id)->orderBy('nama')->pluck('nama')
                : collect(['Syari', 'Pashmina']);
            if ($daftarKategoriNav->isEmpty()) {
                $daftarKategoriNav = collect(['Syari', 'Pashmina']);
            }
            $isKoleksiActive = !in_array($kategori, ['Semua', 'Best Seller']);
        @endphp
        <div class="dropdown d-inline-flex align-items-center">
            <a href="#" class="dropdown-toggle d-inline-flex align-items-center gap-1 {{ $isKoleksiActive ? 'active' : '' }}" data-bs-toggle="dropdown" aria-expanded="false">
                {{ $isKoleksiActive ? 'Koleksi: ' . $kategori : 'Koleksi' }}
            </a>
            <ul class="dropdown-menu shadow-sm border" style="border-color: var(--border-soft) !important; border-radius: 8px; min-width: 180px;">
                @foreach($daftarKategoriNav as $katNav)
                    <li>
                        <a class="dropdown-item py-2 {{ $kategori === $katNav ? 'fw-bold' : '' }}"
                           style="font-size: 12px; letter-spacing: 1px; text-transform: uppercase; color: var(--text-main); border-bottom: none;"
                           href="{{ route('toko.etalase', ['kategori' => $katNav]) }}">
                            {{ $katNav }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </nav>
</header>

@if($kategori === 'Semua' && empty($search))
<!-- HERO BANNER -->
<section class="hero-banner">
    <div class="hero-inner">
        <div style="font-size: 11px; letter-spacing: 2px; text-transform: uppercase; color: var(--maroon); font-weight: 700; margin-bottom: 8px;">
            New Collection
        </div>
        <h1 class="hero-title">{{ strtoupper($bisnis->nama_bisnis ?? 'NOURA') }} COLLECTION</h1>
        <div class="hero-subtitle">Crafted Beauty, Simple Grace</div>
        <div class="d-flex flex-wrap gap-3 justify-content-center">
            <a href="#katalog" class="btn-maroon">Belanja Sekarang</a>
        </div>
    </div>
</section>
@endif

<!-- NOTIFIKASI -->
<div class="container mt-4" style="max-width: 1260px;">
    @if(session('success'))
        <div class="alert alert-success border-0 rounded-3 shadow-sm py-3 px-4">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger border-0 rounded-3 shadow-sm py-3 px-4">
            {{ session('error') }}
        </div>
    @endif
</div>

<!-- KATALOG PRODUK HIJAB -->
<section class="catalog-section" id="katalog">
    <div class="row g-4">
        @forelse($produks as $produk)
            <div class="col-6 col-md-4 col-lg-3">
                <div class="product-card">
                    <div class="product-preview" style="padding: {{ $produk->gambar ? '0' : '20px' }};">
                        @if($produk->best_seller)
                            <span class="product-tag" style="z-index: 2;">Best Seller</span>
                        @else
                            <span class="product-tag" style="z-index: 2; background: rgba(255,255,255,0.92); color: var(--text-main);">{{ $produk->kategori }}</span>
                        @endif

                        @if($produk->gambar)
                            <a href="{{ route('toko.detail', $produk) }}" style="display: block; width: 100%; height: 100%;">
                                <img src="{{ asset($produk->gambar) }}" alt="{{ $produk->nama_produk }}" style="width: 100%; height: 100%; object-fit: cover;">
                            </a>
                        @else
                            <a href="{{ route('toko.detail', $produk) }}" style="display: block; text-align: center;">
                                <div style="font-family: 'Cormorant Garamond', serif; font-size: 24px; font-weight: 700; color: var(--maroon); text-align: center;">
                                    {{ $produk->nama_produk }}
                                </div>
                                @if($produk->warna)
                                    <div style="font-size: 11px; color: var(--text-muted); margin-top: 6px; letter-spacing: 0.5px;">
                                        Warna: {{ $produk->warna }}
                                    </div>
                                @endif
                            </a>
                        @endif
                    </div>

                    <div class="product-body">
                        <div>
                            @if($produk->varians && $produk->varians->count() > 0)
                                <div class="d-flex flex-wrap gap-1 mb-2">
                                    @foreach($produk->varians->unique('warna') as $v)
                                        <span title="{{ $v->warna }}{{ $v->stok <= 0 ? ' (Habis)' : '' }}"
                                              style="width: 13px; height: 13px; border-radius: 50%; background: {{ $v->kode_warna }}; border: 1px solid rgba(0,0,0,0.18); display: inline-block; {{ $v->stok <= 0 ? 'opacity: 0.35;' : '' }}"></span>
                                    @endforeach
                                </div>
                            @endif
                            <a href="{{ route('toko.detail', $produk) }}" style="font-size: 15px; font-weight: 700; color: var(--text-main); display: block;">
                                {{ $produk->nama_produk }}
                            </a>
                            <div style="font-size: 12px; color: var(--text-muted); margin: 4px 0 10px;">
                                {{ \Illuminate\Support\Str::limit($produk->deskripsi ?? 'Hijab bahan premium nyaman dipakai.', 55) }}
                            </div>
                        </div>

                        <div>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span style="font-size: 15px; font-weight: 800; color: var(--maroon);">
                                    Rp {{ number_format($produk->harga, 0, ',', '.') }}
                                </span>
                                <span style="font-size: 11px; font-weight: 600; color: {{ $produk->stok > 0 ? '#15803D' : '#B91C1C' }};">
                                    {{ $produk->stok > 0 ? 'Stok: ' . $produk->stok : 'Habis' }}
                                </span>
                            </div>

                            <form action="{{ route('toko.keranjang.tambah', $produk->id) }}" method="POST" class="d-flex gap-2">
                                @csrf
                                <button type="submit"
                                        class="btn btn-outline-dark flex-fill"
                                        style="padding: 9px 6px; font-size: 11px; font-weight: 700; border-radius: 6px;"
                                        {{ $produk->stok < 1 ? 'disabled' : '' }}>
                                    {{ $produk->stok > 0 ? '+ Tas' : 'Habis' }}
                                </button>
                                @if($produk->stok > 0)
                                    @if($produk->varians && $produk->varians->count() > 0)
                                        <a href="{{ route('toko.detail', $produk) }}"
                                           class="btn-maroon flex-fill justify-content-center"
                                           style="padding: 9px 6px; font-size: 11px; border-radius: 6px;">
                                            Beli Sekarang
                                        </a>
                                    @else
                                        <button type="submit"
                                                name="beli_sekarang"
                                                value="1"
                                                class="btn-maroon flex-fill justify-content-center"
                                                style="padding: 9px 6px; font-size: 11px; border-radius: 6px;">
                                            Beli Sekarang
                                        </button>
                                    @endif
                                @endif
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5 text-muted">
                Belum ada produk hijab yang tersedia pada kategori ini.
            </div>
        @endforelse
    </div>
</section>

<!-- SECTION LOYALTY REWARDS -->
<section class="loyalty-banner">
    <div class="container text-center" style="max-width: 720px;">
        <div style="font-size: 11px; letter-spacing: 2px; text-transform: uppercase; color: var(--maroon); font-weight: 700; margin-bottom: 8px;">
            Loyalty Program
        </div>
        <h2 class="section-heading">Kumpulkan Poin di Setiap Pembelian</h2>
        <p style="font-size: 13px; color: var(--text-muted); line-height: 1.7; margin-bottom: 24px;">
            Setiap pembelanjaan koleksi hijab favorit di toko kami akan memberikan poin loyalitas yang tercatat langsung di akun Anda.
        </p>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            @guest
                <a href="{{ route('register') }}" class="btn-maroon">Daftar Member Pembeli</a>
            @else
                @if(auth()->user()->isPembeli())
                    <a href="{{ route('pembeli.pesanan') }}" class="btn-maroon">Lihat Poin & Pesanan Saya</a>
                @endif
            @endguest
        </div>
    </div>
</section>

<footer>
    © {{ date('Y') }} {{ $bisnis->nama_bisnis ?? 'Noura Hijab' }} · Crafted Beauty, Simple Grace
</footer>

<!-- MODAL TAS BELANJA / CHECKOUT -->
<div class="modal fade" id="modalKeranjang" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0">
            <div class="modal-header border-bottom">
                <h5 class="modal-title fw-bold" style="font-family: 'Cormorant Garamond', serif; font-size: 24px; color: var(--maroon);">
                    Tas Belanja Anda
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body p-4">
                @if(!empty($keranjang))
                    <div class="d-flex justify-content-between align-items-center pb-2 mb-2 border-bottom">
                        <label class="d-flex align-items-center gap-2 fw-bold" style="font-size: 12.5px; cursor: pointer; color: var(--maroon);">
                            <input type="checkbox" id="pilihSemua" class="form-check-input mt-0" checked onchange="toggleSemuaItem(this.checked)">
                            <span>Pilih Semua Barang</span>
                        </label>
                        <small class="text-muted" id="labelJumlahTerpilih">{{ count($keranjang) }} produk dipilih</small>
                    </div>
                @endif

                @php $grandTotal = 0; @endphp
                @forelse($keranjang as $item)
                    @php
                        $subtotal = $item['harga'] * $item['jumlah'];
                        $grandTotal += $subtotal;
                        $produkItem = $produkMap[$item['id']] ?? null;
                        $varianList = collect();
                        if ($produkItem && $produkItem->varians->isNotEmpty()) {
                            $varianList = $produkItem->varians->pluck('nama_varian');
                        } elseif ($produkItem && $produkItem->warna) {
                            $varianList = collect([$produkItem->warna]);
                        }
                    @endphp
                    <div class="d-flex justify-content-between align-items-start py-3 border-bottom gap-2 flex-wrap">
                        <div class="d-flex align-items-start gap-3">
                            <input type="checkbox"
                                   form="formCheckout"
                                   name="item_dipilih[]"
                                   value="{{ $item['id'] }}"
                                   data-subtotal="{{ $subtotal }}"
                                   class="form-check-input mt-1 checkbox-item-keranjang"
                                   checked
                                   onchange="hitungTotalTerpilih()"
                                   style="cursor: pointer;">
                            <div>
                                <div class="fw-bold" style="font-size: 14px;">{{ $item['nama'] }}</div>
                                <small class="text-muted d-block mb-2">
                                    Rp {{ number_format($item['harga'], 0, ',', '.') }} / pcs
                                </small>
                                <div class="d-flex align-items-center gap-2 flex-wrap">
                                    <div class="d-inline-flex align-items-center border rounded-3 overflow-hidden">
                                        <form action="{{ route('toko.keranjang.update', $item['id']) }}" method="POST" class="m-0">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="aksi" value="kurang">
                                            <button type="submit" class="btn btn-sm btn-light border-0 px-2 py-1">-</button>
                                        </form>
                                        <span class="px-2 fw-semibold" style="font-size: 13px;">{{ $item['jumlah'] }}</span>
                                        <form action="{{ route('toko.keranjang.update', $item['id']) }}" method="POST" class="m-0">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="aksi" value="tambah">
                                            <button type="submit" class="btn btn-sm btn-light border-0 px-2 py-1">+</button>
                                        </form>
                                    </div>

                                    @if($varianList->isNotEmpty())
                                        <form action="{{ route('toko.keranjang.update', $item['id']) }}" method="POST" class="m-0">
                                            @csrf
                                            @method('PATCH')
                                            <select name="warna" class="form-select form-select-sm" onchange="this.form.submit()" style="width: auto; font-size: 12px;">
                                                @foreach($varianList as $v)
                                                    <option value="{{ $v }}" {{ ($item['warna'] ?? '') === $v ? 'selected' : '' }}>{{ $v }}</option>
                                                @endforeach
                                            </select>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-3 flex-shrink-0">
                            <span class="fw-bold" style="color: var(--maroon); font-size: 13px;">
                                Rp {{ number_format($subtotal, 0, ',', '.') }}
                            </span>
                            <form action="{{ route('toko.keranjang.hapus', $item['id']) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-3">Hapus</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-4 text-muted" style="font-size: 13px;">
                        Tas belanja Anda masih kosong.
                    </div>
                @endforelse

                @if(!empty($keranjang))
                    <div class="d-flex justify-content-between align-items-center mt-3 pt-2">
                        <span class="fw-bold">Total Pembayaran</span>
                        <span class="fw-bold fs-5" id="tampilanTotalBayar" style="color: var(--maroon);">
                            Rp {{ number_format($grandTotal, 0, ',', '.') }}
                        </span>
                    </div>
                @endif
            </div>

            @if(!empty($keranjang))
                <div class="modal-footer border-0 pt-0 px-4 pb-4 d-block">
                    @auth
                        <form id="formCheckout" action="{{ route('toko.checkout') }}" method="POST" enctype="multipart/form-data" class="w-100">
                            @csrf

                            @if(auth()->user()->poin_loyalitas > 0)
                                <label class="d-flex align-items-center gap-2 p-3 mb-2 rounded-3 border" style="background: #FAF9F7; border-color: var(--border-soft) !important; cursor: pointer;">
                                    <input type="checkbox" name="gunakan_poin" id="cbGunakanPoin" value="1" data-poin="{{ auth()->user()->poin_loyalitas }}" onchange="hitungTotalTerpilih()">
                                    <span style="font-size: 12.5px;">
                                        <strong>Tukar {{ number_format(auth()->user()->poin_loyalitas) }} Poin</strong>
                                        menjadi diskon s/d <strong>Rp {{ number_format(auth()->user()->poin_loyalitas * 1000, 0, ',', '.') }}</strong>
                                        <span class="text-muted">(1 Poin = Rp 1.000)</span>
                                    </span>
                                </label>
                                <div id="ringkasanDiskonPoin" class="p-2 px-3 mb-3 rounded-3 border" style="display: none; background: #FFFFFF; border-color: var(--border-soft) !important; font-size: 12.5px;">
                                    <div class="d-flex justify-content-between text-success mb-1">
                                        <span>Diskon Tukar Poin</span>
                                        <strong id="teksDiskonPoin">-Rp 0</strong>
                                    </div>
                                    <div class="d-flex justify-content-between fw-bold" style="color: var(--text-main);">
                                        <span>Total Setelah Diskon</span>
                                        <span id="teksTotalSetelahDiskon">Rp 0</span>
                                    </div>
                                </div>
                            @endif

                            <div class="mb-3 p-3 rounded-3" style="background: var(--cream); border: 1px solid var(--border-soft);">
                                <label class="fw-bold d-block mb-2" style="font-size: 12px; color: var(--text-main);">
                                    Pilih Metode Pembayaran
                                </label>

                                <div class="row g-2 mb-2">
                                    <div class="col-6">
                                        <label class="d-flex align-items-center gap-2 p-2 bg-white rounded-3 border w-100" style="cursor: pointer; font-size: 12.5px;">
                                            <input type="radio" name="metode_pembayaran" value="Cash" checked onchange="togglePembayaran('Cash')">
                                            <span class="fw-bold">Cash (Tunai)</span>
                                        </label>
                                    </div>
                                    <div class="col-6">
                                        <label class="d-flex align-items-center gap-2 p-2 bg-white rounded-3 border w-100" style="cursor: pointer; font-size: 12.5px;">
                                            <input type="radio" name="metode_pembayaran" value="Cashless" onchange="togglePembayaran('Cashless')">
                                            <span class="fw-bold">Cashless</span>
                                        </label>
                                    </div>
                                </div>

                                <div id="opsiCash">
                                    <select name="detail_pembayaran" id="selectCash" class="form-select form-select-sm">
                                        <option value="Tunai di Toko">Tunai langsung di Toko</option>
                                        <option value="COD (Bayar di Tempat)">COD (Bayar di Tempat)</option>
                                    </select>
                                </div>

                                <div id="opsiCashless" style="display: none;">
                                    <select id="selectCashless" class="form-select form-select-sm mb-2" onchange="updateCashlessInfo(this.value)" disabled>
                                        <option value="QRIS">QRIS</option>
                                        <option value="Transfer Bank">Transfer Bank</option>
                                        <option value="E-Wallet (GoPay / OVO / DANA / ShopeePay)">E-Wallet (GoPay / OVO / DANA / ShopeePay)</option>
                                    </select>
                                    <div id="infoQrisBox" class="p-2 bg-white rounded-2 border text-center mb-2" style="font-size: 11px;">
                                        <div class="fw-bold mb-1">Scan QRIS — {{ $bisnis->nama_bisnis ?? 'Toko Hijab' }}</div>
                                        <div class="d-inline-block p-2 border rounded-2 bg-light">
                                            <svg width="72" height="72" viewBox="0 0 24 24" fill="none" stroke="#1C1917" stroke-width="1.5">
                                                <rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect>
                                                <rect x="3" y="14" width="7" height="7"></rect><path d="M14 14h3v3h-3zM19 14h2v2h-2zM14 19h2v2h-2zM18 18h3v3h-3z"></path>
                                            </svg>
                                        </div>
                                        <div class="text-muted mt-1">{{ $bisnis->info_pembayaran_cashless ?: 'Tunjukkan bukti scan QRIS saat konfirmasi.' }}</div>
                                    </div>
                                    <div id="infoCashlessUmum" class="p-2 bg-white rounded-2 border" style="font-size: 11px; color: var(--maroon); display: none;">
                                        <strong>Info Pembayaran:</strong> {{ $bisnis->info_pembayaran_cashless ?: 'Silakan lakukan pembayaran sesuai metode yang dipilih.' }}
                                    </div>
                                    <div class="mt-2">
                                        <label class="fw-bold d-block mb-1" style="font-size: 11px; color: var(--text-main);">Upload Bukti Transfer / Pembayaran</label>
                                        <input type="file" name="bukti_pembayaran" id="inputBuktiPembayaran" accept="image/*" class="form-control form-control-sm">
                                    </div>
                                </div>
                            </div>

                            <button type="submit" id="btnSubmitCheckout" class="btn-maroon w-100 justify-content-center">
                                Checkout ({{ count($keranjang) }} produk) & Cetak Struk
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn-maroon w-100 justify-content-center">
                            Masuk untuk Checkout
                        </a>
                    @endauth
                </div>
            @endif
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function toggleSemuaItem(checked) {
        document.querySelectorAll('.checkbox-item-keranjang').forEach((cb) => {
            cb.checked = checked;
        });
        hitungTotalTerpilih();
    }

    function hitungTotalTerpilih() {
        const checkboxes = document.querySelectorAll('.checkbox-item-keranjang');
        let total = 0;
        let countTerpilih = 0;

        checkboxes.forEach((cb) => {
            if (cb.checked) {
                total += parseFloat(cb.dataset.subtotal || 0);
                countTerpilih++;
            }
        });

        const pilihSemua = document.getElementById('pilihSemua');
        if (pilihSemua) {
            pilihSemua.checked = checkboxes.length > 0 && countTerpilih === checkboxes.length;
        }

        const labelJumlah = document.getElementById('labelJumlahTerpilih');
        if (labelJumlah) {
            labelJumlah.innerText = countTerpilih + ' produk dipilih';
        }

        const tampilanTotal = document.getElementById('tampilanTotalBayar');
        if (tampilanTotal) {
            tampilanTotal.innerText = 'Rp ' + new Intl.NumberFormat('id-ID').format(total);
        }

        const cbPoin = document.getElementById('cbGunakanPoin');
        const ringkasanPoin = document.getElementById('ringkasanDiskonPoin');
        if (cbPoin && ringkasanPoin) {
            if (cbPoin.checked && total > 0) {
                const poin = parseInt(cbPoin.dataset.poin || '0', 10);
                const maksDiskon = Math.min(poin * 1000, total);
                const totalAkhir = Math.max(0, total - maksDiskon);
                document.getElementById('teksDiskonPoin').innerText = '-Rp ' + new Intl.NumberFormat('id-ID').format(maksDiskon);
                document.getElementById('teksTotalSetelahDiskon').innerText = 'Rp ' + new Intl.NumberFormat('id-ID').format(totalAkhir);
                ringkasanPoin.style.display = 'block';
            } else {
                ringkasanPoin.style.display = 'none';
            }
        }

        const btn = document.getElementById('btnSubmitCheckout');
        if (btn) {
            if (countTerpilih === 0) {
                btn.disabled = true;
                btn.style.opacity = '0.55';
                btn.innerText = 'Pilih minimal 1 barang untuk checkout';
            } else {
                btn.disabled = false;
                btn.style.opacity = '1';
                btn.innerText = 'Checkout (' + countTerpilih + ' produk) & Cetak Struk';
            }
        }
    }

    function togglePembayaran(metode) {
        const cashBox = document.getElementById('opsiCash');
        const cashlessBox = document.getElementById('opsiCashless');
        const selCash = document.getElementById('selectCash');
        const selCashless = document.getElementById('selectCashless');
        const inputBukti = document.getElementById('inputBuktiPembayaran');

        if (metode === 'Cashless') {
            cashBox.style.display = 'none';
            cashlessBox.style.display = 'block';
            selCash.removeAttribute('name');
            selCash.disabled = true;
            selCashless.setAttribute('name', 'detail_pembayaran');
            selCashless.disabled = false;
            if (inputBukti) inputBukti.required = true;
            updateCashlessInfo(selCashless.value);
        } else {
            cashBox.style.display = 'block';
            cashlessBox.style.display = 'none';
            selCashless.removeAttribute('name');
            selCashless.disabled = true;
            selCash.setAttribute('name', 'detail_pembayaran');
            selCash.disabled = false;
            if (inputBukti) inputBukti.required = false;
        }
    }

    function updateCashlessInfo(val) {
        const qrisBox = document.getElementById('infoQrisBox');
        const umumBox = document.getElementById('infoCashlessUmum');
        if (!qrisBox || !umumBox) return;
        if (val === 'QRIS') {
            qrisBox.style.display = 'block';
            umumBox.style.display = 'none';
        } else {
            qrisBox.style.display = 'none';
            umumBox.style.display = 'block';
        }
    }

    @if(session('open_cart'))
        document.addEventListener('DOMContentLoaded', function () {
            const modalEl = document.getElementById('modalKeranjang');
            if (modalEl) {
                new bootstrap.Modal(modalEl).show();
            }
        });
    @endif
</script>
<!-- AI CHATBOT ASISTEN BELANJA -->
<button type="button" id="btnToggleChatAi"
        class="btn shadow-lg rounded-pill px-3 py-2 fw-semibold"
        style="position: fixed; bottom: 24px; right: 24px; z-index: 1050; background: var(--maroon); color: #fff; font-size: 13px;">
    Asisten Belanja AI
</button>

<div id="boxChatAi" class="card shadow-lg border-0 rounded-4 overflow-hidden"
     style="position: fixed; bottom: 76px; right: 24px; width: 330px; max-width: calc(100vw - 32px); z-index: 1050; display: none;">
    <div class="card-header d-flex justify-content-between align-items-center py-2 px-3" style="background: var(--maroon); color: #fff;">
        <span class="fw-bold" style="font-size: 13px;">Asisten Belanja AI - T&amp;A</span>
        <button type="button" id="btnCloseChatAi" class="btn-close btn-close-white btn-sm" aria-label="Tutup"></button>
    </div>
    <div id="chatMessagesAi" class="card-body p-3 d-flex flex-column gap-2" style="height: 260px; overflow-y: auto; background: #faf7f5; font-size: 13px;">
        <div class="p-2 rounded-3 bg-white border align-self-start" style="max-width: 85%;">
            Halo! Ada yang bisa saya bantu seputar pilihan hijab, harga, atau stok kami?
        </div>
    </div>
    <div class="card-footer bg-white p-2 border-top">
        <form id="formChatAi" class="d-flex gap-2">
            <input type="text" id="inputChatAi" class="form-control form-control-sm" placeholder="Tanya produk atau stok..." autocomplete="off">
            <button type="submit" id="btnKirimChatAi" class="btn btn-sm px-3" style="background: var(--maroon); color: #fff;">Kirim</button>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const btnToggle = document.getElementById('btnToggleChatAi');
        const btnClose = document.getElementById('btnCloseChatAi');
        const box = document.getElementById('boxChatAi');
        const form = document.getElementById('formChatAi');
        const input = document.getElementById('inputChatAi');
        const messages = document.getElementById('chatMessagesAi');
        const btnKirim = document.getElementById('btnKirimChatAi');

        if (!btnToggle || !box) return;

        btnToggle.addEventListener('click', () => {
            box.style.display = box.style.display === 'none' ? 'block' : 'none';
            if (box.style.display === 'block') input.focus();
        });
        btnClose.addEventListener('click', () => box.style.display = 'none');

        function appendMsg(text, isUser) {
            const div = document.createElement('div');
            div.className = isUser
                ? 'p-2 rounded-3 text-white align-self-end'
                : 'p-2 rounded-3 bg-white border align-self-start';
            div.style.maxWidth = '85%';
            if (isUser) div.style.background = 'var(--maroon)';
            div.textContent = text;
            messages.appendChild(div);
            messages.scrollTop = messages.scrollHeight;
            return div;
        }

        form.addEventListener('submit', async function (e) {
            e.preventDefault();
            const pesan = input.value.trim();
            if (!pesan) return;

            appendMsg(pesan, true);
            input.value = '';
            btnKirim.disabled = true;
            const loading = appendMsg('Mengetik...', false);

            try {
                const res = await fetch('{{ route('toko.asisten') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ pesan })
                });
                const data = await res.json();
                loading.textContent = data.jawaban || 'Maaf, coba tanyakan lagi.';
            } catch (err) {
                loading.textContent = 'Terjadi kesalahan koneksi.';
            } finally {
                btnKirim.disabled = false;
            }
        });
    });
</script>

</body>
</html>
