
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk - Downstairs</title>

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

        .alert ul {
            padding-left: 18px;
            margin-top: 7px;
        }

        .image-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(145px, 1fr));
            gap: 14px;
            margin-bottom: 22px;
        }

        .image-card {
            position: relative;
            background: #F8F6F0;
            padding: 8px;
            border-radius: 13px;
            border: 1px solid #EEE9DE;
            transition: .2s;
        }

        .image-card img {
            width: 100%;
            height: 125px;
            object-fit: cover;
            border-radius: 9px;
            display: block;
        }

        .image-card small {
            display: block;
            font-size: 9px;
            font-weight: 800;
            margin-top: 8px;
            color: var(--dark);
        }

        .main-label {
            position: absolute;
            top: 14px;
            left: 14px;
            background: var(--green);
            color: white;
            padding: 5px 8px;
            border-radius: 20px;
            font-size: 8px;
            font-weight: 800;
        }

        .remove-row {
            display: flex;
            align-items: center;
            gap: 7px;
            margin-top: 9px;
            font-size: 9px;
            color: #B43C55;
            cursor: pointer;
        }

        .remove-row input {
            accent-color: var(--pink);
        }

        .image-card.marked-remove {
            border: 2px solid var(--pink);
            background: #FFF0F5;
            opacity: .75;
        }

        .remove-note {
            display: none;
            color: #B43C55;
            font-size: 9px;
            margin-top: 6px;
            font-weight: 700;
        }

        .image-card.marked-remove .remove-note {
            display: block;
        }

        .upload-box {
            display: block;
            padding: 25px;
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
            font-size: 30px;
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
            grid-template-columns: repeat(auto-fill, minmax(110px, 1fr));
            gap: 10px;
            margin-top: 15px;
        }

        .preview-item {
            position: relative;
        }

        .preview-grid img {
            width: 100%;
            height: 110px;
            object-fit: cover;
            border-radius: 10px;
        }

        .preview-item small {
            display: block;
            font-size: 9px;
            margin-top: 5px;
            color: var(--muted);
            overflow-wrap: anywhere;
        }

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
            <div class="breadcrumb">Admin / Produk / Edit Produk</div>
            <h1 class="page-title">Edit Produk</h1>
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
        <h2>Make it even better! &#127978;</h2>
        <p>Perbarui informasi, foto, harga, dan pengaturan produk kamu.</p>
        <div class="banner-decoration">✿</div>
    </section>

    @if($errors->any())
        <div class="alert">
            <strong>Periksa kembali data produk kamu:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form
        action="{{ route('admin.products.update', $product->id) }}"
        method="POST"
        enctype="multipart/form-data"
    >

        @csrf
        @method('PUT')

        <section class="card">

            <div class="section-heading">
                <div class="section-icon">✿</div>
                <div>
                    <h2>Informasi Produk</h2>
                    <p>Perbarui detail utama produk.</p>
                </div>
            </div>

            <div class="form-grid">

                <div class="form-group full">
                    <label for="name">Nama Produk</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name', $product->name) }}"
                        required
                    >
                    @error('name') <div class="error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group full">
                    <label for="description">Deskripsi Produk</label>
                    <textarea
                        id="description"
                        name="description"
                    >{{ old('description', $product->description) }}</textarea>
                    @error('description') <div class="error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="category_id">Kategori Produk</label>
                    <select id="category_id" name="category_id" required>
                        <option value="">Pilih Kategori</option>
                        @foreach($categories as $category)
                            <option
                                value="{{ $category->id }}"
                                {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}
                            >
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
                        value="{{ old('price', $product->price) }}"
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
                        value="{{ old('stock', $product->stock) }}"
                        min="0"
                        required
                    >
                    @error('stock') <div class="error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="status">Status Produk</label>
                    <select id="status" name="status" required>
                        <option value="active" {{ old('status', $product->status) == 'active' ? 'selected' : '' }}>Aktif</option>
                        <option value="pending" {{ old('status', $product->status) == 'pending' ? 'selected' : '' }}>Menunggu</option>
                        <option value="rejected" {{ old('status', $product->status) == 'rejected' ? 'selected' : '' }}>Ditolak</option>
                    </select>
                    @error('status') <div class="error">{{ $message }}</div> @enderror
                </div>

            </div>

        </section>

        <section class="card">

            <div class="section-heading">
                <div class="section-icon">&#128230;</div>
                <div>
                    <h2>Foto Produk</h2>
                    <p>Atur foto utama dan galeri foto produk.</p>
                </div>
            </div>

            <label>Foto Utama Saat Ini</label>

            <div class="image-grid">
                @if($product->image)
                    <div class="image-card">
                        <span class="main-label">FOTO UTAMA</span>
                        <img src="{{ asset('storage/' . $product->image) }}" alt="Foto utama produk">
                        <small>Foto utama produk</small>
                    </div>
                @else
                    <p class="hint">Belum ada foto utama.</p>
                @endif
            </div>

            <div class="form-group">
                <label for="image">Ganti Foto Utama</label>
                <label for="image" class="upload-box">
                    <div class="upload-icon">📷</div>
                    <strong>Pilih foto utama baru</strong>
                    <span>JPG, PNG, WEBP · Maksimal 5 MB</span>
                </label>
                <input
                    type="file"
                    id="image"
                    name="image"
                    class="file-input"
                    accept="image/jpeg,image/png,image/webp"
                >
                <div id="main-preview" class="preview-grid"></div>
                @error('image') <div class="error">{{ $message }}</div> @enderror
                <p class="hint">Kosongkan jika tidak ingin mengganti foto utama.</p>
            </div>

            <div class="form-group">
                <label>Galeri Foto Saat Ini</label>

                <div class="image-grid">
                    @forelse($product->images as $galleryImage)
                        <div class="image-card">
                            <img
                                src="{{ asset('storage/' . $galleryImage->image) }}"
                                alt="Foto tambahan produk"
                            >
                            <small>Foto tambahan</small>

                            <label class="remove-row">
                                <input
                                    type="checkbox"
                                    name="remove_image_ids[]"
                                    value="{{ $galleryImage->id }}"
                                    class="remove-image-checkbox"
                                >
                                Hapus foto ini
                            </label>

                            <div class="remove-note">Foto ini akan dihapus saat disimpan.</div>
                        </div>
                    @empty
                        <p class="hint">Belum ada foto tambahan.</p>
                    @endforelse
                </div>
            </div>

            <div class="form-group">
                <label for="images">Tambah Foto Galeri</label>

                <label for="images" class="upload-box">
                    <div class="upload-icon">＋</div>
                    <strong>Pilih beberapa foto sekaligus</strong>
                    <span>JPG, PNG, WEBP · Maksimal 5 MB per foto</span>
                </label>

                <input
                    type="file"
                    id="images"
                    name="images[]"
                    class="file-input"
                    accept="image/jpeg,image/png,image/webp"
                    multiple
                >

                <div id="gallery-preview" class="preview-grid"></div>

                <p class="hint">
                    Maksimal 10 foto tambahan dalam satu kali unggah.
                </p>

                @error('images') <div class="error">{{ $message }}</div> @enderror
                @error('images.*') <div class="error">{{ $message }}</div> @enderror
            </div>

        </section>

        <section class="card">

            <div class="section-heading">
                <div class="section-icon">⚡</div>
                <div>
                    <h2>Pengaturan Flash Sale</h2>
                    <p>Atur harga promo dan tanggal berakhirnya.</p>
                </div>
            </div>

            <div class="flash-box">

                <div class="checkbox-row">
                    <input
                        type="checkbox"
                        id="is_flash_sale"
                        name="is_flash_sale"
                        value="1"
                        {{ old('is_flash_sale', $product->is_flash_sale) ? 'checked' : '' }}
                    >
                    <label for="is_flash_sale">Aktifkan Flash Sale produk ini</label>
                </div>

                <div id="flash-fields" class="flash-fields">

                    <div class="form-group">
                        <label for="sale_price">Harga Flash Sale (Rp)</label>
                        <input
                            type="number"
                            id="sale_price"
                            name="sale_price"
                            value="{{ old('sale_price', $product->sale_price) }}"
                            min="0"
                        >
                        @error('sale_price') <div class="error">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label for="flash_sale_ends_at">Tanggal Berakhir</label>
                        <input
                            type="datetime-local"
                            id="flash_sale_ends_at"
                            name="flash_sale_ends_at"
                            value="{{ old('flash_sale_ends_at', $product->flash_sale_ends_at ? \Carbon\Carbon::parse($product->flash_sale_ends_at)->format('Y-m-d\TH:i') : '') }}"
                        >
                        @error('flash_sale_ends_at') <div class="error">{{ $message }}</div> @enderror
                    </div>

                </div>

                <p class="hint">Harga Flash Sale harus lebih rendah dari harga normal.</p>

            </div>

        </section>

        <div class="actions">
            <a href="{{ route('admin.products.index') }}" class="btn btn-back">
                Kembali
            </a>

            <button type="submit" class="btn btn-save">
                Simpan Perubahan
            </button>
        </div>

    </form>

</main>

<script>
    // PREVIEW FOTO UTAMA
    const mainInput = document.getElementById('image');
    const mainPreview = document.getElementById('main-preview');

    mainInput.addEventListener('change', function () {
        mainPreview.innerHTML = '';

        if (this.files.length > 0) {
            const img = document.createElement('img');
            img.src = URL.createObjectURL(this.files[0]);
            mainPreview.appendChild(img);
        }
    });

    // PREVIEW FOTO GALERI
    const galleryInput = document.getElementById('images');
    const galleryPreview = document.getElementById('gallery-preview');

    galleryInput.addEventListener('change', function () {
        galleryPreview.innerHTML = '';

        Array.from(this.files).forEach(file => {
            if (!file.type.startsWith('image/')) return;

            const item = document.createElement('div');
            item.className = 'preview-item';

            const img = document.createElement('img');
            img.src = URL.createObjectURL(file);
            img.alt = 'Preview foto tambahan';

            const name = document.createElement('small');
            name.textContent = file.name;

            item.appendChild(img);
            item.appendChild(name);
            galleryPreview.appendChild(item);
        });
    });

    // TANDAI FOTO GALERI YANG AKAN DIHAPUS
    document.querySelectorAll('.remove-image-checkbox').forEach(checkbox => {
        checkbox.addEventListener('change', function () {
            const card = this.closest('.image-card');

            if (this.checked) {
                card.classList.add('marked-remove');
            } else {
                card.classList.remove('marked-remove');
            }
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
