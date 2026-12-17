
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kategori | Downstairs</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --green: #5D7B3D;
            --green-dark: #49652F;
            --pink: #E4568B;
            --blue: #A7C7E4;
            --yellow: #F6C94D;
            --soft-pink: #F29BB9;
            --cream: #FFF9EF;
            --dark: #293321;
            --muted: #85877D;
            --border: #EEE9DF;
            --white: #FFFFFF;
            --red: #D94D62;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: var(--cream);
            color: var(--dark);
        }

                /* SIDEBAR */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 250px;
            height: 100vh;
            background: var(--green);
            padding: 30px 20px;
            display: flex;
            flex-direction: column;
            z-index: 100;
            overflow-y: auto;
        }

        .brand {
            color: white;
            font-family: 'Poppins', sans-serif;
            font-size: 29px;
            font-weight: 700;
            padding: 0 12px;
        }

        .brand small {
            display: block;
            font-family: 'Poppins', sans-serif;
            font-size: 10px;
            letter-spacing: 3px;
            margin-top: 4px;
            opacity: .8;
        }

        .menu-label {
            color: #DCE7D2;
            font-size: 10px;
            letter-spacing: 2px;
            font-weight: 800;
            margin: 42px 12px 14px;
        }

        .sidebar-menu {
            display: flex;
            flex-direction: column;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 13px;
            color: #F0F4EA;
            text-decoration: none;
            padding: 13px 14px;
            border-radius: 12px;
            margin-bottom: 7px;
            font-size: 13px;
            font-weight: 600;
            transition: .2s;
        }

        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background: var(--pink);
            color: white;
        }

        .menu-icon {
            font-size: 17px;
            width: 22px;
            text-align: center;
            flex-shrink: 0;
        }

        .sidebar-bottom {
            margin-top: auto;
            padding-top: 25px;
        }

        .logout-link {
            display: flex;
            align-items: center;
            gap: 13px;
            color: #F0F4EA;
            text-decoration: none;
            padding: 13px 14px;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 600;
            transition: .2s;
            background: transparent;
        }

        .logout-link:hover {
            color: var(--yellow);
            background: transparent;
        }

        /* MAIN */

        .main-content {
            margin-left: 255px;
            min-height: 100vh;
            padding: 30px 38px 45px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 27px;
            gap: 15px;
        }

        .breadcrumb {
            font-size: 12px;
            color: var(--muted);
        }

        .breadcrumb span {
            color: var(--pink);
            font-weight: 700;
        }

        .admin-label {
            background: white;
            border: 1px solid var(--border);
            padding: 9px 15px;
            border-radius: 30px;
            font-size: 11px;
            font-weight: 700;
            color: var(--green);
        }

        /* PAGE HEADER */

        .page-header {
            background: var(--pink);
            border-radius: 22px;
            padding: 27px 32px;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 25px;
            position: relative;
            overflow: hidden;
        }

        .page-header::after {
            content: "";
            position: absolute;
            width: 170px;
            height: 170px;
            border-radius: 50%;
            background: rgba(255,255,255,.12);
            right: 65px;
            top: -95px;
        }

        .page-header h1 {
            font-family: 'Poppins', sans-serif;
            font-size: 29px;
            margin-bottom: 7px;
            position: relative;
            z-index: 1;
        }

        .page-header p {
            font-size: 12px;
            color: #FFF0F5;
            position: relative;
            z-index: 1;
        }

        .header-icon {
            width: 57px;
            height: 57px;
            background: rgba(255,255,255,.2);
            border: 1px solid rgba(255,255,255,.3);
            border-radius: 18px;
            display: grid;
            place-items: center;
            font-size: 27px;
            flex-shrink: 0;
            position: relative;
            z-index: 1;
        }

        /* CONTENT GRID */

        .content-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.7fr) minmax(240px, .8fr);
            gap: 22px;
            align-items: start;
        }

        .card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 19px;
            padding: 27px;
            box-shadow: 0 5px 20px rgba(65, 66, 42, .035);
        }

        .card-heading {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 24px;
            padding-bottom: 19px;
            border-bottom: 1px solid var(--border);
        }

        .heading-icon {
            width: 42px;
            height: 42px;
            border-radius: 13px;
            background: #FCE8EF;
            color: var(--pink);
            display: grid;
            place-items: center;
            font-size: 19px;
        }

        .card-heading h2 {
            font-size: 16px;
            font-weight: 800;
        }

        .card-heading p {
            color: var(--muted);
            font-size: 11px;
            margin-top: 3px;
        }

        /* FORM */

        .form-group {
            margin-bottom: 22px;
        }

        .form-group label,
        .field-label {
            display: block;
            font-size: 12px;
            font-weight: 800;
            margin-bottom: 9px;
            color: var(--dark);
        }

        .required {
            color: var(--pink);
        }

        .form-control {
            width: 100%;
            padding: 13px 15px;
            border: 1px solid #E6E8DE;
            border-radius: 11px;
            font-family: inherit;
            font-size: 12px;
            color: var(--dark);
            background: #FFFEFC;
            outline: none;
            transition: .2s;
        }

        .form-control:focus {
            border-color: var(--green);
            box-shadow: 0 0 0 3px rgba(93,123,61,.09);
            background: white;
        }

        .form-control::placeholder {
            color: #B0B0A5;
        }

        textarea.form-control {
            min-height: 125px;
            resize: vertical;
            line-height: 1.7;
        }

        .field-hint {
            color: var(--muted);
            font-size: 10px;
            margin-top: 7px;
            line-height: 1.6;
        }

        .error {
            color: var(--red);
            font-size: 11px;
            margin-top: 7px;
            font-weight: 600;
        }

        /* UPLOAD */

        .upload-box {
            border: 1.5px dashed #D7DCCF;
            border-radius: 14px;
            padding: 22px;
            background: #FCFDF9;
            text-align: center;
            transition: .2s;
        }

        .upload-box:hover {
            border-color: var(--green);
            background: #F8FAF4;
        }

        .upload-icon {
            width: 48px;
            height: 48px;
            border-radius: 15px;
            background: #EDF3E6;
            color: var(--green);
            display: grid;
            place-items: center;
            font-size: 23px;
            margin: 0 auto 12px;
        }

        .upload-box strong {
            display: block;
            font-size: 12px;
            margin-bottom: 5px;
        }

        .upload-box p {
            color: var(--muted);
            font-size: 10px;
            margin-bottom: 13px;
        }

        .upload-button {
            display: inline-block;
            background: var(--green);
            color: white;
            padding: 9px 17px;
            border-radius: 8px;
            font-size: 10px;
            font-weight: 800;
            cursor: pointer;
            transition: .2s;
        }

        .upload-button:hover {
            background: var(--green-dark);
        }

        .file-input {
            display: none;
        }

        .file-name {
            color: var(--green);
            font-size: 10px;
            font-weight: 700;
            margin-top: 10px;
            overflow-wrap: anywhere;
        }

        .preview {
            display: none;
            width: 100%;
            max-width: 230px;
            height: 155px;
            object-fit: cover;
            border-radius: 12px;
            margin: 16px auto 0;
            border: 1px solid var(--border);
        }

        /* STATUS */

        .status-options {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .status-option {
            position: relative;
        }

        .status-option input {
            position: absolute;
            opacity: 0;
        }

        .status-option label {
            border: 1px solid #E8E9E2;
            border-radius: 12px;
            padding: 13px 14px;
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            margin: 0;
            transition: .2s;
        }

        .status-option input:checked + label {
            border-color: var(--green);
            background: #F3F7EE;
        }

        .status-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: #A6A99D;
            flex-shrink: 0;
        }

        .status-dot.active {
            background: #65A65A;
        }

        .status-dot.inactive {
            background: #D4A64A;
        }

        .status-text strong {
            display: block;
            font-size: 11px;
        }

        .status-text small {
            display: block;
            color: var(--muted);
            font-size: 9px;
            margin-top: 3px;
            font-weight: 500;
        }

        /* BUTTONS */

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 11px;
            margin-top: 28px;
            padding-top: 20px;
            border-top: 1px solid var(--border);
        }

        .btn {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            padding: 12px 20px;
            border: none;
            border-radius: 10px;
            font-family: inherit;
            font-size: 11px;
            font-weight: 800;
            text-decoration: none;
            cursor: pointer;
            transition: .2s;
        }

        .btn-back {
            background: #F1F1EB;
            color: #62665A;
        }

        .btn-back:hover {
            background: #E7E8DE;
        }

        .btn-save {
            background: var(--green);
            color: white;
            box-shadow: 0 4px 10px rgba(93,123,61,.15);
        }

        .btn-save:hover {
            background: var(--green-dark);
            transform: translateY(-1px);
        }

        /* SIDE INFORMATION */

        .info-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 19px;
            padding: 23px;
            margin-bottom: 17px;
        }

        .info-card h3 {
            font-size: 13px;
            font-weight: 800;
            margin-bottom: 17px;
        }

        .info-item {
            display: flex;
            align-items: flex-start;
            gap: 11px;
            margin-bottom: 16px;
        }

        .info-item:last-child {
            margin-bottom: 0;
        }

        .info-number {
            width: 27px;
            height: 27px;
            border-radius: 9px;
            background: #FCE8EF;
            color: var(--pink);
            display: grid;
            place-items: center;
            font-size: 11px;
            font-weight: 800;
            flex-shrink: 0;
        }

        .info-item strong {
            display: block;
            font-size: 11px;
            margin-bottom: 4px;
        }

        .info-item p {
            color: var(--muted);
            font-size: 10px;
            line-height: 1.6;
        }

        .tip-card {
            background: #F0F5E9;
            border: 1px solid #E2EBD9;
            border-radius: 17px;
            padding: 19px;
        }

        .tip-title {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 12px;
            font-weight: 800;
            color: var(--green-dark);
            margin-bottom: 9px;
        }

        .tip-card p {
            font-size: 10px;
            line-height: 1.8;
            color: #66745B;
        }

        /* ALERT */

        .alert {
            background: #FFF0F1;
            color: #B83F55;
            border: 1px solid #F7D8DE;
            padding: 14px 17px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 11px;
        }

        .alert strong {
            display: block;
            margin-bottom: 6px;
        }

        .alert ul {
            padding-left: 18px;
            line-height: 1.8;
        }

        /* MOBILE */

        .mobile-menu-btn {
            display: none;
            border: none;
            background: var(--green);
            color: white;
            border-radius: 9px;
            padding: 9px 12px;
            font-size: 19px;
            cursor: pointer;
        }

        @media(max-width: 1050px) {
            .content-grid {
                grid-template-columns: 1fr;
            }

            .side-information {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 15px;
            }
        }

        @media(max-width: 768px) {
            .sidebar {
                left: -270px;
            }

            .sidebar.show {
                left: 0;
            }

            .sidebar-overlay.show {
                display: block;
                position: fixed;
                inset: 0;
                background: rgba(0,0,0,.35);
                z-index: 90;
            }

            .main-content {
                margin-left: 0;
                padding: 20px 17px 35px;
            }

            .mobile-menu-btn {
                display: block;
            }

            .topbar {
                justify-content: flex-start;
            }

            .admin-label {
                margin-left: auto;
            }

            .page-header {
                padding: 23px;
            }

            .page-header h1 {
                font-size: 24px;
            }
        }

        @media(max-width: 520px) {
            .side-information {
                grid-template-columns: 1fr;
            }

            .card {
                padding: 20px;
            }

            .page-header {
                padding: 21px;
            }

            .header-icon {
                width: 46px;
                height: 46px;
                font-size: 22px;
            }

            .status-options {
                grid-template-columns: 1fr;
            }

            .form-actions {
                flex-direction: column-reverse;
            }

            .btn {
                width: 100%;
            }
        }
    </style>
</head>

<body>

<aside class="sidebar" id="sidebar">

    <div class="brand">
        downstairs
        <small>ADMIN SPACE</small>
    </div>

    <div class="menu-label">MENU UTAMA</div>

    <nav class="sidebar-menu">

        <a href="{{ route('admin.dashboard') }}"
           class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <span class="menu-icon">&#127968;</span>
            Dashboard
        </a>

        <a href="{{ route('admin.users.index') }}"
           class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
            <span class="menu-icon">&#128101;</span>
            Kelola Pengguna
        </a>

        <a href="{{ route('admin.resellers.index') }}"
           class="{{ request()->routeIs('admin.resellers.*') ? 'active' : '' }}">
            <span class="menu-icon">&#127978;</span>
            Verifikasi Seller
        </a>

        <a href="{{ route('admin.products.index') }}"
           class="{{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
            <span class="menu-icon">&#128230;</span>
            Kelola Produk
        </a>

        <a href="{{ route('admin.categories.index') }}"
           class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
            <span class="menu-icon">&#128450;&#65039;</span>
            Kategori
        </a>

        <a href="{{ route('admin.orders.index') }}"
           class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
            <span class="menu-icon">&#128717;&#65039;</span>
            Kelola Pesanan
        </a>

        <a href="{{ route('admin.payments.index') }}"
           class="{{ request()->routeIs('admin.payments.*') ? 'active' : '' }}">
            <span class="menu-icon">&#128179;</span>
            Pembayaran
        </a>

        <a href="{{ route('admin.commissions.index') }}"
           class="{{ request()->routeIs('admin.commissions.*') ? 'active' : '' }}">
            <span class="menu-icon">&#128176;</span>
            Komisi
        </a>

    </nav>

    <div class="sidebar-bottom">
        <a href="{{ route('logout') }}" class="logout-link"
           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            <span class="menu-icon">↪</span>
            Logout
        </a>

        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
            @csrf
        </form>
    </div>

</aside>

<div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

<main class="main-content">

    <div class="topbar">
        <button class="mobile-menu-btn" onclick="toggleSidebar()">☰</button>

        <div class="breadcrumb">
            Dashboard / Kategori / <span>Tambah Kategori</span>
        </div>

        <div class="admin-label">✦ ADMIN PANEL</div>
    </div>

    <section class="page-header">
        <div>
            <h1>Tambah Kategori</h1>
            <p>Buat kategori baru agar produk Downstairs lebih mudah dikelompokkan.</p>
        </div>

        <div class="header-icon">▦</div>
    </section>

    @if($errors->any())
        <div class="alert">
            <strong>Terjadi kesalahan saat menyimpan kategori:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="content-grid">

        <section class="card">

            <div class="card-heading">
                <div class="heading-icon">✎</div>
                <div>
                    <h2>Informasi Kategori</h2>
                    <p>Lengkapi informasi kategori yang ingin ditambahkan.</p>
                </div>
            </div>

            <form action="{{ route('admin.categories.store') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                <div class="form-group">
                    <label for="name">
                        Nama Kategori <span class="required">*</span>
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        class="form-control"
                        placeholder="Contoh: Sofa, Meja, Dekorasi"
                        value="{{ old('name') }}"
                        required
                    >

                    @error('name')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="description">Deskripsi Kategori</label>

                    <textarea
                        id="description"
                        name="description"
                        class="form-control"
                        placeholder="Jelaskan produk apa saja yang termasuk dalam kategori ini..."
                    >{{ old('description') }}</textarea>

                    <p class="field-hint">
                        Berikan deskripsi singkat agar pelanggan memahami isi kategori.
                    </p>

                    @error('description')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="image">Gambar Kategori</label>

                    <div class="upload-box">
                        <div class="upload-icon">↑</div>

                        <strong>Upload gambar kategori</strong>
                        <p>Pilih gambar dengan format JPG, JPEG, PNG, atau WEBP.</p>

                        <label for="image" class="upload-button">
                            Pilih Gambar
                        </label>

                        <input
                            type="file"
                            id="image"
                            name="image"
                            class="file-input"
                            accept="image/jpeg,image/png,image/webp"
                        >

                        <div class="file-name" id="fileName"></div>

                        <img
                            id="preview"
                            class="preview"
                            alt="Preview gambar kategori"
                        >
                    </div>

                    <p class="field-hint">
                        Ukuran gambar maksimal 5 MB.
                    </p>

                    @error('image')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <span class="field-label">Status Kategori</span>

                    <div class="status-options">

                        <div class="status-option">
                            <input
                                type="radio"
                                id="active"
                                name="is_active"
                                value="1"
                                {{ old('is_active', '1') == '1' ? 'checked' : '' }}
                            >

                            <label for="active">
                                <span class="status-dot active"></span>
                                <span class="status-text">
                                    <strong>Aktif</strong>
                                    <small>Kategori dapat digunakan.</small>
                                </span>
                            </label>
                        </div>

                        <div class="status-option">
                            <input
                                type="radio"
                                id="inactive"
                                name="is_active"
                                value="0"
                                {{ old('is_active') == '0' ? 'checked' : '' }}
                            >

                            <label for="inactive">
                                <span class="status-dot inactive"></span>
                                <span class="status-text">
                                    <strong>Nonaktif</strong>
                                    <small>Kategori tidak ditampilkan.</small>
                                </span>
                            </label>
                        </div>

                    </div>

                    @error('is_active')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-actions">
                    <a href="{{ route('admin.categories.index') }}" class="btn btn-back">
                        ← Kembali
                    </a>

                    <button type="submit" class="btn btn-save">
                        ✓ Simpan Kategori
                    </button>
                </div>

            </form>
        </section>

        <aside class="side-information">

            <div class="info-card">
                <h3>✦ Panduan Pengisian</h3>

                <div class="info-item">
                    <div class="info-number">01</div>
                    <div>
                        <strong>Nama Kategori</strong>
                        <p>Gunakan nama yang singkat dan mudah dipahami pelanggan.</p>
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-number">02</div>
                    <div>
                        <strong>Deskripsi</strong>
                        <p>Jelaskan jenis produk yang akan dimasukkan ke kategori tersebut.</p>
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-number">03</div>
                    <div>
                        <strong>Gambar</strong>
                        <p>Gunakan gambar yang jelas dan sesuai dengan kategori produk.</p>
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-number">04</div>
                    <div>
                        <strong>Status</strong>
                        <p>Pilih aktif jika kategori sudah siap digunakan.</p>
                    </div>
                </div>
            </div>

            <div class="tip-card">
                <div class="tip-title">
                    <span>✦</span> Tips Downstairs
                </div>

                <p>
                    Buat nama kategori yang konsisten dan gunakan gambar dengan
                    tampilan menarik agar pelanggan lebih mudah menemukan produk
                    yang mereka cari.
                </p>
            </div>

        </aside>

    </div>

</main>

<script>
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('show');
        document.getElementById('sidebarOverlay').classList.toggle('show');
    }

    const imageInput = document.getElementById('image');
    const preview = document.getElementById('preview');
    const fileName = document.getElementById('fileName');

    imageInput.addEventListener('change', function(event) {
        const file = event.target.files[0];

        if (file) {
            fileName.textContent = 'File dipilih: ' + file.name;

            preview.src = URL.createObjectURL(file);
            preview.style.display = 'block';
        } else {
            fileName.textContent = '';
            preview.removeAttribute('src');
            preview.style.display = 'none';
        }
    });
</script>

</body>
</html>
