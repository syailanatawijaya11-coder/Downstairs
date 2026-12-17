
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kategori | Downstairs</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --green: #5D7B3D;
            --green-dark: #435D2C;
            --pink: #E4568B;
            --blue: #A7C7E4;
            --yellow: #F6C94D;
            --cream: #FFF9EF;
            --white: #FFFFFF;
            --dark: #293321;
            --muted: #85877D;
            --border: #EEEAE1;
            --shadow: 0 8px 25px rgba(55, 65, 40, .06);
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
        .main {
            margin-left: 250px;
            padding: 35px 40px;
            min-height: 100vh;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .breadcrumb {
            font-size: 12px;
            color: var(--muted);
        }

        .breadcrumb a {
            color: var(--muted);
            text-decoration: none;
        }

        .breadcrumb span {
            color: var(--green);
            font-weight: 700;
        }

        .admin-label {
            background: white;
            padding: 9px 15px;
            border-radius: 30px;
            box-shadow: var(--shadow);
            color: var(--green);
            font-size: 11px;
            font-weight: 700;
        }

        .page-header {
            background: var(--pink);
            border-radius: 20px;
            padding: 28px 32px;
            margin-bottom: 25px;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .page-header::after {
            content: "✿";
            position: absolute;
            right: 45px;
            top: -48px;
            font-size: 165px;
            color: rgba(255,255,255,.1);
            pointer-events: none;
        }

        .header-text {
            position: relative;
            z-index: 1;
        }

        .header-text small {
            display: block;
            font-size: 10px;
            letter-spacing: 2px;
            font-weight: 700;
            opacity: .8;
            margin-bottom: 8px;
        }

        .header-text h1 {
            font-family: 'Poppins', sans-serif;
            font-size: 29px;
            margin-bottom: 7px;
        }

        .header-text p {
            font-size: 12px;
            opacity: .9;
        }

        /* FORM LAYOUT */
        .form-layout {
            display: grid;
            grid-template-columns: minmax(0, 1.5fr) minmax(260px, .85fr);
            gap: 22px;
            align-items: start;
        }

        .form-card,
        .side-card {
            background: white;
            border-radius: 18px;
            padding: 25px;
            box-shadow: var(--shadow);
        }

        .card-heading {
            display: flex;
            align-items: center;
            gap: 13px;
            padding-bottom: 19px;
            margin-bottom: 23px;
            border-bottom: 1px solid var(--border);
        }

        .heading-icon {
            width: 43px;
            height: 43px;
            border-radius: 13px;
            background: #FCEAF0;
            color: var(--pink);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }

        .card-heading h3 {
            font-family: 'Poppins', sans-serif;
            font-size: 18px;
            margin-bottom: 4px;
        }

        .card-heading p {
            color: var(--muted);
            font-size: 10px;
        }

        .form-group {
            margin-bottom: 21px;
        }

        label {
            display: block;
            font-size: 12px;
            font-weight: 800;
            margin-bottom: 9px;
            color: var(--dark);
        }

        .required {
            color: var(--pink);
        }

        input[type="text"],
        textarea,
        select {
            width: 100%;
            padding: 13px 15px;
            border: 1px solid #E7E8DE;
            border-radius: 10px;
            font-family: inherit;
            font-size: 12px;
            color: var(--dark);
            outline: none;
            background: #FFFEFB;
            transition: .2s ease;
        }

        input:focus,
        textarea:focus,
        select:focus {
            border-color: var(--green);
            background: white;
            box-shadow: 0 0 0 3px rgba(93,123,61,.09);
        }

        textarea {
            min-height: 125px;
            resize: vertical;
            line-height: 1.7;
        }

        input::placeholder,
        textarea::placeholder {
            color: #B0B1A8;
        }

        .field-hint {
            color: var(--muted);
            font-size: 10px;
            margin-top: 7px;
            line-height: 1.5;
        }

        .error {
            color: #C03950;
            font-size: 10px;
            font-weight: 600;
            margin-top: 7px;
        }

        .alert {
            background: #FCE9EE;
            color: #B43C55;
            padding: 15px 17px;
            border-radius: 11px;
            margin-bottom: 22px;
            font-size: 11px;
            border: 1px solid #F5D3DD;
        }

        .alert ul {
            padding-left: 18px;
            margin-top: 8px;
        }

        .alert li {
            margin-bottom: 4px;
        }

        /* IMAGE */
        .image-preview-box {
            background: #FFFCF7;
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 15px;
            margin-bottom: 18px;
        }

        .image-preview-box > p {
            font-size: 10px;
            color: var(--muted);
            font-weight: 700;
            margin-bottom: 12px;
        }

        .current-image {
            width: 100%;
            height: 190px;
            object-fit: cover;
            display: block;
            border-radius: 11px;
            background: #F4F1E9;
        }

        .no-image {
            width: 100%;
            height: 150px;
            border-radius: 11px;
            background: #F4F1E9;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            color: var(--muted);
            font-size: 11px;
            gap: 8px;
        }

        .no-image span {
            font-size: 27px;
        }

        .preview {
            display: none;
            width: 100%;
            height: 190px;
            object-fit: cover;
            border-radius: 11px;
            margin-top: 13px;
            border: 2px solid var(--green);
        }

        .upload-area {
            border: 1.5px dashed #C9D5BC;
            border-radius: 13px;
            padding: 18px;
            background: #FAFCF7;
            text-align: center;
            transition: .2s ease;
        }

        .upload-area:hover {
            border-color: var(--green);
            background: #F4F8EF;
        }

        .upload-icon {
            font-size: 25px;
            margin-bottom: 8px;
        }

        .upload-area p {
            font-size: 11px;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 5px;
        }

        .upload-area small {
            font-size: 9px;
            color: var(--muted);
            display: block;
            margin-bottom: 13px;
        }

        input[type="file"] {
            width: 100%;
            font-family: inherit;
            font-size: 10px;
            color: var(--muted);
        }

        input[type="file"]::file-selector-button {
            border: none;
            padding: 9px 12px;
            background: var(--green);
            color: white;
            border-radius: 7px;
            font-family: inherit;
            font-size: 10px;
            font-weight: 700;
            margin-right: 8px;
            cursor: pointer;
        }

        /* STATUS */
        .status-options {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }

        .status-option {
            position: relative;
        }

        .status-option input {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .status-option label {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 13px 9px;
            border: 1px solid var(--border);
            border-radius: 10px;
            background: #FFFEFB;
            cursor: pointer;
            font-size: 11px;
            margin: 0;
            transition: .2s ease;
        }

        .status-option input:checked + label {
            border-color: var(--green);
            background: #F1F6EB;
            color: var(--green-dark);
            box-shadow: 0 0 0 2px rgba(93,123,61,.08);
        }

        .status-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #A7B99A;
        }

        .status-option input[value="0"]:checked + label .status-dot {
            background: var(--pink);
        }

        /* SIDE CARD */
        .side-card {
            margin-bottom: 18px;
        }

        .side-card h3 {
            font-family: 'Poppins', sans-serif;
            font-size: 17px;
            margin-bottom: 15px;
        }

        .info-item {
            display: flex;
            align-items: flex-start;
            gap: 11px;
            padding: 12px 0;
            border-bottom: 1px solid var(--border);
        }

        .info-item:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .info-symbol {
            width: 32px;
            height: 32px;
            background: #F1F5EB;
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 14px;
        }

        .info-item strong {
            display: block;
            font-size: 10px;
            margin-bottom: 4px;
        }

        .info-item p {
            color: var(--muted);
            font-size: 10px;
            line-height: 1.5;
        }

        .tip-card {
            background: #FFF7D9;
            border-radius: 15px;
            padding: 17px;
        }

        .tip-card strong {
            display: block;
            font-size: 11px;
            margin-bottom: 7px;
            color: #755E19;
        }

        .tip-card p {
            font-size: 10px;
            color: #8A7433;
            line-height: 1.7;
        }

        /* BUTTONS */
        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 25px;
            padding-top: 20px;
            border-top: 1px solid var(--border);
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 19px;
            border: none;
            border-radius: 9px;
            font-family: inherit;
            font-size: 11px;
            font-weight: 800;
            text-decoration: none;
            cursor: pointer;
            transition: .2s ease;
        }

        .btn-back {
            background: #F1F1EA;
            color: #65695D;
        }

        .btn-back:hover {
            background: #E7E8DE;
        }

        .btn-save {
            background: var(--green);
            color: white;
            box-shadow: 0 5px 12px rgba(93,123,61,.17);
        }

        .btn-save:hover {
            background: var(--green-dark);
            transform: translateY(-2px);
        }

        .mobile-menu-btn {
            display: none;
            border: none;
            background: var(--green);
            color: white;
            padding: 9px 12px;
            border-radius: 8px;
            font-size: 17px;
            cursor: pointer;
        }

        .sidebar-overlay {
            display: none;
        }

        @media(max-width: 1100px) {
            .main {
                padding: 28px 25px;
            }

            .form-layout {
                grid-template-columns: minmax(0, 1.3fr) minmax(230px, .8fr);
            }
        }

        @media(max-width: 850px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .sidebar-overlay.show {
                display: block;
                position: fixed;
                inset: 0;
                background: rgba(0,0,0,.35);
                z-index: 999;
            }

            .main {
                margin-left: 0;
                padding: 22px 18px;
            }

            .mobile-menu-btn {
                display: inline-flex;
                align-items: center;
                justify-content: center;
            }

            .form-layout {
                grid-template-columns: 1fr;
            }

            .side-column {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 15px;
            }
        }

        @media(max-width: 550px) {
            .page-header {
                padding: 23px;
            }

            .header-text h1 {
                font-size: 24px;
            }

            .page-header::after {
                right: 0;
                font-size: 120px;
            }

            .form-card,
            .side-card {
                padding: 19px;
            }

            .side-column {
                grid-template-columns: 1fr;
                gap: 0;
            }

            .form-actions {
                flex-direction: column-reverse;
            }

            .btn {
                width: 100%;
            }

            .admin-label {
                font-size: 9px;
                padding: 8px 10px;
            }

            .breadcrumb {
                font-size: 10px;
            }

            .current-image,
            .preview {
                height: 170px;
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

<main class="main">

    <div class="topbar">
        <div style="display:flex; align-items:center; gap:13px;">
            <button class="mobile-menu-btn" onclick="toggleSidebar()">☰</button>

            <div class="breadcrumb">
                <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                /
                <a href="{{ route('admin.categories.index') }}">Kategori</a>
                /
                <span>Edit Kategori</span>
            </div>
        </div>

        <div class="admin-label">
            ✦ ADMIN PANEL
        </div>
    </div>

    <section class="page-header">
        <div class="header-text">
            <small>PRODUCT MANAGEMENT</small>
            <h1>Edit Kategori</h1>
            <p>Perbarui informasi kategori agar produk Downstairs lebih tertata.</p>
        </div>
    </section>

    @if($errors->any())
        <div class="alert">
            <strong>Terjadi kesalahan saat menyimpan data:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form
        action="{{ route('admin.categories.update', $category->id) }}"
        method="POST"
        enctype="multipart/form-data"
    >
        @csrf
        @method('PUT')

        <div class="form-layout">

            <div class="form-card">

                <div class="card-heading">
                    <div class="heading-icon">✎</div>
                    <div>
                        <h3>Informasi Kategori</h3>
                        <p>Ubah nama dan deskripsi kategori produk.</p>
                    </div>
                </div>

                <div class="form-group">
                    <label for="name">
                        Nama Kategori <span class="required">*</span>
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name', $category->name) }}"
                        placeholder="Contoh: Sofa, Meja, Dekorasi..."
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
                        placeholder="Tuliskan deskripsi singkat mengenai kategori ini..."
                    >{{ old('description', $category->description) }}</textarea>

                    <p class="field-hint">
                        Berikan deskripsi yang menjelaskan jenis produk dalam kategori ini.
                    </p>

                    @error('description')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Status Kategori <span class="required">*</span></label>

                    <div class="status-options">
                        <div class="status-option">
                            <input
                                type="radio"
                                id="status_active"
                                name="is_active"
                                value="1"
                                {{ old('is_active', $category->is_active) == 1 ? 'checked' : '' }}
                                required
                            >

                            <label for="status_active">
                                <span class="status-dot"></span>
                                Aktif
                            </label>
                        </div>

                        <div class="status-option">
                            <input
                                type="radio"
                                id="status_inactive"
                                name="is_active"
                                value="0"
                                {{ old('is_active', $category->is_active) == 0 ? 'checked' : '' }}
                                required
                            >

                            <label for="status_inactive">
                                <span class="status-dot"></span>
                                Nonaktif
                            </label>
                        </div>
                    </div>

                    <p class="field-hint">
                        Kategori nonaktif tidak ditampilkan sebagai kategori yang tersedia untuk pelanggan.
                    </p>

                    @error('is_active')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-actions">
                    <a href="{{ route('admin.categories.index') }}" class="btn btn-back">
                        ← Kembali
                    </a>

                    <button type="submit" class="btn btn-save">
                        ✓ Simpan Perubahan
                    </button>
                </div>

            </div>

            <div class="side-column">

                <div class="side-card">

                    <div class="card-heading">
                        <div class="heading-icon">&#128230;</div>
                        <div>
                            <h3>Foto Kategori</h3>
                            <p>Kelola gambar kategori produk.</p>
                        </div>
                    </div>

                    <div class="image-preview-box">
                        <p>GAMBAR SAAT INI</p>

                        @if($category->image)
                            <img
                                src="{{ asset('storage/' . $category->image) }}"
                                class="current-image"
                                alt="Gambar {{ $category->name }}"
                            >
                        @else
                            <div class="no-image">
                                <span>&#128230;</span>
                                Belum ada gambar
                            </div>
                        @endif
                    </div>

                    <div class="form-group">
                        <label for="image">Ganti Gambar</label>

                        <div class="upload-area">
                            <div class="upload-icon">📷</div>
                            <p>Pilih gambar baru</p>
                            <small>JPG, PNG, atau WEBP · Maksimal 5 MB</small>

                            <input
                                type="file"
                                id="image"
                                name="image"
                                accept="image/jpeg,image/png,image/webp"
                            >
                        </div>

                        <p class="field-hint">
                            Kosongkan jika tidak ingin mengganti gambar kategori.
                        </p>

                        <img id="preview" class="preview" alt="Preview gambar baru">

                        @error('image')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <div class="side-card">
                    <h3>Informasi Pengeditan</h3>

                    <div class="info-item">
                        <div class="info-symbol">✎</div>
                        <div>
                            <strong>Nama Kategori</strong>
                            <p>Gunakan nama yang mudah dipahami pelanggan.</p>
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="info-symbol">&#128230;</div>
                        <div>
                            <strong>Gambar Kategori</strong>
                            <p>Gunakan gambar yang sesuai dengan isi kategori.</p>
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="info-symbol">●</div>
                        <div>
                            <strong>Status Kategori</strong>
                            <p>Pastikan status kategori sudah sesuai sebelum menyimpan.</p>
                        </div>
                    </div>
                </div>

                <div class="tip-card">
                    <strong>✦ Tips Downstairs</strong>
                    <p>
                        Gunakan gambar dengan kualitas yang baik dan nama kategori yang singkat agar tampilan toko lebih rapi dan menarik.
                    </p>
                </div>

            </div>

        </div>
    </form>

</main>

<script>
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('show');
        document.getElementById('sidebarOverlay').classList.toggle('show');
    }

    document.getElementById('image').addEventListener('change', function(event) {
        const file = event.target.files[0];
        const preview = document.getElementById('preview');

        if (file) {
            preview.src = URL.createObjectURL(file);
            preview.style.display = 'block';
        } else {
            preview.removeAttribute('src');
            preview.style.display = 'none';
        }
    });
</script>

</body>
</html>
