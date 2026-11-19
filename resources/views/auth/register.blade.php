
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Komena</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Nunito:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        :root {
            --lavender: #eee5f5;
            --purple: #a783d4;
            --purple-dark: #8862bb;
            --cream: #fffaf5;
            --text: #514b63;
            --muted: #898397;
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
            justify-content: center;
            align-items: flex-start;
            padding: 30px;
        }

        .register-container {
            width: 100%;
            max-width: 1250px;
            min-height: 700px;
            display: grid;
            grid-template-columns: 0.9fr 1.1fr;
            background: var(--cream);
            border: 1px solid rgba(255,255,255,.9);
            border-radius: 25px;
            overflow: hidden;
            box-shadow: 0 15px 45px rgba(91, 69, 115, .12);
        }

        /* PANEL KIRI */

        .welcome-panel {
            position: sticky;
            top: 30px;
            height: calc(100vh - 60px);
            min-height: 650px;
            padding: 35px 40px 0;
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
            margin-top: 55px;
        }

        .welcome-content h1 {
            font-family: 'Nunito', sans-serif;
            font-size: clamp(30px, 3vw, 41px);
            line-height: 1.2;
            font-weight: 900;
            color: #514b63;
            margin-bottom: 15px;
        }

        .welcome-content h1 span {
            color: var(--purple);
        }

        .welcome-content p {
            font-size: 13px;
            line-height: 1.8;
            color: #777185;
            max-width: 350px;
            margin: 0;
        }

        .illustration {
            flex: 1;
            min-height: 250px;
            display: flex;
            align-items: flex-end;
            justify-content: center;
            margin: 10px -25px 0;
        }

        .illustration img {
            width: 100%;
            max-height: 400px;
            object-fit: contain;
            object-position: center bottom;
            display: block;
        }

        .welcome-footer {
            position: absolute;
            bottom: 18px;
            left: 40px;
            font-size: 10px;
            color: #9c91a7;
            z-index: 2;
        }

        /* PANEL KANAN */

        .form-panel {
            display: flex;
            justify-content: center;
            padding: 45px 45px;
            background: #fffdfb;
        }

        .register-card {
            width: 100%;
            max-width: 500px;
        }

        .form-heading {
            margin-bottom: 28px;
        }

        .form-heading .small-title {
            color: var(--purple-dark);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 9px;
        }

        .form-heading h2 {
            font-family: 'Nunito', sans-serif;
            font-size: 31px;
            font-weight: 900;
            color: #514b63;
            margin-bottom: 8px;
        }

        .form-heading p {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.8;
            margin: 0;
        }

        .form-label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            color: #5d566b;
            margin-bottom: 8px;
        }

        .form-control,
        .form-select {
            min-height: 46px;
            border: 1.5px solid #e8dfed;
            border-radius: 10px;
            background-color: #fff;
            padding: 10px 13px;
            font-size: 12px;
            color: var(--text);
            transition: .2s;
        }

        .form-control::placeholder {
            color: #b4adbd;
        }

        textarea.form-control {
            min-height: 75px;
            resize: vertical;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #b18cdb;
            box-shadow: 0 0 0 3px rgba(167, 131, 212, .13);
        }

        .optional-label {
            color: #aaa2b3;
            font-weight: 500;
            font-size: 11px;
        }

        .btn-register {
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

        .btn-register:hover {
            background: linear-gradient(135deg, #a27bce, #865dbb);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 7px 15px rgba(153, 112, 204, .25);
        }

        .login-text {
            text-align: center;
            margin-top: 23px;
            font-size: 12px;
            color: #898397;
        }

        .login-text a {
            color: #9872cd;
            font-weight: 800;
            text-decoration: none;
        }

        .login-text a:hover {
            text-decoration: underline;
        }

        .alert {
            font-size: 12px;
            border-radius: 10px;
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

            .register-container {
                grid-template-columns: 0.85fr 1.15fr;
            }

            .welcome-panel {
                padding: 28px 25px 0;
            }

            .welcome-content {
                margin-top: 40px;
            }

            .welcome-content h1 {
                font-size: 30px;
            }

            .form-panel {
                padding: 35px 25px;
            }

            .welcome-footer {
                left: 25px;
            }
        }

        @media (max-width: 650px) {
            body {
                padding: 15px;
            }

            .register-container {
                display: flex;
                flex-direction: column;
                border-radius: 20px;
            }

            .welcome-panel {
                position: relative;
                top: auto;
                height: auto;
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
                min-height: 180px;
                max-height: 230px;
                margin-top: 5px;
            }

            .illustration img {
                max-height: 230px;
            }

            .welcome-footer {
                display: none;
            }

            .form-panel {
                padding: 35px 23px 40px;
            }

            .form-heading h2 {
                font-size: 27px;
            }
        }
    </style>
</head>

<body>

<div class="register-container">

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
                Let's grow<br>
                <span>together!</span> ✦
            </h1>

            <p>
                Mulai perjalanan bisnismu bersama Komena.
                Dengarkan pelanggan, pahami kebutuhan mereka,
                dan tumbuh menjadi bisnis yang lebih baik.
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

        <div class="register-card">

            <div class="form-heading">
                <div class="small-title">Join Komena</div>

                <h2>Create your account</h2>

                <p>
                    Lengkapi informasi berikut untuk mulai mengelola
                    bisnis dan mendengarkan pelangganmu.
                </p>
            </div>


            <!-- PESAN ERROR -->
            @if ($errors->any())
                <div class="alert alert-danger mb-4">
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif


            <!-- FORM REGISTER -->
            <form method="POST" action="{{ route('register.store') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Nama Pemilik</label>

                    <input
                        type="text"
                        name="name"
                        class="form-control"
                        placeholder="Masukkan nama pemilik"
                        value="{{ old('name') }}"
                        required
                    >
                </div>


                <div class="mb-3">
                    <label class="form-label">Email</label>

                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        placeholder="nama@email.com"
                        value="{{ old('email') }}"
                        required
                    >
                </div>


                <div class="mb-3">
                    <label class="form-label">Nama Bisnis atau Toko</label>

                    <input
                        type="text"
                        name="nama_bisnis"
                        class="form-control"
                        placeholder="Masukkan nama bisnis"
                        value="{{ old('nama_bisnis') }}"
                        required
                    >
                </div>


                <div class="mb-3">
                    <label class="form-label">Jenis Bisnis</label>

                    <select name="jenis_bisnis" class="form-select" required>
                        <option value="">Pilih jenis bisnis</option>

                        <option value="Kuliner" {{ old('jenis_bisnis') == 'Kuliner' ? 'selected' : '' }}>
                            Kuliner
                        </option>

                        <option value="Retail" {{ old('jenis_bisnis') == 'Retail' ? 'selected' : '' }}>
                            Retail atau Toko
                        </option>

                        <option value="Jasa" {{ old('jenis_bisnis') == 'Jasa' ? 'selected' : '' }}>
                            Jasa
                        </option>

                        <option value="Lainnya" {{ old('jenis_bisnis') == 'Lainnya' ? 'selected' : '' }}>
                            Lainnya
                        </option>
                    </select>
                </div>


                <div class="mb-3">
                    <label class="form-label">
                        Alamat Bisnis
                        <span class="optional-label">(Opsional)</span>
                    </label>

                    <textarea
                        name="alamat"
                        class="form-control"
                        placeholder="Masukkan alamat bisnis"
                    >{{ old('alamat') }}</textarea>
                </div>


                <div class="mb-3">
                    <label class="form-label">Password (minimal 8 karakter)</label>

                    <input
                        type="password"
                        name="password"
                        class="form-control"
                        placeholder="Buat password"
                        required
                    >
                </div>


                <div class="mb-4">
                    <label class="form-label">Konfirmasi Password</label>

                    <input
                        type="password"
                        name="password_confirmation"
                        class="form-control"
                        placeholder="Ulangi password"
                        required
                    >
                </div>


                <button type="submit" class="btn btn-register">
                    Buat Akun Komena
                </button>

            </form>


            <div class="login-text">
                Sudah punya akun?
                <a href="{{ route('login') }}">Login sekarang</a>
            </div>

        </div>

    </section>

</div>

</body>
</html>
