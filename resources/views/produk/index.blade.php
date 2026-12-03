<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Produk Hijab | {{ $bisnis->nama_bisnis }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    @include('layouts.partials.theme')
</head>
<body>

<div class="app-shell">
    @include('layouts.partials.sidebar')

    <main class="main-area">
        <header class="topbar">
            <div>
                <h1 class="page-title">Kelola Produk Hijab</h1>
                <div class="page-subtitle">Atur katalog hijab, foto, kategori, harga jual, dan ketersediaan stok</div>
            </div>

            <div class="d-flex gap-2">
                <button type="button" class="btn-soft" data-bs-toggle="modal" data-bs-target="#modalKategori">+ Tambah Kategori</button>
                <button type="button" class="btn-soft" data-bs-toggle="modal" data-bs-target="#modalUkuran">Kelola Ukuran</button>
                <a href="{{ route('mutasi.masuk') }}" class="btn-soft">+ Restock Barang</a>
                <a href="{{ route('produk.create') }}" class="btn-indigo">+ Tambah Produk</a>
            </div>
        </header>

        @if (session('success'))
            <div class="alert alert-success border-0 rounded-3 shadow-sm py-3 px-4 mb-4">{{ session('success') }}</div>
        @endif

        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="clean-card py-3">
                    <div style="font-size: 11px; color: var(--text-muted); font-weight: 700; text-transform: uppercase;">Total Produk</div>
                    <div style="font-size: 24px; font-weight: 800; margin-top: 4px;">{{ $semuaProduk->count() }} item</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="clean-card py-3">
                    <div style="font-size: 11px; color: var(--text-muted); font-weight: 700; text-transform: uppercase;">Total Stok Keseluruhan</div>
                    <div style="font-size: 24px; font-weight: 800; color: var(--maroon); margin-top: 4px;">{{ number_format($semuaProduk->sum('stok')) }} pcs</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="clean-card py-3">
                    <div style="font-size: 11px; color: var(--text-muted); font-weight: 700; text-transform: uppercase;">Best Seller</div>
                    <div style="font-size: 24px; font-weight: 800; color: var(--mint-accent); margin-top: 4px;">{{ $semuaProduk->where('best_seller', true)->count() }} produk</div>
                </div>
            </div>
        </div>

        <div class="clean-card">
            <form method="GET" action="{{ route('produk.index') }}" class="row g-2 align-items-center mb-3">
                <div class="col-md-4">
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari nama produk atau warna...">
                </div>
                <div class="col-md-3">
                    <select name="kategori" class="form-select" onchange="this.form.submit()">
                        <option value="Semua">Semua Kategori</option>
                        @foreach($kategoris->pluck('nama') as $kat)
                            <option value="{{ $kat }}" {{ request('kategori') === $kat ? 'selected' : '' }}>{{ $kat }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn-soft">Cari</button>
                    @if(request('search') || (request('kategori') && request('kategori') !== 'Semua'))
                        <a href="{{ route('produk.index') }}" class="btn-soft">Reset</a>
                    @endif
                </div>
            </form>

            @if ($produks->isEmpty())
                <div class="text-center py-5 text-muted">
                    <p class="mb-3">Belum ada produk hijab yang sesuai.</p>
                    <a href="{{ route('produk.create') }}" class="btn-indigo">+ Tambah Produk Pertama</a>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table-modern">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Kategori & Warna</th>
                                <th>Harga</th>
                                <th>Stok</th>
                                <th>Status</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($produks as $produk)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-3">
                                            @if ($produk->gambar)
                                                <img src="{{ asset($produk->gambar) }}" alt="{{ $produk->nama_produk }}"
                                                     style="width: 46px; height: 46px; object-fit: cover; border-radius: 10px; border: 1px solid var(--rose-border);">
                                            @else
                                                <div style="width: 46px; height: 46px; border-radius: 10px; background: var(--rose-soft); color: var(--maroon); display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 14px;">
                                                    {{ strtoupper(substr($produk->nama_produk, 0, 2)) }}
                                                </div>
                                            @endif
                                            <div>
                                                <div class="fw-bold">{{ $produk->nama_produk }}</div>
                                                @if ($produk->best_seller)
                                                    <span class="badge-pill amber" style="font-size: 10px; padding: 2px 8px;">Best Seller</span>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge-pill indigo">{{ $produk->kategori }}</span>
                                        @if ($produk->warna)
                                            <small class="text-muted ms-1">{{ $produk->warna }}</small>
                                        @endif
                                    </td>
                                    <td class="fw-bold" style="color: var(--maroon);">Rp {{ number_format($produk->harga, 0, ',', '.') }}</td>
                                    <td>
                                        <span class="fw-bold {{ $produk->stok < 5 ? 'text-danger' : 'text-success' }}">
                                            {{ $produk->stok }} pcs
                                        </span>
                                    </td>
                                    <td>
                                        @if ($produk->aktif)
                                            <span class="badge-pill mint">Aktif</span>
                                        @else
                                            <span class="badge-pill rose">Nonaktif</span>
                                        @endif
                                    </td>
                                    <td class="text-end" style="white-space: nowrap;">
                                        <div class="d-inline-flex gap-2">
                                            <a href="{{ route('produk.edit', $produk->id) }}" class="btn-soft" style="padding: 6px 12px; font-size: 12px;">Edit</a>
                                            <form action="{{ route('produk.destroy', $produk->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-3" style="font-size: 12px;">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </main>
</div>

<div class="modal fade" id="modalKategori" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow" style="border-radius: 14px;">
            <div class="modal-header border-bottom" style="border-color: var(--rose-border);">
                <h5 class="modal-title fw-bold" style="font-size: 16px;">Kelola Kategori Produk</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form action="{{ route('kategori.store') }}" method="POST" class="d-flex gap-2 mb-4">
                    @csrf
                    <input type="text" name="nama" class="form-control" placeholder="Nama kategori baru (mis. Khimar, Bergo)" required maxlength="60">
                    <button type="submit" class="btn-indigo" style="white-space: nowrap;">+ Tambah</button>
                </form>

                <div class="small text-muted fw-semibold mb-2">Daftar Kategori Saat Ini</div>
                <div class="d-flex flex-column gap-2">
                    @foreach($kategoris as $kat)
                        <div class="d-flex align-items-center justify-content-between px-3 py-2 rounded-3" style="background: var(--cream); border: 1px solid var(--rose-border);">
                            <span class="fw-medium" style="font-size: 13.5px;">{{ $kat->nama }}</span>
                            <form action="{{ route('kategori.destroy', $kat) }}" method="POST" onsubmit="return confirm('Hapus kategori {{ $kat->nama }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm text-danger p-0 border-0 bg-transparent" style="font-size: 12px;">Hapus</button>
                            </form>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalUkuran" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow" style="border-radius: 14px;">
            <div class="modal-header border-bottom" style="border-color: var(--rose-border);">
                <h5 class="modal-title fw-bold" style="font-size: 16px;">Kelola Ukuran Produk</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form action="{{ route('ukuran.store') }}" method="POST" class="d-flex gap-2 mb-4">
                    @csrf
                    <input type="text" name="nama" class="form-control" placeholder="Nama ukuran baru (mis. S, M, L, XL, All Size)" required maxlength="30">
                    <button type="submit" class="btn-indigo" style="white-space: nowrap;">+ Tambah</button>
                </form>

                <div class="small text-muted fw-semibold mb-2">Daftar Ukuran Saat Ini</div>
                <div class="d-flex flex-column gap-2">
                    @foreach($ukurans as $uk)
                        <div class="d-flex align-items-center justify-content-between gap-2 px-3 py-2 rounded-3" style="background: var(--cream); border: 1px solid var(--rose-border);">
                            <form action="{{ route('ukuran.update', $uk) }}" method="POST" class="d-flex align-items-center gap-2 flex-grow-1">
                                @csrf
                                @method('PUT')
                                <input type="text" name="nama" value="{{ $uk->nama }}" class="form-control form-control-sm" style="max-width: 150px;" required maxlength="30">
                                <button type="submit" class="btn btn-sm btn-outline-dark" style="font-size: 11.5px;">Simpan</button>
                            </form>
                            <form action="{{ route('ukuran.destroy', $uk) }}" method="POST" onsubmit="return confirm('Hapus ukuran {{ $uk->nama }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm text-danger p-0 border-0 bg-transparent" style="font-size: 12px;">Hapus</button>
                            </form>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
