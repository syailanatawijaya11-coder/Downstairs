
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk - Downstairs</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --green: #5D7B3D;
            --pink: #E4568B;
            --blue: #A7C7E4;
            --yellow: #F6C94D;
            --cream: #FFF9EF;
            --dark: #293321;
            --muted: #85877D;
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

        a {
            text-decoration: none;
        }

        /* SIDEBAR */
        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: var(--green);
            padding: 30px 20px;
            display: flex;
            flex-direction: column;
            z-index: 100;
        }

        .brand {
            color: white;
            font-size: 25px;
            font-weight: 800;
            letter-spacing: -1px;
        }

        .brand span {
            display: block;
            font-size: 9px;
            letter-spacing: 3px;
            margin-top: 4px;
            opacity: .8;
        }

        .menu-label {
            color: rgba(255,255,255,.55);
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 2px;
            margin: 42px 12px 14px;
        }

        .sidebar-menu {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .sidebar-menu a,
        .logout-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 13px 14px;
            border-radius: 11px;
            color: rgba(255,255,255,.85);
            font-size: 12px;
            font-weight: 600;
            transition: .2s;
        }

        .sidebar-menu a:hover,
        .sidebar-menu a.active,
        .logout-link:hover {
            background: var(--pink);
            color: white;
        }

        .menu-icon {
            width: 20px;
            text-align: center;
            font-size: 15px;
        }

        .sidebar-bottom {
            margin-top: auto;
        }

        .logout-link {
            background: rgba(255,255,255,.12);
        }

        /* MAIN */
        .main-content {
            margin-left: 250px;
            padding: 35px 45px 55px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 27px;
        }

        .breadcrumb {
            color: var(--muted);
            font-size: 11px;
            margin-bottom: 6px;
        }

        .page-title {
            font-family: 'Poppins', sans-serif;
            font-size: 34px;
            color: var(--green);
        }

        .admin-chip {
            display: flex;
            align-items: center;
            gap: 10px;
            background: white;
            padding: 8px 15px 8px 8px;
            border-radius: 30px;
        }

        .admin-avatar {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            background: var(--yellow);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .admin-name {
            font-size: 11px;
            font-weight: 800;
        }

        .admin-role {
            font-size: 9px;
            color: var(--muted);
        }

        /* BANNER */
        .intro-banner {
            background: var(--pink);
            border-radius: 22px;
            padding: 25px 30px;
            color: white;
            position: relative;
            overflow: hidden;
            margin-bottom: 25px;
        }

        .intro-banner h2 {
            font-family: 'Poppins', sans-serif;
            font-size: 25px;
            margin-bottom: 7px;
        }

        .intro-banner p {
            font-size: 12px;
            opacity: .9;
        }

        .banner-decoration {
            position: absolute;
            right: 35px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 60px;
            opacity: .25;
        }

        /* CARD */
        .card {
            background: white;
            border: 1px solid #EEE9DE;
            border-radius: 20px;
            padding: 28px;
            margin-bottom: 22px;
        }

        .section-heading {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 22px;
            padding-bottom: 16px;
            border-bottom: 1px solid #F0EEE7;
        }

        .section-icon {
            width: 42px;
            height: 42px;
            border-radius: 13px;
            background: #F7DCE5;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 19px;
        }

        .section-heading h2 {
            font-family: 'Poppins', sans-serif;
            color: var(--green);
            font-size: 20px;
        }

        .section-heading p {
            color: var(--muted);
            font-size: 10px;
            margin-top: 3px;
        }

        /* FORM */
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        .form-group {
            min-width: 0;
            margin-bottom: 18px;
        }

        .full {
            grid-column: 1 / -1;
        }

        label {
            display: block;
            font-size: 11px;
            font-weight: 800;
            margin-bottom: 8px;
        }

        input[type="text"],
        input[type="number"],
        input[type="datetime-local"],
        textarea,
        select {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #E8E5DC;
            border-radius: 10px;
            font-family: inherit;
            font-size: 11px;
            color: var(--dark);
            outline: none;
            background: white;
            transition: .2s;
        }

        input:focus,
        textarea:focus,
        select:focus {
            border-color: var(--pink);
            box-shadow: 0 0 0 3px rgba(228,86,139,.08);
        }

        textarea {
            min-height: 120px;
            resize: vertical;
        }

        .hint {
            color: var(--muted);
            font-size: 10px;
            margin-top: 7px;
            line-height: 1.6;
        }

        .error {
            color: #C03950;
            font-size: 10px;
            margin-top: 6px;
        }

        .alert {
            background: #FCE1E5;
            color: #B43C55;
            padding: 14px 17px;
            border-radius: 11px;
            margin-bottom: 20px;
            font-size: 11px;
        }

        /* IMAGE UPLOAD */
        .upload-box {
            display: block;
            padding: 27px;
            border: 2px dashed #D8DCCF;
            border-radius: 15px;
            text-align: center;
            background: #FCFCF8;
            cursor: pointer;
            transition: .2s;
        }

        .upload-box:hover {
            border-color: var(--pink);
            background: #FFF9FB;
        }

        .upload-icon {
            font-size: 32px;
            margin-bottom: 8px;
        }

        .upload-box strong {
            display: block;
            font-size: 11px;
        }

        .upload-box span {
            display: block;
            font-size: 9px;
            color: var(--muted);
            margin-top: 5px;
        }

        .file-input {
            display: none;
        }

        .preview-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(115px, 1fr));
            gap: 12px;
            margin-top: 15px;
        }

        .preview-item {
            min-width: 0;
        }

        .preview-item img {
            width: 100%;
            height: 115px;
            object-fit: cover;
            border-radius: 11px;
            display: block;
        }

        .preview-item small {
            display: block;
            font-size: 9px;
            color: var(--muted);
            margin-top: 6px;
            overflow-wrap: anywhere;
        }

        /* FLASH SALE */
        .flash-box {
            background: #FFF9E9;
            border: 1px solid #F3E4B9;
            padding: 20px;
            border-radius: 14px;
        }

        .checkbox-row {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 18px;
        }

        .checkbox-row input {
            width: 17px;
            height: 17px;
            accent-color: var(--green);
        }

        .checkbox-row label {
            margin: 0;
            cursor: pointer;
        }

        .flash-fields {
            display: none;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        /* BUTTON */
        .actions {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            margin-top: 25px;
        }

        .btn {
            padding: 13px 22px;
            border: none;
            border-radius: 10px;
            font-family: inherit;
            font-size: 11px;
            font-weight: 800;
            cursor: pointer;
            transition: .2s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .btn-back {
            background: #F0EEE7;
            color: var(--dark);
        }

        .btn-save {
            background: var(--green);
            color: white;
        }

        .btn-save:hover {
            background: var(--pink);
            transform: translateY(-2px);
        }

        .btn-back:hover {
            background: #E6E2D8;
        }

        @media(max-width: 1100px) {
            .main-content {
                padding: 30px 25px;
            }
        }

        @media(max-width: 750px) {
            .sidebar {
                width: 75px;
                padding: 25px 10px;
            }

            .brand {
                font-size: 0;
                text-align: center;
            }

            .brand::before {
                content: 'D.';
                font-size: 24px;
            }

            .brand span,
            .menu-label,
            .menu-text {
                display: none;
            }

            .sidebar-menu a,
            .logout-link {
                justify-content: center;
                padding: 14px 8px;
            }

            .main-content {
                margin-left: 75px;
                padding: 25px 18px;
            }

            .page-title {
                font-size: 27px;
            }
        }

        @media(max-width: 520px) {
            .form-grid,
            .flash-fields {
                grid-template-columns: 1fr;
            }

            .full {
                grid-column: auto;
            }

            .card {
                padding: 18px;
            }

            .actions {
                flex-direction: column-reverse;
            }

            .btn {
                width: 100%;
            }

            .admin-chip > div:last-child {
                display: none;
            }
        }
    </style>
</head>

<body>

<aside class="sidebar">

    <div class="brand">
        downstairs
        <span>ADMIN SPACE</span>
    </div>

    <div class="menu-label">MENU UTAMA</div>

    <nav class="sidebar-menu">
        <a href="{{ route('admin.dashboard') }}">
            <span class="menu-icon">&#127968;</span>
            <span class="menu-text">Dashboard</span>
        </a>

        <a href="{{ route('admin.users.index') }}">
            <span class="menu-icon">&#128101;</span>
            <span class="menu-text">Kelola Pengguna</span>
        </a>

        <a href="{{ route('admin.resellers.index') }}">
            <span class="menu-icon">♧</span>
            <span class="menu-text">Verifikasi Re-Seller</span>
        </a>

        <a href="{{ route('admin.products.index') }}" class="active">
            <span class="menu-icon">▦</span>
            <span class="menu-text">Kelola Produk</span>
        </a>

        <a href="{{ route('admin.categories.index') }}">
            <span class="menu-icon">&#128450;&#65039;</span>
            <span class="menu-text">Kategori</span>
        </a>

        <a href="{{ route('admin.orders.index') }}">
            <span class="menu-icon">&#128717;&#65039;</span>
            <span class="menu-text">Kelola Pesanan</span>
        </a>

        <a href="{{ route('admin.payments.index') }}">
            <span class="menu-icon">&#127978;</span>
            <span class="menu-text">Pembayaran</span>
        </a>
    </nav>

    <div class="sidebar-bottom">
        <a href="{{ route('logout') }}" class="logout-link"
           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            <span class="menu-icon">↪</span>
            <span class="menu-text">Logout</span>
        </a>

        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
            @csrf
        </form>
    </div>

</aside>

<main class="main-content">

    <div class="topbar">
        <div>
            <div class="breadcrumb">Admin / Produk / Tambah Produk</div>
            <h1 class="page-title">Tambah Produk</h1>
        </div>

        <div class="admin-chip">
            <div class="admin-avatar">✿</div>
            <div>
                <div class="admin-name">Administrator</div>
                <div class="admin-role">Admin Downstairs</div>
            </div>
        </div>
    </div>

    <section class="intro-banner">
        <h2>Something new for home! &#127978;</h2>
        <p>Tambahkan produk baru dan buat katalog Downstairs semakin menarik.</p>
        <div class="banner-decoration">✿</div>
    </section>

    @if($errors->any())
        <div class="alert">
            <strong>Periksa kembali data produk kamu:</strong>
            <ul style="padding-left:18px; margin-top:7px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">

        @csrf

        <!-- INFORMASI PRODUK -->
        <section class="card">

            <div class="section-heading">
                <div class="section-icon">✿</div>
                <div>
                    <h2>Informasi Produk</h2>
                    <p>Lengkapi detail produk yang ingin ditambahkan.</p>
                </div>
            </div>

            <div class="form-grid">

                <div class="form-group full">
                    <label for="name">Nama Produk</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Contoh: Minimalist Wooden Sofa"
                        required
                    >
                    @error('name') <div class="error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group full">
                    <label for="description">Deskripsi Produk</label>
                    <textarea
                        id="description"
                        name="description"
                        placeholder="Jelaskan detail dan keunggulan produk..."
                    >{{ old('description') }}</textarea>
                    @error('description') <div class="error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="category_id">Kategori Produk</label>
                    <select id="category_id" name="category_id" required>
                        <option value="">Pilih Kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id') <div class="error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="price">Harga Produk (Rp)</label>
                    <input
                        type="number"
                        id="price"
                        name="price"
                        value="{{ old('price') }}"
                        placeholder="Contoh: 250000"
                        min="0"
                        required
                    >
                    @error('price') <div class="error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="stock">Stok Produk</label>
                    <input
                        type="number"
                        id="stock"
                        name="stock"
                        value="{{ old('stock', 0) }}"
                        placeholder="Masukkan jumlah stok"
                        min="0"
                        required
                    >
                    @error('stock') <div class="error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="status">Status Produk</label>
                    <select id="status" name="status" required>
                        <option value="active" {{ old('status', 'active') == 'active' ? 'selected' : '' }}>Aktif</option>
                        <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>Menunggu</option>
                        <option value="rejected" {{ old('status') == 'rejected' ? 'selected' : '' }}>Ditolak</option>
                    </select>
                    @error('status') <div class="error">{{ $message }}</div> @enderror
                </div>

            </div>

        </section>

        <!-- FOTO PRODUK -->
        <section class="card">

            <div class="section-heading">
                <div class="section-icon">&#128230;</div>
                <div>
                    <h2>Foto Produk</h2>
                    <p>Tambahkan foto utama dan galeri produk.</p>
                </div>
            </div>

            <div class="form-group">
                <label for="images">Foto Produk</label>

                <label for="images" class="upload-box">
                    <div class="upload-icon">📷</div>
                    <strong>Pilih beberapa foto produk</strong>
                    <span>JPG, PNG, WEBP · Maksimal 5 MB per foto</span>
                </label>

                <input
                    type="file"
                    id="images"
                    name="images[]"
                    accept="image/jpeg,image/png,image/webp"
                    multiple
                    class="file-input"
                >

                <div id="preview-grid" class="preview-grid"></div>

                <p class="hint">
                    Foto pertama akan menjadi foto utama. Foto berikutnya masuk ke galeri.
                    Maksimal 10 foto.
                </p>

                @error('images') <div class="error">{{ $message }}</div> @enderror
                @error('images.*') <div class="error">{{ $message }}</div> @enderror
            </div>

        </section>

        <!-- FLASH SALE -->
        <section class="card">

            <div class="section-heading">
                <div class="section-icon">⚡</div>
                <div>
                    <h2>Pengaturan Flash Sale</h2>
                    <p>Atur harga promo dan periode penawaran produk.</p>
                </div>
            </div>

            <div class="flash-box">

                <div class="checkbox-row">
                    <input
                        type="checkbox"
                        id="is_flash_sale"
                        name="is_flash_sale"
                        value="1"
                        {{ old('is_flash_sale') ? 'checked' : '' }}
                    >

                    <label for="is_flash_sale">
                        Aktifkan Flash Sale untuk produk ini
                    </label>
                </div>

                <div id="flash-fields" class="flash-fields">

                    <div class="form-group">
                        <label for="sale_price">Harga Flash Sale (Rp)</label>
                        <input
                            type="number"
                            id="sale_price"
                            name="sale_price"
                            value="{{ old('sale_price') }}"
                            placeholder="Contoh: 200000"
                            min="0"
                        >
                        @error('sale_price') <div class="error">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label for="flash_sale_ends_at">Tanggal Berakhir Flash Sale</label>
                        <input
                            type="datetime-local"
                            id="flash_sale_ends_at"
                            name="flash_sale_ends_at"
                            value="{{ old('flash_sale_ends_at') }}"
                        >
                        @error('flash_sale_ends_at') <div class="error">{{ $message }}</div> @enderror
                    </div>

                </div>

                <p class="hint">
                    Harga Flash Sale harus lebih rendah dari harga normal.
                </p>

            </div>

        </section>

        <!-- BUTTON -->
        <div class="actions">

            <a href="{{ route('admin.products.index') }}" class="btn btn-back">
                Kembali
            </a>

            <button type="submit" class="btn btn-save">
                + Simpan Produk
            </button>

        </div>

    </form>

</main>

<script>
    // PREVIEW MULTIPLE IMAGES
    const imagesInput = document.getElementById('images');
    const previewGrid = document.getElementById('preview-grid');

    imagesInput.addEventListener('change', function () {
        previewGrid.innerHTML = '';

        Array.from(this.files).forEach((file, index) => {
            if (!file.type.startsWith('image/')) return;

            const item = document.createElement('div');
            item.className = 'preview-item';

            const img = document.createElement('img');
            const reader = new FileReader();

            reader.onload = function (event) {
                img.src = event.target.result;
            };

            reader.readAsDataURL(file);

            const name = document.createElement('small');
            name.textContent = index === 0
                ? 'Foto utama · ' + file.name
                : 'Foto galeri · ' + file.name;

            item.appendChild(img);
            item.appendChild(name);

            previewGrid.appendChild(item);
        });
    });

    // FLASH SALE
    const flashCheckbox = document.getElementById('is_flash_sale');
    const flashFields = document.getElementById('flash-fields');

    function toggleFlashSale() {
        flashFields.style.display = flashCheckbox.checked ? 'grid' : 'none';
    }

    flashCheckbox.addEventListener('change', toggleFlashSale);
    toggleFlashSale();
</script>

</body>
</html>
