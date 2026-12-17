
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Seller Center') | Downstairs</title>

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
            --border: #EEE9DE;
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
            font-family: inherit;
        }

        /* SIDEBAR */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 250px;
            height: 100vh;
            background: var(--green);
            padding: 27px 18px;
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
            opacity: .85;
        }

        .store-profile {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 17px 10px;
            margin-top: 25px;
            border-top: 1px solid rgba(255,255,255,.2);
            border-bottom: 1px solid rgba(255,255,255,.2);
        }

        .store-logo {
            width: 43px;
            height: 43px;
            flex-shrink: 0;
            border-radius: 13px;
            background: white;
            display: grid;
            place-items: center;
            overflow: hidden;
            color: var(--green);
            font-weight: 800;
        }

        .store-logo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .store-info {
            min-width: 0;
        }

        .store-info strong {
            display: block;
            color: white;
            font-size: 11px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .store-info small {
            color: #E1EBD8;
            font-size: 9px;
        }

        .menu-label {
            color: #DCE7D2;
            font-size: 10px;
            letter-spacing: 2px;
            font-weight: 700;
            margin: 28px 12px 13px;
        }

        .menu a {
            display: flex;
            align-items: center;
            gap: 13px;
            color: #F0F4EA;
            text-decoration: none;
            padding: 12px 13px;
            border-radius: 12px;
            margin-bottom: 6px;
            font-size: 11px;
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
    font-size: 17px;
    line-height: 1;
    background: #F6F1E8;
    flex-shrink: 0;
}

.menu a:nth-child(1) .menu-icon { background: #FCE5ED; }
.menu a:nth-child(2) .menu-icon { background: #E5F0DC; }
.menu a:nth-child(3) .menu-icon { background: #E5EFF9; }
.menu a:nth-child(4) .menu-icon { background: #FFF0D1; }
.menu a:nth-child(5) .menu-icon { background: #FCE5ED; }
.menu a:nth-child(6) .menu-icon { background: #E5EFF9; }
.menu a:nth-child(7) .menu-icon { background: #E5F0DC; }

        .sidebar-bottom {
            margin-top: auto;
            padding-top: 20px;
            border-top: 1px solid rgba(255,255,255,.2);
        }

        .sidebar-bottom a,
        .sidebar-bottom button {
            display: flex;
            align-items: center;
            gap: 12px;
            width: 100%;
            color: white;
            background: transparent;
            border: none;
            text-align: left;
            padding: 10px 12px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: .2s;
        }

        .sidebar-bottom a:hover,
        .sidebar-bottom button:hover {
            background: rgba(255,255,255,.13);
            color: var(--yellow);
        }

        .bottom-icon {
            width: 34px;
            height: 34px;
            min-width: 34px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            background: #FCE5ED;
            color: #B83F70;
        }

        .bottom-icon svg {
            width: 19px;
            height: 19px;
            display: block;
        }

        .sidebar-bottom form {
            margin: 0;
        }

        .sidebar-bottom button .bottom-icon {
            background: #E5EFF9;
            color: #416B91;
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

        .seller-chip {
            display: flex;
            align-items: center;
            gap: 11px;
            background: white;
            border: 1px solid var(--border);
            padding: 9px 15px 9px 9px;
            border-radius: 40px;
        }

        .seller-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: var(--yellow);
            display: grid;
            place-items: center;
            font-weight: 800;
            color: var(--green);
        }

        .seller-chip strong {
            font-size: 11px;
        }

        .seller-chip small {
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
        }

        /* CONTENT */
        .content-card {
            background: white;
            border: 1px solid var(--border);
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
                margin-top: 15px;
                gap: 5px;
            }

            .menu a {
                white-space: nowrap;
                margin: 0;
                padding: 10px;
            }

            .store-profile {
                margin-top: 15px;
            }

            .main {
                margin-left: 0;
                padding: 25px 16px;
            }

            .page-title {
                font-size: 23px;
            }

            .seller-chip {
                display: none;
            }

            .intro {
                padding: 20px;
            }

            .content-card {
                padding: 17px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

<aside class="sidebar">

    <div class="brand">
        downstairs
        <small>SELLER CENTER</small>
    </div>

    <div class="store-profile">
        <div class="store-logo">
            @if(auth()->user()->store_logo)
                <img src="{{ asset('storage/' . auth()->user()->store_logo) }}" alt="Logo Toko">
            @else
                {{ strtoupper(substr(auth()->user()->store_name ?? 'T', 0, 1)) }}
            @endif
        </div>

        <div class="store-info">
            <strong>{{ auth()->user()->store_name ?? 'Toko Saya' }}</strong>
            <small>Seller Downstairs</small>
        </div>
    </div>

    <div class="menu-label">MENU TOKO</div>

    <nav class="menu">

    <a href="{{ route('reseller.dashboard') }}"
       class="{{ request()->routeIs('reseller.dashboard') ? 'active' : '' }}">
        <span class="menu-icon">🏠</span>
        Dashboard
    </a>

    <a href="{{ route('seller.products.index') }}"
       class="{{ request()->routeIs('seller.products.*') ? 'active' : '' }}">
        <span class="menu-icon">📦</span>
        Produk
    </a>

    <a href="{{ route('seller.categories.index') }}"
       class="{{ request()->routeIs('seller.categories.*') ? 'active' : '' }}">
        <span class="menu-icon">🗂️</span>
        Kategori
    </a>

    <a href="{{ route('seller.orders.index') }}"
       class="{{ request()->routeIs('seller.orders.*') ? 'active' : '' }}">
        <span class="menu-icon">🛍️</span>
        Pesanan
    </a>

    <a href="{{ route('seller.chats.index') }}"
       class="{{ request()->routeIs('seller.chats.*') ? 'active' : '' }}">
        <span class="menu-icon">💬</span>
        Pesan Pelanggan
    </a>
        <a href="{{ route('seller.finance.index') }}"
       class="{{ request()->routeIs('seller.finance.*') ? 'active' : '' }}">
        <span class="menu-icon">💰</span>
        Keuangan
    </a>

    <a href="{{ route('seller.performance.index') }}"
       class="{{ request()->routeIs('seller.performance.*') ? 'active' : '' }}">
        <span class="menu-icon">📈</span>
        Performa Toko
    </a>
<a href="{{ route('seller.store-profile.edit') }}"
       class="{{ request()->routeIs('seller.store-profile.*') ? 'active' : '' }}">
        <span class="menu-icon">📈</span>
        Profil Toko
    </a>

</nav>

    <div class="sidebar-bottom">
        <a href="{{ route('home') }}">
            <span class="bottom-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="m3 10 9-7 9 7"></path>
                    <path d="M5 9v11h14V9"></path>
                    <path d="M9 20v-6h6v6"></path>
                </svg>
            </span>
            <span>Kembali ke Downstairs</span>
        </a>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit">
                <span class="bottom-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M10 17l5-5-5-5"></path>
                        <path d="M15 12H3"></path>
                        <path d="M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"></path>
                    </svg>
                </span>
                <span>Keluar</span>
            </button>
        </form>
    </div>

</aside>

<main class="main">

    <div class="topbar">
        <div>
            <div class="breadcrumb">
                Seller Center / @yield('breadcrumb', trim($__env->yieldContent('title', 'Dashboard')))
            </div>

            <h1 class="page-title">
                @yield('page-title', trim($__env->yieldContent('title', 'Dashboard')))
            </h1>
        </div>

        <div class="seller-chip">
            <div class="seller-avatar">
                {{ strtoupper(substr(auth()->user()->name ?? 'S', 0, 1)) }}
            </div>

            <div>
                <strong>{{ auth()->user()->name ?? 'Seller' }}</strong>
                <small>Seller</small>
            </div>
        </div>
    </div>

    @hasSection('intro')
        <section class="intro">
            @yield('intro')
        </section>
    @endif

    @if(session('success'))
        <div style="background:#E8F3DF;color:#45652F;padding:13px 18px;border-radius:12px;margin-bottom:20px;font-size:12px;">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div style="background:#FCE8EF;color:#B63868;padding:13px 18px;border-radius:12px;margin-bottom:20px;font-size:12px;">
            {{ session('error') }}
        </div>
    @endif

    @yield('content')

    <footer class="footer">
        © {{ date('Y') }} Downstairs. Made with love for your home.
    </footer>

</main>

@stack('scripts')

</body>
</html>
