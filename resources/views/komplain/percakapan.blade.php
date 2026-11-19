<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Percakapan - {{ $komplain->bisnis->nama_bisnis }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-7">

            <div class="card shadow-sm border-0">
                <div class="card-body p-4">

                    <h3 class="text-center mb-1">
                        {{ $komplain->bisnis->nama_bisnis }}
                    </h3>

                    <p class="text-center text-muted mb-4">
                        Riwayat Percakapan
                    </p>

                    <hr>

                    <h5 class="mb-3">Komentar Anda</h5>

                    <div class="bg-light rounded p-3 mb-3">
                        <div class="d-flex justify-content-between flex-wrap gap-2 mb-2">
                            <strong>Pelanggan (Anonim)</strong>

                            <span class="badge bg-primary">
                                {{ $komplain->jenis_komentar }}
                            </span>
                        </div>

                        <p class="mb-2">
                            {{ $komplain->isi_komplain }}
                        </p>

                        <small class="text-muted">
                            {{ $komplain->created_at->format('d-m-Y H:i') }}
                        </small>
                    </div>

                    @if ($komplain->produk)
                        <p class="small text-muted">
                            Produk terkait: {{ $komplain->produk->nama_produk }}
                        </p>
                    @endif

                    <div class="mb-4">
                        <strong>Status Penanganan:</strong>

                        @php
                            $warnaStatus = [
                                'Baru' => 'primary',
                                'Diproses' => 'warning',
                                'Menunggu Informasi' => 'info',
                                'Selesai' => 'success',
                            ];
                        @endphp

                        <span class="badge bg-{{ $warnaStatus[$komplain->status] ?? 'secondary' }}">
                            {{ $komplain->status }}
                        </span>
                    </div>

                    <hr>

                    <h5 class="mb-3">Balasan Pemilik Bisnis</h5>

                    @forelse ($komplain->balasan as $balasan)
                        <div class="bg-success bg-opacity-10 rounded p-3 mb-3">
                            <strong>
                                {{ $balasan->user->name ?? 'Pemilik Bisnis' }}
                            </strong>

                            <p class="mb-2 mt-2">
                                {{ $balasan->isi_balasan }}
                            </p>

                            <small class="text-muted">
                                {{ $balasan->created_at->format('d-m-Y H:i') }}
                            </small>
                        </div>
                    @empty
                        <div class="alert alert-secondary">
                            Belum ada balasan dari pemilik bisnis.
                            Silakan periksa kembali halaman ini nanti.
                        </div>
                    @endforelse

                    <hr>

                    <h5 class="mb-3">Riwayat Status</h5>

                    @forelse ($komplain->riwayat as $riwayat)
                        <div class="border-start border-3 border-success ps-3 mb-3">
                            <strong>
                                {{ $riwayat->status_sebelumnya ?? 'Komentar diterima' }}
                                →
                                {{ $riwayat->status_baru }}
                            </strong>

                            @if ($riwayat->catatan)
                                <p class="mb-1 mt-1">
                                    {{ $riwayat->catatan }}
                                </p>
                            @endif

                            <small class="text-muted">
                                {{ $riwayat->created_at->format('d-m-Y H:i') }}
                            </small>
                        </div>
                    @empty
                        <p class="text-muted small">
                            Belum ada perubahan status.
                        </p>
                    @endforelse

                    <div class="alert alert-info mt-4 mb-0">
                        <small>
                            Simpan tautan rahasia ini untuk melihat perkembangan
                            dan balasan pemilik bisnis di kemudian hari.
                        </small>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>
