
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seller Center - Downstairs</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --green: #5D7B3D;
            --pink: #E4568D;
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
            font-size: 29px;
            font-weight: 700;
            padding: 0 12px;
        }

        .brand small {
            display: block;
            font-size: 10px;
            letter-spacing: 3px;
            margin-top: 4px;
            opacity: .8;
        }

        .store-mini {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 27px 5px 5px;
            padding: 13px 10px;
            background: rgba(255,255,255,.13);
            border-radius: 13px;
        }

        .store-mini img,
        .store-mini-placeholder {
            width: 39px;
            height: 39px;
            border-radius: 50%;
            object-fit: cover;
            background: var(--yellow);
            color: var(--green);
            display: grid;
            place-items: center;
            font-weight: 800;
            flex-shrink: 0;
        }

        .store-mini-info {
            min-width: 0;
        }

        .store-mini strong {
            color: white;
            font-size: 11px;
            display: block;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .store-mini small {
            color: #DCE7D2;
            font-size: 9px;
        }

        .menu-label {
            color: #DCE7D2;
            font-size: 10px;
            letter-spacing: 2px;
            font-weight: 800;
            margin: 35px 12px 14px;
        }

        .menu a {
            display: flex;
            align-items: center;
            gap: 13px;
            color: #F0F4EA;
            padding: 13px 14px;
            border-radius: 12px;
            margin-bottom: 7px;
            font-size: 12px;
            font-weight: 600;
            transition: .2s;
        }

        .menu a:hover,
        .menu a.active {
            background: var(--pink);
            color: white;
        }

        .menu-icon {
            font-size: 17px;
            width: 22px;
            text-align: center;
        }

        .sidebar-bottom {
            margin-top: auto;
            padding-top: 20px;
        }

        .sidebar-bottom a,
        .sidebar-bottom button {
            display: block;
            width: 100%;
            color: white;
            background: transparent;
            border: none;
            text-align: left;
            padding: 12px 13px;
            font-family: inherit;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
        }

        .sidebar-bottom a:hover,
        .sidebar-bottom button:hover {
            color: var(--yellow);
        }

        /* MAIN */
        .main {
            margin-left: 250px;
            padding: 35px 45px 55px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 28px;
            gap: 20px;
        }

        .breadcrumb {
            color: var(--muted);
            font-size: 11px;
            margin-bottom: 7px;
        }

        .page-title {
            font-size: 32px;
            color: var(--green);
            font-weight: 800;
        }

        .seller-chip {
            display: flex;
            align-items: center;
            gap: 11px;
            background: white;
            border: 1px solid #EEE9DE;
            padding: 9px 15px 9px 9px;
            border-radius: 40px;
        }

        .seller-avatar {
            width: 37px;
            height: 37px;
            border-radius: 50%;
            background: var(--yellow);
            display: grid;
            place-items: center;
            font-weight: 800;
            color: var(--green);
        }

        .seller-chip strong {
            font-size: 11px;
            display: block;
        }

        .seller-chip small {
            color: var(--muted);
            font-size: 9px;
        }

        /* INTRO */
        .intro {
            background: var(--pink);
            border-radius: 22px;
            padding: 25px 30px;
            color: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 27px;
            gap: 20px;
        }

        .intro h2 {
            font-size: 23px;
            margin-bottom: 7px;
        }

        .intro p {
            font-size: 11px;
            line-height: 1.9;
            opacity: .95;
            max-width: 650px;
        }

        .intro-decoration {
            font-size: 55px;
            margin-right: 15px;
            flex-shrink: 0;
        }

        /* SECTION HEADING */
        .section-heading {
            margin-bottom: 17px;
        }

        .section-heading h2 {
            font-size: 19px;
            color: var(--green);
        }

        .section-heading p {
            color: var(--muted);
            font-size: 10px;
            margin-top: 5px;
        }

        /* STATISTICS */
        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-bottom: 28px;
        }

        .stat-card {
            padding: 20px;
            border-radius: 18px;
            min-height: 145px;
            transition: .2s;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(41,51,33,.09);
        }

        .stat-card:nth-child(1) {
            background: var(--blue);
        }

        .stat-card:nth-child(2) {
            background: #F7DCE5;
        }

        .stat-card:nth-child(3) {
            background: #DCE8D0;
        }

        .stat-card:nth-child(4) {
            background: #FBE7A8;
        }

        .stat-icon {
            font-size: 22px;
            margin-bottom: 12px;
        }

        .stat-card span {
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .3px;
        }

        .stat-card h3 {
            font-size: 27px;
            margin-top: 8px;
        }

        .stat-card small {
            font-size: 9px;
            color: #55594F;
            display: block;
            margin-top: 3px;
        }

        /* SIDEBAR CONTENT NAV */
        .section-menu {
            display: flex;
            gap: 8px;
            overflow-x: auto;
            margin-bottom: 27px;
            padding-bottom: 5px;
        }

        .section-menu a {
            background: white;
            border: 1px solid #EEE9DE;
            color: var(--green);
            padding: 11px 18px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
            transition: .2s;
        }

        .section-menu a:hover {
            background: var(--pink);
            border-color: var(--pink);
            color: white;
        }

        /* CONTENT */
        .content-card {
            background: white;
            border: 1px solid #EEE9DE;
            border-radius: 20px;
            padding: 25px;
            margin-bottom: 25px;
            scroll-margin-top: 25px;
        }

        .content-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
        }

        .content-heading h2 {
            font-size: 20px;
            color: var(--green);
        }

        .content-heading p {
            color: var(--muted);
            font-size: 10px;
            margin-top: 5px;
        }

        .card-tag {
            background: #F7DCE5;
            color: #B83D70;
            padding: 8px 13px;
            border-radius: 20px;
            font-size: 9px;
            font-weight: 800;
            white-space: nowrap;
        }

        /* MINI STATISTICS */
        .mini-stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 13px;
        }

        .mini-card {
            background: #F7F5ED;
            padding: 17px;
            border-radius: 13px;
        }

        .mini-card p {
            color: var(--muted);
            font-size: 10px;
        }

        .mini-card h3 {
            font-size: 19px;
            color: var(--green);
            margin-top: 8px;
            overflow-wrap: anywhere;
        }

        /* TABLE */
        .table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        th {
            text-align: left;
            padding: 14px 12px;
            background: #F7F5ED;
            color: #777B6F;
            font-size: 10px;
            letter-spacing: .4px;
            text-transform: uppercase;
        }

        th:first-child {
            border-radius: 9px 0 0 9px;
        }

        th:last-child {
            border-radius: 0 9px 9px 0;
        }

        td {
            padding: 15px 12px;
            border-bottom: 1px solid #F0EEE7;
            font-size: 11px;
            vertical-align: middle;
        }

        tr:last-child td {
            border-bottom: none;
        }

        .product-name,
        .order-number {
            color: var(--green);
            font-weight: 800;
        }

        .amount {
            font-weight: 800;
            white-space: nowrap;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 9px;
            font-weight: 800;
            white-space: nowrap;
            background: #FFF0C9;
            color: #9A711B;
        }

        .status-active {
            background: #E1F0DB;
            color: #4F793E;
        }

        .status-inactive {
            background: #F7DCE5;
            color: #B83D70;
        }

        .empty {
            text-align: center;
            padding: 38px 15px;
            color: var(--muted);
            font-size: 12px;
        }

        .empty-icon {
            font-size: 32px;
            margin-bottom: 10px;
        }

        /* HELP */
        .help-box {
            background: #E4F0FA;
            border-radius: 15px;
            padding: 20px;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .help-icon {
            width: 45px;
            height: 45px;
            border-radius: 13px;
            background: var(--blue);
            display: grid;
            place-items: center;
            font-size: 22px;
            flex-shrink: 0;
        }

        .help-box h3 {
            color: var(--green);
            font-size: 13px;
            margin-bottom: 4px;
        }

        .help-box p {
            color: #626B5A;
            font-size: 10px;
            line-height: 1.8;
        }

        .footer {
            text-align: center;
            color: var(--muted);
            font-size: 10px;
            padding: 20px 0;
        }

        /* RESPONSIVE */
        @media(max-width: 1200px) {
            .stats {
                grid-template-columns: repeat(2, 1fr);
            }

            .mini-stats {
                grid-template-columns: repeat(2, 1fr);
            }

            .main {
                padding: 30px 25px;
            }
        }

        @media(max-width: 750px) {
            .sidebar {
                position: static;
                width: 100%;
                height: auto;
                padding: 18px;
            }

            .brand {
                font-size: 24px;
            }

            .store-mini {
                margin-top: 15px;
            }

            .menu-label,
            .sidebar-bottom {
                display: none;
            }

            .menu {
                display: flex;
                overflow-x: auto;
                margin-top: 17px;
                gap: 5px;
            }

            .menu a {
                white-space: nowrap;
                margin: 0;
                padding: 10px;
            }

            .main {
                margin-left: 0;
                padding: 25px 16px;
            }

            .page-title {
                font-size: 26px;
            }

            .seller-chip {
                display: none;
            }

            .intro {
                padding: 22px;
            }

            .intro h2 {
                font-size: 19px;
            }

            .intro-decoration {
                font-size: 38px;
                margin: 0;
            }

            .stats {
                grid-template-columns: repeat(2, 1fr);
                gap: 12px;
            }

            .stat-card {
                padding: 16px;
                min-height: 130px;
            }

            .stat-card h3 {
                font-size: 22px;
            }

            .content-card {
                padding: 17px;
            }

            .content-heading h2 {
                font-size: 17px;
            }
        }

        @media(max-width: 420px) {
            .stats,
            .mini-stats {
                grid-template-columns: 1fr;
            }

            .topbar {
                margin-bottom: 22px;
            }

            .intro-decoration {
                display: none;
            }
        }
    </style>
</head>

<body>

<aside class="sidebar">

    <div class="brand">
        downstairs
        <small>SELLER CENTER</small>
    </div>

    <div class="store-mini">
        @if($reseller->store_logo)
            <img src="{{ asset('storage/' . $reseller->store_logo) }}" alt="Logo Toko">
        @else
            <div class="store-mini-placeholder">
                {{ strtoupper(substr($reseller->store_name ?: $reseller->name, 0, 1)) }}
            </div>
        @endif

        <div class="store-mini-info">
            <strong>{{ $reseller->store_name ?: $reseller->name }}</strong>
            <small>Seller Terverifikasi</small>
        </div>
    </div>

    <div class="menu-label">MENU UTAMA</div>

    <nav class="menu">
        <a href="#dashboard" class="active">
            <span class="menu-icon">&#127968;</span> Dashboard
        </a>

        <a href="#produk">
            <span class="menu-icon">&#128717;&#65039;</span> Produk
        </a>

        <a href="#pesanan">
            <span class="menu-icon">&#128450;&#65039;</span> Pesanan
        </a>

        <a href="#keuangan">
            <span class="menu-icon">&#128179;</span> Keuangan
        </a>

        <a href="#performa">
            <span class="menu-icon">↗</span> Performa Toko
        </a>

        <a href="#bantuan">
            <span class="menu-icon">?</span> Pusat Bantuan
        </a>
    </nav>

    <div class="sidebar-bottom">
        <a href="{{ route('home') }}">← Kembali ke Toko</a>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit">↪ Keluar</button>
        </form>
    </div>

</aside>

<main class="main" id="dashboard">

    <div class="topbar">
        <div>
            <div class="breadcrumb">Seller Center / Dashboard</div>
            <h1 class="page-title">Dashboard Seller</h1>
        </div>

        <div class="seller-chip">
            <div class="seller-avatar">
                {{ strtoupper(substr($reseller->name, 0, 1)) }}
            </div>

            <div>
                <strong>{{ $reseller->name }}</strong>
                <small>Seller Downstairs</small>
            </div>
        </div>
    </div>

    <section class="intro">
        <div>
            <h2>Welcome to Seller Center!</h2>
            <p>
                Halo, {{ $reseller->name }}! Selamat datang kembali.
                Kelola produk, pantau pesanan, dan lihat perkembangan tokomu
                melalui Seller Center Downstairs.
            </p>
        </div>

        <div class="intro-decoration">✿</div>
    </section>

    <div class="section-heading">
        <h2>Ringkasan Pesanan</h2>
        <p>Pantau aktivitas pesanan tokomu.</p>
    </div>

    <section class="stats">

        <div class="stat-card">
            <div class="stat-icon">&#128717;&#65039;</div>
            <span>PERLU DIKIRIM</span>
            <h3>{{ number_format($needToShip) }}</h3>
            <small>Pesanan menunggu pengiriman</small>
        </div>

        <div class="stat-card">
            <div class="stat-icon">×</div>
            <span>PEMBATALAN</span>
            <h3>{{ number_format($cancelledOrders) }}</h3>
            <small>Total pesanan dibatalkan</small>
        </div>

        <div class="stat-card">
            <div class="stat-icon">↩</div>
            <span>PENGEMBALIAN</span>
            <h3>{{ number_format($returnOrders) }}</h3>
            <small>Data pengembalian</small>
        </div>

        <div class="stat-card">
            <div class="stat-icon">★</div>
            <span>PENILAIAN</span>
            <h3>{{ number_format($totalReviews) }}</h3>
            <small>Total penilaian produk</small>
        </div>

    </section>

    <nav class="section-menu">
        <a href="#produk">Produk</a>
        <a href="#pesanan">Pesanan</a>
        <a href="#keuangan">Keuangan</a>
        <a href="#performa">Performa Toko</a>
        <a href="#bantuan">Pusat Bantuan</a>
    </nav>

    <!-- PERFORMA TOKO -->
    <section class="content-card" id="performa">

        <div class="content-heading">
            <div>
                <h2>Performa Toko</h2>
                <p>Lihat ringkasan perkembangan tokomu.</p>
            </div>

            <span class="card-tag">STORE PERFORMANCE</span>
        </div>

        <div class="mini-stats">
            <div class="mini-card">
                <p>Total Produk Dijual</p>
                <h3>{{ number_format($totalProducts) }}</h3>
            </div>

            <div class="mini-card">
                <p>Produk Aktif</p>
                <h3>{{ number_format($activeProducts) }}</h3>
            </div>

            <div class="mini-card">
                <p>Total Pesanan</p>
                <h3>{{ number_format($totalOrders) }}</h3>
            </div>

            <div class="mini-card">
                <p>Total Pendapatan</p>
                <h3>Rp{{ number_format((float) $totalRevenue, 0, ',', '.') }}</h3>
            </div>
        </div>

    </section>

    <!-- KEUANGAN -->
    <section class="content-card" id="keuangan">

        <div class="content-heading">
            <div>
                <h2>Keuangan Toko</h2>
                <p>Ringkasan pendapatan dan komisi penjualan.</p>
            </div>

            <span class="card-tag">FINANCE</span>
        </div>

        <div class="mini-stats">
            <div class="mini-card">
                <p>Total Pendapatan</p>
                <h3>Rp{{ number_format((float) $totalRevenue, 0, ',', '.') }}</h3>
            </div>

            <div class="mini-card">
                <p>Pendapatan Sudah Dibayar</p>
                <h3>Rp{{ number_format((float) $paidRevenue, 0, ',', '.') }}</h3>
            </div>

            <div class="mini-card">
                <p>Komisi Downstairs</p>
                <h3>Rp{{ number_format((float) $totalCommission, 0, ',', '.') }}</h3>
            </div>

            <div class="mini-card">
                <p>Komisi Platform</p>
                <h3>10%</h3>
            </div>
        </div>

    </section>

    <!-- PESANAN -->
    <section class="content-card" id="pesanan">

        <div class="content-heading">
            <div>
                <h2>Pesanan Terbaru</h2>
                <p>Daftar pesanan dari pelanggan tokomu.</p>
            </div>

            <span class="card-tag">ORDERS</span>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Nomor Pesanan</th>
                        <th>Nama Produk</th>
                        <th>Pelanggan</th>
                        <th>Jumlah</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($recentOrders as $item)
                        <tr>
                            <td>
                                <span class="order-number">
                                    {{ $item->order?->order_number ?? '-' }}
                                </span>
                            </td>

                            <td>{{ $item->product_name }}</td>

                            <td>{{ $item->order?->user?->name ?? '-' }}</td>

                            <td>{{ $item->quantity }}</td>

                            <td>
                                <span class="amount">
                                    Rp{{ number_format((float) $item->subtotal, 0, ',', '.') }}
                                </span>
                            </td>

                            <td>
                                <span class="status">
                                    {{ ucfirst(str_replace('_', ' ', $item->order?->status ?? 'Tidak diketahui')) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="empty">
                                    <div class="empty-icon">&#128450;&#65039;</div>
                                    Belum ada pesanan untuk tokomu.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </section>

    <!-- PRODUK -->
    <section class="content-card" id="produk">

        <div class="content-heading">
            <div>
                <h2>Produk yang Dijual</h2>
                <p>Daftar produk yang tersedia di tokomu.</p>
            </div>

            <span class="card-tag">MY PRODUCTS</span>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Produk</th>
                        <th>Harga Jual</th>
                        <th>Diskon</th>
                        <th>Harga Setelah Diskon</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($recentProducts as $index => $sellerProduct)
                        <tr>
                            <td>{{ $index + 1 }}</td>

                            <td>
                                <span class="product-name">
                                    {{ $sellerProduct->product?->name ?? 'Produk tidak tersedia' }}
                                </span>
                            </td>

                            <td>
                                Rp{{ number_format((float) $sellerProduct->selling_price, 0, ',', '.') }}
                            </td>

                            <td>
                                {{ number_format((float) $sellerProduct->discount_percent, 0) }}%
                            </td>

                            <td>
                                <span class="amount">
                                    Rp{{ number_format((float) $sellerProduct->final_price, 0, ',', '.') }}
                                </span>
                            </td>

                            <td>
                                @if($sellerProduct->is_active)
                                    <span class="status status-active">Aktif</span>
                                @else
                                    <span class="status status-inactive">Tidak Aktif</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="empty">
                                    <div class="empty-icon">&#128717;&#65039;</div>
                                    Kamu belum memiliki produk yang dijual.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </section>

    <!-- PUSAT BANTUAN -->
    <section class="content-card" id="bantuan">

        <div class="content-heading">
            <div>
                <h2>Pusat Bantuan</h2>
                <p>Bantuan dan informasi untuk Seller Downstairs.</p>
            </div>

            <span class="card-tag">HELP CENTER</span>
        </div>

        <div class="help-box">
            <div class="help-icon">?</div>

            <div>
                <h3>Butuh bantuan mengelola toko?</h3>
                <p>
                    Pusat Bantuan Downstairs akan menjadi tempat untuk menemukan
                    panduan, informasi, dan bantuan seputar aktivitas penjualan.
                </p>
            </div>
        </div>

    </section>

    <footer class="footer">
        © {{ date('Y') }} Downstairs. Made with love for your home.
    </footer>

</main>

</body>
</html>
