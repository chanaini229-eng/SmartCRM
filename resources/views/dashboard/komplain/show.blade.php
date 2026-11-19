
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Komentar | Komena</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Nunito:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        :root {
            --purple: #9674C8;
            --purple-dark: #7453A7;
            --purple-soft: #EEE5FA;
            --pink: #F8DDE5;
            --cream: #FFF9F4;
            --white: #FFFFFF;
            --text: #41384F;
            --muted: #968CA2;
            --border: #F0EAF5;
            --green: #DFF2E5;
            --yellow: #FFF0D8;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #F8F5FC;
            color: var(--text);
            font-family: 'DM Sans', sans-serif;
        }

        a {
            text-decoration: none;
        }

        /* SIDEBAR */
        .sidebar {
            width: 235px;
            min-height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: linear-gradient(180deg, #DCCCF5, #CBB7E9);
            padding: 28px 18px;
            display: flex;
            flex-direction: column;
            z-index: 100;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 0 10px;
            margin-bottom: 45px;
            color: var(--text);
            font-family: 'Nunito', sans-serif;
            font-size: 25px;
            font-weight: 900;
        }

        .brand-icon {
            width: 42px;
            height: 42px;
            background: white;
            border-radius: 15px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 23px;
            box-shadow: 0 5px 15px rgba(91, 65, 130, .12);
        }

        .sidebar-label {
            padding: 0 12px;
            margin-bottom: 12px;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.5px;
            color: #80699F;
            text-transform: uppercase;
        }

        .side-link {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 13px 14px;
            margin-bottom: 7px;
            border-radius: 14px;
            color: #65577C;
            font-size: 13px;
            font-weight: 700;
            transition: .2s;
        }

        .side-link:hover,
        .side-link.active {
            background: rgba(255,255,255,.85);
            color: var(--purple-dark);
            box-shadow: 0 5px 15px rgba(91,65,130,.08);
        }

        .side-icon {
            width: 23px;
            text-align: center;
            font-size: 17px;
        }

        .sidebar-bottom {
            margin-top: auto;
        }

        .help-card {
            background: rgba(255,255,255,.45);
            border-radius: 17px;
            padding: 17px;
            text-align: center;
        }

        .help-card .help-icon {
            font-size: 27px;
            margin-bottom: 8px;
        }

        .help-card p {
            font-size: 11px;
            color: #6D5B83;
            margin: 0;
            line-height: 1.6;
        }

        .logout-button {
            border: none;
            background: #FCE6EC;
            color: #A65D73;
            padding: 12px 14px;
            border-radius: 13px;
            width: 100%;
            text-align: left;
            font-size: 12px;
            font-weight: 800;
        }

        .logout-button:hover {
            background: #F7D5E0;
        }

        /* MAIN */
        .main-content {
            margin-left: 235px;
            padding: 30px 38px 50px;
            min-height: 100vh;
        }

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 30px;
        }

        .topbar h1 {
            font-family: 'Nunito', sans-serif;
            font-size: 27px;
            font-weight: 900;
            margin: 0;
        }

        .topbar p {
            font-size: 12px;
            color: var(--muted);
            margin: 4px 0 0;
        }

        .back-button {
            background: white;
            color: var(--purple-dark);
            border: 1px solid var(--border);
            padding: 11px 17px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 800;
            transition: .2s;
            white-space: nowrap;
        }

        .back-button:hover {
            background: var(--purple);
            color: white;
        }

        /* INTRO */
        .intro-card {
            background: linear-gradient(110deg, #E8DDF8, #F9DFE7);
            border-radius: 22px;
            padding: 27px 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 25px;
        }

        .intro-label {
            color: var(--purple-dark);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 9px;
        }

        .intro-card h2 {
            font-family: 'Nunito', sans-serif;
            font-weight: 900;
            font-size: 29px;
            margin-bottom: 7px;
        }

        .intro-card p {
            font-size: 12px;
            color: #756580;
            margin: 0;
        }

        .intro-decoration {
            font-size: 65px;
        }

        /* GENERAL CARD */
        .content-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 25px;
            margin-bottom: 22px;
        }

        .card-heading {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 22px;
        }

        .heading-icon {
            width: 43px;
            height: 43px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            background: var(--purple-soft);
        }

        .heading-icon.pink {
            background: #FCE6EC;
        }

        .heading-icon.green {
            background: #E2F4E9;
        }

        .heading-icon.yellow {
            background: #FFF0D8;
        }

        .card-heading h4 {
            font-family: 'Nunito', sans-serif;
            font-size: 18px;
            font-weight: 900;
            margin: 0;
        }

        .card-heading p {
            font-size: 11px;
            color: var(--muted);
            margin: 4px 0 0;
        }

        /* COMMENT DETAILS */
        .detail-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
        }

        .detail-item {
            background: #FAF8FD;
            border: 1px solid #F2EDF7;
            border-radius: 14px;
            padding: 15px;
        }

        .detail-label {
            font-size: 10px;
            color: var(--muted);
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .7px;
            margin-bottom: 7px;
        }

        .detail-value {
            font-size: 13px;
            font-weight: 700;
            color: var(--text);
            overflow-wrap: anywhere;
        }

        .comment-box {
            background: linear-gradient(120deg, #F8F3FD, #FFF5F6);
            border: 1px solid #F0E8F6;
            border-radius: 16px;
            padding: 22px;
            margin-top: 17px;
        }

        .comment-box h6 {
            font-family: 'Nunito', sans-serif;
            font-weight: 900;
            font-size: 13px;
            margin-bottom: 10px;
        }

        .comment-box p {
            font-size: 13px;
            line-height: 1.9;
            margin: 0;
            white-space: pre-wrap;
            overflow-wrap: anywhere;
        }

        .type-badge {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 20px;
            background: #EEE5FA;
            color: #7959A8;
            font-size: 11px;
            font-weight: 800;
        }

        .type-badge.keluhan {
            background: #FCE6E8;
            color: #B65D70;
        }

        .type-badge.saran {
            background: #E3F3E9;
            color: #4D9870;
        }

        /* STATUS */
        .form-label {
            font-size: 12px;
            font-weight: 800;
            color: var(--text);
            margin-bottom: 9px;
        }

        .form-select,
        .form-control {
            border: 1px solid #EAE2F1;
            border-radius: 12px;
            padding: 12px 14px;
            font-family: 'DM Sans', sans-serif;
            font-size: 12px;
            color: var(--text);
            background-color: #FFFEFF;
        }

        .form-select:focus,
        .form-control:focus {
            border-color: var(--purple);
            box-shadow: 0 0 0 3px rgba(150,116,200,.12);
        }

        .form-control::placeholder {
            color: #B5AABD;
        }

        .btn-purple {
            background: var(--purple);
            color: white;
            border: none;
            padding: 11px 20px;
            border-radius: 11px;
            font-size: 12px;
            font-weight: 800;
            transition: .2s;
        }

        .btn-purple:hover {
            background: var(--purple-dark);
            color: white;
            transform: translateY(-2px);
        }

        /* HISTORY */
        .timeline {
            position: relative;
            padding-left: 25px;
        }

        .timeline::before {
            content: "";
            position: absolute;
            left: 7px;
            top: 8px;
            bottom: 8px;
            width: 2px;
            background: #E9DFF5;
        }

        .timeline-item {
            position: relative;
            padding-bottom: 22px;
        }

        .timeline-item:last-child {
            padding-bottom: 0;
        }

        .timeline-dot {
            position: absolute;
            left: -25px;
            top: 3px;
            width: 16px;
            height: 16px;
            border: 4px solid #D8C7EF;
            background: white;
            border-radius: 50%;
            z-index: 1;
        }

        .timeline-box {
            background: #FAF8FD;
            border-radius: 13px;
            padding: 14px 16px;
        }

        .timeline-box strong {
            font-size: 12px;
            font-weight: 800;
        }

        .timeline-box p {
            font-size: 11px;
            color: var(--muted);
            margin: 6px 0;
        }

        .timeline-box small {
            font-size: 10px;
            color: #A69BB2;
        }

        /* REPLIES */
        .reply-item {
            background: #F9F6FD;
            border: 1px solid #F0EAF5;
            border-radius: 15px;
            padding: 17px;
            margin-bottom: 13px;
        }

        .reply-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 10px;
        }

        .reply-user {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 12px;
            font-weight: 800;
        }

        .reply-avatar {
            width: 34px;
            height: 34px;
            background: #E8DDF8;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
        }

        .reply-time {
            color: var(--muted);
            font-size: 10px;
        }

        .reply-item p {
            font-size: 12px;
            line-height: 1.8;
            margin: 0;
            white-space: pre-wrap;
            overflow-wrap: anywhere;
        }

        .empty-state {
            background: #FAF8FD;
            border-radius: 15px;
            padding: 25px;
            text-align: center;
            color: var(--muted);
            font-size: 12px;
        }

        .empty-state span {
            display: block;
            font-size: 30px;
            margin-bottom: 9px;
        }

        .alert {
            border: none;
            border-radius: 13px;
            font-size: 12px;
        }

        footer {
            text-align: center;
            padding: 15px 0 0;
            color: #AAA0B5;
            font-size: 10px;
        }

        @media (max-width: 900px) {
            .sidebar {
                width: 75px;
                padding: 25px 10px;
            }

            .brand {
                justify-content: center;
                padding: 0;
                font-size: 0;
                margin-bottom: 40px;
            }

            .brand-icon {
                flex-shrink: 0;
            }

            .sidebar-label,
            .side-text,
            .help-card {
                display: none;
            }

            .side-link {
                justify-content: center;
                padding: 14px 5px;
            }

            .main-content {
                margin-left: 75px;
                padding: 25px 20px;
            }
        }

        @media (max-width: 576px) {
            .main-content {
                padding: 20px 13px;
            }

            .topbar h1 {
                font-size: 21px;
            }

            .intro-card {
                padding: 22px;
            }

            .intro-card h2 {
                font-size: 23px;
            }

            .intro-decoration {
                font-size: 40px;
            }

            .detail-grid {
                grid-template-columns: 1fr;
            }

            .content-card {
                padding: 18px;
            }

            .reply-header {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

<!-- SIDEBAR -->
<aside class="sidebar">

    <a href="{{ route('dashboard') }}" class="brand">
        <span class="brand-icon">🌸</span>
        Komena
    </a>

    <div class="sidebar-label">Menu utama</div>

    <a href="{{ route('dashboard') }}" class="side-link">
        <span class="side-icon">🏠</span>
        <span class="side-text">Dashboard</span>
    </a>

    <a href="{{ route('produk.index') }}" class="side-link">
        <span class="side-icon">🛍️</span>
        <span class="side-text">Produk</span>
    </a>

    <a href="{{ route('dashboard.komplain') }}" class="side-link active">
        <span class="side-icon">💬</span>
        <span class="side-text">Komentar</span>
    </a>

    <div class="sidebar-bottom">

        <div class="help-card mb-3">
            <div class="help-icon">💜</div>
            <p>Dengar. Pahami. Tumbuh.</p>
        </div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout-button">
                <span class="side-icon">↪</span>
                <span class="side-text">Keluar</span>
            </button>
        </form>

    </div>

</aside>

<!-- MAIN CONTENT -->
<main class="main-content">

    <!-- TOPBAR -->
    <div class="topbar">

        <div>
            <h1>Detail Komentar 💌</h1>
            <p>Baca, tanggapi, dan kelola masukan pelanggan.</p>
        </div>

        <a href="{{ route('dashboard.komplain') }}" class="back-button">
            ← Kembali
        </a>

    </div>

    <!-- NOTIFICATIONS -->
    @if (session('success'))
        <div class="alert alert-success mb-3">
            💚 {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger mb-3">
            <strong>Periksa kembali data yang kamu masukkan:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- INTRO -->
    <section class="intro-card">

        <div>
            <div class="intro-label">Customer conversation</div>

            <h2>Let's listen carefully! ✨</h2>

            <p>
                Setiap masukan adalah kesempatan untuk membuat
                {{ $bisnis->nama_bisnis }} menjadi lebih baik.
            </p>
        </div>

        <div class="intro-decoration">💌</div>

    </section>

    <!-- INFORMASI KOMENTAR -->
    <section class="content-card">

        <div class="card-heading">
            <div class="heading-icon">💬</div>

            <div>
                <h4>Informasi Komentar</h4>
                <p>Detail masukan yang disampaikan pelanggan.</p>
            </div>
        </div>

        <div class="detail-grid">

            <div class="detail-item">
                <div class="detail-label">Jenis Komentar</div>

                @php
                    $jenisClass = strtolower($komplain->jenis_komentar);
                @endphp

                <div class="detail-value">
                    <span class="type-badge {{ $jenisClass }}">
                        {{ $komplain->jenis_komentar }}
                    </span>
                </div>
            </div>

            <div class="detail-item">
                <div class="detail-label">Nama Pelanggan</div>
                <div class="detail-value">
                    {{ $komplain->nama_pelanggan }}
                </div>
            </div>

            <div class="detail-item">
                <div class="detail-label">Produk</div>
                <div class="detail-value">
                    {{ $komplain->produk->nama_produk ?? '-' }}
                </div>
            </div>

            <div class="detail-item">
                <div class="detail-label">Tanggal Masuk</div>
                <div class="detail-value">
                    {{ $komplain->created_at->format('d-m-Y H:i') }}
                </div>
            </div>

        </div>

        <div class="comment-box">

            <h6>📝 Isi Komentar Pelanggan</h6>

            <p>{{ $komplain->isi_komplain }}</p>

        </div>

    </section>

    <!-- UPDATE STATUS -->
    <section class="content-card">

        <div class="card-heading">
            <div class="heading-icon yellow">🔄</div>

            <div>
                <h4>Perbarui Status</h4>
                <p>Tentukan perkembangan penanganan komentar ini.</p>
            </div>
        </div>

        <form action="{{ route('dashboard.komplain.status', $komplain->id) }}"
              method="POST">

            @csrf
            @method('PATCH')

            <div class="mb-3">

                <label for="status" class="form-label">
                    Status Penanganan
                </label>

                <select name="status" id="status" class="form-select" required>

                    <option value="Baru"
                        {{ old('status', $komplain->status) == 'Baru' ? 'selected' : '' }}>
                        Baru
                    </option>

                    <option value="Diproses"
                        {{ old('status', $komplain->status) == 'Diproses' ? 'selected' : '' }}>
                        Diproses
                    </option>

                    <option value="Menunggu Informasi"
                        {{ old('status', $komplain->status) == 'Menunggu Informasi' ? 'selected' : '' }}>
                        Menunggu Informasi
                    </option>

                    <option value="Selesai"
                        {{ old('status', $komplain->status) == 'Selesai' ? 'selected' : '' }}>
                        Selesai
                    </option>

                </select>

            </div>

            <button type="submit" class="btn-purple">
                Simpan Perubahan →
            </button>

        </form>

    </section>

    <!-- RIWAYAT STATUS -->
    <section class="content-card">

        <div class="card-heading">
            <div class="heading-icon green">📋</div>

            <div>
                <h4>Riwayat Status</h4>
                <p>Catatan perubahan status komentar.</p>
            </div>
        </div>

        @forelse ($komplain->riwayat->sortByDesc('created_at') as $riwayat)

            <div class="timeline">

                <div class="timeline-item">

                    <div class="timeline-dot"></div>

                    <div class="timeline-box">

                        <strong>
                            {{ $riwayat->status_sebelumnya ?? 'Status awal' }}
                            →
                            {{ $riwayat->status_baru }}
                        </strong>

                        <p>{{ $riwayat->catatan ?? '-' }}</p>

                        <small>
                            {{ $riwayat->created_at
                                ? \Carbon\Carbon::parse($riwayat->created_at)->format('d-m-Y H:i')
                                : '-' }}

                            @if ($riwayat->user)
                                | Oleh: {{ $riwayat->user->name }}
                            @endif
                        </small>

                    </div>

                </div>

            </div>

        @empty

            <div class="empty-state">
                <span>📋</span>
                Belum ada riwayat perubahan status.
            </div>

        @endforelse

    </section>

    <!-- BALASAN PEMILIK BISNIS -->
    <section class="content-card">

        <div class="card-heading">
            <div class="heading-icon pink">💌</div>

            <div>
                <h4>Balasan Pemilik Bisnis</h4>
                <p>Riwayat tanggapan yang telah dikirim kepada pelanggan.</p>
            </div>
        </div>

        <!-- DAFTAR BALASAN -->
        @forelse ($komplain->balasan as $balasan)

            <div class="reply-item">

                <div class="reply-header">

                    <div class="reply-user">
                        <div class="reply-avatar">🌷</div>

                        {{ $balasan->user->name ?? 'Pemilik Bisnis' }}
                    </div>

                    <span class="reply-time">
                        {{ $balasan->created_at->format('d-m-Y H:i') }}
                    </span>

                </div>

                <p>{{ $balasan->isi_balasan }}</p>

            </div>

        @empty

            <div class="empty-state mb-4">
                <span>💬</span>
                Belum ada balasan untuk pelanggan.
            </div>

        @endforelse

        <hr style="border-color: #F0EAF5; margin: 25px 0;">

        <!-- FORM BALASAN -->
        <div class="card-heading">
            <div class="heading-icon">✍️</div>

            <div>
                <h4>Tulis Balasan Baru</h4>
                <p>Sampaikan tanggapan terbaik untuk pelanggan.</p>
            </div>
        </div>

        <form action="{{ route('dashboard.komplain.balasan', $komplain->id) }}"
              method="POST">

            @csrf

            <div class="mb-3">

                <label for="isi_balasan" class="form-label">
                    Pesan Balasan
                </label>

                <textarea
                    name="isi_balasan"
                    id="isi_balasan"
                    class="form-control"
                    rows="5"
                    placeholder="Tuliskan balasan dengan ramah dan jelas..."
                    required>{{ old('isi_balasan') }}</textarea>

            </div>

            <button type="submit" class="btn-purple">
                💌 Kirim Balasan
            </button>

        </form>

    </section>

    <footer>
        © {{ date('Y') }} Komena · Dengar. Pahami. Tumbuh. 💜
    </footer>

</main>

</body>
</html>
