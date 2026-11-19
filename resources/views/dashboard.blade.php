
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Komena</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Nunito:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        :root {
            --lavender: #BBA4E8;
            --lavender-dark: #9678CC;
            --lavender-light: #EEE7FA;
            --cream: #FFF9F2;
            --white: #FFFFFF;
            --pink: #F8DCD9;
            --peach: #F9E5D8;
            --mint: #DDEFE2;
            --brown: #51445F;
            --muted: #92889D;
            --border: #F0E9F1;
            --shadow: 0 8px 25px rgba(91, 69, 111, .08);
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #F8F4F8;
            color: var(--brown);
            font-family: 'DM Sans', sans-serif;
        }

        a {
            text-decoration: none;
        }

        .app {
            min-height: 100vh;
        }

        /* SIDEBAR */
        .sidebar {
            width: 235px;
            min-height: 100vh;
            background: linear-gradient(180deg, #CBB9ED, #B7A0E1);
            padding: 27px 18px;
            position: fixed;
            left: 0;
            top: 0;
            bottom: 0;
            z-index: 100;
            display: flex;
            flex-direction: column;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 11px;
            color: white;
            font-family: 'Nunito', sans-serif;
            font-size: 25px;
            font-weight: 900;
            margin: 0 0 42px 8px;
            letter-spacing: -.8px;
        }

        .brand-icon {
            width: 42px;
            height: 42px;
            background: white;
            color: var(--lavender-dark);
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 15px;
            font-size: 22px;
            box-shadow: 0 5px 12px rgba(73, 48, 105, .13);
        }

        .menu-label {
            color: rgba(255,255,255,.75);
            font-size: 10px;
            letter-spacing: 1.8px;
            font-weight: 800;
            margin: 0 0 12px 13px;
            text-transform: uppercase;
        }

        .side-link {
            display: flex;
            align-items: center;
            gap: 13px;
            color: rgba(255,255,255,.92);
            padding: 13px 15px;
            border-radius: 14px;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 7px;
            transition: .2s;
        }

        .side-link:hover,
        .side-link.active {
            background: white;
            color: var(--lavender-dark);
            box-shadow: 0 5px 14px rgba(83, 59, 117, .12);
            transform: translateX(2px);
        }

        .side-icon {
            width: 22px;
            text-align: center;
            font-size: 17px;
        }

        .sidebar-bottom {
            margin-top: auto;
        }

        .sidebar-note {
            background: rgba(255,255,255,.19);
            color: white;
            padding: 16px;
            border-radius: 17px;
            font-size: 11px;
            line-height: 1.7;
            margin-bottom: 18px;
        }

        .sidebar-note strong {
            display: block;
            font-size: 13px;
            margin-bottom: 4px;
        }

        .logout-button {
            width: 100%;
            border: 1px solid rgba(255,255,255,.55);
            background: transparent;
            color: white;
            border-radius: 13px;
            padding: 12px;
            font-weight: 700;
            font-size: 12px;
            transition: .2s;
        }

        .logout-button:hover {
            background: white;
            color: var(--lavender-dark);
        }

        /* MAIN */
        .main {
            margin-left: 235px;
            padding: 28px 38px 35px;
            max-width: 1700px;
        }

        /* TOPBAR */
        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 28px;
        }

        .page-title {
            font-family: 'Nunito', sans-serif;
            font-weight: 900;
            font-size: 26px;
            margin: 0;
        }

        .page-subtitle {
            font-size: 12px;
            color: var(--muted);
            margin-top: 3px;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 11px;
            background: white;
            border: 1px solid var(--border);
            border-radius: 30px;
            padding: 7px 14px 7px 7px;
            box-shadow: var(--shadow);
        }

        .user-avatar {
            width: 37px;
            height: 37px;
            border-radius: 50%;
            background: var(--lavender-light);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        .user-name {
            font-size: 12px;
            font-weight: 800;
        }

        .user-role {
            color: var(--muted);
            font-size: 10px;
        }

        /* WELCOME */
        .welcome-card {
            background: linear-gradient(110deg, #F8DCD8, #FBE9DF);
            border-radius: 25px;
            min-height: 235px;
            padding: 32px 35px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            overflow: hidden;
            position: relative;
            box-shadow: var(--shadow);
            margin-bottom: 26px;
        }

        .welcome-content {
            position: relative;
            z-index: 2;
            max-width: 55%;
        }

        .welcome-label {
            color: #A47C88;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.8px;
            text-transform: uppercase;
            margin-bottom: 10px;
        }

        .welcome-card h1 {
            font-family: 'Nunito', sans-serif;
            font-size: clamp(27px, 3vw, 39px);
            font-weight: 900;
            line-height: 1.15;
            margin-bottom: 10px;
        }

        .welcome-card p {
            color: #806D7C;
            font-size: 12px;
            line-height: 1.8;
            max-width: 360px;
            margin-bottom: 18px;
        }

        .welcome-image {
            position: absolute;
            right: 15px;
            bottom: -28px;
            height: 260px;
            width: 43%;
            object-fit: contain;
            object-position: center bottom;
            z-index: 1;
        }

        .welcome-button {
            display: inline-block;
            background: var(--lavender-dark);
            color: white;
            border-radius: 30px;
            padding: 10px 19px;
            font-size: 11px;
            font-weight: 800;
            transition: .2s;
        }

        .welcome-button:hover {
            background: #8060BB;
            color: white;
            transform: translateY(-2px);
        }

        /* SECTION */
        .section-title {
            font-family: 'Nunito', sans-serif;
            font-weight: 900;
            font-size: 17px;
            margin-bottom: 4px;
        }

        .section-desc {
            font-size: 11px;
            color: var(--muted);
            margin-bottom: 17px;
        }

        /* STATISTICS */
        .stat-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 20px;
            height: 100%;
            box-shadow: var(--shadow);
            transition: .2s;
        }

        .stat-card:hover {
            transform: translateY(-4px);
        }

        .stat-icon {
            width: 43px;
            height: 43px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 14px;
            font-size: 20px;
            margin-bottom: 15px;
        }

        .icon-purple {
            background: #E9DFF9;
        }

        .icon-pink {
            background: #FBE3DF;
        }

        .icon-green {
            background: #E1F1E4;
        }

        .stat-label {
            color: var(--muted);
            font-size: 11px;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .stat-number {
            font-family: 'Nunito', sans-serif;
            font-size: 32px;
            font-weight: 900;
            margin: 0;
        }

        .stat-caption {
            font-size: 10px;
            color: var(--muted);
            margin-top: 3px;
        }

        /* CONTENT CARDS */
        .content-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 22px;
            box-shadow: var(--shadow);
            height: 100%;
        }

        .content-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 18px;
            gap: 10px;
        }

        .content-card-header h3 {
            font-family: 'Nunito', sans-serif;
            font-size: 15px;
            font-weight: 900;
            margin: 0;
        }

        .small-link {
            color: var(--lavender-dark);
            font-size: 10px;
            font-weight: 800;
        }

        .business-info {
            background: linear-gradient(135deg, #EEE7FA, #F8EFF9);
            border-radius: 15px;
            padding: 17px;
        }

        .business-info h4 {
            font-family: 'Nunito', sans-serif;
            font-size: 20px;
            font-weight: 900;
            margin: 7px 0;
        }

        .business-info p {
            font-size: 11px;
            color: #83768F;
            line-height: 1.7;
            margin: 0;
        }

        .business-symbol {
            font-size: 24px;
        }

        .action-row {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 13px 0;
            border-bottom: 1px solid #F3EEF4;
        }

        .action-row:last-child {
            border-bottom: 0;
            padding-bottom: 0;
        }

        .action-icon {
            width: 39px;
            height: 39px;
            border-radius: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
            flex-shrink: 0;
        }

        .action-row h4 {
            font-size: 12px;
            font-weight: 800;
            margin: 0 0 3px;
        }

        .action-row p {
            font-size: 10px;
            color: var(--muted);
            margin: 0;
        }

        .action-arrow {
            margin-left: auto;
            color: var(--lavender-dark);
            font-size: 16px;
        }

        /* QR */
        .qr-card {
            text-align: center;
        }

        .qr-business-name {
            font-family: 'Nunito', sans-serif;
            font-size: 17px;
            font-weight: 900;
            margin: 5px 0 15px;
        }

        .qr-box {
            background: #FCFAFF;
            border: 1px dashed #D9C9EF;
            border-radius: 17px;
            padding: 18px;
            display: inline-block;
            min-width: 220px;
        }

        #qrcode {
            display: flex;
            justify-content: center;
            align-items: center;
        }

        #qrcode img,
        #qrcode canvas {
            max-width: 100%;
            height: auto;
        }

        .qr-description {
            font-size: 10px;
            color: var(--muted);
            line-height: 1.7;
            margin-top: 13px;
        }

        .btn-komena {
            background: var(--lavender-dark);
            color: white;
            border: 1px solid var(--lavender-dark);
            border-radius: 30px;
            padding: 10px 17px;
            font-size: 10px;
            font-weight: 800;
            transition: .2s;
        }

        .btn-komena:hover {
            background: #8060BB;
            color: white;
            border-color: #8060BB;
        }

        .btn-komena-outline {
            background: white;
            color: var(--lavender-dark);
            border: 1px solid #D7C8EE;
            border-radius: 30px;
            padding: 10px 17px;
            font-size: 10px;
            font-weight: 800;
        }

        .btn-komena-outline:hover {
            background: var(--lavender-light);
            color: var(--lavender-dark);
        }

        /* BOTTOM BANNER */
        .bottom-banner {
            background: linear-gradient(110deg, #E7DDF7, #F8E4E8);
            border-radius: 20px;
            padding: 23px 26px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin-top: 24px;
        }

        .bottom-banner h3 {
            font-family: 'Nunito', sans-serif;
            font-size: 20px;
            font-weight: 900;
            margin-bottom: 5px;
        }

        .bottom-banner p {
            color: #83768F;
            font-size: 11px;
            line-height: 1.7;
            margin: 0;
        }

        .banner-icon {
            font-size: 48px;
        }

        footer {
            text-align: center;
            color: #A69BAD;
            font-size: 10px;
            padding: 28px 10px 5px;
        }

        .alert {
            border-radius: 13px;
            font-size: 12px;
        }

        /* RESPONSIVE */
        @media (max-width: 991px) {
            .sidebar {
                width: 75px;
                padding: 23px 10px;
                align-items: center;
            }

            .brand {
                margin: 0 0 40px;
            }

            .brand-name,
            .menu-label,
            .side-text,
            .sidebar-note,
            .logout-text {
                display: none;
            }

            .side-link {
                width: 49px;
                height: 49px;
                justify-content: center;
                padding: 0;
            }

            .side-icon {
                font-size: 19px;
            }

            .logout-button {
                width: 49px;
                height: 49px;
                padding: 0;
                font-size: 18px;
            }

            .main {
                margin-left: 75px;
                padding: 25px;
            }
        }

        @media (max-width: 576px) {
            .main {
                padding: 18px 13px;
            }

            .topbar {
                align-items: flex-start;
            }

            .page-title {
                font-size: 21px;
            }

            .user-profile {
                padding: 5px;
            }

            .user-details {
                display: none;
            }

            .welcome-card {
                min-height: 285px;
                padding: 23px;
                align-items: flex-start;
            }

            .welcome-content {
                max-width: 75%;
            }

            .welcome-card h1 {
                font-size: 27px;
            }

            .welcome-card p {
                font-size: 10px;
            }

            .welcome-image {
                width: 58%;
                height: 160px;
                right: -7px;
                bottom: -12px;
            }

            .stat-card {
                padding: 15px;
            }

            .stat-number {
                font-size: 27px;
            }

            .bottom-banner {
                padding: 19px;
            }

            .banner-icon {
                font-size: 35px;
            }
        }
    </style>
</head>

<body>

<div class="app">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <a href="{{ route('dashboard') }}" class="brand">
            <span class="brand-icon">💬</span>
            <span class="brand-name">komena</span>
        </a>

        <div class="menu-label">Main menu</div>

        <a href="{{ route('dashboard') }}" class="side-link active">
            <span class="side-icon">⌂</span>
            <span class="side-text">Dashboard</span>
        </a>

        <a href="{{ route('produk.index') }}" class="side-link">
            <span class="side-icon">🛍️</span>
            <span class="side-text">Produk</span>
        </a>

        <a href="{{ route('dashboard.komplain') }}" class="side-link">
            <span class="side-icon">💬</span>
            <span class="side-text">Komentar</span>
        </a>

        <div class="sidebar-bottom">

            <div class="sidebar-note">
                <strong>♡ Komena</strong>
                Dengar. Pahami. Tumbuh.
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-button">
                    <span>↪</span>
                    <span class="logout-text"> Logout</span>
                </button>
            </form>

        </div>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="main">

        <!-- TOPBAR -->
        <header class="topbar">

            <div>
                <h1 class="page-title">Dashboard 👋</h1>
                <div class="page-subtitle">
                    Welcome back, {{ $user->name }}! 💜
                </div>
            </div>

            <div class="user-profile">
                <div class="user-avatar">👩🏻</div>
                <div class="user-details">
                    <div class="user-name">{{ $user->name }}</div>
                    <div class="user-role">Business Owner</div>
                </div>
            </div>

        </header>

        <!-- NOTIFICATION -->
        @if (session('success'))
            <div class="alert alert-success mb-4">
                {{ session('success') }}
            </div>
        @endif

        <!-- WELCOME BANNER -->
        <section class="welcome-card">

            <div class="welcome-content">

                <div class="welcome-label">Welcome to Komena</div>

                <h1>
                    Let's make your<br>
                    business better! ✨
                </h1>

                <p>
                    Setiap masukan pelanggan punya arti.
                    Yuk, dengarkan mereka dan kembangkan bisnismu
                    bersama Komena.
                </p>

                <a href="{{ route('dashboard.komplain') }}" class="welcome-button">
                    Lihat Komentar →
                </a>

            </div>

            <img
                src="{{ asset('images/komena-login.png') }}"
                alt="Ilustrasi Komena"
                class="welcome-image"
            >

        </section>

        <!-- STATISTICS -->
        <section class="mb-4">

            <h2 class="section-title">Your Business Overview</h2>
            <p class="section-desc">Ringkasan aktivitas bisnismu.</p>

            <div class="row g-3">

                <div class="col-md-4">
                    <div class="stat-card">
                        <div class="stat-icon icon-purple">🛍️</div>
                        <div class="stat-label">Total Produk</div>
                        <h3 class="stat-number">{{ $jumlahProduk }}</h3>
                        <div class="stat-caption">Produk terdaftar di bisnismu</div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="stat-card">
                        <div class="stat-icon icon-pink">💬</div>
                        <div class="stat-label">Masukan Pelanggan</div>
                        <h3 class="stat-number">♡</h3>
                        <div class="stat-caption">Kritik, keluhan, dan saran pelanggan</div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="stat-card">
                        <div class="stat-icon icon-green">🌱</div>
                        <div class="stat-label">Pengembangan Bisnis</div>
                        <h3 class="stat-number">Grow!</h3>
                        <div class="stat-caption">Dengarkan pelanggan, terus berkembang</div>
                    </div>
                </div>

            </div>

        </section>

        <!-- BUSINESS AND QUICK ACTION -->
        <section class="mb-4">

            <div class="row g-3">

                <div class="col-lg-5">

                    <div class="content-card">

                        <div class="content-card-header">
                            <h3>Business Profile 🏡</h3>
                        </div>

                        @if ($bisnis)

                            <div class="business-info">
                                <div class="business-symbol">✿</div>

                                <h4>{{ $bisnis->nama_bisnis }}</h4>

                                <p>
                                    Jenis bisnis: {{ $bisnis->jenis_bisnis }}
                                </p>

                                <p>
                                    {{ $bisnis->alamat ?: 'Alamat belum diisi' }}
                                </p>
                            </div>

                        @else

                            <p class="text-muted small">
                                Data bisnis belum tersedia.
                            </p>

                        @endif

                    </div>

                </div>

                <div class="col-lg-7">

                    <div class="content-card">

                        <div class="content-card-header">
                            <h3>Quick Access ✨</h3>
                        </div>

                        <a href="{{ route('produk.index') }}" class="action-row">
                            <div class="action-icon icon-purple">🛍️</div>
                            <div>
                                <h4>Daftar Produk</h4>
                                <p>Lihat dan kelola produk bisnismu.</p>
                            </div>
                            <span class="action-arrow">›</span>
                        </a>

                        <a href="{{ route('produk.create') }}" class="action-row">
                            <div class="action-icon icon-pink">＋</div>
                            <div>
                                <h4>Tambah Produk</h4>
                                <p>Tambahkan produk baru ke tokomu.</p>
                            </div>
                            <span class="action-arrow">›</span>
                        </a>

                        <a href="{{ route('dashboard.komplain') }}" class="action-row">
                            <div class="action-icon icon-green">💌</div>
                            <div>
                                <h4>Komentar Pelanggan</h4>
                                <p>Baca dan tanggapi masukan pelanggan.</p>
                            </div>
                            <span class="action-arrow">›</span>
                        </a>

                    </div>

                </div>

            </div>

        </section>

        <!-- QR CODE -->
        <section class="content-card">

            <div class="content-card-header">
                <div>
                    <h3>Share Your Business QR Code 💜</h3>
                    <div class="section-desc mb-0 mt-1">
                        Ajak pelanggan menyampaikan masukan melalui Komena.
                    </div>
                </div>
            </div>

            @if ($bisnis)

                <div class="qr-card">

                    <div class="qr-business-name">
                        {{ $bisnis->nama_bisnis }}
                    </div>

                    <div class="qr-box">
                        <div id="qrcode"></div>
                        <p class="qr-description">
                            Scan untuk memberikan kritik, keluhan,
                            atau saran kepada kami.
                        </p>
                    </div>

                    <div class="d-flex justify-content-center flex-wrap gap-2 mt-3">

                        <button type="button"
                                onclick="downloadQR()"
                                class="btn-komena">
                            ↓ Download QR Code
                        </button>

                        <a href="{{ route('toko.show', $bisnis->slug) }}"
                           target="_blank"
                           class="btn-komena-outline">
                            Lihat Halaman Toko
                        </a>

                    </div>

                </div>

            @else

                <p class="text-muted small text-center">
                    Data bisnis belum tersedia.
                </p>

            @endif

        </section>

        <!-- BOTTOM BANNER -->
        <section class="bottom-banner">

            <div>
                <h3>Every voice matters! ☁️</h3>
                <p>
                    Dengarkan pelanggan, pahami kebutuhan mereka,
                    dan tumbuh bersama Komena.
                </p>
            </div>

            <div class="banner-icon">💜</div>

        </section>

        <footer>
            © {{ date('Y') }} Komena · Dengar. Pahami. Tumbuh.
        </footer>

    </main>

</div>

@if ($bisnis)

    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

    <script>
        const alamatToko = @json(route('toko.show', $bisnis->slug));

        const tempatQR = document.getElementById("qrcode");

        new QRCode(tempatQR, {
            text: alamatToko,
            width: 220,
            height: 220,
            colorDark: "#51445F",
            colorLight: "#ffffff",
            correctLevel: QRCode.CorrectLevel.H
        });

        function downloadQR() {

            const qrCanvas = document.querySelector("#qrcode canvas");

            if (!qrCanvas) {
                alert("QR Code belum berhasil dibuat. Periksa koneksi internet lalu refresh halaman.");
                return;
            }

            const namaToko = @json($bisnis->nama_bisnis);

            const canvas = document.createElement("canvas");

            canvas.width = 400;
            canvas.height = 460;

            const context = canvas.getContext("2d");

            context.fillStyle = "#ffffff";
            context.fillRect(0, 0, canvas.width, canvas.height);

            context.fillStyle = "#51445F";
            context.font = "bold 26px Arial";
            context.textAlign = "center";

            context.fillText(
                namaToko,
                canvas.width / 2,
                55
            );

            context.drawImage(
                qrCanvas,
                75,
                85,
                250,
                250
            );

            context.font = "15px Arial";
            context.fillStyle = "#92889D";

            context.fillText(
                "Scan untuk memberikan komentar",
                canvas.width / 2,
                375
            );

            context.fillText(
                "kepada " + namaToko,
                canvas.width / 2,
                400
            );

            const link = document.createElement("a");

            link.download = "QR-" +
                namaToko.replace(/[^a-z0-9]/gi, "-") +
                ".png";

            link.href = canvas.toDataURL("image/png");

            link.click();
        }
    </script>

@endif

</body>
</html>
