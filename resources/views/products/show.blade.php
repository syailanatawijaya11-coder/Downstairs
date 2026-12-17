<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->name }} - Downstairs</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        :root {
            --green: #5D7B3D;
            --pink: #E4568D;
            --blue: #A7C7E4;
            --yellow: #F6C94D;
            --cream: #FFF9EF;
            --dark: #293321;
            --muted: #85877D;
            --border: #EEE9DE;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            background: var(--cream);
            color: var(--dark);
            font-family: 'Poppins', sans-serif;
        }

        a { text-decoration: none; color: inherit; }

        header {
            background: var(--green);
            color: white;
            padding: 12px 6%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
        }

        .logo img {
            width: 145px;
            height: 55px;
            object-fit: contain;
        }

        .header-links {
            display: flex;
            align-items: center;
            gap: 26px;
            font-size: 13px;
            font-weight: 600;
        }

        .header-links a:hover { color: var(--yellow); }

        .container {
            width: 100%;
            max-width: none;
            margin: 0;
            padding: 30px 4% 65px;
        }

        .breadcrumb {
            font-size: 12px;
            color: var(--muted);
            margin-bottom: 22px;
        }

        .breadcrumb a {
            color: var(--green);
            font-weight: 600;
        }

        .alert {
            padding: 13px 17px;
            border-radius: 12px;
            margin-bottom: 18px;
            font-size: 13px;
        }

        .alert-success { background: #E7F1DF; color: #42613A; }
        .alert-error { background: #FCE8E5; color: #9B352D; }

        .product-card,
        .section-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 20px;
            box-shadow: 0 5px 22px rgba(41,51,33,.04);
        }

        .product-card {
            padding: 28px;
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
            gap: 38px;
        }

        /* GALERI FOTO */

        .gallery-main {
            position: relative;
            width: 100%;
            height: 430px;
            background: #F5F3EC;
            border-radius: 16px;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            touch-action: pan-y;
        }

        .gallery-main img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            user-select: none;
        }

        .gallery-placeholder {
            font-size: 85px;
            color: var(--green);
        }

        .gallery-hint {
            position: absolute;
            bottom: 12px;
            right: 13px;
            background: rgba(41,51,33,.65);
            color: white;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 10px;
        }

        .thumbnails {
            display: flex;
            gap: 11px;
            margin-top: 14px;
            overflow-x: auto;
            padding-bottom: 5px;
        }

        .thumbnail {
            flex: 0 0 75px;
            width: 75px;
            height: 75px;
            border: 2px solid var(--border);
            border-radius: 11px;
            overflow: hidden;
            cursor: pointer;
            background: #F5F3EC;
        }

        .thumbnail.active { border-color: var(--green); }

        .thumbnail img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* INFORMASI PRODUK */

        .product-info { padding: 4px 0; }

        .category {
            display: inline-block;
            background: #EDF4E6;
            color: var(--green);
            padding: 7px 13px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
        }

        h1 {
            font-size: 27px;
            line-height: 1.45;
            margin: 15px 0 13px;
            font-weight: 800;
        }

        .product-stat {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            color: var(--muted);
            font-size: 11px;
            margin-bottom: 22px;
        }

        .product-stat .rating-star { color: #E9AE28; }
        .stat-divider { color: #D8D4C9; }

        .price-area {
            background: #FFF5E4;
            border-radius: 15px;
            padding: 19px;
            margin-bottom: 22px;
        }

        .price-label {
            color: var(--muted);
            font-size: 11px;
            margin-bottom: 5px;
        }

        .price {
            font-size: 29px;
            font-weight: 800;
            color: var(--pink);
        }

        .old-price {
            font-size: 13px;
            color: #999;
            text-decoration: line-through;
            margin-left: 8px;
        }

        .sale-label {
            display: inline-block;
            background: var(--pink);
            color: white;
            padding: 5px 9px;
            border-radius: 7px;
            font-size: 10px;
            vertical-align: middle;
            margin-left: 5px;
        }

        .stock-info {
            color: var(--muted);
            font-size: 12px;
            margin-bottom: 18px;
        }

        .stock-info i { color: var(--green); margin-right: 6px; }

        .quantity-area {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 19px;
        }

        .quantity-area label {
            font-size: 12px;
            font-weight: 600;
        }

        .quantity-control {
            display: flex;
            align-items: center;
            border: 1px solid var(--border);
            border-radius: 9px;
            overflow: hidden;
        }

        .quantity-control button {
            width: 36px;
            height: 36px;
            border: none;
            background: #F5F5F0;
            cursor: pointer;
            font-size: 17px;
            color: var(--dark);
        }

        .quantity-control input {
            width: 48px;
            height: 36px;
            border: none;
            outline: none;
            text-align: center;
            font-family: inherit;
            font-weight: 600;
            font-size: 13px;
        }

        .purchase-buttons {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 11px;
        }

        .purchase-buttons button,
        .login-button {
            border: none;
            border-radius: 11px;
            padding: 14px 10px;
            font-family: inherit;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            text-align: center;
            transition: .2s;
        }

        .cart-button {
            background: #FCE8EF;
            color: var(--pink);
            border: 1px solid #F5C5D6 !important;
        }

        .cart-button:hover { background: #F9D6E2; }

        .buy-button {
            background: var(--green);
            color: white;
        }

        .buy-button:hover { background: #49652E; }

        .disabled-button {
            background: #BDBDBD;
            cursor: not-allowed;
            color: white;
        }

        .login-button {
            display: block;
            background: var(--green);
            color: white;
            width: 100%;
        }

        .login-button:hover { background: #49652E; }

        .benefits {
            display: flex;
            flex-wrap: wrap;
            gap: 17px;
            margin-top: 20px;
            color: var(--muted);
            font-size: 10px;
        }

        .benefits i {
            color: var(--green);
            margin-right: 5px;
        }

        /* TOKO SELLER */

        .section-card {
            margin-top: 23px;
            padding: 25px 28px;
            background: #F6C94D;
            border: 1px solid #8DB7D9;
            border-radius: 18px;
        }

        .section-heading {
            font-size: 18px;
            font-weight: 800;
            margin-bottom: 19px;
        }

        .store-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 18px;
            flex-wrap: wrap;
        }

        .store-profile {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .store-logo,
        .store-placeholder {
            width: 70px;
            height: 70px;
            border-radius: 15px;
            object-fit: cover;
            background: #FCE8EF;
        }

        .store-placeholder {
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--pink);
            font-size: 27px;
            font-weight: 800;
        }

        .store-details small {
            display: block;
            font-size: 11px;
            color: var(--muted);
            margin-bottom: 4px;
        }

        .store-details strong {
            display: block;
            font-size: 15px;
            margin-bottom: 5px;
        }

        .store-details span {
            font-size: 10px;
            color: var(--green);
            font-weight: 600;
        }

        .store-button {
            background: #F6C94D;
            color: #293321;
            border: 1px solid #E5B934;
            border: 1px solid var(--green);
            color: var(--green);
            padding: 10px 17px;
            border-radius: 9px;
            font-size: 11px;
            font-weight: 700;
            transition: .2s;
        }

        .store-button:hover {
            background: var(--green);
            color: white;
        }

        /* DESKRIPSI */

        .description {
            font-size: 13px;
            line-height: 1.9;
            color: #686D61;
            white-space: pre-line;
        }

        /* ULASAN */

        .review-summary {
            display: flex;
            align-items: center;
            gap: 24px;
            padding: 18px;
            background: #F6C94D;
            border-radius: 14px;
            margin-bottom: 22px;
        }

        .average-rating {
            text-align: center;
            min-width: 125px;
        }

        .average-rating strong {
            display: block;
            font-size: 37px;
            color: var(--green);
            line-height: 1.2;
        }

        .stars {
            color: #E9AE28;
            letter-spacing: 2px;
            font-size: 14px;
            margin: 5px 0;
        }

        .average-rating small {
            color: var(--muted);
            font-size: 10px;
        }

        .review-divider {
            width: 1px;
            height: 75px;
            background: var(--border);
        }

        .review-summary-text {
            font-size: 12px;
            color: var(--muted);
            line-height: 1.8;
        }

        .review-item {
            padding: 18px 0;
            border-bottom: 1px solid var(--border);
        }

        .review-item:last-child { border-bottom: none; }

        .review-user {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 8px;
        }

        .review-user strong { font-size: 12px; }

        .review-date {
            color: var(--muted);
            font-size: 10px;
        }

        .review-stars {
            color: #E9AE28;
            font-size: 12px;
            margin-bottom: 8px;
        }

        .review-text {
            font-size: 12px;
            color: #686D61;
            line-height: 1.8;
        }

        .empty-review {
            text-align: center;
            padding: 25px 10px;
            color: var(--muted);
            font-size: 12px;
        }

        .empty-review i {
            display: block;
            font-size: 30px;
            color: var(--yellow);
            margin-bottom: 10px;
        }

        .review-form {
            background: #F8F7F0;
            border-radius: 14px;
            padding: 20px;
            margin-top: 25px;
        }

        .review-form h3 {
            font-size: 14px;
            margin-bottom: 6px;
        }

        .review-form p {
            color: var(--muted);
            font-size: 11px;
            margin-bottom: 15px;
        }

        .review-form label {
            display: block;
            font-size: 11px;
            font-weight: 600;
            margin: 12px 0 7px;
        }

        .review-form select,
        .review-form textarea {
            width: 100%;
            border: 1px solid var(--border);
            border-radius: 9px;
            padding: 11px;
            font-family: inherit;
            font-size: 12px;
            background: white;
            outline-color: var(--green);
        }

        .review-form textarea {
            min-height: 100px;
            resize: vertical;
        }

        .submit-review {
            margin-top: 13px;
            background: var(--green);
            color: white;
            border: none;
            padding: 11px 19px;
            border-radius: 9px;
            font-family: inherit;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
        }

        .submit-review:hover { background: #49652E; }

        .review-login {
            background: #F8F7F0;
            padding: 17px;
            border-radius: 12px;
            margin-top: 20px;
            font-size: 12px;
            color: var(--muted);
        }

        .review-login a {
            color: var(--pink);
            font-weight: 700;
        }

        footer {
            background: var(--green);
            color: white;
            text-align: center;
            padding: 24px;
            font-size: 11px;
        }

        @media(max-width: 850px) {
            .product-card {
                grid-template-columns: 1fr;
                gap: 25px;
                padding: 20px;
            }

            .gallery-main { height: 370px; }
            h1 { font-size: 23px; }
        }

        @media(max-width: 550px) {
            header { padding: 10px 4%; }
            .logo img { width: 105px; height: 45px; }
            .header-links { gap: 12px; font-size: 10px; }
            .container { padding: 20px 13px 40px; }
            .product-card { padding: 14px; border-radius: 15px; }
            .gallery-main { height: 280px; }
            h1 { font-size: 21px; }
            .price { font-size: 24px; }
            .purchase-buttons { grid-template-columns: 1fr; }
            .section-card { padding: 19px 16px; }
            .section-heading { font-size: 16px; }
            .store-button {
            background: #F6C94D;
            color: #293321;
            border: 1px solid #E5B934; width: 100%; text-align: center; }
            .review-summary { gap: 13px; padding: 13px; }
            .average-rating { min-width: 95px; }
            .average-rating strong { font-size: 30px; }
        }
    
/* NAVBAR HOME */
.header {
    background: var(--green);
    padding: 15px 6% 0;
    position: sticky;
    top: 0;
    z-index: 1000;
    box-shadow: 0 4px 18px rgba(41,51,33,.16);
}
.top-header {
    display: grid;
    grid-template-columns: 210px minmax(200px, 1fr) auto;
    align-items: center;
    gap: 25px;
}
.header .logo {
    display: flex;
    align-items: center;
    gap: 9px;
    color: white;
}
.header .logo img {
    width: 55px;
    height: 55px;
    object-fit: contain;
}
.header .logo span {
    font-size: 25px;
    font-weight: 800;
    letter-spacing: -1px;
}
.search-box {
    height: 45px;
    background: white;
    border-radius: 30px;
    display: flex;
    align-items: center;
    padding: 0 18px;
    gap: 12px;
}
.search-box i { color: var(--pink); }
.search-box input {
    width: 100%;
    border: 0;
    outline: 0;
    background: transparent;
    color: var(--dark);
    font: 12px 'Poppins', sans-serif;
}
.header-actions {
    display: flex;
    align-items: center;
    gap: 15px;
}
.cart-link {
    position: relative;
    color: white;
    font-size: 20px;
}
.cart-count {
    position: absolute;
    top: -9px;
    right: -10px;
    width: 17px;
    height: 17px;
    display: grid;
    place-items: center;
    border-radius: 50%;
    background: var(--yellow);
    color: var(--dark);
    font-size: 9px;
    font-weight: 700;
}
.favorite-link { color: white; font-size: 19px; }
.profile-dropdown { position: relative; }
.profile-dropdown summary { list-style: none; cursor: pointer; }
.profile-dropdown summary::-webkit-details-marker { display: none; }
.profile-trigger {
    display: flex;
    align-items: center;
    gap: 9px;
    padding: 5px 10px 5px 5px;
    border: 1px solid rgba(255,255,255,.4);
    border-radius: 30px;
    color: white;
}
.profile-avatar {
    width: 36px;
    height: 36px;
    overflow: hidden;
    border-radius: 50%;
    background: var(--yellow);
}
.profile-avatar img { width: 100%; height: 100%; object-fit: cover; }
.profile-trigger span {
    max-width: 100px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
    font-size: 11px;
}
.profile-menu {
    display: none;
    position: absolute;
    top: calc(100% + 12px);
    right: 0;
    width: 220px;
    padding: 10px;
    border-radius: 14px;
    background: white;
    box-shadow: 0 8px 25px rgba(0,0,0,.18);
    z-index: 1001;
}
.profile-dropdown details[open] .profile-menu { display: block; }
.profile-menu-header { padding: 10px; border-bottom: 1px solid #eee; margin-bottom: 7px; }
.profile-menu-header strong, .profile-menu-header small { display: block; }
.profile-menu-header strong { font-size: 12px; }
.profile-menu-header small { font-size: 10px; color: var(--muted); margin-top: 4px; }
.profile-menu a, .profile-menu button {
    display: flex;
    align-items: center;
    gap: 10px;
    width: 100%;
    padding: 11px 10px;
    border: 0;
    border-radius: 8px;
    background: transparent;
    color: var(--dark);
    font: 11px 'Poppins', sans-serif;
    text-align: left;
    cursor: pointer;
}
.profile-menu a:hover, .profile-menu button:hover { background: var(--cream); }
.main-navigation {
    display: grid;
    grid-template-columns: 220px minmax(0,1fr) 150px;
    align-items: center;
    gap: 15px;
    padding: 17px 0 19px;
    margin-top: 8px;
}
.nav-seller, .nav-categories {
    display: flex;
    align-items: center;
    gap: 17px;
}
.nav-categories { justify-content: center; white-space: nowrap; }
.main-navigation a {
    color: white;
    font-size: 11px;
    font-weight: 600;
}
.main-navigation a:hover { color: var(--yellow); }
.nav-dropdown { position: relative; }
.mega-menu {
    display: none;
    position: absolute;
    top: 100%;
    left: 0;
    width: 420px;
    padding: 20px;
    border-radius: 15px;
    background: white;
    box-shadow: 0 12px 30px rgba(0,0,0,.16);
    z-index: 1002;
    white-space: normal;
}
.nav-dropdown:hover .mega-menu,
.nav-dropdown:focus-within .mega-menu { display: block; }
.mega-menu-header h3 { color: var(--green); font-size: 15px; }
.mega-menu-header p { color: var(--muted); font-size: 11px; margin: 6px 0 14px; }
.mega-menu-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; }
.mega-menu .mega-menu-item {
    padding: 10px;
    border-radius: 9px;
    background: #F1F5EB;
    color: var(--dark);
}
.mega-menu .mega-menu-item:hover { background: #FCE7EF; color: var(--pink); }
.nav-ideas { text-align: right; }

@media(max-width: 1100px) {
    .top-header { grid-template-columns: 175px minmax(150px,1fr) auto; gap: 14px; }
    .main-navigation { grid-template-columns: 1fr; gap: 13px; }
    .nav-categories { justify-content: flex-start; flex-wrap: wrap; }
    .nav-ideas { text-align: left; }
}
@media(max-width: 650px) {
    .header { padding: 12px 5% 0; }
    .top-header { grid-template-columns: 1fr auto; gap: 12px; }
    .header .logo img { width: 42px; height: 42px; }
    .header .logo span { font-size: 21px; }
    .search-box { grid-column: 1 / -1; grid-row: 2; }
    .header-actions { grid-column: 1 / -1; grid-row: 3; }
    .main-navigation { padding: 14px 0; }
    .nav-categories { gap: 12px; overflow-x: auto; flex-wrap: nowrap; justify-content: flex-start; padding-bottom: 8px; }
    .nav-categories a { flex-shrink: 0; }
    .mega-menu { width: min(88vw, 360px); }
}

/* FIX SUSUNAN NAVBAR */
header.header {
    display: block !important;
    flex-direction: initial !important;
    justify-content: initial !important;
    align-items: initial !important;
    padding: 15px 6% 0 !important;
}
header.header .top-header {
    display: grid !important;
    grid-template-columns: 210px minmax(200px, 1fr) auto !important;
    align-items: center !important;
    width: 100% !important;
}
header.header .main-navigation {
    display: grid !important;
    grid-template-columns: 220px minmax(0, 1fr) 150px !important;
    align-items: center !important;
    width: 100% !important;
}
header.header .search-box {
    display: flex !important;
    width: 100% !important;
    min-width: 0 !important;
}
@media(max-width: 650px) {
    header.header .top-header {
        grid-template-columns: 1fr auto !important;
    }
    header.header .main-navigation {
        grid-template-columns: 1fr !important;
    }
}

/* PRODUK LAIN DARI TOKO INI */
.other-products-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 18px;
    margin-top: 20px;
}

.other-product-card {
    display: block;
    overflow: hidden;
    text-decoration: none;
    color: var(--dark, #293321);
    background: #FFF9EF;
    border: 1px solid #EEE9DE;
    border-radius: 15px;
    transition: transform .2s ease, box-shadow .2s ease;
}

.other-product-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 20px rgba(41, 51, 33, .10);
}

.other-product-image {
    width: 100%;
    height: 175px;
    overflow: hidden;
    background: #F6C94D;
}

.other-product-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform .3s ease;
}

.other-product-card:hover .other-product-image img {
    transform: scale(1.05);
}

.other-product-placeholder {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #5D7B3D;
    font-size: 35px;
}

.other-product-info {
    padding: 14px;
}

.other-product-info h3 {
    margin: 0 0 10px;
    font-size: 14px;
    font-weight: 600;
    line-height: 1.5;
    min-height: 42px;
    color: #293321;
}

.other-product-info strong {
    display: block;
    color: #5D7B3D;
    font-size: 15px;
    font-weight: 700;
}

.other-product-info del {
    display: block;
    margin-top: 4px;
    color: #85877D;
    font-size: 12px;
}

@media (max-width: 768px) {
    .other-products-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
    }

    .other-product-image {
        height: 145px;
    }
}

@media (max-width: 380px) {
    .other-product-image {
        height: 120px;
    }
}
</style>
</head>

<body>

<header class="header">
    <div class="top-header">
        <a href="{{ route('home') }}" class="logo">
            <img src="{{ asset('images/logo-downstairs.png') }}" alt="Logo Downstairs">
            <span>downstairs.</span>
        </a>

        <form action="{{ route('products.index') }}" method="GET" class="search-box">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="search" name="search" value="{{ request('search') }}"
                placeholder="Cari furniture, dekorasi, atau produk...">
        </form>

        <div class="header-actions">
            <a href="{{ route('cart.index') }}" class="cart-link" title="Keranjang">
                <i class="fa-solid fa-cart-shopping"></i>
                <span class="cart-count">{{ auth()->check() ? \App\Models\Cart::where('user_id', auth()->id())->sum('quantity') : 0 }}</span>
            </a>

            @auth
                <a href="{{ url('/wishlist') }}" class="favorite-link">
                    <i class="fa-regular fa-heart"></i>
                </a>
                <div class="profile-dropdown">
                    <details>
                        <summary class="profile-trigger">
                            <div class="profile-avatar">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=F6C94D&color=442215" alt="Foto Profil">
                            </div>
                            <span>{{ auth()->user()->name }}</span>
                            <i class="fa-solid fa-chevron-down"></i>
                        </summary>
                        <div class="profile-menu">
                            <div class="profile-menu-header">
                                <strong>{{ auth()->user()->name }}</strong>
                                <small>{{ auth()->user()->email }}</small>
                            </div>
                            <a href="{{ route('customer.profile') }}">
                                <i class="fa-solid fa-user"></i> Profile Saya
                            </a>
                            <a href="{{ route('customer.profile') }}">
                                <i class="fa-solid fa-pen-to-square"></i> Edit Profile
                            </a>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="logout-button">
                                    <i class="fa-solid fa-right-from-bracket"></i> Logout
                                </button>
                            </form>
                        </div>
                    </details>
                </div>
            @else
                <a href="{{ route('login') }}" class="btn btn-login">Login</a>
                <a href="{{ route('register') }}" class="btn btn-register">Sign Up</a>
            @endauth
        </div>
    </div>
</header>

@php
    $flashActive = $product->is_flash_sale
        && $product->sale_price
        && $product->sale_price > 0
        && $product->sale_price < $product->price
        && (!$product->flash_sale_ends_at || $product->flash_sale_ends_at->isFuture());

    $displayPrice = $flashActive ? $product->sale_price : $product->price;
    $averageRating = (float) ($product->reviews_avg_rating ?? 0);
    $reviewCount = (int) ($product->reviews_count ?? 0);
    $soldQuantity = (int) ($product->sold_quantity ?? 0);

    $galleryImages = collect();

    if ($product->image) {
        $galleryImages->push(asset('storage/' . $product->image));
    }

    foreach ($product->images as $image) {
        $galleryImages->push(asset('storage/' . $image->image));
    }

    $seller = $product->seller;
    $sellerApproved = $seller && $seller->reseller_status === 'approved';
    $storeName = $seller
        ? ($seller->store_name ?: $seller->name)
        : 'Downstairs';
@endphp

<main class="container">

    <div class="breadcrumb">
        <a href="{{ route('home') }}">Home</a> /
        <a href="{{ route('products.index') }}">Shop</a> /
        {{ $product->name }}
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-error">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <!-- DETAIL PRODUK -->
    <section class="product-card">

        <!-- GALERI FOTO -->
        <div>
            <div class="gallery-main" id="galleryMain">

                @if($galleryImages->isNotEmpty())
                    <img
                        id="mainProductImage"
                        src="{{ $galleryImages->first() }}"
                        alt="{{ $product->name }}"
                    >
                @else
                    <div class="gallery-placeholder">
                        <i class="fa-solid fa-couch"></i>
                    </div>
                @endif

                @if($galleryImages->count() > 1)
                    <span class="gallery-hint">
                        <i class="fa-solid fa-arrows-left-right"></i>
                        Geser foto
                    </span>
                @endif
            </div>

            @if($galleryImages->count() > 1)
                <div class="thumbnails">
                    @foreach($galleryImages as $imageUrl)
                        <div
                            class="thumbnail {{ $loop->first ? 'active' : '' }}"
                            onclick="changePhoto(this, '{{ $imageUrl }}')"
                        >
                            <img src="{{ $imageUrl }}" alt="Foto {{ $product->name }}">
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- INFORMASI PRODUK -->
        <div class="product-info">

            <span class="category">
                {{ $product->category->name ?? 'Home Living' }}
            </span>

            <h1>{{ $product->name }}</h1>

            <div class="product-stat">
                <span>
                    <i class="fa-solid fa-star rating-star"></i>
                    {{ $reviewCount ? number_format($averageRating, 1) . ' / 5' : 'Belum ada rating' }}
                </span>

                <span class="stat-divider">|</span>

                <span>{{ number_format($reviewCount) }} ulasan</span>

                <span class="stat-divider">|</span>

                <span>{{ number_format($soldQuantity) }} terjual</span>
            </div>

            <div class="price-area">
                <div class="price-label">Harga produk</div>

                <div class="price">
                    Rp{{ number_format($displayPrice, 0, ',', '.') }}

                    @if($flashActive)
                        <span class="sale-label">FLASH SALE</span>
                    @endif
                </div>

                @if($flashActive)
                    <span class="old-price">
                        Rp{{ number_format($product->price, 0, ',', '.') }}
                    </span>
                @endif
            </div>

            <div class="stock-info">
                <i class="fa-solid fa-box"></i>
                Stok tersedia: <strong>{{ number_format($product->stock) }} produk</strong>
            </div>

            @if($product->stock > 0)

                <div class="quantity-area">
                    <label for="quantity">Jumlah</label>

                    <div class="quantity-control">
                        <button type="button" onclick="changeQuantity(-1)">-</button>

                        <input
                            type="number"
                            id="quantity"
                            value="{{ old('quantity', 1) }}"
                            min="1"
                            max="{{ $product->stock }}"
                            oninput="syncQuantity()"
                        >

                        <button type="button" onclick="changeQuantity(1)">+</button>
                    </div>
                </div>

                @auth
                    <div class="purchase-buttons">

                        <form action="{{ route('cart.store', $product->id) }}" method="POST">
                            @csrf
                            <input type="hidden" name="quantity" id="cartQuantity" value="1">
                            @if($sellerProduct)
                                <input type="hidden" name="seller_product_id" value="{{ $sellerProduct->id }}">
                            @endif

                            <button type="submit" class="cart-button" style="width:100%;">
                                <i class="fa-solid fa-cart-plus"></i>
                                Masukkan Keranjang
                            </button>
                        </form>

                        <form action="{{ route('checkout.buy-now', $product->id) }}" method="POST">
                            @csrf
                            <input type="hidden" name="quantity" id="buyNowQuantity" value="1">
                            @if($sellerProduct)
                                <input type="hidden" name="seller_product_id" value="{{ $sellerProduct->id }}">
                            @endif

                            <button type="submit" class="buy-button" style="width:100%;">
                                <i class="fa-solid fa-bag-shopping"></i>
                                Beli Sekarang
                            </button>
                        </form>

                    </div>
                @else
                    <a href="{{ route('login') }}" class="login-button">
                        <i class="fa-solid fa-lock"></i>
                        Login untuk Membeli
                    </a>
                @endauth

            @else
                <button class="buy-button disabled-button" style="width:100%;" disabled>
                    Stok Habis
                </button>
            @endif

            <div class="benefits">
                <span><i class="fa-solid fa-shield-halved"></i> Belanja aman</span>
                <span><i class="fa-solid fa-house"></i> Home & Living</span>
                <span><i class="fa-solid fa-heart"></i> Pilihan untuk rumahmu</span>
            </div>

        </div>
    </section>

    <!-- DESKRIPSI PRODUK -->
    <section class="section-card">

        <h2 class="section-heading">
            <i class="fa-solid fa-align-left" style="color:var(--pink);"></i>
            Deskripsi Produk
        </h2>

        <p class="description">
            {{ $product->description ?: 'Produk pilihan Downstairs untuk melengkapi kenyamanan rumahmu.' }}
        </p>

    </section>

    <!-- PENILAIAN PRODUK -->
    <section class="section-card" id="reviews">

        <h2 class="section-heading">
            <i class="fa-solid fa-star" style="color:#E9AE28;"></i>
            Penilaian dan Ulasan Produk
        </h2>

        <div class="review-summary">

            <div class="average-rating">
                <strong>{{ $reviewCount ? number_format($averageRating, 1) : '0.0' }}</strong>

                <div class="stars">
                    @for($i = 1; $i <= 5; $i++)
                        <i class="fa-solid fa-star" style="{{ $i <= round($averageRating) ? '' : 'color:#D9D6CE;' }}"></i>
                    @endfor
                </div>

                <small>{{ number_format($reviewCount) }} penilaian</small>
            </div>

            <div class="review-divider"></div>

            <div class="review-summary-text">
                @if($reviewCount > 0)
                    Rata-rata penilaian dari pembeli yang sudah menyelesaikan pesanan produk ini.
                @else
                    Produk ini belum memiliki penilaian. Jadilah pembeli pertama yang memberikan ulasan!
                @endif
            </div>

        </div>
        @auth
            @if($eligibleOrders->isNotEmpty())
                <div class="review-form" style="background:#FFF9EF;padding:20px;border:1px solid #EEE9DE;border-radius:14px;margin:22px 0;">
                    <h3 style="color:#293321;">Bagikan Pengalamanmu</h3>
                    @foreach($eligibleOrders as $eligibleOrder)
                        <form action="{{ route('products.reviews.store', [$eligibleOrder->id, $product->id]) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <label>Penilaian Produk</label>
                            <select name="rating" required>
                                <option value="">Pilih bintang</option>
                                @for($i = 5; $i >= 1; $i--)
                                    <option value="{{ $i }}">{{ $i }} Bintang</option>
                                @endfor
                            </select>
                            <label>Ulasan</label>
                            <textarea name="review" maxlength="2000" placeholder="Ceritakan pengalamanmu..."></textarea>
                            <label>Foto Produk (opsional)</label>
                            <input type="file" name="photo" accept="image/jpeg,image/png,image/webp">
                            <button type="submit" class="submit-review">Kirim Ulasan</button>
                        </form>
                    @endforeach
                </div>
            @elseif(auth()->check())
                <p>Belum ada pesanan selesai dan lunas yang bisa diulas.</p>
            @endif
        @else
            <p>Silakan <a href="{{ route('login') }}">login</a> untuk memberikan ulasan setelah membeli produk.</p>
        @endauth

        <div class="review-list">

            @forelse($product->reviews as $review)

                <article class="review-item">

                    <div class="review-user">
                        <strong>
                            <i class="fa-solid fa-circle-user" style="color:var(--green);"></i>
                            {{ $review->user->name ?? 'Pembeli Downstairs' }}
                        </strong>

                        <span class="review-date">
                            {{ $review->created_at->format('d M Y') }}
                        </span>
                    </div>

                    <div class="review-stars">
                        @for($i = 1; $i <= 5; $i++)
                            <i class="fa-solid fa-star" style="{{ $i <= $review->rating ? '' : 'color:#D9D6CE;' }}"></i>
                        @endfor
                    </div>

                    <p class="review-text">
                        {{ $review->review ?: 'Pembeli memberikan penilaian tanpa komentar.' }}
                    </p>

                    @if($review->photo)
                        <div style="margin-top:12px;">
                            <img src="{{ asset('storage/' . $review->photo) }}"
                                 alt="Foto ulasan pembeli"
                                 style="width:120px;height:120px;object-fit:cover;border-radius:12px;border:1px solid #EEE9DE;">
                        </div>
                    @endif

                </article>

            @empty

                <div class="empty-review">
                    <i class="fa-regular fa-comment-dots"></i>
                    <strong>Belum ada ulasan produk</strong>
                    <p>Ulasan pembeli akan ditampilkan di sini.</p>
                </div>

            @endforelse

        </div>



    </section>



    <!-- TOKO YANG MENJUAL -->
    <section class="section-card">

        <h2 class="section-heading">
            <i class="fa-solid fa-store" style="color:var(--green);"></i>
            Toko yang Menjual
        </h2>

        <div class="store-content">

            <div class="store-profile">

                @if($seller && $seller->store_logo)
                    <img
                        src="{{ asset('storage/' . $seller->store_logo) }}"
                        alt="{{ $storeName }}"
                        class="store-logo"
                    >
                @else
                    <div class="store-placeholder">
                        {{ strtoupper(substr($storeName, 0, 1)) }}
                    </div>
                @endif

                <div class="store-details">
                    <small>Produk dijual oleh</small>
                    <strong>{{ $storeName }}</strong>
                    <span>
                        <i class="fa-solid fa-circle-check"></i>
                        {{ $sellerApproved ? 'Seller Downstairs' : 'Official Downstairs' }}
                    </span>
                </div>

            </div>

            @if($sellerApproved)
                <a
                    href="{{ route('seller.public-store', $seller->id) }}"
                    class="store-button"
                >
                    Kunjungi Toko <i class="fa-solid fa-arrow-right"></i>
                </a>
            @else
                <a href="{{ route('products.index') }}" class="store-button">
                    Lihat Produk Lainnya <i class="fa-solid fa-arrow-right"></i>
                </a>
            @endif

        </div>
    </section>

    <!-- PRODUK LAIN DARI TOKO INI -->
    @if(isset($otherSellerProducts) && $otherSellerProducts->isNotEmpty())
        <section class="section-card other-products-section">
            <h2 class="section-heading">
                <i class="fa-solid fa-store" style="color:var(--pink);"></i>
                Produk Lain dari Toko Ini
            </h2>

            <div class="other-products-grid">
                @foreach($otherSellerProducts as $otherProduct)
                    <a href="{{ route('products.show', $otherProduct->slug) }}" class="other-product-card">
                        <div class="other-product-image">
                            @if($otherProduct->image)
                                <img src="{{ asset('storage/' . $otherProduct->image) }}" alt="{{ $otherProduct->name }}" loading="lazy">
                            @else
                                <div class="other-product-placeholder">
                                    <i class="fa-regular fa-image"></i>
                                </div>
                            @endif
                        </div>

                        <div class="other-product-info">
                            <h3>{{ $otherProduct->name }}</h3>
                            @if($otherProduct->price > 0 && $otherProduct->sale_price > 0 && $otherProduct->sale_price < $otherProduct->price)
                                <strong>Rp {{ number_format($otherProduct->sale_price, 0, ',', '.') }}</strong>
                                <del>Rp {{ number_format($otherProduct->price, 0, ',', '.') }}</del>
                            @else
                                <strong>Rp {{ number_format($otherProduct->price, 0, ',', '.') }}</strong>
                            @endif
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

</main>

<footer>
    &copy; {{ date('Y') }} Downstairs. A little place to feel at home.
</footer>

<script>
    function changePhoto(element, url) {
        const mainImage = document.getElementById('mainProductImage');

        if (mainImage) {
            mainImage.src = url;
        }

        document.querySelectorAll('.thumbnail').forEach(item => {
            item.classList.remove('active');
        });

        if (element) {
            element.classList.add('active');
        }
    }

    function changeQuantity(amount) {
        const input = document.getElementById('quantity');

        if (!input) return;

        const min = parseInt(input.min) || 1;
        const max = parseInt(input.max) || 1;
        let value = parseInt(input.value) || 1;

        value = Math.max(min, Math.min(max, value + amount));
        input.value = value;

        syncQuantity();
    }

    function syncQuantity() {
        const input = document.getElementById('quantity');

        if (!input) return;

        const min = parseInt(input.min) || 1;
        const max = parseInt(input.max) || 1;

        let value = parseInt(input.value) || 1;
        value = Math.max(min, Math.min(max, value));

        input.value = value;

        const cartQuantity = document.getElementById('cartQuantity');
        const buyNowQuantity = document.getElementById('buyNowQuantity');

        if (cartQuantity) cartQuantity.value = value;
        if (buyNowQuantity) buyNowQuantity.value = value;
    }

    // Sinkronisasi foto dengan gerakan swipe pada layar sentuh.
    const gallery = document.getElementById('galleryMain');
    let touchStartX = 0;

    if (gallery) {
        gallery.addEventListener('touchstart', function(event) {
            touchStartX = event.changedTouches[0].screenX;
        }, { passive: true });

        gallery.addEventListener('touchend', function(event) {
            const touchEndX = event.changedTouches[0].screenX;
            const difference = touchEndX - touchStartX;

            if (Math.abs(difference) < 45) return;

            const thumbnails = Array.from(document.querySelectorAll('.thumbnail'));

            if (thumbnails.length < 2) return;

            let currentIndex = thumbnails.findIndex(item => item.classList.contains('active'));

            if (currentIndex < 0) currentIndex = 0;

            let nextIndex = difference < 0
                ? (currentIndex + 1) % thumbnails.length
                : (currentIndex - 1 + thumbnails.length) % thumbnails.length;

            const nextThumbnail = thumbnails[nextIndex];
            const nextImage = nextThumbnail.querySelector('img');

            if (nextImage) {
                changePhoto(nextThumbnail, nextImage.src);
            }
        }, { passive: true });
    }

    syncQuantity();
</script>

</body>
</html>









