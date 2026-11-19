<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kirim Komentar - {{ $bisnis->nama_bisnis }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">

            <div class="card shadow-sm border-0">
                <div class="card-body p-4">

                    <h3 class="text-center mb-2">
                        {{ $bisnis->nama_bisnis }}
                    </h3>

                    <p class="text-center text-muted mb-4">
                        Sampaikan kritik, keluhan, atau saran Anda
                    </p>

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('komplain.store', $bisnis->slug) }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Jenis Komentar</label>

                            <select name="jenis_komentar" class="form-select" required>
                                <option value="">Pilih jenis komentar</option>
                                <option value="Kritik" {{ old('jenis_komentar') == 'Kritik' ? 'selected' : '' }}>
                                    Kritik
                                </option>
                                <option value="Keluhan" {{ old('jenis_komentar') == 'Keluhan' ? 'selected' : '' }}>
                                    Keluhan
                                </option>
                                <option value="Saran" {{ old('jenis_komentar') == 'Saran' ? 'selected' : '' }}>
                                    Saran
                                </option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Produk (Opsional)</label>

                            <select name="produk_id" class="form-select">
                                <option value="">Tidak terkait produk tertentu</option>

                                @foreach ($produks as $produk)
                                    <option value="{{ $produk->id }}"
                                        {{ old('produk_id') == $produk->id ? 'selected' : '' }}>
                                        {{ $produk->nama_produk }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Isi Komentar</label>

                            <textarea
                                name="isi_komplain"
                                class="form-control"
                                rows="5"
                                maxlength="5000"
                                placeholder="Tuliskan kritik, keluhan, atau saran Anda..."
                                required>{{ old('isi_komplain') }}</textarea>

                            <small class="text-muted">
                                Maksimal 5.000 karakter.
                            </small>
                        </div>

                        <button type="submit" class="btn btn-success w-100">
                            Kirim Komentar
                        </button>
                    </form>

                    <div class="text-center mt-3">
                        <a href="{{ route('toko.show', $bisnis->slug) }}"
                           class="text-decoration-none text-muted">
                            Kembali ke halaman bisnis
                        </a>
                    </div>

                </div>
            </div>

            <p class="text-center text-muted small mt-3">
                Komentar Anda bersifat pribadi dan hanya dapat dilihat oleh pemilik bisnis.
            </p>

        </div>
    </div>
</div>

</body>
</html>
