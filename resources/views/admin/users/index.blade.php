
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pengguna - Downstairs</title>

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
            font-size: 17px;
            width: 22px;
            text-align: center;
        }

        .sidebar-bottom {
            margin-top: auto;
            padding-top: 20px;
        }

        .sidebar-bottom a {
            color: white;
            text-decoration: none;
            display: block;
            padding: 13px;
            font-size: 13px;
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
            gap: 15px;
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
            gap: 15px;
        }

        .intro h2 {
            font-family: 'Poppins', sans-serif;
            font-size: 25px;
            margin-bottom: 7px;
        }

        .intro p {
            font-size: 12px;
            opacity: .9;
        }

        .intro-decoration {
            font-size: 60px;
            margin-right: 20px;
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
            min-height: 125px;
        }

        .stat-card:nth-child(1) {
            background: var(--blue);
        }

        .stat-card:nth-child(2) {
            background: #F7DCE5;
        }

        .stat-card:nth-child(3) {
            background: #FBE7A8;
        }

        .stat-card:nth-child(4) {
            background: #DCE8D0;
        }

        .stat-card span {
            font-size: 10px;
            font-weight: 800;
        }

        .stat-card h3 {
            font-size: 29px;
            margin-top: 13px;
        }

        .stat-card small {
            font-size: 10px;
            color: #55594F;
        }

        /* ALERT */
        .alert {
            padding: 14px 17px;
            border-radius: 11px;
            margin-bottom: 18px;
            font-size: 12px;
            font-weight: 600;
        }

        .alert-success {
            background: #E6F3DF;
            color: #4F793E;
            border: 1px solid #D5E9CA;
        }

        .alert-error {
            background: #FCE5E5;
            color: #B84E4E;
            border: 1px solid #F4D1D1;
        }

        /* CONTENT */
        .content-card {
            background: white;
            border: 1px solid #EEE9DE;
            border-radius: 20px;
            padding: 25px;
        }

        .content-heading {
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

        /* FILTER */
        .filter-form {
            display: flex;
            gap: 10px;
            margin-bottom: 22px;
            flex-wrap: wrap;
            align-items: center;
        }

        .filter-form input,
        .filter-form select {
            border: 1px solid #E8E5DC;
            background: #FFFEFA;
            padding: 12px 14px;
            border-radius: 10px;
            font-family: inherit;
            font-size: 12px;
            outline: none;
            color: var(--dark);
            transition: .2s;
        }

        .filter-form input:focus,
        .filter-form select:focus {
            border-color: var(--green);
            box-shadow: 0 0 0 3px rgba(93, 123, 61, .10);
        }

        .filter-form input {
            flex: 1;
            min-width: 190px;
        }

        .filter-form select {
            min-width: 160px;
        }

        .btn {
            border: none;
            border-radius: 10px;
            padding: 11px 17px;
            background: var(--pink);
            color: white;
            font-family: inherit;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: .2s;
            white-space: nowrap;
        }

        .btn-search {
            background: var(--pink);
            color: white;
        }

        .btn-search:hover {
            background: #CA3E76;
        }

        .btn-reset {
            background: var(--green);
            color: white;
        }

        .btn-reset:hover {
            background: #49632F;
        }

        .btn-detail {
            background: var(--green);
            color: white;
            padding: 9px 14px;
        }

        .btn-detail:hover {
            background: #49632F;
        }

        /* TABLE */
        .table-wrap {
            width: 100%;
            overflow-x: auto;
            border: 1px solid #F0EEE7;
            border-radius: 12px;
        }

        .user-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 950px;
        }

        .user-table th {
            text-align: left;
            padding: 14px 12px;
            background: #F7F5ED;
            color: #777B6F;
            font-size: 10px;
            letter-spacing: .5px;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .user-table th:first-child {
            border-radius: 9px 0 0 9px;
        }

        .user-table th:last-child {
            border-radius: 0 9px 9px 0;
        }

        .user-table td {
            padding: 16px 12px;
            border-bottom: 1px solid #F0EEE7;
            font-size: 11px;
            vertical-align: middle;
            color: #42483B;
        }

        .user-table tbody tr:last-child td {
            border-bottom: none;
        }

        .user-table tbody tr:hover {
            background: #FFFEFA;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 11px;
            min-width: 210px;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            background: var(--blue);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--dark);
            font-size: 15px;
            font-weight: 800;
            flex-shrink: 0;
        }

        .user-info strong {
            display: block;
            font-size: 12px;
            color: var(--dark);
            margin-bottom: 4px;
        }

        .user-info small {
            color: var(--muted);
            font-size: 10px;
        }

        /* ROLE & STATUS */
        .role,
        .status {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 9px;
            font-weight: 800;
            white-space: nowrap;
        }

        .role-customer {
            background: #E4F0FA;
            color: #47779E;
        }

        .role-reseller {
            background: #FCE1EA;
            color: #B73E6C;
        }

        .role-admin {
            background: #FFF0C2;
            color: #84651A;
        }

        .status-pending {
            background: #FFF0C9;
            color: #9A711B;
        }

        .status-approved {
            background: #E1F0DB;
            color: #4F793E;
        }

        .status-rejected {
            background: #F9DFDF;
            color: #B84E4E;
        }

        .status-none {
            background: #F0F0EC;
            color: #777;
        }

        .store-name {
            color: var(--green);
            font-weight: 700;
        }

        .empty {
            text-align: center;
            padding: 45px 15px !important;
            color: var(--muted) !important;
            font-size: 13px !important;
        }

        /* PAGINATION */
        .pagination {
            margin-top: 22px;
        }

        .pagination nav div:first-child {
            font-size: 11px;
            color: var(--muted);
            margin-bottom: 12px;
        }

        .pagination nav div:last-child {
            display: flex;
            gap: 5px;
            flex-wrap: wrap;
        }

        .pagination a,
        .pagination span[aria-current="page"] span,
        .pagination span[aria-disabled="true"] span {
            display: inline-block;
            padding: 8px 12px;
            border-radius: 8px;
            background: #F5F3EC;
            color: var(--dark);
            text-decoration: none;
            font-size: 11px;
        }

        .pagination span[aria-current="page"] span {
            background: var(--pink);
            color: white;
        }

        /* RESPONSIVE */
        @media (max-width: 1100px) {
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

            .intro-decoration {
                font-size: 40px;
                margin: 0;
            }

            .content-card {
                padding: 17px;
            }

            .filter-form {
                flex-direction: column;
                align-items: stretch;
            }

            .filter-form input,
            .filter-form select {
                width: 100%;
                min-width: 0;
            }
        }

        @media (max-width: 480px) {
            .stats {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .stat-card {
                min-height: 110px;
            }

            .page-title {
                font-size: 24px;
            }

            .intro h2 {
                font-size: 21px;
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
    <a href="{{ route('admin.dashboard') }}">
        <span class="menu-icon">&#127968;</span> Dashboard
    </a>

    <a href="{{ route('admin.users.index') }}" class="active">
        <span class="menu-icon">&#128101;</span> Kelola Pengguna
    </a>

    <a href="{{ route('admin.resellers.index') }}">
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

    <a href="{{ route('admin.commissions.index') }}"
       class="{{ request()->routeIs('admin.commissions.*') ? 'active' : '' }}">
        <span class="menu-icon">&#128176;</span> Komisi
    </a>
</nav>

    <div class="sidebar-bottom">
        <a href="{{ route('logout') }}"
           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            ↪ Keluar dari Admin
        </a>

        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
            @csrf
        </form>
    </div>
</aside>

<main class="main">

    <div class="topbar">
        <div>
            <div class="breadcrumb">Admin / Pengguna / Kelola Pengguna</div>
            <h1 class="page-title">Kelola Pengguna</h1>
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
            <h2>People make a home. &#127978;</h2>
            <p>Pantau akun customer, reseller, dan administrator Downstairs.</p>
        </div>

        <div class="intro-decoration">✿</div>
    </section>

    <section class="stats">

        <div class="stat-card">
            <span>TOTAL PENGGUNA</span>
            <h3>{{ number_format($totalUsers) }}</h3>
            <small>Semua akun terdaftar</small>
        </div>

        <div class="stat-card">
            <span>PELANGGAN</span>
            <h3>{{ number_format($totalCustomers) }}</h3>
            <small>Akun customer</small>
        </div>

        <div class="stat-card">
            <span>RESELLER</span>
            <h3>{{ number_format($totalResellers) }}</h3>
            <small>Semua akun reseller</small>
        </div>

        <div class="stat-card">
            <span>ADMIN</span>
            <h3>{{ number_format($totalAdmins) }}</h3>
            <small>Pengelola website</small>
        </div>

    </section>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">
            {{ session('error') }}
        </div>
    @endif

    <section class="content-card">

        <div class="content-heading">
            <h2>Daftar Pengguna</h2>
            <p>Informasi akun customer, reseller, dan administrator.</p>
        </div>

        <form action="{{ route('admin.users.index') }}"
              method="GET"
              class="filter-form">

            <input
                type="text"
                name="search"
                placeholder="Cari nama, email, nomor HP, atau toko..."
                value="{{ request('search') }}"
            >

            <select name="role">
                <option value="">Semua Role</option>
                <option value="customer" @selected(request('role') === 'customer')>Customer</option>
                <option value="reseller" @selected(request('role') === 'reseller')>Reseller</option>
                <option value="admin" @selected(request('role') === 'admin')>Admin</option>
            </select>

            <select name="reseller_status">
                <option value="">Semua Status Reseller</option>
                <option value="pending" @selected(request('reseller_status') === 'pending')>Menunggu</option>
                <option value="approved" @selected(request('reseller_status') === 'approved')>Disetujui</option>
                <option value="rejected" @selected(request('reseller_status') === 'rejected')>Ditolak</option>
            </select>

            <button type="submit" class="btn btn-search">Cari</button>

            <a href="{{ route('admin.users.index') }}" class="btn btn-reset">
                Reset
            </a>

        </form>

        <div class="table-wrap">
            <table class="user-table">

                <thead>
                    <tr>
                        <th>Pengguna</th>
                        <th>Nomor HP</th>
                        <th>Role</th>
                        <th>Nama Toko</th>
                        <th>Status Reseller</th>
                        <th>Bergabung</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($users as $user)
                        <tr>

                            <td>
                                <div class="user-info">
                                    <div class="user-avatar">
                                        {{ strtoupper(substr($user->name ?? 'U', 0, 1)) }}
                                    </div>

                                    <div>
                                        <strong>{{ $user->name }}</strong>
                                        <small>{{ $user->email }}</small>
                                    </div>
                                </div>
                            </td>

                            <td>{{ $user->phone ?: '-' }}</td>

                            <td>
                                @if($user->role === 'customer')
                                    <span class="role role-customer">Customer</span>
                                @elseif($user->role === 'reseller')
                                    <span class="role role-reseller">Reseller</span>
                                @else
                                    <span class="role role-admin">Admin</span>
                                @endif
                            </td>

                            <td>
                                @if($user->role === 'reseller')
                                    <span class="store-name">
                                        {{ $user->store_name ?: 'Belum ada nama toko' }}
                                    </span>
                                @else
                                    -
                                @endif
                            </td>

                            <td>
                                @if($user->role === 'reseller')
                                    @if($user->reseller_status === 'pending')
                                        <span class="status status-pending">Menunggu</span>
                                    @elseif($user->reseller_status === 'approved')
                                        <span class="status status-approved">Disetujui</span>
                                    @elseif($user->reseller_status === 'rejected')
                                        <span class="status status-rejected">Ditolak</span>
                                    @else
                                        <span class="status status-none">Belum diatur</span>
                                    @endif
                                @else
                                    -
                                @endif
                            </td>

                            <td>
                                {{ $user->created_at?->format('d M Y') ?? '-' }}
                            </td>

                            <td>
                                <a
                                    href="{{ route('admin.users.show', $user->id) }}"
                                    class="btn btn-detail"
                                >
                                    Detail
                                </a>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty">
                                <div style="font-size:35px; margin-bottom:10px;">☁</div>
                                Belum ada pengguna yang ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        <div class="pagination">
            {{ $users->withQueryString()->links() }}
        </div>

    </section>

</main>

</body>
</html>
