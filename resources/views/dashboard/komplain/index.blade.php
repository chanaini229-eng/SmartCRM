
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Komentar Pelanggan | Komena</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Nunito:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        :root {
            --purple: #9674C8;
            --purple-dark: #7453A7;
            --purple-soft: #EDE4FA;
            --pink: #F8DDE5;
            --cream: #FFF9F4;
            --white: #FFFFFF;
            --text: #41384F;
            --muted: #968CA2;
            --border: #F0EAF5;
            --green: #DDF2E6;
            --yellow: #FFF0D5;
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
            margin-bottom: 35px;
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

        .profile {
            display: flex;
            align-items: center;
            gap: 10px;
            background: white;
            border: 1px solid var(--border);
            padding: 8px 14px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 700;
        }

        .profile-icon {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: var(--purple-soft);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* PAGE INTRO */
        .page-intro {
            background: linear-gradient(110deg, #E8DDF8, #F9DFE7);
            border-radius: 23px;
            padding: 30px 35px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            overflow: hidden;
        }

        .intro-label {
            color: var(--purple-dark);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 10px;
        }

        .page-intro h2 {
            font-family: 'Nunito', sans-serif;
            font-weight: 900;
            font-size: 30px;
            margin-bottom: 8px;
        }

        .page-intro p {
            color: #756580;
            font-size: 13px;
            margin: 0;
            line-height: 1.7;
        }

        .intro-decoration {
            font-size: 75px;
            opacity: .8;
            transform: rotate(-10deg);
        }

        /* STATISTIC */
        .stat-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 19px;
            padding: 22px;
            height: 100%;
            transition: .2s;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 25px rgba(91,65,130,.07);
        }

        .stat-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .stat-icon {
            width: 45px;
            height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 15px;
            font-size: 21px;
        }

        .icon-purple { background: #EEE5FA; }
        .icon-pink { background: #FCE6EC; }
        .icon-green { background: #E2F4E9; }

        .stat-tag {
            font-size: 10px;
            color: var(--muted);
            font-weight: 700;
        }

        .stat-card h3 {
            font-family: 'Nunito', sans-serif;
            font-size: 34px;
            font-weight: 900;
            margin: 0 0 4px;
        }

        .stat-card p {
            font-size: 12px;
            color: var(--muted);
            margin: 0;
        }

        /* TABLE */
        .content-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 25px;
            margin-top: 25px;
        }

        .content-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 22px;
        }

        .content-heading h4 {
            font-family: 'Nunito', sans-serif;
            font-size: 19px;
            font-weight: 900;
            margin: 0;
        }

        .content-heading p {
            color: var(--muted);
            font-size: 11px;
            margin: 5px 0 0;
        }

        .table {
            margin-bottom: 0;
            color: var(--text);
            font-size: 12px;
            vertical-align: middle;
        }

        .table thead th {
            background: #F8F4FC;
            color: #817493;
            border: none;
            padding: 15px 12px;
            font-size: 10px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .5px;
            white-space: nowrap;
        }

        .table tbody td {
            padding: 16px 12px;
            border-color: #F2EDF6;
        }

        .table tbody tr:hover {
            background: #FCFAFF;
        }

        .comment-type {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 20px;
            background: #F0E8FB;
            color: #7959A8;
            font-size: 10px;
            font-weight: 800;
        }

        .comment-type.keluhan {
            background: #FCE6E8;
            color: #B65D70;
        }

        .comment-type.saran {
            background: #E3F3E9;
            color: #4D9870;
        }

        .status {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 800;
            white-space: nowrap;
        }

        .status-baru {
            background: #E8E3FA;
            color: #7757B1;
        }

        .status-diproses {
            background: #FFF0D8;
            color: #B17A2B;
        }

        .status-menunggu {
            background: #DFF1F6;
            color: #42869B;
        }

        .status-selesai {
            background: #DFF2E5;
            color: #47875D;
        }

        .btn-detail {
            display: inline-block;
            background: #9674C8;
            color: white;
            padding: 8px 13px;
            border-radius: 10px;
            font-size: 10px;
            font-weight: 800;
            transition: .2s;
            white-space: nowrap;
        }

        .btn-detail:hover {
            background: #7453A7;
            color: white;
            transform: translateY(-2px);
        }

        /* EMPTY STATE */
        .empty-state {
            text-align: center;
            padding: 55px 20px;
        }

        .empty-icon {
            width: 75px;
            height: 75px;
            margin: 0 auto 15px;
            background: #F3ECFC;
            border-radius: 25px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 35px;
        }

        .empty-state h5 {
            font-family: 'Nunito', sans-serif;
            font-weight: 900;
            margin-bottom: 7px;
        }

        .empty-state p {
            color: var(--muted);
            font-size: 12px;
            margin: 0;
        }

        /* PAGINATION */
        .pagination {
            gap: 5px;
            margin-bottom: 0;
        }

        .pagination .page-link {
            border: none;
            border-radius: 9px;
            color: var(--purple-dark);
            font-size: 12px;
            background: #F5F0FB;
        }

        .pagination .active .page-link {
            background: var(--purple);
            color: white;
        }

        .pagination .disabled .page-link {
            color: #B9B0C4;
            background: #F8F6FA;
        }

        .alert {
            border: none;
            border-radius: 13px;
            font-size: 12px;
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

        footer {
            text-align: center;
            padding: 30px 0 0;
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

            .side-icon {
                font-size: 20px;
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
                font-size: 22px;
            }

            .profile {
                padding: 7px;
            }

            .profile-name {
                display: none;
            }

            .page-intro {
                padding: 23px;
            }

            .page-intro h2 {
                font-size: 24px;
            }

            .intro-decoration {
                font-size: 45px;
            }

            .content-card {
                padding: 16px;
            }

            .content-heading {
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
            <h1>Komentar Pelanggan 💬</h1>
            <p>Kelola dan dengarkan setiap masukan dari pelanggan.</p>
        </div>

        <div class="profile">
            <span class="profile-icon">🌷</span>
            <span class="profile-name">{{ auth()->user()->name }}</span>
        </div>

    </div>

    <!-- NOTIFICATION -->
    @if (session('success'))
        <div class="alert alert-success mb-4">
            💚 {{ session('success') }}
        </div>
    @endif

    <!-- INTRO -->
    <section class="page-intro">

        <div>
            <div class="intro-label">Customer feedback center</div>

            <h2>Every voice matters! ✨</h2>

            <p>
                Semua masukan pelanggan tersimpan di sini.
                Jadikan setiap kritik, keluhan, dan saran
                sebagai kesempatan untuk berkembang.
                <br>
                <strong>{{ $bisnis->nama_bisnis }}</strong>
            </p>
        </div>

        <div class="intro-decoration">💌</div>

    </section>

    <!-- STATISTICS -->
    <div class="row g-3">

        <div class="col-md-4">
            <div class="stat-card">

                <div class="stat-top">
                    <div class="stat-icon icon-purple">💬</div>
                    <span class="stat-tag">Semua masukan</span>
                </div>

                <h3>{{ $komplains->total() }}</h3>
                <p>Total komentar pelanggan</p>

            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">

                <div class="stat-top">
                    <div class="stat-icon icon-pink">🔔</div>
                    <span class="stat-tag">Perlu diperhatikan</span>
                </div>

                <h3>
                    {{ $bisnis->komplains()->where('status', 'Baru')->count() }}
                </h3>

                <p>Komentar baru yang masuk</p>

            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">

                <div class="stat-top">
                    <div class="stat-icon icon-green">✅</div>
                    <span class="stat-tag">Sudah ditangani</span>
                </div>

                <h3>
                    {{ $bisnis->komplains()->where('status', 'Selesai')->count() }}
                </h3>

                <p>Komentar yang telah selesai</p>

            </div>
        </div>

    </div>

    <!-- COMMENT TABLE -->
    <section class="content-card">

        <div class="content-heading">

            <div>
                <h4>Masukan Pelanggan 📩</h4>
                <p>Daftar kritik, keluhan, dan saran yang diterima bisnismu.</p>
            </div>

            <span class="stat-tag">
                {{ $komplains->total() }} komentar
            </span>

        </div>

        @if ($komplains->isEmpty())

            <div class="empty-state">

                <div class="empty-icon">💌</div>

                <h5>Belum ada komentar</h5>

                <p>
                    Tenang, komentar pelanggan yang masuk
                    nantinya akan muncul di halaman ini.
                </p>

            </div>

        @else

            <div class="table-responsive">

                <table class="table">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Jenis</th>
                            <th>Produk</th>
                            <th>Isi Komentar</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach ($komplains as $index => $komplain)

                            @php
                                $warnaStatus = [
                                    'Baru' => 'status-baru',
                                    'Diproses' => 'status-diproses',
                                    'Menunggu Informasi' => 'status-menunggu',
                                    'Selesai' => 'status-selesai',
                                ];

                                $jenisClass = strtolower($komplain->jenis_komentar);
                            @endphp

                            <tr>

                                <td class="fw-bold">
                                    {{ $komplains->firstItem() + $index }}
                                </td>

                                <td>
                                    <span class="comment-type {{ $jenisClass }}">
                                        {{ $komplain->jenis_komentar }}
                                    </span>
                                </td>

                                <td>
                                    {{ $komplain->produk->nama_produk ?? '-' }}
                                </td>

                                <td style="min-width: 200px;">
                                    {{ \Illuminate\Support\Str::limit($komplain->isi_komplain, 80) }}
                                </td>

                                <td>
                                    <span class="status {{ $warnaStatus[$komplain->status] ?? 'status-baru' }}">
                                        {{ $komplain->status }}
                                    </span>
                                </td>

                                <td style="white-space: nowrap;">
                                    {{ $komplain->created_at->format('d-m-Y H:i') }}
                                </td>

                                <td>
                                    <a href="{{ route('dashboard.komplain.show', $komplain->id) }}"
                                       class="btn-detail">
                                        Lihat Detail →
                                    </a>
                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mt-4">

                <small class="text-muted">
                    Menampilkan {{ $komplains->firstItem() }}–{{ $komplains->lastItem() }}
                    dari {{ $komplains->total() }} komentar
                </small>

                {{ $komplains->links() }}

            </div>

        @endif

    </section>

    <footer>
        © {{ date('Y') }} Komena · Dengar. Pahami. Tumbuh. 💜
    </footer>

</main>

</body>
</html>
