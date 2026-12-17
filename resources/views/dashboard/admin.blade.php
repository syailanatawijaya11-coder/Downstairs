<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Downstairs</title>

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

        .menu a {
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

        .menu a:hover,
        .menu a.active {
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
}

.menu a:nth-child(1) .menu-icon { background: #FCE5ED; }
.menu a:nth-child(2) .menu-icon { background: #E5F0DC; }
.menu a:nth-child(3) .menu-icon { background: #E5EFF9; }
.menu a:nth-child(4) .menu-icon { background: #FFF0D1; }
.menu a:nth-child(5) .menu-icon { background: #FCE5ED; }
.menu a:nth-child(6) .menu-icon { background: #E5EFF9; }
.menu a:nth-child(7) .menu-icon { background: #E5F0DC; }
.menu a:nth-child(8) .menu-icon { background: #FFF0D1; }

        .sidebar-bottom {
            margin-top: auto;
            padding-top: 25px;
        }

        .sidebar-bottom button {
            width: 100%;
            color: white;
            background: transparent;
            border: none;
            text-align: left;
            padding: 13px;
            font-family: inherit;
            font-size: 13px;
            cursor: pointer;
        }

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
            margin-bottom: 32px;
            gap: 20px;
        }

        .breadcrumb {
            color: var(--muted);
            font-size: 12px;
            margin-bottom: 8px;
        }

        .page-title {
            font-family: 'Poppins', sans-serif;
            font-size: 34px;
            color: var(--green);
        }

        .admin-chip {
            display: flex;
            align-items: center;
            gap: 11px;
            background: white;
            border: 1px solid #EEE9DE;
            padding: 9px 15px 9px 9px;
            border-radius: 40px;
        }

        .admin-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: var(--yellow);
            display: grid;
            place-items: center;
            font-weight: 800;
            color: var(--green);
        }

        .admin-chip strong {
            font-size: 12px;
        }

        .admin-chip small {
            display: block;
            color: var(--muted);
            font-size: 10px;
            margin-top: 2px;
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
            margin-bottom: 25px;
            gap: 20px;
        }

        .intro h2 {
            font-family: 'Poppins', sans-serif;
            font-size: 25px;
            margin-bottom: 7px;
        }

        .intro p {
            font-size: 12px;
            line-height: 1.8;
            opacity: .95;
        }

        .intro-decoration {
            font-size: 60px;
            margin-right: 20px;
            flex-shrink: 0;
        }

        /* STATISTICS */
        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin-bottom: 28px;
        }

        .stat-card {
            padding: 22px;
            border-radius: 18px;
            min-height: 135px;
            transition: .2s;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(41, 51, 33, .09);
        }

        .stat-card:nth-child(1) {
            background: var(--blue);
        }

        .stat-card:nth-child(2) {
            background: #DCE8D0;
        }

        .stat-card:nth-child(3) {
            background: #FBE7A8;
        }

        .stat-card:nth-child(4) {
            background: #F7DCE5;
        }

        .stat-card:nth-child(5) {
            background: #DCE8D0;
        }

        .stat-card:nth-child(6) {
            background: #E4F0FA;
        }

        .stat-card span {
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .4px;
        }

        .stat-card h3 {
            font-size: 25px;
            margin-top: 13px;
            overflow-wrap: anywhere;
        }

        .stat-card small {
            font-size: 10px;
            color: #55594F;
            display: block;
            margin-top: 5px;
        }

        /* CONTENT */
        .content-card {
            background: white;
            border: 1px solid #EEE9DE;
            border-radius: 20px;
            padding: 25px;
            margin-bottom: 25px;
        }

        .content-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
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
            letter-spacing: .5px;
            text-transform: uppercase;
        }

        th:first-child {
            border-radius: 9px 0 0 9px;
        }

        th:last-child {
            border-radius: 0 9px 9px 0;
        }

        td {
            padding: 16px 12px;
            border-bottom: 1px solid #F0EEE7;
            font-size: 11px;
            vertical-align: middle;
        }

        tr:last-child td {
            border-bottom: none;
        }

        .order-number {
            font-weight: 800;
            color: var(--green);
        }

        .customer-name {
            font-weight: 700;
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

        .status-pending {
            background: #F7DCE5;
            color: #B83D70;
        }

        .empty {
            text-align: center;
            padding: 40px 15px;
            color: var(--muted);
            font-size: 13px;
        }

        .empty-icon {
            font-size: 35px;
            margin-bottom: 10px;
        }

        .footer {
            text-align: center;
            color: var(--muted);
            font-size: 11px;
            padding: 20px 0;
        }

        /* RESPONSIVE */
        @media (max-width: 1200px) {
            .stats {
                grid-template-columns: repeat(2, 1fr);
            }

            .main {
                padding: 30px 25px;
            }
        }

        @media (max-width: 750px) {
            .sidebar {
                position: static;
                width: 100%;
                height: auto;
                padding: 18px;
            }

            .menu-label,
            .sidebar-bottom {
                display: none;
            }

            .menu {
                display: flex;
                overflow-x: auto;
                margin-top: 18px;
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
                font-size: 27px;
            }

            .admin-chip {
                display: none;
            }

            .intro {
                padding: 22px;
            }

            .intro h2 {
                font-size: 21px;
            }

            .intro-decoration {
                font-size: 40px;
                margin: 0;
            }

            .stats {
                grid-template-columns: repeat(2, 1fr);
                gap: 12px;
            }

            .stat-card {
                padding: 17px;
                min-height: 120px;
            }

            .stat-card h3 {
                font-size: 20px;
            }

            .content-card {
                padding: 17px;
            }

            .content-heading h2 {
                font-size: 19px;
            }
        }

        @media (max-width: 420px) {
            .stats {
                grid-template-columns: 1fr;
            }

            .topbar {
                margin-bottom: 22px;
            }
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

    <nav class="menu">

        <a href="{{ route('admin.dashboard') }}"
           class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <span class="menu-icon">&#127968;</span> Dashboard
        </a>

        <a href="{{ route('admin.users.index') }}"
           class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
            <span class="menu-icon">&#128101;</span> Kelola Pengguna
        </a>

        <a href="{{ route('admin.resellers.index') }}"
           class="{{ request()->routeIs('admin.resellers.*') ? 'active' : '' }}">
            <span class="menu-icon">&#127978;</span> Verifikasi Seller
        </a>

        <a href="{{ route('admin.products.index') }}"
           class="{{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
            <span class="menu-icon">&#128230;</span> Kelola Produk
        </a>

        <a href="{{ route('admin.categories.index') }}"
           class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
            <span class="menu-icon">&#128450;&#65039;</span> Kategori
        </a>

        <a href="{{ route('admin.orders.index') }}"
           class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
            <span class="menu-icon">&#128717;&#65039;</span> Kelola Pesanan
        </a>

        <a href="{{ route('admin.payments.index') }}"
           class="{{ request()->routeIs('admin.payments.*') ? 'active' : '' }}">
            <span class="menu-icon">&#128179;</span> Pembayaran
        </a>

        <a href="{{ route('admin.commissions.index') }}"
           class="{{ request()->routeIs('admin.commissions.*') ? 'active' : '' }}">
            <span class="menu-icon">&#128176;</span> Komisi
        </a>

    </nav>

    <div class="sidebar-bottom">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit"><span class="menu-icon">&#128682;</span> Keluar dari Admin</button>
        </form>
    </div>

</aside>

<main class="main">

    <div class="topbar">
        <div>
            <div class="breadcrumb">Admin / Dashboard</div>
            <h1 class="page-title">Dashboard Admin</h1>
        </div>

        <div class="admin-chip">
            <div class="admin-avatar">
                {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
            </div>

            <div>
                <strong>{{ auth()->user()->name ?? 'Administrator' }}</strong>
                <small>Administrator</small>
            </div>
        </div>
    </div>

    <section class="intro">
        <div>
            <h2>Welcome to Downstairs! &#127978;</h2>
            <p>
                Halo, Admin! Senang melihatmu kembali.
                Pantau aktivitas toko dan kelola Downstairs
                agar pengalaman belanja pelanggan semakin menyenangkan.
            </p>
        </div>

        <div class="intro-decoration">✿</div>
    </section>

    <section class="stats">

        <div class="stat-card">
            <span>TOTAL PENJUALAN</span>
            <h3>Rp {{ number_format($totalSales, 0, ',', '.') }}</h3>
            <small>Total transaksi penjualan</small>
        </div>

        <div class="stat-card">
            <span>TOTAL PESANAN</span>
            <h3>{{ number_format($totalOrders) }}</h3>
            <small>Seluruh pesanan pelanggan</small>
        </div>

        <div class="stat-card">
            <span>TOTAL PRODUK</span>
            <h3>{{ number_format($totalProducts) }}</h3>
            <small>Produk yang terdaftar</small>
        </div>

        <div class="stat-card">
            <span>TOTAL PELANGGAN</span>
            <h3>{{ number_format($totalCustomers) }}</h3>
            <small>Pelanggan terdaftar</small>
        </div>

        <div class="stat-card">
            <span>TOTAL SELLER</span>
            <h3>{{ number_format($totalSellers) }}</h3>
            <small>Seller terdaftar</small>
        </div>

        <div class="stat-card">
            <span>MENUNGGU VERIFIKASI</span>
            <h3>{{ $pendingSellers->count() }}</h3>
            <small>Pendaftaran seller yang perlu diperiksa</small>
        </div>

    </section>

    <!-- PESANAN TERBARU -->
    <section class="content-card">

        <div class="content-heading">
            <div>
                <h2>Pesanan Terbaru</h2>
                <p>Daftar transaksi pesanan terbaru dari pelanggan Downstairs.</p>
            </div>

            <span class="card-tag">ORDERS</span>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Nomor Pesanan</th>
                        <th>Pelanggan</th>
                        <th>Total Pembayaran</th>
                        <th>Status Pesanan</th>
                        <th>Status Pembayaran</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($recentOrders as $order)
                        <tr>
                            <td>
                                <span class="order-number">
                                    {{ $order->order_number }}
                                </span>
                            </td>

                            <td>
                                <span class="customer-name">
                                    {{ $order->user->name ?? $order->recipient_name }}
                                </span>
                            </td>

                            <td>
                                <span class="amount">
                                    Rp {{ number_format($order->total, 0, ',', '.') }}
                                </span>
                            </td>

                            <td>
                                <span class="status">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </td>

                            <td>
                                @if($order->payment_status === 'paid')
                                    <span class="status" style="background:#E1F0DB;color:#4F793E;">
                                        Lunas
                                    </span>
                                @elseif($order->payment_status === 'failed')
                                    <span class="status" style="background:#F9DFDF;color:#B84E4E;">
                                        Gagal
                                    </span>
                                @else
                                    <span class="status status-pending">
                                        {{ ucfirst($order->payment_status ?? 'Belum Dibayar') }}
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="empty">
                                    <div class="empty-icon">☁</div>
                                    Belum ada pesanan.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </section>

    <!-- PENDAFTARAN SELLER -->
    <section class="content-card">

        <div class="content-heading">
            <div>
                <h2>Pendaftaran Seller</h2>
                <p>Seller yang sedang menunggu pemeriksaan dan verifikasi admin.</p>
            </div>

            <span class="card-tag">VERIFIKASI</span>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Nama Seller</th>
                        <th>Nama Toko</th>
                        <th>Email</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($pendingSellers as $seller)
                        <tr>
                            <td>
                                <span class="customer-name">
                                    {{ $seller->name }}
                                </span>
                            </td>

                            <td>{{ $seller->store_name }}</td>

                            <td>{{ $seller->email }}</td>

                            <td>
                                <span class="status status-pending">
                                    Menunggu
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4">
                                <div class="empty">
                                    <div class="empty-icon">&#127978;</div>
                                    Tidak ada seller yang menunggu verifikasi.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </section>

    <footer class="footer">
        © {{ date('Y') }} Downstairs. Made with love for your home.
    </footer>

</main>

</body>
</html>