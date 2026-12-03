<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk Hijab | Komena</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    @include('layouts.partials.theme')
</head>
<body>

<div class="app-shell">
    @include('layouts.partials.sidebar')

    <main class="main-area">
        <header class="topbar">
            <div>
                <h1 class="page-title">Tambah Produk Hijab</h1>
                <div class="page-subtitle">Tambahkan koleksi hijab baru beserta foto, kategori, harga, dan stok ke etalase toko Anda</div>
            </div>
            <a href="{{ route('produk.index') }}" class="btn-soft">← Kembali ke Kelola Produk</a>
        </header>

        @if ($errors->any())
            <div class="alert alert-danger border-0 rounded-3 shadow-sm py-3 px-4 mb-4">
                <ul class="mb-0 ps-3">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif

        <div class="clean-card">
            <form action="{{ route('produk.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row mb-3">
                    <div class="col-md-4 mb-3 mb-md-0">
                        <label class="form-label">Foto Produk Hijab</label>
                        <div class="border rounded-4 d-flex flex-column align-items-center justify-content-center p-3 text-center"
                             style="height: 190px; background: var(--rose-tint); border-color: var(--rose-border) !important; overflow: hidden;">
                            <img id="previewGambar" src="" alt="Preview" onclick="bukaModalFotoVarian(this.src)" title="Klik untuk melihat detail foto" style="display: none; width: 100%; height: 100%; object-fit: cover; border-radius: 10px; cursor: zoom-in;">
                            <div id="placeholderGambar" style="color: var(--text-muted); font-size: 12px;">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" width="28" height="28" class="mb-2">
                                    <rect x="3" y="3" width="18" height="18" rx="2"></rect>
                                    <circle cx="8.5" cy="8.5" r="1.5"></circle>
                                    <polyline points="21 15 16 10 5 21"></polyline>
                                </svg>
                                <div>Belum ada foto</div>
                                <div style="font-size: 10px;">JPG / PNG / WEBP (maks 2MB)</div>
                            </div>
                        </div>
                        <input type="file" name="gambar" id="inputGambar" class="form-control form-control-sm mt-2" accept="image/*" onchange="previewFoto(event)">
                    </div>

                    <div class="col-md-8">
                        <div class="row">
                            <div class="col-md-7 mb-3">
                                <label class="form-label">Nama Produk Hijab</label>
                                <input type="text" name="nama_produk" class="form-control" placeholder="Contoh: Noura Pashmina Silk" value="{{ old('nama_produk') }}" required>
                            </div>
                            <div class="col-md-5 mb-3">
                                <label class="form-label">Kategori</label>
                                <select name="kategori" class="form-select" required>
                                    @foreach($kategoris->pluck('nama') as $kat)
                                        <option value="{{ $kat }}" {{ old('kategori') === $kat ? 'selected' : '' }}>{{ $kat }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Warna / Varian</label>
                                <input type="text" name="warna" class="form-control" placeholder="Contoh: Dusty Pink" value="{{ old('warna') }}">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Harga Jual (Rp)</label>
                                <input type="number" name="harga" class="form-control" min="0" value="{{ old('harga', 65000) }}" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Stok Awal (pcs)</label>
                                <input type="number" name="stok" class="form-control" min="0" value="{{ old('stok', 20) }}" required>
                            </div>
                        </div>

                        <div class="mb-2">
                            <label class="form-label">Deskripsi Produk</label>
                            <textarea name="deskripsi" class="form-control" rows="2" placeholder="Deskripsi bahan, ukuran, dan keunggulan produk...">{{ old('deskripsi') }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="row align-items-center mb-4 pt-2 border-top" style="border-color: var(--rose-border) !important;">
                    <div class="col-md-6 mt-2">
                        <label class="form-label">Status Produk</label>
                        <select name="aktif" class="form-select" required>
                            <option value="1" selected>Aktif (Tampil di Etalase)</option>
                            <option value="0">Nonaktif (Sembunyikan)</option>
                        </select>
                    </div>
                    <div class="col-md-6 pt-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="best_seller" value="1" id="bestSeller" {{ old('best_seller') ? 'checked' : '' }}>
                            <label class="form-check-label fw-bold" for="bestSeller" style="font-size: 13px;">
                                Tandai sebagai Best Seller
                            </label>
                        </div>
                    </div>
                </div>

                @include('produk.partials.varians-form')

                <div class="mt-4">
                    <button type="submit" class="btn-indigo">Simpan Produk</button>
                </div>
            </form>
        </div>
    </main>
</div>

<script>
    function previewFoto(event) {
        const file = event.target.files[0];
        if (!file) return;
        const img = document.getElementById('previewGambar');
        const placeholder = document.getElementById('placeholderGambar');
        img.src = URL.createObjectURL(file);
        img.style.display = 'block';
        placeholder.style.display = 'none';
    }
</script>

</body>
</html>
