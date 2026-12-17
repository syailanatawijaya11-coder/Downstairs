<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Seller - Downstairs</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --green:#5D7B3D;
            --pink:#E4568B;
            --blue:#A7C7E4;
            --yellow:#F6C94D;
            --cream:#FFF9EF;
            --dark:#293321;
            --muted:#85877D;
        }

        * { margin:0; padding:0; box-sizing:border-box; }

        body {
            font-family:'Poppins',sans-serif;
            background:var(--cream);
            color:var(--dark);
        }

        .sidebar {
            position:fixed;
            width:250px;
            height:100vh;
            background:var(--green);
            padding:30px 20px;
            display:flex;
            flex-direction:column;
            z-index:10;
            overflow-y:auto;
        }

        .brand {
            color:white;
            font-size:29px;
            font-weight:800;
            padding:0 12px;
            letter-spacing:-1px;
        }

        .brand small {
            display:block;
            font-size:10px;
            letter-spacing:3px;
            margin-top:4px;
            font-weight:500;
            opacity:.8;
        }

        .menu-label {
            color:#DCE7D2;
            font-size:10px;
            letter-spacing:2px;
            font-weight:800;
            margin:42px 12px 14px;
        }

        .menu a {
            display:flex;
            align-items:center;
            gap:13px;
            color:#F0F4EA;
            text-decoration:none;
            padding:11px 12px;
            border-radius:12px;
            margin-bottom:7px;
            font-size:12px;
            font-weight:600;
            transition:.2s;
        }

        .menu a:hover,
        .menu a.active {
            background:var(--pink);
            color:white;
        }

        .menu-icon {
            width:32px;
            height:32px;
            min-width:32px;
            display:inline-flex;
            align-items:center;
            justify-content:center;
            border-radius:10px;
            background:rgba(255,255,255,.14);
            font-size:19px;
            line-height:1;
            text-align:center;
        }

        .sidebar-bottom {
            margin-top:auto;
            padding-top:20px;
        }

        .sidebar-bottom a {
            color:white;
            text-decoration:none;
            display:block;
            padding:13px;
            font-size:12px;
            font-weight:600;
        }

        .main {
            margin-left:250px;
            padding:35px 45px 55px;
            min-height:100vh;
        }

        .topbar {
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:30px;
            gap:15px;
        }

        .breadcrumb {
            color:var(--muted);
            font-size:11px;
            margin-bottom:8px;
        }

        .page-title {
            font-size:30px;
            font-weight:800;
            color:var(--green);
        }

        .admin-chip {
            display:flex;
            align-items:center;
            gap:11px;
            background:white;
            border:1px solid #EEE9DE;
            padding:9px 15px 9px 9px;
            border-radius:40px;
        }

        .admin-avatar {
            width:36px;
            height:36px;
            border-radius:50%;
            background:var(--yellow);
            display:grid;
            place-items:center;
            font-weight:800;
            color:var(--green);
        }

        .admin-chip strong { font-size:11px; }

        .admin-chip small {
            display:block;
            color:var(--muted);
            font-size:9px;
            margin-top:2px;
        }

        .intro {
            background:var(--pink);
            border-radius:22px;
            padding:25px 30px;
            color:white;
            display:flex;
            align-items:center;
            justify-content:space-between;
            margin-bottom:25px;
            gap:15px;
        }

        .intro h2 {
            font-size:22px;
            font-weight:800;
            margin-bottom:7px;
        }

        .intro p {
            font-size:11px;
            line-height:1.8;
            opacity:.95;
        }

        .intro-decoration {
            font-size:52px;
            flex-shrink:0;
        }

        .stats {
            display:grid;
            grid-template-columns:repeat(4,minmax(0,1fr));
            gap:15px;
            margin-bottom:25px;
        }

        .stat-card {
            padding:20px;
            border-radius:18px;
            min-height:120px;
        }

        .stat-card:nth-child(1) { background:var(--blue); }
        .stat-card:nth-child(2) { background:#FBE7A8; }
        .stat-card:nth-child(3) { background:#DCE8D0; }
        .stat-card:nth-child(4) { background:#F7DCE5; }

        .stat-card span {
            font-size:10px;
            font-weight:800;
            letter-spacing:.4px;
        }

        .stat-card h3 {
            font-size:29px;
            margin-top:12px;
            color:var(--dark);
        }

        .stat-card small {
            font-size:10px;
            color:#55594F;
        }

        .alert {
            padding:13px 17px;
            border-radius:11px;
            margin-bottom:18px;
            font-size:11px;
            font-weight:600;
        }

        .alert-success {
            background:#E6F3DF;
            color:#4F793E;
            border:1px solid #D5E9CA;
        }

        .alert-error {
            background:#FCE5E5;
            color:#B84E4E;
            border:1px solid #F4D1D1;
        }

        .content-card {
            background:white;
            border:1px solid #EEE9DE;
            border-radius:20px;
            padding:25px;
        }

        .content-heading {
            display:flex;
            justify-content:space-between;
            align-items:center;
            gap:15px;
            margin-bottom:20px;
        }

        .content-heading h2 {
            font-size:19px;
            color:var(--green);
            font-weight:800;
        }

        .content-heading p {
            color:var(--muted);
            font-size:10px;
            margin-top:5px;
        }

        .heading-tag {
            background:#F7DCE5;
            color:#B83D70;
            padding:8px 13px;
            border-radius:20px;
            font-size:9px;
            font-weight:800;
            white-space:nowrap;
        }

        .filter-form {
            display:flex;
            gap:10px;
            margin-bottom:22px;
            flex-wrap:wrap;
            align-items:center;
        }

        .filter-form input,
        .filter-form select {
            border:1px solid #E8E5DC;
            background:#FFFEFA;
            padding:12px 14px;
            border-radius:10px;
            font-family:inherit;
            font-size:11px;
            outline:none;
            color:var(--dark);
        }

        .filter-form input:focus,
        .filter-form select:focus {
            border-color:var(--green);
            box-shadow:0 0 0 3px rgba(93,123,61,.10);
        }

        .filter-form input {
            flex:1;
            min-width:200px;
        }

        .filter-form select { min-width:170px; }

        .btn {
            border:none;
            border-radius:10px;
            padding:11px 17px;
            font-family:inherit;
            font-size:10px;
            font-weight:700;
            cursor:pointer;
            text-decoration:none;
            display:inline-flex;
            align-items:center;
            justify-content:center;
            transition:.2s;
            white-space:nowrap;
        }

        .btn-search {
            background:var(--pink);
            color:white;
        }

        .btn-search:hover { background:#CA3E76; }

        .btn-reset {
            background:var(--green);
            color:white;
        }

        .btn-reset:hover { background:#49632F; }

        .btn-detail {
            background:var(--green);
            color:white;
            padding:9px 14px;
        }

        .btn-detail:hover { background:#49632F; }

        .table-wrap {
            width:100%;
            overflow-x:auto;
            border:1px solid #F0EEE7;
            border-radius:12px;
        }

        .seller-table {
            width:100%;
            border-collapse:collapse;
            min-width:850px;
        }

        .seller-table th {
            text-align:left;
            padding:14px 12px;
            background:#F7F5ED;
            color:#777B6F;
            font-size:9px;
            letter-spacing:.5px;
            text-transform:uppercase;
            white-space:nowrap;
        }

        .seller-table td {
            padding:15px 12px;
            border-bottom:1px solid #F0EEE7;
            font-size:10px;
            vertical-align:middle;
            color:#42483B;
        }

        .seller-table tbody tr:last-child td { border-bottom:none; }
        .seller-table tbody tr:hover { background:#FFFEFA; }

        .seller-info {
            display:flex;
            align-items:center;
            gap:10px;
            min-width:190px;
        }

        .seller-avatar {
            width:38px;
            height:38px;
            border-radius:11px;
            background:var(--blue);
            display:flex;
            align-items:center;
            justify-content:center;
            color:var(--dark);
            font-size:14px;
            font-weight:800;
            flex-shrink:0;
        }

        .seller-info strong {
            display:block;
            font-size:11px;
            color:var(--dark);
            margin-bottom:3px;
        }

        .seller-info small {
            color:var(--muted);
            font-size:9px;
        }

        .store-name {
            color:var(--green);
            font-weight:700;
        }

        .status {
            display:inline-block;
            padding:6px 10px;
            border-radius:20px;
            font-size:9px;
            font-weight:800;
            white-space:nowrap;
        }

        .status-pending {
            background:#FFF0C9;
            color:#9A711B;
        }

        .status-approved {
            background:#E1F0DB;
            color:#4F793E;
        }

        .status-rejected {
            background:#F9DFDF;
            color:#B84E4E;
        }

        .empty {
            text-align:center;
            padding:45px 15px !important;
            color:var(--muted) !important;
            font-size:12px !important;
        }

        .pagination { margin-top:22px; }

        .pagination nav div:first-child {
            font-size:10px;
            color:var(--muted);
            margin-bottom:12px;
        }

        .pagination nav div:last-child {
            display:flex;
            gap:5px;
            flex-wrap:wrap;
        }

        .pagination a,
        .pagination span[aria-current="page"] span,
        .pagination span[aria-disabled="true"] span {
            display:inline-block;
            padding:8px 12px;
            border-radius:8px;
            background:#F5F3EC;
            color:var(--dark);
            text-decoration:none;
            font-size:10px;
        }

        .pagination span[aria-current="page"] span {
            background:var(--pink);
            color:white;
        }

        .footer {
            text-align:center;
            color:var(--muted);
            font-size:10px;
            padding:20px 0 5px;
        }

        @media(max-width:1100px) {
            .stats { grid-template-columns:repeat(2,minmax(0,1fr)); }
            .main { padding:30px 25px; }
        }

        @media(max-width:750px) {
            .sidebar {
                position:static;
                width:100%;
                height:auto;
                padding:18px;
            }

            .menu-label,
            .sidebar-bottom { display:none; }

            .menu {
                display:flex;
                overflow-x:auto;
                margin-top:18px;
                gap:5px;
            }

            .menu a {
                white-space:nowrap;
                margin:0;
                padding:8px;
            }

            .menu-icon {
                width:28px;
                height:28px;
                min-width:28px;
                font-size:16px;
            }

            .main {
                margin-left:0;
                padding:25px 16px;
            }

            .page-title { font-size:25px; }
            .admin-chip { display:none; }
            .intro { padding:20px; }
            .intro-decoration { font-size:36px; }
            .content-card { padding:17px; }

            .filter-form {
                flex-direction:column;
                align-items:stretch;
            }

            .filter-form input,
            .filter-form select {
                width:100%;
                min-width:0;
            }

            .filter-form .btn { width:100%; }
        }

        @media(max-width:480px) {
            .stats { grid-template-columns:1fr; }
            .stat-card { min-height:100px; }
            .page-title { font-size:22px; }
            .intro h2 { font-size:19px; }
            .content-heading { align-items:flex-start; }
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
        <a href="{{ route('admin.dashboard') }}">
            <span class="menu-icon">&#127968;</span> Dashboard
        </a>

        <a href="{{ route('admin.users.index') }}">
            <span class="menu-icon">&#128101;</span> Kelola Pengguna
        </a>

        <a href="{{ route('admin.resellers.index') }}" class="active">
            <span class="menu-icon">&#127978;</span> Verifikasi Seller
        </a>

        <a href="{{ route('admin.products.index') }}">
            <span class="menu-icon">&#128230;</span> Kelola Produk
        </a>

        <a href="{{ route('admin.categories.index') }}">
            <span class="menu-icon">&#128450;&#65039;</span> Kategori
        </a>

        <a href="{{ route('admin.orders.index') }}">
            <span class="menu-icon">&#128717;&#65039;</span> Kelola Pesanan
        </a>

        <a href="{{ route('admin.payments.index') }}">
            <span class="menu-icon">&#128179;</span> Pembayaran
        </a>

        <a href="{{ route('admin.commissions.index') }}">
            <span class="menu-icon">&#128176;</span> Komisi
        </a>
    </nav>

    <div class="sidebar-bottom">
        <a href="{{ route('logout') }}"
           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            &#10162; Keluar dari Admin
        </a>

        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
            @csrf
        </form>
    </div>
</aside>

<main class="main">

    <div class="topbar">
        <div>
            <div class="breadcrumb">Admin / Seller / Verifikasi Seller</div>
            <h1 class="page-title">Verifikasi Seller</h1>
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
            <h2>Seller Verification &#127978;</h2>
            <p>Kelola dan periksa pendaftaran Seller yang ingin bergabung dengan Downstairs.</p>
        </div>
        <div class="intro-decoration">&#10024;</div>
    </section>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-error">
            <strong>Terjadi kesalahan:</strong>
            <ul style="margin:8px 0 0 18px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="stats">
        <div class="stat-card">
            <span>TOTAL SELLER</span>
            <h3>{{ number_format($totalResellers) }}</h3>
            <small>Semua pendaftaran Seller</small>
        </div>

        <div class="stat-card">
            <span>MENUNGGU VERIFIKASI</span>
            <h3>{{ number_format($totalPending) }}</h3>
            <small>Perlu diperiksa Admin</small>
        </div>

        <div class="stat-card">
            <span>DISETUJUI</span>
            <h3>{{ number_format($totalApproved) }}</h3>
            <small>Pendaftaran diterima</small>
        </div>

        <div class="stat-card">
            <span>DITOLAK</span>
            <h3>{{ number_format($totalRejected) }}</h3>
            <small>Pendaftaran ditolak</small>
        </div>
    </section>

    <section class="content-card">
        <div class="content-heading">
            <div>
                <h2>Daftar Pendaftaran Seller</h2>
                <p>Lihat informasi pendaftar dan periksa status verifikasinya.</p>
            </div>
            <span class="heading-tag">SELLER DATA</span>
        </div>

        <form action="{{ route('admin.resellers.index') }}" method="GET" class="filter-form">
            <input
                type="text"
                name="search"
                placeholder="Cari nama, email, nomor HP, atau nama toko..."
                value="{{ request('search') }}"
            >

            <select name="status">
                <option value="">Semua Status</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>
                    Menunggu Verifikasi
                </option>
                <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>
                    Disetujui
                </option>
                <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>
                    Ditolak
                </option>
            </select>

            <button type="submit" class="btn btn-search">&#128269; Cari</button>
            <a href="{{ route('admin.resellers.index') }}" class="btn btn-reset">Reset</a>
        </form>

        <div class="table-wrap">
            <table class="seller-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Informasi Seller</th>
                        <th>Nama Toko</th>
                        <th>Nomor HP</th>
                        <th>Tanggal Daftar</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($resellers as $index => $reseller)
                        @php
                            $sellerStatus = $reseller->reseller_status ?? 'pending';

                            $statusLabels = [
                                'pending' => 'Menunggu',
                                'approved' => 'Disetujui',
                                'rejected' => 'Ditolak',
                            ];

                            $statusLabel = $statusLabels[$sellerStatus] ?? 'Tidak diketahui';
                        @endphp

                        <tr>
                            <td>{{ $resellers->firstItem() + $index }}</td>

                            <td>
                                <div class="seller-info">
                                    <div class="seller-avatar">
                                        {{ strtoupper(substr($reseller->name ?? 'S', 0, 1)) }}
                                    </div>
                                    <div>
                                        <strong>{{ $reseller->name }}</strong>
                                        <small>{{ $reseller->email }}</small>
                                    </div>
                                </div>
                            </td>

                            <td>
                                <span class="store-name">
                                    {{ $reseller->store_name ?? '-' }}
                                </span>
                            </td>

                            <td>{{ $reseller->phone ?? '-' }}</td>

                            <td>
                                {{ optional($reseller->created_at)->format('d M Y') ?? '-' }}
                            </td>

                            <td>
                                <span class="status status-{{ $sellerStatus }}">
                                    {{ $statusLabel }}
                                </span>
                            </td>

                            <td>
                                <a
                                    href="{{ route('admin.resellers.show', $reseller->id) }}"
                                    class="btn btn-detail"
                                >
                                    Lihat Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty">
                                Belum ada pendaftaran Seller yang sesuai dengan pencarian atau filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($resellers->hasPages())
            <div class="pagination">
                {{ $resellers->links() }}
            </div>
        @endif
    </section>

    <div class="footer">
        &copy; {{ date('Y') }} Downstairs. Admin Dashboard.
    </div>

</main>
</body>
</html>