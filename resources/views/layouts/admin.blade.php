<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Admin') | Downstairs</title>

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
            min-height: 100vh;
        }

        button, input, select, textarea {
            font-family: 'Poppins', sans-serif;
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
            font-size: 29px;
            font-weight: 800;
            padding: 0 12px;
            letter-spacing: -1.5px;
        }

        .brand small {
            display: block;
            font-size: 10px;
            letter-spacing: 3px;
            margin-top: 4px;
            font-weight: 600;
            opacity: .8;
        }

        .menu-label {
            color: #DCE7D2;
            font-size: 10px;
            letter-spacing: 2px;
            font-weight: 700;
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
    width: 32px;
    height: 32px;
    min-width: 32px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
    font-size: 19px;
    line-height: 1;
}

.menu a:nth-child(1) .menu-icon { background: #FCE5ED; }
.menu a:nth-child(2) .menu-icon { background: #E5F0DC; }
.menu a:nth-child(3) .menu-icon { background: #E5EFF9; }
.menu a:nth-child(4) .menu-icon { background: #FFF0D1; }
.menu a:nth-child(5) .menu-icon { background: #FCE5ED; }
.menu a:nth-child(6) .menu-icon { background: #E5EFF9; }
.menu a:nth-child(7) .menu-icon { background: #E5F0DC; }
.menu a:nth-child(8) .menu-icon { background: #FFF0D1; }

.sidebar-bottom button {
    display: flex;
    align-items: center;
    gap: 13px;
}

.sidebar-bottom button .menu-icon {
    background: #E5EFF9;
}

.menu-icon svg {
    width: 20px;
    height: 20px;
    fill: none;
    stroke: currentColor;
    stroke-width: 1.8;
    stroke-linecap: round;
    stroke-linejoin: round;
}

.menu a:hover .menu-icon svg,
.menu a.active .menu-icon svg {
    stroke-width: 2;
}

.sidebar-bottom button {
    display: flex;
    align-items: center;
    gap: 13px;
}

.sidebar-bottom button .menu-icon {
    width: 32px;
    height: 32px;
    min-width: 32px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
    font-size: 19px;
    line-height: 1;
}

.menu a:nth-child(1) .menu-icon { background: #FCE5ED; }
.menu a:nth-child(2) .menu-icon { background: #E5F0DC; }
.menu a:nth-child(3) .menu-icon { background: #E5EFF9; }
.menu a:nth-child(4) .menu-icon { background: #FFF0D1; }
.menu a:nth-child(5) .menu-icon { background: #FCE5ED; }
.menu a:nth-child(6) .menu-icon { background: #E5EFF9; }
.menu a:nth-child(7) .menu-icon { background: #E5F0DC; }
.menu a:nth-child(8) .menu-icon { background: #FFF0D1; }

.sidebar-bottom button {
    display: flex;
    align-items: center;
    gap: 13px;
}

.sidebar-bottom button .menu-icon {
    background: #E5EFF9;
}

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
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
        }

        .sidebar-bottom button:hover {
            color: var(--yellow);
        }

        /* MAIN */
        .main {
            margin-left: 250px;
            padding: 35px 45px 55px;
            min-height: 100vh;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            gap: 20px;
        }

        .breadcrumb {
            color: var(--muted);
            font-size: 11px;
            margin-bottom: 7px;
        }

        .page-title {
            font-size: 27px;
            font-weight: 700;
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
            font-size: 11px;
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
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 7px;
        }

        .intro p {
            font-size: 12px;
            line-height: 1.8;
            opacity: .95;
        }

        /* GENERAL CONTENT */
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
            font-size: 19px;
            color: var(--green);
            font-weight: 700;
        }

        .content-heading p {
            color: var(--muted);
            font-size: 11px;
            margin-top: 5px;
        }

        .footer {
            text-align: center;
            color: var(--muted);
            font-size: 10px;
            padding: 20px 0;
        }

        /* RESPONSIVE */
        @media (max-width: 1200px) {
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
                font-size: 23px;
            }

            .admin-chip {
                display: none;
            }

            .intro {
                padding: 20px;
            }

            .content-card {
                padding: 17px;
            }
        }

        @media (max-width: 420px) {
            .topbar {
                margin-bottom: 22px;
            }
        }
    </style>

    @stack('styles')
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
            <span class="menu-icon">&#127969;</span>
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
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit">
    <span class="menu-icon">&#128682;</span>
    Keluar dari Admin
</button>
        </form>
    </div>

</aside>

<main class="main">

    <div class="topbar">
        <div>
            <div class="breadcrumb">
                Admin / @yield('breadcrumb', trim($__env->yieldContent('title', 'Dashboard')))
            </div>

            <h1 class="page-title">
                @yield('page-title', trim($__env->yieldContent('title', 'Dashboard')))
            </h1>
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

    @hasSection('intro')
        <section class="intro">
            @yield('intro')
        </section>
    @endif

    @yield('content')

    <footer class="footer">
        © {{ date('Y') }} Downstairs. Made with love for your home.
    </footer>

</main>

@stack('scripts')

</body>
</html>