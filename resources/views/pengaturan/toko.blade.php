<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Profil & Nama Toko | {{ $bisnis->nama_bisnis }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    @include('layouts.partials.theme')
</head>
<body>

<div class="app-shell">
    @include('layouts.partials.sidebar')

    <main class="main-area">
        <header class="topbar">
            <div>
                <h1 class="page-title">Kelola Nama & Profil Toko</h1>
                <div class="page-subtitle">Ubah nama toko hijab, alamat, dan informasi pembayaran cashless yang tampil untuk pembeli</div>
            </div>
            <a href="{{ route('dashboard') }}" class="btn-soft">← Kembali ke Dashboard</a>
        </header>

        @if(session('success'))
            <div class="alert alert-success border-0 rounded-3 shadow-sm py-3 px-4 mb-4">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger border-0 rounded-3 shadow-sm py-3 px-4 mb-4">
                <ul class="mb-0 ps-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        @endif

        <div class="clean-card" style="max-width: 680px;">
            <form action="{{ route('toko.pengaturan.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nama Toko Hijab</label>
                    <input type="text" name="nama_bisnis" class="form-control" value="{{ old('nama_bisnis', $bisnis->nama_bisnis) }}" required>
                    <small class="text-muted">Nama ini tampil di halaman utama etalase toko, struk pembeli, dan header aplikasi.</small>
                </div>

                <div class="mb-3">
                    <label class="form-label">Kategori / Jenis Toko</label>
                    <input type="text" name="jenis_bisnis" class="form-control" value="{{ old('jenis_bisnis', $bisnis->jenis_bisnis) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Alamat Toko</label>
                    <input type="text" name="alamat" class="form-control" placeholder="Contoh: Jl. Mawar No. 12, Bandung" value="{{ old('alamat', $bisnis->alamat) }}">
                </div>

                <div class="mb-4">
                    <label class="form-label">Info Pembayaran Cashless (Opsional)</label>
                    <textarea name="info_pembayaran_cashless" class="form-control" rows="3" placeholder="Contoh: BCA 1234567890 a.n. Noura Hijab / QRIS Toko">{{ old('info_pembayaran_cashless', $bisnis->info_pembayaran_cashless) }}</textarea>
                    <small class="text-muted">Ditampilkan saat pembeli memilih metode pembayaran Cashless ketika checkout.</small>
                </div>

                <button type="submit" class="btn-indigo">Simpan Perubahan Toko</button>
            </form>
        </div>
    </main>
</div>

</body>
</html>
