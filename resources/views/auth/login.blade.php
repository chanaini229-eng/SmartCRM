<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Komena</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Nunito:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        :root {
            --lavender: #eee5f5;
            --purple: #a783d4;
            --purple-dark: #8862bb;
            --purple-light: #f4edfa;
            --cream: #fffaf5;
            --text: #514b63;
            --muted: #898397;
            --pink: #f5c6d5;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: linear-gradient(135deg, #eee5f5, #f5eaf0);
            font-family: 'DM Sans', sans-serif;
            color: var(--text);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 35px;
        }

        .login-container {
            width: 100%;
            max-width: 1250px;
            min-height: 680px;
            display: grid;
            grid-template-columns: 1.15fr 0.85fr;
            background: var(--cream);
            border: 1px solid rgba(255,255,255,.9);
            border-radius: 25px;
            overflow: hidden;
            box-shadow: 0 15px 45px rgba(91, 69, 115, .12);
        }

        /* PANEL KIRI */

        .welcome-panel {
            position: relative;
            padding: 35px 45px 0;
            background: linear-gradient(145deg, #fff8f2, #f9eff4);
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            font-family: 'Nunito', sans-serif;
            font-size: 24px;
            font-weight: 900;
            color: #5d536f;
            position: relative;
            z-index: 2;
        }

        .brand-icon {
            width: 38px;
            height: 38px;
            border-radius: 13px;
            background: #eadcf8;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #966fc7;
        }

        .brand-icon svg {
            width: 23px;
            height: 23px;
        }

        .welcome-content {
            position: relative;
            z-index: 2;
            margin-top: 45px;
            max-width: 440px;
        }

        .welcome-content h1 {
            font-family: 'Nunito', sans-serif;
            font-size: clamp(30px, 3vw, 43px);
            line-height: 1.2;
            font-weight: 900;
            color: #514b63;
            margin-bottom: 15px;
        }

        .welcome-content h1 span {
            color: var(--purple);
        }

        .welcome-content p {
            font-size: 14px;
            line-height: 1.8;
            color: #777185;
            max-width: 370px;
            margin: 0;
        }

        .illustration {
            flex: 1;
            min-height: 300px;
            display: flex;
            align-items: flex-end;
            justify-content: center;
            margin: 10px -30px 0;
            position: relative;
        }

        .illustration img {
            width: 100%;
            max-height: 440px;
            object-fit: contain;
            object-position: center bottom;
            display: block;
        }

        .welcome-footer {
            position: absolute;
            bottom: 18px;
            left: 45px;
            font-size: 10px;
            color: #9c91a7;
            z-index: 2;
        }

        /* PANEL KANAN */

        .form-panel {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 45px;
            background: #fffdfb;
        }

        .login-card {
            width: 100%;
            max-width: 390px;
        }

        .form-heading {
            text-align: center;
            margin-bottom: 32px;
        }

        .form-heading h2 {
            font-family: 'Nunito', sans-serif;
            font-size: 29px;
            font-weight: 900;
            color: #514b63;
            margin-bottom: 8px;
        }

        .form-heading p {
            font-size: 12px;
            color: var(--muted);
            margin: 0;
        }

        .form-heading .heart {
            color: #b58bdb;
        }

        .form-label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            color: #5d566b;
            margin-bottom: 9px;
        }

        .input-wrapper {
            position: relative;
            margin-bottom: 22px;
        }

        .input-icon {
            position: absolute;
            left: 13px;
            top: 50%;
            transform: translateY(-50%);
            width: 25px;
            height: 25px;
            border-radius: 7px;
            background: #f0e6fa;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #9873c7;
        }

        .input-icon svg {
            width: 14px;
            height: 14px;
        }

        .form-control {
            height: 49px;
            border: 1.5px solid #e8dfed;
            border-radius: 12px;
            background: #fff;
            padding: 10px 15px 10px 49px;
            font-size: 12px;
            color: var(--text);
            transition: .2s;
        }

        .form-control::placeholder {
            color: #b4adbd;
        }

        .form-control:focus {
            border-color: #b18cdb;
            box-shadow: 0 0 0 3px rgba(167, 131, 212, .13);
        }

        .btn-login {
            width: 100%;
            height: 48px;
            border: none;
            border-radius: 11px;
            background: linear-gradient(135deg, #b18cdb, #9872cd);
            color: white;
            font-size: 13px;
            font-weight: 700;
            box-shadow: 0 5px 12px rgba(153, 112, 204, .18);
            transition: .2s;
        }

        .btn-login:hover {
            background: linear-gradient(135deg, #a27bce, #865dbb);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 7px 15px rgba(153, 112, 204, .25);
        }

        .register-text {
            text-align: center;
            margin-top: 25px;
            font-size: 12px;
            color: #898397;
        }

        .register-text a {
            color: #9872cd;
            font-weight: 800;
            text-decoration: none;
        }

        .register-text a:hover {
            text-decoration: underline;
        }

        .alert {
            font-size: 12px;
            border-radius: 10px;
        }

        .alert-success {
            background: #eff8ef;
            border-color: #d7ead6;
            color: #52754e;
        }

        .alert-danger {
            background: #fff0f1;
            border-color: #f3d4da;
            color: #a34c61;
        }

        /* RESPONSIVE */

        @media (max-width: 850px) {
            body {
                padding: 20px;
            }

            .login-container {
                grid-template-columns: 1fr 1fr;
                min-height: 620px;
            }

            .welcome-panel {
                padding: 28px 25px 0;
            }

            .form-panel {
                padding: 35px 25px;
            }

            .welcome-content {
                margin-top: 35px;
            }

            .welcome-content h1 {
                font-size: 31px;
            }

            .illustration {
                min-height: 250px;
            }

            .welcome-footer {
                left: 25px;
            }
        }

        @media (max-width: 650px) {
            body {
                padding: 15px;
                align-items: flex-start;
            }

            .login-container {
                display: flex;
                flex-direction: column;
                border-radius: 20px;
            }

            .welcome-panel {
                min-height: auto;
                padding: 25px 25px 0;
            }

            .brand {
                font-size: 21px;
            }

            .welcome-content {
                margin-top: 28px;
            }

            .welcome-content h1 {
                font-size: 29px;
            }

            .welcome-content p {
                font-size: 12px;
            }

            .illustration {
                min-height: 210px;
                max-height: 250px;
                margin-top: 5px;
            }

            .illustration img {
                max-height: 250px;
            }

            .welcome-footer {
                display: none;
            }

            .form-panel {
                padding: 35px 25px 40px;
            }

            .form-heading h2 {
                font-size: 26px;
            }
        }
    </style>
</head>

<body>

<div class="login-container">

    <!-- PANEL KIRI -->
    <section class="welcome-panel">

        <div class="brand">
            <div class="brand-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                     stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 11.5a8.4 8.4 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.4 8.4 0 0 1-3.8-.9L3 21l1.9-5.7a8.4 8.4 0 0 1-.9-3.8A8.5 8.5 0 0 1 8.7 3.9a8.4 8.4 0 0 1 3.8-.9h.5a8.5 8.5 0 0 1 8 8v.5z"/>
                    <path d="M8 12h.01M12 12h.01M16 12h.01"/>
                </svg>
            </div>
            Komena
        </div>

        <div class="welcome-content">
            <h1>
                Welcome back! <span>✦</span><br>
                Senang bertemu lagi.
            </h1>

            <p>
                Setiap masukan punya arti. Yuk, lanjutkan perjalanan
                membangun hubungan yang lebih baik dengan pelangganmu
                bersama Komena.
            </p>
        </div>

        <div class="illustration">
            <img
                src="{{ asset('images/komena-login.png') }}"
                alt="Ilustrasi Komena"
            >
        </div>

        <div class="welcome-footer">
            © {{ date('Y') }} Komena. Dengar. Pahami. Tumbuh.
        </div>

    </section>


    <!-- PANEL KANAN -->
    <section class="form-panel">

        <div class="login-card">

            <div class="form-heading">
                <h2>Login to your account</h2>
                <p>Senang melihatmu kembali! <span class="heart">♥</span></p>
            </div>


            <!-- NOTIFIKASI PENDAFTARAN -->
            @if (session('success'))
                <div class="alert alert-success mb-4">
                    {{ session('success') }}
                </div>
            @endif


            <!-- PESAN ERROR -->
            @if ($errors->any())
                <div class="alert alert-danger mb-4">
                    {{ $errors->first() }}
                </div>
            @endif


            <!-- FORM LOGIN -->
            <form method="POST" action="{{ route('login.store') }}">
                @csrf

                <div class="mb-4">
                    <label class="form-label">Email address</label>

                    <div class="input-wrapper mb-0">
                        <div class="input-icon">
                            <svg viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="2"
                                 stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="5" width="18" height="14" rx="2"/>
                                <path d="m3 7 9 6 9-6"/>
                            </svg>
                        </div>

                        <input
                            type="email"
                            name="email"
                            class="form-control"
                            placeholder="Masukkan email kamu"
                            value="{{ old('email') }}"
                            required
                            autofocus
                        >
                    </div>
                </div>


                <div class="mb-4">
                    <label class="form-label">Password</label>

                    <div class="input-wrapper mb-0">
                        <div class="input-icon">
                            <svg viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="2"
                                 stroke-linecap="round" stroke-linejoin="round">
                                <rect x="4" y="10" width="16" height="11" rx="2"/>
                                <path d="M8 10V7a4 4 0 0 1 8 0v3"/>
                            </svg>
                        </div>

                        <input
                            type="password"
                            name="password"
                            class="form-control"
                            placeholder="Masukkan password kamu"
                            required
                        >
                    </div>
                </div>


                <button type="submit" class="btn btn-login">
                    Masuk ke Komena
                </button>

            </form>


            <div class="register-text">
                Belum punya akun?
                <a href="{{ route('register') }}">Daftar sekarang</a>
            </div>

        </div>

    </section>

</div>

</body>
</html>
