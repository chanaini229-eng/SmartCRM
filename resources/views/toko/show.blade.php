
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $bisnis->nama_bisnis }} - SmartCRM</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <!-- Navbar -->
    <nav class="navbar navbar-dark bg-success">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">
                SmartCRM
            </a>
        </div>
    </nav>

    <!-- Informasi Bisnis -->
    <div class="container mt-4">

        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body p-4">
                <h2 class="text-success fw-bold">
                    {{ $bisnis->nama_bisnis }}
                </h2>

                <p class="mb-1">
                    Jenis Bisnis: {{ $bisnis->jenis_bisnis }}
                </p>

                <p class="text-muted mb-0">
                    Alamat: {{ $bisnis->alamat ?? 'Belum tersedia' }}
                </p>
            </div>
        </div>

        <!-- Daftar Produk -->
        <div class="mb-3">
            <h4 class="fw-bold">Daftar Produk</h4>
            <p class="text-muted">
                Lihat produk yang tersedia di {{ $bisnis->nama_bisnis }}.
            </p>
        </div>

        <div class="row">

            @forelse ($produks as $produk)

                <div class="col-md-4 mb-3">
                    <div class="card shadow-sm h-100">
                        <div class="card-body">
                            <h5 class="card-title fw-bold">
                                {{ $produk->nama_produk }}
                            </h5>

                            <p class="card-text text-muted">
                                {{ $produk->deskripsi ?? 'Tidak ada deskripsi produk.' }}
                            </p>
                        </div>
                    </div>
                </div>

            @empty

                <div class="col-12">
                    <div class="alert alert-info">
                        Belum ada produk yang tersedia.
                    </div>
                </div>

            @endforelse

        </div>

        <div class="text-center text-muted mt-4 mb-4">
            <small>Powered by SmartCRM</small>
        </div>

    </div>

</body>
</html>
