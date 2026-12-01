<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk | Noura Hijab</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --rose-bar: #D5A6B1;
            --rose-soft: #F3E5E8;
            --maroon: #7A2E3A;
            --maroon-hover: #62222C;
            --cream: #FAF6F3;
            --text-main: #3D2E32;
            --text-muted: #8C7A7E;
            --border-soft: #ECDDE1;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #F8F1F2 0%, #FAF6F3 50%, #F1E3E6 100%);
            color: var(--text-main);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }

        .auth-container {
            width: 100%;
            max-width: 1020px;
            min-height: 580px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: #FFFFFF;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 24px 60px rgba(122, 46, 58, 0.1);
            border: 1px solid var(--border-soft);
        }

        .brand-panel {
            background: linear-gradient(155deg, #D5A6B1 0%, #C48B99 55%, #7A2E3A 100%);
            color: #FFFFFF;
            padding: 48px 42px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .brand-panel::before {
            content: "";
            position: absolute;
            top: -80px;
            right: -80px;
            width: 260px;
            height: 260px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.12);
        }

        .brand-logo {
            font-family: 'Cormorant Garamond', serif;
            font-size: 32px;
            font-weight: 700;
            letter-spacing: 5px;
            text-transform: uppercase;
            color: #FFFFFF;
            position: relative;
            z-index: 2;
        }

        .brand-copy {
            position: relative;
            z-index: 2;
        }

        .brand-copy h1 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 40px;
            font-weight: 700;
            line-height: 1.15;
            margin-bottom: 14px;
        }

        .brand-copy p {
            font-size: 14px;
            line-height: 1.7;
            opacity: 0.9;
            margin: 0;
        }

        .form-panel {
            padding: 48px 44px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 32px;
            font-weight: 700;
            color: var(--maroon);
            margin-bottom: 4px;
        }

        .form-subtitle {
            font-size: 13px;
            color: var(--text-muted);
            margin-bottom: 28px;
        }

        .form-label {
            font-size: 12px;
            font-weight: 700;
            color: var(--text-main);
            margin-bottom: 6px;
        }

        .form-control {
            height: 46px;
            border-radius: 10px;
            border: 1.5px solid var(--border-soft);
            padding: 10px 14px;
            font-size: 13px;
        }

        .form-control:focus {
            border-color: var(--rose-bar);
            box-shadow: 0 0 0 3px rgba(213, 166, 177, 0.25);
        }

        .btn-maroon {
            width: 100%;
            height: 46px;
            border-radius: 10px;
            border: none;
            background: var(--maroon);
            color: #FFFFFF;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 0.6px;
            text-transform: uppercase;
            transition: .2s;
        }

        .btn-maroon:hover {
            background: var(--maroon-hover);
            color: #FFFFFF;
        }

        @media (max-width: 820px) {
            .auth-container { grid-template-columns: 1fr; }
            .brand-panel { padding: 32px 26px; }
            .form-panel { padding: 34px 26px; }
        }
    </style>
</head>
<body>

<div class="auth-container">

    <section class="brand-panel">
        <a href="{{ route('toko.etalase') }}" class="brand-logo text-decoration-none">NOURA</a>

        <div class="brand-copy my-4">
            <div style="font-size: 11px; letter-spacing: 2px; text-transform: uppercase; opacity: 0.85; margin-bottom: 10px;">
                Crafted Beauty, Simple Grace
            </div>
            <h1>Hijab & Modest Fashion Store.</h1>
            <p>
                Masuk sebagai Pembeli untuk berbelanja koleksi hijab favorit dan mengumpulkan poin loyalitas, atau sebagai Penjual untuk mengelola stok barang masuk, barang keluar, dan laporan penjualan.
            </p>
        </div>

        <div style="font-size: 12px; opacity: 0.8; position: relative; z-index: 2;">
            <a href="{{ route('toko.etalase') }}" class="text-white text-decoration-underline">
                ← Kembali ke Etalase Toko Hijab
            </a>
        </div>
    </section>

    <section class="form-panel">
        <h2 class="form-title">Masuk ke Akun</h2>
        <p class="form-subtitle">Silakan masukkan email dan password Anda</p>

        @if (session('success'))
            <div class="alert alert-success border-0 rounded-3 py-2 px-3 mb-3" style="font-size: 13px;">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger border-0 rounded-3 py-2 px-3 mb-3" style="font-size: 13px;">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.store') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" placeholder="nama@email.com" value="{{ old('email') }}" required autofocus>
            </div>

            <div class="mb-4">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Masukkan password Anda" required>
            </div>

            <button type="submit" class="btn-maroon">Masuk Sekarang</button>
        </form>

        <div class="text-center mt-4" style="font-size: 13px; color: var(--text-muted);">
            Belum punya akun?
            <a href="{{ route('register') }}" style="color: var(--maroon); font-weight: 700;">Daftar di sini</a>
        </div>
    </section>

</div>

</body>
</html>
