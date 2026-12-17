
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Produk - Downstairs</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --green: #5D7B3D;
            --pink: #E4568B;
            --blue: #A7C7E4;
            --soft-pink: #F29BB9;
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
            position: fixed;
            width: 250px;
            height: 100vh;
            background: var(--green);
            padding: 30px 20px;
            display: flex;
            flex-direction: column;
            z-index: 10;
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
            width: 32px;
            height: 32px;
            min-width: 32px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            font-size: 19px;
            line-height: 1;
            text-align: center;
            background: rgba(255, 255, 255, 0.15);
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
            box-shadow: 0 3px 15px rgba(41,51,33,.05);
        }

        .admin-avatar {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            background: var(--yellow);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
        }

        .admin-name {
            font-size: 11px;
            font-weight: 800;
        }

        .admin-role {
            font-size: 9px;
            color: var(--muted);
        }

        /* INTRO */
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
            position: relative;
            z-index: 1;
        }

        .intro-banner p {
            font-size: 12px;
            opacity: .9;
            position: relative;
            z-index: 1;
        }

        .banner-decoration {
            position: absolute;
            right: 35px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 60px;
            opacity: .25;
        }

        /* STATS */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-bottom: 25px;
        }

        .stat-card {
            padding: 20px;
            border-radius: 18px;
            min-height: 125px;
        }

        .stat-card.blue {
            background: var(--blue);
        }

        .stat-card.pink {
            background: #F7DCE5;
        }

        .stat-card.yellow {
            background: #FBE7A8;
        }

        .stat-card.green {
            background: #DCE8D0;
        }

        .stat-label {
            font-size: 10px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .7px;
            opacity: .75;
        }

        .stat-number {
            font-size: 29px;
            font-weight: 800;
            margin: 8px 0 3px;
        }

        .stat-note {
            font-size: 10px;
            opacity: .7;
        }

        /* ALERT */
        .alert {
            padding: 13px 16px;
            border-radius: 11px;
            margin-bottom: 18px;
            font-size: 12px;
            font-weight: 600;
        }

        .alert.success {
            background: #E4F2E1;
            color: #416B3B;
            border: 1px solid #CDE5C8;
        }

        .alert.error {
            background: #FCE1E5;
            color: #B43C55;
            border: 1px solid #F4C6D0;
        }

        /* CONTENT CARD */
        .content-card {
            background: white;
            border: 1px solid #EEE9DE;
            border-radius: 20px;
            padding: 25px;
            margin-bottom: 22px;
        }

        .content-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        .content-heading h2 {
            font-family: 'Poppins', sans-serif;
            font-size: 22px;
            color: var(--green);
        }

        .content-heading p {
            color: var(--muted);
            font-size: 11px;
            margin-top: 4px;
        }

        .btn-add {
            background: var(--pink);
            color: white;
            padding: 11px 17px;
            border-radius: 10px;
            font-size: 11px;
            font-weight: 800;
            transition: .2s;
        }

        .btn-add:hover {
            background: var(--green);
        }

        /* FILTER */
        .filter-form {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        .filter-form input,
        .filter-form select {
            padding: 11px 13px;
            border: 1px solid #E8E5DC;
            border-radius: 9px;
            font-family: inherit;
            font-size: 11px;
            color: var(--dark);
            background: white;
            outline: none;
        }

        .filter-form input:focus,
        .filter-form select:focus {
            border-color: var(--pink);
        }

        .filter-form input {
            flex: 1;
            min-width: 200px;
        }

        .filter-form select {
            min-width: 155px;
        }

        .btn-filter,
        .btn-reset {
            border: none;
            padding: 11px 19px;
            border-radius: 9px;
            font-family: inherit;
            font-size: 11px;
            font-weight: 800;
            cursor: pointer;
        }

        .btn-filter {
            background: var(--pink);
            color: white;
        }

        .btn-reset {
            background: #E5EBDD;
            color: var(--green);
        }

        /* TABLE */
        .table-wrap {
            width: 100%;
            overflow-x: auto;
            border: 1px solid #EEE9DE;
            border-radius: 13px;
        }

        .product-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1050px;
        }

        .product-table th {
            background: #F7F5ED;
            color: #777B6D;
            padding: 14px 12px;
            text-align: left;
            font-size: 10px;
            font-weight: 800;
            white-space: nowrap;
        }

        .product-table td {
            padding: 13px 12px;
            border-bottom: 1px solid #F0EEE7;
            font-size: 10px;
            vertical-align: middle;
        }

        .product-table tbody tr:hover {
            background: #FFFEFA;
        }

        .product-info {
            display: flex;
            align-items: center;
            gap: 11px;
            min-width: 190px;
        }

        .product-info img {
            width: 45px;
            height: 45px;
            object-fit: cover;
            border-radius: 10px;
            background: #F7F5EC;
            flex-shrink: 0;
        }

        .product-name {
            font-size: 11px;
            font-weight: 800;
            color: var(--dark);
        }

        .product-description {
            color: var(--muted);
            font-size: 9px;
            margin-top: 4px;
            max-width: 170px;
            line-height: 1.5;
        }

        .price-sale {
            color: #D45C28;
            font-size: 9px;
            margin-top: 4px;
            display: block;
        }

        .badge {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 9px;
            font-weight: 800;
            white-space: nowrap;
        }

        .status-active {
            background: #E4F2E1;
            color: #416B3B;
        }

        .status-pending {
            background: #FFF1CE;
            color: #9B751B;
        }

        .status-rejected {
            background: #FCE1E5;
            color: #B43C55;
        }

        .flash-label {
            display: inline-block;
            color: #D45C28;
            background: #FFF0E5;
            padding: 6px 9px;
            border-radius: 20px;
            font-size: 9px;
            font-weight: 800;
            white-space: nowrap;
        }

        .actions {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .btn-edit,
        .btn-delete {
            padding: 7px 10px;
            border: none;
            border-radius: 7px;
            font-family: inherit;
            font-size: 9px;
            font-weight: 800;
            cursor: pointer;
            white-space: nowrap;
        }

        .btn-edit {
            background: #E6F0F8;
            color: #37698D;
        }

        .btn-delete {
            background: #FCE1E5;
            color: #B43C55;
        }

        .empty {
            text-align: center;
            padding: 40px 15px !important;
            color: var(--muted);
            font-size: 11px !important;
        }

        /* PAGINATION */
        .pagination {
            margin-top: 20px;
        }

        .pagination nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .pagination nav div:last-child {
            display: flex;
            gap: 5px;
        }

        .pagination span,
        .pagination a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 32px;
            height: 32px;
            padding: 0 10px;
            border-radius: 8px;
            font-size: 10px;
            font-weight: 700;
        }

        .pagination a {
            background: #F5F3EB;
            color: var(--green);
        }

        .pagination span[aria-current="page"] span {
            background: var(--green);
            color: white;
        }

        .pagination span[aria-disabled="true"] span {
            background: #F5F3EB;
            color: #B5B5AC;
        }

        /* RESPONSIVE */
        @media(max-width: 1100px) {
            .main-content {
                padding: 30px 25px;
            }

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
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
            .sidebar-menu a .menu-text,
            .logout-link .menu-text {
                display: none;
            }

            .sidebar-menu a,
            .logout-link {
                justify-content: center;
                padding: 14px 8px;
            }

            .menu-icon {
                font-size: 18px;
            }

            .main-content {
                margin-left: 75px;
                padding: 25px 18px;
            }

            .page-title {
                font-size: 27px;
            }
        }

        @media(max-width: 480px) {
            .stats-grid {
                grid-template-columns: 1fr 1fr;
                gap: 10px;
            }

            .stat-card {
                padding: 15px;
                min-height: 110px;
            }

            .stat-number {
                font-size: 23px;
            }

            .content-card {
                padding: 16px;
            }

            .intro-banner {
                padding: 22px;
            }

            .intro-banner h2 {
                font-size: 21px;
            }

            .banner-decoration {
                right: 15px;
                font-size: 42px;
            }

            .topbar {
                align-items: flex-start;
            }

            .admin-chip {
                padding: 6px;
            }

            .admin-chip > div:last-child {
                display: none;
            }

            .filter-form {
                flex-direction: column;
            }

            .filter-form input,
            .filter-form select,
            .filter-form button,
            .filter-form a {
                width: 100%;
            }
        }
    
        .logout-link .menu-icon {
            font-size: 25px;
        }
</style>
</head>

<body>

<aside class="sidebar">

    <div class="brand">
        downstairs
        <small>ADMIN SPACE</small>
    </div>

    <div class="menu-label">MENU UTAMA</div>

<nav class="sidebar-menu">

    <a href="{{ route('admin.dashboard') }}"
       class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <span class="menu-icon">&#127968;</span>
        <span class="menu-text">Dashboard</span>
    </a>

    <a href="{{ route('admin.users.index') }}"
       class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
        <span class="menu-icon">&#128101;</span>
        <span class="menu-text">Kelola Pengguna</span>
    </a>

    <a href="{{ route('admin.resellers.index') }}"
       class="{{ request()->routeIs('admin.resellers.*') ? 'active' : '' }}">
        <span class="menu-icon">&#127978;</span>
        <span class="menu-text">Verifikasi Seller</span>
    </a>

    <a href="{{ route('admin.products.index') }}"
       class="{{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
        <span class="menu-icon">&#128230;</span>
        <span class="menu-text">Kelola Produk</span>
    </a>

    <a href="{{ route('admin.categories.index') }}"
       class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
        <span class="menu-icon">&#128450;&#65039;</span>
        <span class="menu-text">Kategori</span>
    </a>

    <a href="{{ route('admin.orders.index') }}"
       class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
        <span class="menu-icon">&#128717;&#65039;</span>
        <span class="menu-text">Kelola Pesanan</span>
    </a>

    <a href="{{ route('admin.payments.index') }}"
       class="{{ request()->routeIs('admin.payments.*') ? 'active' : '' }}">
        <span class="menu-icon">&#128179;</span>
        <span class="menu-text">Pembayaran</span>
    </a>

    <a href="{{ route('admin.commissions.index') }}"
       class="{{ request()->routeIs('admin.commissions.*') ? 'active' : '' }}">
        <span class="menu-icon">&#128176;</span>
        <span class="menu-text">Komisi</span>
    </a>

</nav>


    <div class="sidebar-bottom">
        <a href="{{ route('logout') }}" class="logout-link"
           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            <span class="menu-icon" style="width:48px;height:48px;min-width:48px;font-size:40px;background:transparent;">&#128682;</span>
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
            <div class="breadcrumb">Admin / Produk / Kelola Produk</div>
            <h1 class="page-title">Kelola Produk</h1>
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
        <h2>Make every product shine! &#127978;</h2>
        <p>Atur dan pantau seluruh produk yang tersedia di toko Downstairs.</p>
        <div class="banner-decoration">✿</div>
    </section>

    {{-- STATISTIK --}}
    <section class="stats-grid">

        <div class="stat-card blue">
            <div class="stat-label">Total Produk</div>
            <div class="stat-number">{{ number_format($products->total()) }}</div>
            <div class="stat-note">Seluruh produk terdaftar</div>
        </div>

        <div class="stat-card pink">
            <div class="stat-label">Produk Aktif</div>
            <div class="stat-number">
                {{ number_format($products->getCollection()->where('status', 'active')->count()) }}
            </div>
            <div class="stat-note">Aktif pada halaman ini</div>
        </div>

        <div class="stat-card yellow">
            <div class="stat-label">Menunggu</div>
            <div class="stat-number">
                {{ number_format($products->getCollection()->where('status', 'pending')->count()) }}
            </div>
            <div class="stat-note">Menunggu verifikasi pada halaman ini</div>
        </div>

        <div class="stat-card green">
            <div class="stat-label">Flash Sale</div>
            <div class="stat-number">
                {{ number_format($products->getCollection()->where('is_flash_sale', 1)->count()) }}
            </div>
            <div class="stat-note">Produk flash sale pada halaman ini</div>
        </div>

    </section>

    @if(session('success'))
        <div class="alert success">
            ✓ {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert error">
            {{ session('error') }}
        </div>
    @endif

    {{-- DAFTAR PRODUK --}}
    <section class="content-card">

        <div class="content-heading">
            <div>
                <h2>Daftar Produk</h2>
                <p>Kelola informasi, harga, stok, dan status produk toko.</p>
            </div>

            <a href="{{ route('admin.products.create') }}" class="btn-add">
                + Tambah Produk
            </a>
        </div>

        <form action="{{ route('admin.products.index') }}" method="GET" class="filter-form">

            <input
                type="text"
                name="search"
                placeholder="Cari nama atau deskripsi produk..."
                value="{{ request('search') }}"
            >

            <select name="status">
                <option value="">Semua Status</option>
                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>
                    Aktif
                </option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>
                    Menunggu
                </option>
                <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>
                    Ditolak
                </option>
            </select>

            <button type="submit" class="btn-filter">Cari</button>

            <a href="{{ route('admin.products.index') }}" class="btn-reset">Reset</a>

        </form>

        <div class="table-wrap">

            <table class="product-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Produk</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Penjual</th>
                        <th>Status</th>
                        <th>Flash Sale</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($products as $product)

                        <tr>

                            <td>{{ $products->firstItem() + $loop->index }}</td>

                            <td>
                                <div class="product-info">

                                    @if($product->image)
                                        <img
                                            src="{{ asset('storage/' . $product->image) }}"
                                            alt="{{ $product->name }}"
                                        >
                                    @else
                                        <img
                                            src="https://placehold.co/100x100/F7F5EC/442215?text=No+Image"
                                            alt="Tidak ada gambar"
                                        >
                                    @endif

                                    <div>
                                        <div class="product-name">{{ $product->name }}</div>

                                        <div class="product-description">
                                            {{ Str::limit($product->description, 45) }}
                                        </div>
                                    </div>

                                </div>
                            </td>

                            <td>{{ $product->category->name ?? '-' }}</td>

                            <td>
                                <strong>Rp{{ number_format($product->price, 0, ',', '.') }}</strong>

                                @if($product->sale_price)
                                    <span class="price-sale">
                                        Sale: Rp{{ number_format($product->sale_price, 0, ',', '.') }}
                                    </span>
                                @endif
                            </td>

                            <td>{{ $product->stock }}</td>

                            <td>{{ $product->seller->name ?? 'Downstairs' }}</td>

                            <td>
                                @if($product->status == 'active')
                                    <span class="badge status-active">Aktif</span>
                                @elseif($product->status == 'pending')
                                    <span class="badge status-pending">Menunggu</span>
                                @else
                                    <span class="badge status-rejected">Ditolak</span>
                                @endif
                            </td>

                            <td>
                                @if($product->is_flash_sale)
                                    <span class="flash-label">⚡ Flash Sale</span>
                                @else
                                    -
                                @endif
                            </td>

                            <td>
                                <div class="actions">

                                    <a
                                        href="{{ route('admin.products.edit', $product->id) }}"
                                        class="btn-edit"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('admin.products.destroy', $product->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus produk ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn-delete">
                                            Hapus
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="9" class="empty">
                                Belum ada produk yang tersedia.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="pagination">
            {{ $products->withQueryString()->links() }}
        </div>

    </section>

</main>

</body>
</html>
