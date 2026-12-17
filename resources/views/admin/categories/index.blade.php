
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kategori | Downstairs</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --green: #5D7B3D;
            --green-dark: #435D2C;
            --pink: #E4568B;
            --blue: #A7C7E4;
            --yellow: #F6C94D;
            --soft-pink: #F29BB9;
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
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 25px;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .page-header::after {
            content: "✿";
            position: absolute;
            right: 185px;
            top: -45px;
            font-size: 160px;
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

        .btn-add {
            position: relative;
            z-index: 1;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 13px 19px;
            background: white;
            color: var(--pink);
            border-radius: 10px;
            text-decoration: none;
            font-size: 12px;
            font-weight: 800;
            white-space: nowrap;
            transition: .2s ease;
        }

        .btn-add:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(0,0,0,.1);
        }

        /* STATISTICS */
        .stats {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 25px;
        }

        .stat-card {
            background: white;
            border-radius: 17px;
            padding: 22px 24px;
            box-shadow: var(--shadow);
            display: flex;
            align-items: center;
            gap: 17px;
            border: 1px solid rgba(0,0,0,.02);
        }

        .stat-icon {
            width: 53px;
            height: 53px;
            border-radius: 15px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 23px;
            flex-shrink: 0;
        }

        .stat-icon.blue {
            background: #EAF3FA;
        }

        .stat-icon.yellow {
            background: #FFF7D9;
        }

        .stat-info p {
            font-size: 11px;
            color: var(--muted);
            font-weight: 600;
            margin-bottom: 5px;
        }

        .stat-info h2 {
            font-family: 'Poppins', sans-serif;
            font-size: 27px;
            color: var(--dark);
        }

        /* CONTENT */
        .content-card {
            background: white;
            border-radius: 18px;
            padding: 25px;
            box-shadow: var(--shadow);
        }

        .content-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 22px;
        }

        .content-heading h3 {
            font-family: 'Poppins', sans-serif;
            font-size: 20px;
        }

        .content-heading p {
            color: var(--muted);
            font-size: 11px;
            margin-top: 5px;
        }

        .total-label {
            background: #F1F5EB;
            color: var(--green);
            padding: 8px 12px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 800;
            white-space: nowrap;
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
            background: #EAF5E7;
            color: #39713B;
            border: 1px solid #D5EBD0;
        }

        .alert.error {
            background: #FCE9EE;
            color: #B43C55;
            border: 1px solid #F5D3DD;
        }

        /* TABLE */
        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
        }

        thead th {
            background: #F7F8F2;
            color: #73786B;
            text-align: left;
            padding: 15px 13px;
            font-size: 10px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .5px;
            white-space: nowrap;
        }

        thead th:first-child {
            border-radius: 9px 0 0 9px;
        }

        thead th:last-child {
            border-radius: 0 9px 9px 0;
        }

        tbody td {
            padding: 15px 13px;
            border-bottom: 1px solid #F0F0E9;
            font-size: 11px;
            vertical-align: middle;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        tbody tr:hover {
            background: #FFFCF7;
        }

        .number-cell {
            color: var(--muted);
            font-weight: 700;
        }

        .category-image {
            width: 58px;
            height: 52px;
            object-fit: cover;
            border-radius: 10px;
            background: #F5F3EC;
            display: block;
        }

        .no-image {
            width: 58px;
            height: 52px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #F5F3EC;
            border-radius: 10px;
            color: var(--muted);
            font-size: 9px;
            font-weight: 700;
        }

        .category-name {
            color: var(--dark);
            font-weight: 800;
            font-size: 12px;
        }

        .slug-text {
            color: var(--muted);
            font-size: 10px;
        }

        .product-count {
            display: inline-block;
            background: #EDF4FA;
            color: #527B9D;
            padding: 7px 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 800;
            white-space: nowrap;
        }

        .status-badge {
            display: inline-block;
            padding: 7px 11px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 800;
        }

        .status-badge.active {
            background: #EAF5E7;
            color: #39713B;
        }

        .status-badge.inactive {
            background: #FCE9EE;
            color: #B43C55;
        }

        .actions {
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .btn-edit,
        .btn-delete {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: none;
            padding: 8px 12px;
            border-radius: 8px;
            font-family: inherit;
            font-size: 10px;
            font-weight: 800;
            cursor: pointer;
            text-decoration: none;
            transition: .2s ease;
            white-space: nowrap;
        }

        .btn-edit {
            background: #EAF3FA;
            color: #416B8D;
        }

        .btn-edit:hover {
            background: var(--blue);
            color: #263B50;
        }

        .btn-delete {
            background: #FCE9EE;
            color: #B43C55;
        }

        .btn-delete:hover {
            background: #F6C8D5;
        }

        .delete-form {
            margin: 0;
        }

        .empty {
            text-align: center;
            padding: 45px 20px !important;
            color: var(--muted);
        }

        .empty-icon {
            display: block;
            font-size: 30px;
            margin-bottom: 10px;
        }

        .pagination {
            margin-top: 22px;
        }

        .pagination nav {
            display: flex;
            justify-content: center;
        }

        .pagination svg {
            width: 17px;
            height: 17px;
        }

        /* MOBILE */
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

        @media (max-width: 1000px) {
            .main {
                padding: 28px 25px;
            }
        }

        @media (max-width: 768px) {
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
                padding: 22px 17px;
            }

            .mobile-menu-btn {
                display: inline-flex;
                align-items: center;
                justify-content: center;
            }

            .topbar {
                gap: 12px;
            }

            .page-header {
                padding: 24px;
            }

            .page-header::after {
                right: 80px;
            }
        }

        @media (max-width: 550px) {
            .stats {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .page-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .header-text h1 {
                font-size: 24px;
            }

            .page-header::after {
                right: 10px;
                font-size: 120px;
            }

            .content-card {
                padding: 17px 13px;
            }

            .content-heading h3 {
                font-size: 18px;
            }

            .admin-label {
                font-size: 9px;
                padding: 8px 10px;
            }

            .breadcrumb {
                font-size: 10px;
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
                Dashboard / <span>Kategori</span>
            </div>
        </div>

        <div class="admin-label">
            ✦ ADMIN PANEL
        </div>
    </div>

    <section class="page-header">
        <div class="header-text">
            <small>PRODUCT MANAGEMENT</small>
            <h1>Kelola Kategori Produk</h1>
            <p>Atur dan kelola kategori produk yang tersedia di Downstairs.</p>
        </div>

        <a href="{{ route('admin.categories.create') }}" class="btn-add">
            <span>＋</span> Tambah Kategori
        </a>
    </section>

    <section class="stats">

        <div class="stat-card">
            <div class="stat-icon blue">▦</div>
            <div class="stat-info">
                <p>Total Kategori</p>
                <h2>{{ \App\Models\Category::count() }}</h2>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon yellow">&#128717;&#65039;</div>
            <div class="stat-info">
                <p>Total Produk</p>
                <h2>{{ \App\Models\Product::count() }}</h2>
            </div>
        </div>

    </section>

    <section class="content-card">

        <div class="content-heading">
            <div>
                <h3>Daftar Kategori</h3>
                <p>Daftar seluruh kategori produk Downstairs.</p>
            </div>

            <div class="total-label">
                {{ $categories->total() }} KATEGORI
            </div>
        </div>

        @if(session('success'))
            <div class="alert success">
                ✓ {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert error">
                ! {{ session('error') }}
            </div>
        @endif

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Gambar</th>
                        <th>Nama Kategori</th>
                        <th>Slug</th>
                        <th>Jumlah Produk</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($categories as $index => $category)
                        <tr>
                            <td class="number-cell">
                                {{ $categories->firstItem() + $index }}
                            </td>

                            <td>
                                @if($category->image)
                                    <img
                                        src="{{ asset('storage/' . $category->image) }}"
                                        class="category-image"
                                        alt="{{ $category->name }}"
                                    >
                                @else
                                    <div class="no-image">No Image</div>
                                @endif
                            </td>

                            <td>
                                <span class="category-name">
                                    {{ $category->name }}
                                </span>
                            </td>

                            <td>
                                <span class="slug-text">
                                    {{ $category->slug }}
                                </span>
                            </td>

                            <td>
                                <span class="product-count">
                                    {{ $category->products_count }} Produk
                                </span>
                            </td>

                            <td>
                                @if($category->is_active)
                                    <span class="status-badge active">Aktif</span>
                                @else
                                    <span class="status-badge inactive">Nonaktif</span>
                                @endif
                            </td>

                            <td>
                                <div class="actions">
                                    <a
                                        href="{{ route('admin.categories.edit', $category->id) }}"
                                        class="btn-edit"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('admin.categories.destroy', $category->id) }}"
                                        method="POST"
                                        class="delete-form"
                                        onsubmit="return confirm('Yakin ingin menghapus kategori ini?')"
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
                            <td colspan="7" class="empty">
                                <span class="empty-icon">▦</span>
                                <strong>Belum Ada Kategori</strong>
                                <p style="margin-top:6px; font-size:11px;">
                                    Silakan tambahkan kategori produk terlebih dahulu.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">
            {{ $categories->links() }}
        </div>

    </section>

</main>

<script>
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('show');
        document.getElementById('sidebarOverlay').classList.toggle('show');
    }
</script>

</body>
</html>
