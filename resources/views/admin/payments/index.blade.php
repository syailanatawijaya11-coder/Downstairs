
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran | Downstairs</title>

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
            --shadow: 0 8px 25px rgba(55,65,40,.06);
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

        /* HEADER */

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

        .header-icon {
            position: relative;
            z-index: 1;
            width: 55px;
            height: 55px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255,255,255,.2);
            border-radius: 15px;
            font-size: 26px;
            flex-shrink: 0;
        }

        /* STATISTICS */

        .stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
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

        .stat-icon.pink {
            background: #FCE9F0;
        }

        .stat-icon.yellow {
            background: #FFF7D9;
        }

        .stat-icon.green {
            background: #EAF5E7;
        }

        .stat-icon.blue {
            background: #EAF3FA;
        }

        .stat-icon.purple {
            background: #F0EAFE;
        }

        .stat-info p {
            font-size: 11px;
            color: var(--muted);
            font-weight: 600;
            margin-bottom: 5px;
        }

        .stat-info h2 {
            font-family: 'Poppins', sans-serif;
            font-size: 25px;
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

        /* FILTER */

        .filter-box {
            background: #FAFBF7;
            border: 1px solid var(--border);
            border-radius: 13px;
            padding: 18px;
            margin-bottom: 23px;
        }

        .filter-heading {
            display: flex;
            align-items: center;
            gap: 9px;
            margin-bottom: 14px;
        }

        .filter-heading span {
            color: var(--pink);
            font-size: 19px;
        }

        .filter-heading h4 {
            font-size: 12px;
            font-weight: 800;
        }

        .filter-form {
            display: grid;
            grid-template-columns: 1.7fr 1fr auto;
            gap: 10px;
            align-items: center;
        }

        .filter-form input,
        .filter-form select {
            width: 100%;
            min-width: 0;
            height: 42px;
            padding: 0 12px;
            border: 1px solid #E5E8DE;
            border-radius: 9px;
            background: white;
            color: var(--dark);
            outline: none;
            font-family: inherit;
            font-size: 11px;
            transition: .2s;
        }

        .filter-form input:focus,
        .filter-form select:focus {
            border-color: var(--green);
            box-shadow: 0 0 0 3px rgba(93,123,61,.08);
        }

        .filter-actions {
            display: flex;
            gap: 7px;
        }

        .btn-filter,
        .btn-reset {
            height: 42px;
            padding: 0 15px;
            border: none;
            border-radius: 9px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-family: inherit;
            font-size: 11px;
            font-weight: 800;
            cursor: pointer;
            text-decoration: none;
            white-space: nowrap;
            transition: .2s;
        }

        .btn-filter {
            background: var(--green);
            color: white;
        }

        .btn-filter:hover {
            background: var(--green-dark);
        }

        .btn-reset {
            background: #FCE9EE;
            color: #B43C55;
        }

        .btn-reset:hover {
            background: #F6D4DF;
        }

        /* TABLE */

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 950px;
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

        .order-number {
            color: var(--green-dark);
            font-weight: 800;
            font-size: 11px;
            white-space: nowrap;
        }

        .customer-name {
            color: var(--dark);
            font-weight: 800;
            font-size: 11px;
        }

        .customer-email {
            color: var(--muted);
            font-size: 10px;
            margin-top: 4px;
        }

        .date-cell {
            color: var(--muted);
            white-space: nowrap;
        }

        .price-cell {
            color: var(--dark);
            font-weight: 800;
            white-space: nowrap;
        }

        /* PAYMENT STATUS */

        .status-badge {
            display: inline-block;
            padding: 7px 11px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 800;
            white-space: nowrap;
        }

        .status-unpaid {
            background: #FFF7D9;
            color: #A87513;
        }

        .status-paid {
            background: #EAF5E7;
            color: #39713B;
        }

        .status-failed,
        .status-refunded {
            background: #FCE9EE;
            color: #B43C55;
        }

        .status-unknown {
            background: #F0F0EC;
            color: #77796F;
        }

        /* ACTION */

        .action-group {
            display: flex;
            align-items: center;
            gap: 7px;
            flex-wrap: wrap;
        }

        .btn-detail {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 8px 12px;
            background: var(--green);
            color: white;
            border-radius: 8px;
            font-size: 10px;
            font-weight: 800;
            text-decoration: none;
            white-space: nowrap;
            transition: .2s;
        }

        .btn-detail:hover {
            background: var(--pink);
            color: white;
            transform: translateY(-1px);
        }

        .status-form {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .status-form select {
            height: 32px;
            max-width: 125px;
            padding: 0 7px;
            border: 1px solid var(--border);
            border-radius: 7px;
            font-family: inherit;
            font-size: 10px;
            outline: none;
            background: white;
        }

        .btn-save {
            height: 32px;
            padding: 0 10px;
            border: none;
            border-radius: 7px;
            background: var(--pink);
            color: white;
            font-family: inherit;
            font-size: 10px;
            font-weight: 800;
            cursor: pointer;
        }

        .btn-save:hover {
            background: #CE3D73;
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

        @media (max-width: 1100px) {
            .main {
                padding: 28px 25px;
            }

            .filter-form {
                grid-template-columns: 1fr 1fr;
            }

            .filter-form input {
                grid-column: span 2;
            }
        }

        @media (max-width: 1000px) {
            .stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .stats .stat-card:last-child {
                grid-column: span 2;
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

            .stats .stat-card:last-child {
                grid-column: auto;
            }

            .page-header {
                align-items: flex-start;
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

            .filter-form {
                grid-template-columns: 1fr;
            }

            .filter-form input {
                grid-column: auto;
            }

            .filter-actions {
                display: grid;
                grid-template-columns: 1fr 1fr;
            }

            .content-heading {
                align-items: flex-start;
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

    {{-- TOPBAR --}}
    <div class="topbar">
        <div style="display:flex; align-items:center; gap:13px;">
            <button class="mobile-menu-btn" onclick="toggleSidebar()">☰</button>

            <div class="breadcrumb">
                Dashboard / <span>Pembayaran</span>
            </div>
        </div>

        <div class="admin-label">
            ✦ ADMIN PANEL
        </div>
    </div>

    {{-- PAGE HEADER --}}
    <section class="page-header">
        <div class="header-text">
            <small>PAYMENT MANAGEMENT</small>
            <h1>Pembayaran</h1>
            <p>Pantau transaksi dan status pembayaran seluruh pesanan pelanggan.</p>
        </div>

        <div class="header-icon">◇</div>
    </section>

    {{-- ALERT --}}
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

    @if($errors->any())
        <div class="alert error">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    {{-- STATISTICS --}}
    <section class="stats">

        <div class="stat-card">
            <div class="stat-icon pink">&#128450;&#65039;</div>
            <div class="stat-info">
                <p>Total Transaksi</p>
                <h2>{{ $totalTransactions }}</h2>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon green">✓</div>
            <div class="stat-info">
                <p>Sudah Dibayar</p>
                <h2>{{ $totalPaid }}</h2>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon yellow">◷</div>
            <div class="stat-info">
                <p>Belum Dibayar</p>
                <h2>{{ $totalUnpaid }}</h2>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon blue">!</div>
            <div class="stat-info">
                <p>Pembayaran Gagal</p>
                <h2>{{ $totalFailed }}</h2>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon purple">↶</div>
            <div class="stat-info">
                <p>Dana Dikembalikan</p>
                <h2>{{ $totalRefunded }}</h2>
            </div>
        </div>

    </section>

    {{-- CONTENT --}}
    <section class="content-card">

        <div class="content-heading">
            <div>
                <h3>Daftar Pembayaran</h3>
                <p>Informasi transaksi dan status pembayaran pelanggan.</p>
            </div>

            <div class="total-label">
                {{ $payments->total() }} TRANSAKSI
            </div>
        </div>

        {{-- FILTER --}}
        <div class="filter-box">

            <div class="filter-heading">
                <span>⌕</span>
                <h4>Pencarian & Filter Pembayaran</h4>
            </div>

            <form action="{{ route('admin.payments.index') }}" method="GET" class="filter-form">

                <input
                    type="text"
                    name="search"
                    placeholder="Cari nomor pesanan atau nama pelanggan..."
                    value="{{ request('search') }}"
                >

                <select name="payment_status">
                    <option value="">Semua Status Pembayaran</option>

                    <option value="unpaid" @selected(request('payment_status') === 'unpaid')>
                        Belum Dibayar
                    </option>

                    <option value="paid" @selected(request('payment_status') === 'paid')>
                        Sudah Dibayar
                    </option>

                    <option value="failed" @selected(request('payment_status') === 'failed')>
                        Gagal
                    </option>

                    <option value="refunded" @selected(request('payment_status') === 'refunded')>
                        Dikembalikan
                    </option>
                </select>

                <div class="filter-actions">
                    <button type="submit" class="btn-filter">
                        ⌕ Cari
                    </button>

                    <a href="{{ route('admin.payments.index') }}" class="btn-reset">
                        ↺ Reset
                    </a>
                </div>

            </form>
        </div>

        {{-- TABLE --}}
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nomor Pesanan</th>
                        <th>Pelanggan</th>
                        <th>Tanggal Transaksi</th>
                        <th>Total Pembayaran</th>
                        <th>Status Pembayaran</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($payments as $index => $payment)
                        <tr>

                            <td class="number-cell">
                                {{ $payments->firstItem() + $index }}
                            </td>

                            <td>
                                <span class="order-number">
                                    {{ $payment->order_number }}
                                </span>
                            </td>

                            <td>
                                <div class="customer-name">
                                    {{ $payment->user->name ?? $payment->recipient_name ?? 'Pelanggan' }}
                                </div>

                                <div class="customer-email">
                                    {{ $payment->user->email ?? '-' }}
                                </div>
                            </td>

                            <td class="date-cell">
                                {{ $payment->created_at?->format('d M Y') ?? '-' }}
                            </td>

                            <td class="price-cell">
                                Rp{{ number_format((float) $payment->total, 0, ',', '.') }}
                            </td>

                            <td>
                                @php
                                    $paymentStatus = $payment->payment_status;
                                @endphp

                                @if($paymentStatus === 'unpaid')
                                    <span class="status-badge status-unpaid">
                                        Belum Dibayar
                                    </span>
                                @elseif($paymentStatus === 'paid')
                                    <span class="status-badge status-paid">
                                        Sudah Dibayar
                                    </span>
                                @elseif($paymentStatus === 'failed')
                                    <span class="status-badge status-failed">
                                        Gagal
                                    </span>
                                @elseif($paymentStatus === 'refunded')
                                    <span class="status-badge status-refunded">
                                        Dikembalikan
                                    </span>
                                @else
                                    <span class="status-badge status-unknown">
                                        Belum Diatur
                                    </span>
                                @endif
                            </td>

                            <td>
                                <div class="action-group">

                                    <a href="{{ route('admin.orders.show', $payment->id) }}"
                                       class="btn-detail">
                                        ↗ Detail
                                    </a>

                                    <form
                                        action="{{ route('admin.orders.updatePaymentStatus', $payment->id) }}"
                                        method="POST"
                                        class="status-form"
                                    >
                                        @csrf
                                        @method('PUT')

                                        <select name="payment_status" required>
                                            <option value="unpaid" @selected($paymentStatus === 'unpaid')>
                                                Belum Dibayar
                                            </option>

                                            <option value="paid" @selected($paymentStatus === 'paid')>
                                                Sudah Dibayar
                                            </option>

                                            <option value="failed" @selected($paymentStatus === 'failed')>
                                                Gagal
                                            </option>

                                            <option value="refunded" @selected($paymentStatus === 'refunded')>
                                                Dikembalikan
                                            </option>
                                        </select>

                                        <button type="submit" class="btn-save">
                                            Simpan
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty
                        <tr>
                            <td colspan="7" class="empty">
                                <span class="empty-icon">◇</span>
                                <strong>Belum Ada Transaksi</strong>
                                <p style="margin-top:6px; font-size:11px;">
                                    Data pembayaran pelanggan akan muncul di halaman ini.
                                </p>
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        <div class="pagination">
            {{ $payments->links() }}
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
