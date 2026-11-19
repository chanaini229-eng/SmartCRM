<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Komentar Berhasil Dikirim</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">

            <div class="card shadow-sm border-0">
                <div class="card-body p-4 text-center">

                    <div class="mb-3">
                        <span class="text-success" style="font-size: 55px;">
                            ✓
                        </span>
                    </div>

                    <h3 class="text-success mb-3">
                        Komentar Berhasil Dikirim!
                    </h3>

                    <p class="text-muted">
                        Terima kasih telah memberikan masukan kepada
                        <strong>{{ $bisnis->nama_bisnis }}</strong>.
                    </p>

                    <div class="alert alert-info text-start mt-4">
                        <strong>Simpan tautan rahasia berikut.</strong>

                        <p class="small mt-2 mb-2">
                            Gunakan tautan ini untuk melihat percakapan dan balasan dari pemilik bisnis.
                            Anda tidak perlu login.
                        </p>

                        <div class="bg-white border rounded p-2">
                            <a href="{{ $urlPercakapan }}" class="text-break">
                                {{ $urlPercakapan }}
                            </a>
                        </div>
                    </div>

                    <p class="text-danger small">
                        Jangan bagikan tautan ini kepada orang lain karena siapa pun yang memilikinya dapat melihat percakapan Anda.
                    </p>

                    <a href="{{ route('toko.show', $bisnis->slug) }}"
                       class="btn btn-success w-100 mt-2">
                        Kembali ke Halaman Bisnis
                    </a>

                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>