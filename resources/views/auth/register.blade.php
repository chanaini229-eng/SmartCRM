<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun Pembeli | Noura Hijab</title>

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
            display: grid;
            grid-template-columns: 0.95fr 1.05fr;
            background: #FFFFFF;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 24px 60px rgba(122, 46, 58, 0.1);
            border: 1px solid var(--border-soft);
        }

        .brand-panel {
            background: linear-gradient(155deg, #D5A6B1 0%, #C48B99 55%, #7A2E3A 100%);
            color: #FFFFFF;
            padding: 48px 40px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .brand-logo {
            font-family: 'Cormorant Garamond', serif;
            font-size: 32px;
            font-weight: 700;
            letter-spacing: 5px;
            text-transform: uppercase;
            color: #FFFFFF;
        }

        .form-panel {
            padding: 44px;
        }

        .form-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 30px;
            font-weight: 700;
            color: var(--maroon);
            margin-bottom: 4px;
        }

        .form-label {
            font-size: 12px;
            font-weight: 700;
            color: var(--text-main);
            margin-bottom: 5px;
        }

        .form-control {
            height: 44px;
            border-radius: 10px;
            border: 1.5px solid var(--border-soft);
            padding: 9px 14px;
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
            .form-panel { padding: 32px 24px; }
        }
    </style>
</head>
<body>

<div class="auth-container">

    <section class="brand-panel">
        <a href="{{ route('toko.etalase') }}" class="brand-logo text-decoration-none">NOURA</a>

        <div class="my-4">
            <div style="font-size: 11px; letter-spacing: 2px; text-transform: uppercase; opacity: 0.85; margin-bottom: 10px;">
                Loyalty & Modest Fashion
            </div>
            <h1 style="font-family: 'Cormorant Garamond', serif; font-size: 38px; font-weight: 700; line-height: 1.15; margin-bottom: 14px;">
                Bergabung Bersama Komunitas Hijab Kami.
            </h1>
            <p style="font-size: 13px; line-height: 1.7; opacity: 0.9; margin: 0;">
                Daftar sebagai member pembeli untuk berbelanja koleksi hijab favorit, memantau riwayat pesanan, dan mengumpulkan poin loyalitas di setiap transaksi.
            </p>
        </div>

        <div style="font-size: 12px; opacity: 0.85;">
            <a href="{{ route('toko.etalase') }}" class="text-white text-decoration-underline">
                ← Kembali ke Etalase Toko
            </a>
        </div>
    </section>

    <section class="form-panel">
        <h2 class="form-title">Daftar Akun Pembeli</h2>
        <p style="font-size: 13px; color: var(--text-muted); margin-bottom: 24px;">
            Lengkapi data diri Anda untuk mulai berbelanja
        </p>

        @if ($errors->any())
            <div class="alert alert-danger border-0 rounded-3 py-2 px-3 mb-3" style="font-size: 12px;">
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register.store') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="name" class="form-control" placeholder="Masukkan nama lengkap Anda" value="{{ old('name') }}" required autofocus>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" placeholder="nama@email.com" value="{{ old('email') }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nomor WhatsApp (Opsional)</label>
                    <input type="text" name="nomor_wa" class="form-control" placeholder="081234567890" value="{{ old('nomor_wa') }}">
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Password (min. 8 karakter)</label>
                    <input type="password" name="password" class="form-control" placeholder="Buat password" required>
                </div>
                <div class="col-md-6 mb-4">
                    <label class="form-label">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password" required>
                </div>
            </div>

            <button type="submit" class="btn-maroon">Daftar Sekarang</button>
        </form>

        <div class="text-center mt-4" style="font-size: 13px; color: var(--text-muted);">
            Sudah punya akun?
            <a href="{{ route('login') }}" style="color: var(--maroon); font-weight: 700;">Masuk di sini</a>
        </div>
    </section>

</div>

</body>
</html>
