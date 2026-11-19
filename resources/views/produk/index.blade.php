
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Produk | Komena</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Nunito:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        :root {
            --purple: #9674C8;
            --purple-dark: #7453A7;
            --purple-soft: #EDE4FA;
            --pink: #F8DDE5;
            --text: #41384F;
            --muted: #968CA2;
            --border: #F0EAF5;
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

        .help-icon {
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

        /* INTRO */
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

        /* SUMMARY */
        .summary-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 19px;
            padding: 22px;
            height: 100%;
        }

        .summary-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 17px;
        }

        .summary-icon {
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

        .summary-tag {
            font-size: 10px;
            color: var(--muted);
            font-weight: 700;
        }

        .summary-card h3 {
            font-family: 'Nunito', sans-serif;
            font-size: 34px;
            font-weight: 900;
            margin: 0 0 4px;
        }

        .summary-card p {
            font-size: 12px;
            color: var(--muted);
            margin: 0;
        }

        /* CONTENT */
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

        .btn-add {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            background: var(--purple);
            color: white;
            padding: 11px 17px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 800;
            transition: .2s;
            white-space: nowrap;
        }

        .btn-add:hover {
            background: var(--purple-dark);
            color: white;
            transform: translateY(-2px);
        }

        /* TABLE */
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
            padding: 17px 12px;
            border-color: #F2EDF6;
        }

        .table tbody tr:hover {
            background: #FCFAFF;
        }

        .product-name {
            font-weight: 800;
            color: #55446C;
        }

        .product-description {
            color: #8D829A;
            min-width: 180px;
            max-width: 300px;
            line-height: 1.6;
        }

        .product-number {
            color: var(--muted);
            font-weight: 700;
        }

        .status {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 800;
            white-space: nowrap;
        }

        .status-active {
            background: #DFF2E5;
            color: #47875D;
        }

        .status-inactive {
            background: #F0EDF3;
            color: #82798D;
        }

        .btn-edit {
            display: inline-block;
            background: #FFF0D8;
            color: #A87935;
            padding: 8px 12px;
            border-radius: 9px;
            font-size: 10px;
            font-weight: 800;
            transition: .2s;
            border: none;
        }

        .btn-edit:hover {
            background: #F9E2B9;
            color: #8B642A;
        }

        .btn-delete {
            background: #FCE6EC;
            color: #B65D70;
            padding: 8px 12px;
            border-radius: 9px;
            font-size: 10px;
            font-weight: 800;
            border: none;
            transition: .2s;
        }

        .btn-delete:hover {
            background: #F7D5E0;
            color: #99475B;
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
            margin: 0 0 18px;
        }

        .alert {
            border: none;
            border-radius: 13px;
            font-size: 12px;
        }

        .alert-success {
            background: #E2F4E9;
            color: #47875D;
        }

        .alert-danger {
            background: #FCE6EC;
            color: #A65D73;
        }

        .btn-back {
            display: inline-block;
            background: #F2EDF8;
            color: #7453A7;
            padding: 10px 15px;
            border-radius: 10px;
            font-size: 11px;
            font-weight: 800;
            transition: .2s;
        }

        .btn-back:hover {
            background: #E8DDF8;
            color: #7453A7;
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

            .btn-add {
                width: 100%;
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

    <a href="{{ route('produk.index') }}" class="side-link active">
        <span class="side-icon">🛍️</span>
        <span class="side-text">Produk</span>
    </a>

    <a href="{{ route('dashboard.komplain') }}" class="side-link">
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
            <h1>Kelola Produk 🛍️</h1>
            <p>Atur daftar produk yang ditawarkan bisnismu.</p>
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

    @if ($errors->any())
        <div class="alert alert-danger mb-4">
            <strong>Periksa kembali data berikut:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- INTRO -->
    <section class="page-intro">
        <div>
            <div class="intro-label">Product management</div>

            <h2>Produk terbaikmu! ✨</h2>

            <p>
                Kelola produk yang tersedia di bisnismu.
                Pelanggan dapat memilih produk saat mengirimkan
                kritik, keluhan, maupun saran.
                <br>
                <strong>Setiap produk punya cerita untuk berkembang.</strong>
            </p>
        </div>

        <div class="intro-decoration">🛍️</div>
    </section>

    <!-- STATISTICS -->
    <div class="row g-3">

        <div class="col-md-4">
            <div class="summary-card">
                <div class="summary-top">
                    <div class="summary-icon icon-purple">📦</div>
                    <span class="summary-tag">Semua produk</span>
                </div>

                <h3>{{ $produks->count() }}</h3>
                <p>Total produk terdaftar</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="summary-card">
                <div class="summary-top">
                    <div class="summary-icon icon-green">✅</div>
                    <span class="summary-tag">Tersedia</span>
                </div>

                <h3>{{ $produks->where('aktif', true)->count() }}</h3>
                <p>Produk yang aktif</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="summary-card">
                <div class="summary-top">
                    <div class="summary-icon icon-pink">🌷</div>
                    <span class="summary-tag">Tidak tersedia</span>
                </div>

                <h3>{{ $produks->where('aktif', false)->count() }}</h3>
                <p>Produk yang nonaktif</p>
            </div>
        </div>

    </div>

    <!-- PRODUCT TABLE -->
    <section class="content-card">

        <div class="content-heading">
            <div>
                <h4>Daftar Produk 📋</h4>
                <p>Kelola informasi dan ketersediaan produk bisnismu.</p>
            </div>

            <a href="{{ route('produk.create') }}" class="btn-add">
                <span>＋</span> Tambah Produk
            </a>
        </div>

        @if ($produks->isEmpty())

            <div class="empty-state">
                <div class="empty-icon">🛍️</div>

                <h5>Belum ada produk</h5>

                <p>
                    Yuk, tambahkan produk pertamamu agar pelanggan
                    bisa memilih produk saat memberikan komentar.
                </p>

                <a href="{{ route('produk.create') }}" class="btn-add">
                    ＋ Tambah Produk Pertama
                </a>
            </div>

        @else

            <div class="table-responsive">

                <table class="table">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Produk</th>
                            <th>Deskripsi</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach ($produks as $produk)

                            <tr>
                                <td class="product-number">
                                    {{ $loop->iteration }}
                                </td>

                                <td>
                                    <span class="product-name">
                                        {{ $produk->nama_produk }}
                                    </span>
                                </td>

                                <td>
                                    <div class="product-description">
                                        {{ $produk->deskripsi ?: 'Belum ada deskripsi produk.' }}
                                    </div>
                                </td>

                                <td>
                                    @if ($produk->aktif)
                                        <span class="status status-active">
                                            ● Aktif
                                        </span>
                                    @else
                                        <span class="status status-inactive">
                                            ● Nonaktif
                                        </span>
                                    @endif
                                </td>

                                <td style="white-space: nowrap;">

                                    <a href="{{ route('produk.edit', $produk->id) }}"
                                       class="btn-edit">
                                        ✏️ Edit
                                    </a>

                                    <form action="{{ route('produk.destroy', $produk->id) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus produk ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn-delete">
                                            🗑️ Hapus
                                        </button>

                                    </form>

                                </td>
                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        @endif

        <div class="mt-4">
            <a href="{{ route('dashboard') }}" class="btn-back">
                ← Kembali ke Dashboard
            </a>
        </div>

    </section>

    <footer>
        © {{ date('Y') }} Komena · Dengar. Pahami. Tumbuh. 💜
    </footer>

</main>

</body>
</html>
