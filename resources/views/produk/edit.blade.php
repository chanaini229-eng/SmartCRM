
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk | Komena</title>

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
            padding: 27px 32px;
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
            font-size: 28px;
            margin-bottom: 8px;
        }

        .page-intro p {
            color: #756580;
            font-size: 13px;
            margin: 0;
            line-height: 1.7;
        }

        .intro-decoration {
            font-size: 65px;
            opacity: .8;
            transform: rotate(-10deg);
        }

        /* FORM CARD */
        .form-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 22px;
            padding: 30px;
            max-width: 850px;
            margin: 0 auto;
            box-shadow: 0 8px 25px rgba(91,65,130,.035);
        }

        .form-heading {
            display: flex;
            align-items: center;
            gap: 13px;
            padding-bottom: 22px;
            margin-bottom: 25px;
            border-bottom: 1px solid var(--border);
        }

        .form-heading-icon {
            width: 48px;
            height: 48px;
            background: var(--purple-soft);
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 23px;
        }

        .form-heading h4 {
            font-family: 'Nunito', sans-serif;
            font-weight: 900;
            font-size: 19px;
            margin: 0 0 4px;
        }

        .form-heading p {
            color: var(--muted);
            font-size: 11px;
            margin: 0;
        }

        .form-label {
            color: #5D506D;
            font-size: 12px;
            font-weight: 800;
            margin-bottom: 9px;
        }

        .required {
            color: #D77C94;
        }

        .form-control,
        .form-select {
            border: 1px solid #E9E1F0;
            border-radius: 12px;
            padding: 12px 14px;
            font-size: 12px;
            color: var(--text);
            background-color: #FDFBFF;
            box-shadow: none !important;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--purple);
            background: white;
        }

        .form-control::placeholder {
            color: #B5ACBF;
        }

        textarea.form-control {
            resize: vertical;
            min-height: 120px;
        }

        .form-hint {
            color: var(--muted);
            font-size: 10px;
            margin-top: 7px;
        }

        .form-section {
            margin-bottom: 23px;
        }

        .status-info {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 13px 15px;
            background: #F8F4FC;
            border-radius: 12px;
            margin-top: 12px;
        }

        .status-info span {
            font-size: 17px;
        }

        .status-info p {
            color: #817493;
            font-size: 10px;
            line-height: 1.6;
            margin: 0;
        }

        .alert {
            border: none;
            border-radius: 13px;
            font-size: 12px;
        }

        .alert-danger {
            background: #FCE6EC;
            color: #A65D73;
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            padding-top: 22px;
            margin-top: 25px;
            border-top: 1px solid var(--border);
        }

        .btn-save {
            border: none;
            background: var(--purple);
            color: white;
            padding: 12px 20px;
            border-radius: 11px;
            font-size: 12px;
            font-weight: 800;
            transition: .2s;
        }

        .btn-save:hover {
            background: var(--purple-dark);
            color: white;
            transform: translateY(-2px);
        }

        .btn-cancel {
            background: #F2EDF8;
            color: #7453A7;
            padding: 12px 20px;
            border-radius: 11px;
            font-size: 12px;
            font-weight: 800;
            transition: .2s;
        }

        .btn-cancel:hover {
            background: #E8DDF8;
            color: #7453A7;
        }

        .product-id {
            display: inline-block;
            padding: 6px 11px;
            background: #F3ECFC;
            color: #7959A8;
            border-radius: 9px;
            font-size: 10px;
            font-weight: 800;
            margin-bottom: 20px;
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
                padding: 22px;
            }

            .page-intro h2 {
                font-size: 23px;
            }

            .intro-decoration {
                font-size: 43px;
            }

            .form-card {
                padding: 20px 16px;
            }

            .form-actions {
                flex-direction: column-reverse;
            }

            .btn-save,
            .btn-cancel {
                width: 100%;
                text-align: center;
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
            <h1>Edit Produk ✏️</h1>
            <p>Perbarui informasi produk milik bisnismu.</p>
        </div>

        <div class="profile">
            <span class="profile-icon">🌷</span>
            <span class="profile-name">{{ auth()->user()->name }}</span>
        </div>
    </div>

    <!-- INTRO -->
    <section class="page-intro">
        <div>
            <div class="intro-label">Update product</div>

            <h2>Perbarui produkmu! 🌷</h2>

            <p>
                Pastikan informasi produk selalu sesuai dengan
                kondisi terbaru agar pelanggan mendapatkan informasi
                yang tepat.
            </p>
        </div>

        <div class="intro-decoration">📝</div>
    </section>

    <!-- FORM -->
    <section class="form-card">

        <div class="form-heading">
            <div class="form-heading-icon">✏️</div>

            <div>
                <h4>Perbarui Informasi Produk</h4>
                <p>Ubah informasi produk sesuai kebutuhan bisnismu.</p>
            </div>
        </div>

        <div class="product-id">
            PRODUK ID #{{ $produk->id }}
        </div>

        <!-- VALIDATION ERROR -->
        @if ($errors->any())
            <div class="alert alert-danger mb-4">
                <strong>Oops! Ada data yang perlu diperbaiki.</strong>

                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('produk.update', $produk->id) }}" method="POST">
            @csrf
            @method('PUT')

            <!-- NAMA PRODUK -->
            <div class="form-section">
                <label for="nama_produk" class="form-label">
                    Nama Produk <span class="required">*</span>
                </label>

                <input
                    type="text"
                    name="nama_produk"
                    id="nama_produk"
                    class="form-control"
                    value="{{ old('nama_produk', $produk->nama_produk) }}"
                    placeholder="Contoh: Kopi Susu"
                    required
                >

                <div class="form-hint">
                    Perbarui nama produk jika terdapat perubahan.
                </div>
            </div>

            <!-- DESKRIPSI -->
            <div class="form-section">
                <label for="deskripsi" class="form-label">
                    Deskripsi Produk
                </label>

                <textarea
                    name="deskripsi"
                    id="deskripsi"
                    class="form-control"
                    rows="4"
                    placeholder="Masukkan deskripsi produk..."
                >{{ old('deskripsi', $produk->deskripsi) }}</textarea>

                <div class="form-hint">
                    Deskripsi produk boleh dikosongkan jika tidak diperlukan.
                </div>
            </div>

            <!-- STATUS -->
            <div class="form-section mb-0">
                <label for="aktif" class="form-label">
                    Status Produk <span class="required">*</span>
                </label>

                <select
                    name="aktif"
                    id="aktif"
                    class="form-select"
                    required
                >
                    <option value="1"
                        {{ old('aktif', $produk->aktif) == 1 ? 'selected' : '' }}>
                        Aktif
                    </option>

                    <option value="0"
                        {{ old('aktif', $produk->aktif) == 0 ? 'selected' : '' }}>
                        Tidak Aktif
                    </option>
                </select>

                <div class="status-info">
                    <span>💡</span>
                    <p>
                        <strong>Aktif:</strong> Produk dapat dipilih pelanggan
                        ketika mengirimkan komentar.<br>
                        <strong>Nonaktif:</strong> Produk tidak ditampilkan
                        dalam pilihan pelanggan.
                    </p>
                </div>
            </div>

            <!-- ACTION BUTTON -->
            <div class="form-actions">

                <a href="{{ route('produk.index') }}" class="btn-cancel">
                    ← Batal
                </a>

                <button type="submit" class="btn-save">
                    ✓ Simpan Perubahan
                </button>

            </div>

        </form>

    </section>

    <footer>
        © {{ date('Y') }} Komena · Dengar. Pahami. Tumbuh. 💜
    </footer>

</main>

</body>
</html>
