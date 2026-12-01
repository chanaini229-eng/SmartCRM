<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $bisnis->nama_bisnis }} - Komena</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    @include('layouts.partials.public-theme')
</head>
<body>

<div class="container py-2 py-md-4" style="max-width: 920px;">

    <div class="public-card mb-4">
        <div class="public-header d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <div class="public-brand-pill">
                    <span>Komena</span>
                </div>
                <h1 style="font-size: 24px; font-weight: 800; margin: 0; position: relative; z-index: 2;">
                    {{ $bisnis->nama_bisnis }}
                </h1>
                <p style="font-size: 13px; opacity: 0.82; margin: 4px 0 0; position: relative; z-index: 2;">
                    {{ $bisnis->jenis_bisnis }} · {{ $bisnis->alamat ?? 'Alamat belum tersedia' }}
                </p>
            </div>

            <a href="{{ route('toko.etalase') }}"
               class="btn"
               style="background: #FFFFFF; color: var(--indigo-primary); font-weight: 700; font-size: 13px; padding: 10px 18px; border-radius: 12px; position: relative; z-index: 2;">
                Belanja di Etalase
            </a>
        </div>

        <div class="public-body">
            <div class="mb-3">
                <h2 style="font-size: 17px; font-weight: 800; margin: 0;">Daftar Produk</h2>
                <p style="font-size: 12px; color: var(--text-muted); margin: 2px 0 0;">
                    Produk yang tersedia di {{ $bisnis->nama_bisnis }}
                </p>
            </div>

            <div class="row g-3">
                @forelse ($produks as $produk)
                    <div class="col-md-4">
                        <div class="p-3 rounded-4 h-100" style="background: var(--lavender-tint); border: 1px solid var(--lavender-border);">
                            <div style="font-size: 14px; font-weight: 700; color: var(--text-main); margin-bottom: 6px;">
                                {{ $produk->nama_produk }}
                            </div>
                            <p class="mb-0" style="font-size: 12px; color: var(--text-muted); line-height: 1.5;">
                                {{ $produk->deskripsi ?? 'Tidak ada deskripsi produk.' }}
                            </p>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="p-4 rounded-4 text-center" style="background: var(--lavender-tint); color: var(--text-muted); font-size: 13px;">
                            Belum ada produk yang tersedia.
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <div class="text-center" style="font-size: 12px; color: var(--text-muted);">
        Powered by Komena
    </div>

</div>

</body>
</html>
