<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Akun Saya | Downstairs')</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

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

        a {
            text-decoration: none;
            color: inherit;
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

        .brand span {
            color: var(--yellow);
        }

        .brand small {
            display: block;
            font-size: 10px;
            letter-spacing: 3px;
            margin-top: 4px;
            font-weight: 600;
            opacity: .85;
        }

        /* USER PROFILE */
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
            min-width: 43px;
            border-radius: 13px;
            background: white;
            display: grid;
            place-items: center;
            overflow: hidden;
            color: var(--green);
            font-size: 18px;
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

        /* MENU */
        .menu-label {
            color: #DCE7D2;
            font-size: 10px;
            letter-spacing: 2px;
            font-weight: 700;
            margin: 28px 12px 13px;
        }

        .menu {
            display: flex;
            flex-direction: column;
        }

        .menu-item {
            display: flex;
            align-items: center;
            gap: 13px;
            color: #F0F4EA;
            text-decoration: none;
            padding: 10px 13px;
            border-radius: 12px;
            margin-bottom: 6px;
            font-size: 11px;
            font-weight: 600;
            transition: .2s;
            border: 0;
            background: transparent;
            width: 100%;
            text-align: left;
            cursor: pointer;
        }

        .menu-item:hover,
        .menu-item.active {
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
            font-size: 15px;
            line-height: 1;
            background: #F6F1E8;
            color: var(--green);
            flex-shrink: 0;
        }

        .menu-list .menu-item:nth-child(1) .menu-icon {
            background: #FCE5ED;
            color: #B83F70;
        }

        .menu-list .menu-item:nth-child(2) .menu-icon {
            background: #E5F0DC;
            color: #52783B;
        }

        .menu-list .menu-item:nth-child(3) .menu-icon {
            background: #E5EFF9;
            color: #416B91;
        }

        .menu-list .menu-item:nth-child(4) .menu-icon {
            background: #FFF0D1;
            color: #A87920;
        }

        .menu-item.active .menu-icon {
            background: white !important;
            color: var(--pink) !important;
        }

        .menu-divider {
            height: 1px;
            background: rgba(255,255,255,.2);
            margin: 18px 5px;
        }

        /* SIDEBAR BOTTOM */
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

        .sidebar-bottom button .bottom-icon {
            background: #E5EFF9;
            color: #416B91;
        }

        .sidebar-bottom form {
            margin: 0;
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

        .user-chip {
            display: flex;
            align-items: center;
            gap: 11px;
            background: white;
            border: 1px solid var(--border);
            padding: 9px 15px 9px 9px;
            border-radius: 40px;
        }

        .user-chip-avatar {
            width: 36px;
            height: 36px;
            min-width: 36px;
            border-radius: 50%;
            background: var(--yellow);
            display: grid;
            place-items: center;
            font-weight: 800;
            color: var(--green);
            overflow: hidden;
        }

        .user-chip-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .user-chip strong {
            font-size: 11px;
        }

        .user-chip small {
            display: block;
            color: var(--muted);
            font-size: 10px;
            margin-top: 2px;
        }

        /* CONTENT */
        .content-area {
            min-width: 0;
        }

        .alert {
            padding: 13px 18px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 12px;
            font-weight: 500;
        }

        .alert-success {
            background: #E8F3DF;
            color: #45652F;
            border: 1px solid #D5E8C9;
        }

        .alert-error {
            background: #FCE8EF;
            color: #B63868;
            border: 1px solid #F7D2DA;
        }

        .alert ul {
            padding-left: 20px;
            margin-top: 7px;
        }

        .footer {
            text-align: center;
            color: var(--muted);
            font-size: 10px;
            padding: 25px 0;
        }

        .footer i {
            color: var(--pink);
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
            .sidebar-bottom,
            .menu-divider {
                display: none;
            }

            .menu-list,
            .menu {
                display: flex;
                flex-direction: row;
                overflow-x: auto;
                margin-top: 12px;
                gap: 5px;
                padding-bottom: 5px;
            }

            .menu-item {
                white-space: nowrap;
                width: auto;
                margin: 0;
                padding: 9px 10px;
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

            .user-chip {
                display: none;
            }
        }

        @media (max-width: 420px) {
            .main {
                padding: 22px 13px;
            }

            .page-title {
                font-size: 21px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

<aside class="sidebar">

    <a href="{{ route('home') }}" class="brand">
        downstairs<span>.</span>
        <small>MY ACCOUNT</small>
    </a>

    <div class="store-profile">
        <div class="store-logo">
            @if(auth()->user()->photo)
                <img src="{{ asset('storage/' . auth()->user()->photo) }}" alt="Foto Profil">
            @else
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            @endif
        </div>

        <div class="store-info">
            <strong>{{ auth()->user()->name }}</strong>
            <small>Customer Downstairs</small>
        </div>
    </div>

    <div class="menu-label">MY ACCOUNT</div>

    <nav class="menu">
        <a href="{{ route('customer.profile') }}"
           class="menu-item {{ request()->routeIs('customer.profile') ? 'active' : '' }}">
            <span class="menu-icon"><i class="fa-solid fa-user"></i></span>
            Profil
        </a>

        <a href="{{ route('customer.addresses') }}"
           class="menu-item {{ request()->routeIs('customer.addresses') ? 'active' : '' }}">
            <span class="menu-icon"><i class="fa-solid fa-location-dot"></i></span>
            Alamat
        </a>

        <a href="{{ route('customer.password') }}"
           class="menu-item {{ request()->routeIs('customer.password') ? 'active' : '' }}">
            <span class="menu-icon"><i class="fa-solid fa-lock"></i></span>
            Ubah Password
        </a>
    </nav>

    <div class="menu-label">MY SHOPPING</div>

    <nav class="menu">
        <a href="{{ route('orders.index') }}"
           class="menu-item {{ request()->routeIs('orders.*') ? 'active' : '' }}">
            <span class="menu-icon"><i class="fa-solid fa-box"></i></span>
            My Order
        </a>

        <a href="{{ url('/wishlist') }}"
           class="menu-item {{ request()->is('wishlist*') ? 'active' : '' }}">
            <span class="menu-icon"><i class="fa-regular fa-heart"></i></span>
            Wishlist
        </a>

        <a href="{{ route('customer.followed-stores.index') }}"
           class="menu-item {{ request()->routeIs('customer.followed-stores.*') ? 'active' : '' }}">
            <span class="menu-icon"><i class="fa-solid fa-store"></i></span>
            Toko yang Diikuti
        </a>

        <a href="{{ route('chat.index') }}"
           class="menu-item {{ request()->routeIs('chat.*') ? 'active' : '' }}">
            <span class="menu-icon"><i class="fa-regular fa-comments"></i></span>
            Chat Toko
        </a>

        <a href="{{ route('customer.notifications.index') }}"
           class="menu-item {{ request()->is('notifications*') ? 'active' : '' }}">
            <span class="menu-icon"><i class="fa-solid fa-bell"></i></span>
            Notifikasi
        </a>

        <a href="{{ route('customer.vouchers.index') }}"
           class="menu-item {{ request()->is('vouchers*') ? 'active' : '' }}">
            <span class="menu-icon"><i class="fa-solid fa-ticket"></i></span>
            Voucher Saya
        </a>
    </nav>

    @if(auth()->user()->reseller_status === 'approved')
        <div class="menu-label">SELLER CENTER</div>

        <nav class="menu">
            <a href="{{ route('reseller.dashboard') }}"
               class="menu-item {{ request()->routeIs('reseller.*') ? 'active' : '' }}">
                <span class="menu-icon"><i class="fa-solid fa-store"></i></span>
                Toko Saya
            </a>
        </nav>
    @endif

    <div class="sidebar-bottom">
        <a href="{{ route('home') }}">
            <span class="bottom-icon">
                <i class="fa-solid fa-house"></i>
            </span>
            <span>Kembali ke Downstairs</span>
        </a>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit">
                <span class="bottom-icon">
                    <i class="fa-solid fa-right-from-bracket"></i>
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
                My Account / @yield('breadcrumb', 'Profil')
            </div>

            <h1 class="page-title">
                @yield('heading', 'My Account')
            </h1>
        </div>

        <div class="user-chip">
            <div class="user-chip-avatar">
                @if(auth()->user()->photo)
                    <img src="{{ asset('storage/' . auth()->user()->photo) }}" alt="Foto Profil">
                @else
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                @endif
            </div>

            <div>
                <strong>{{ auth()->user()->name }}</strong>
                <small>Customer</small>
            </div>
        </div>
    </div>

    <section class="content-area">

        @if(session('success'))
            <div class="alert alert-success">
                <i class="fa-solid fa-circle-check"></i>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-error">
                <i class="fa-solid fa-circle-exclamation"></i>
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-error">
                <strong>Periksa kembali data kamu:</strong>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')

    </section>

    <footer class="footer">
        Made with <i class="fa-solid fa-heart"></i> for your lovely home.
        &copy; {{ date('Y') }} Downstairs.
    </footer>

</main>

@stack('scripts')

</body>
</html>