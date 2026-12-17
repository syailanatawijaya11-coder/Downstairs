<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Downstairs</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #FFF9EF;
            color: #293321;
        }

        a {
            text-decoration: none;
        }

        /* HEADER */

        header {
            background: #5D7B3D;
            padding: 17px 6%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 15px rgba(41,51,33,.10);
        }

        .logo {
            color: #FFFFFF;
            font-size: 25px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .back {
            color: #FFFFFF;
            font-size: 12px;
            font-weight: 600;
            padding: 10px 17px;
            border: 1px solid rgba(255,255,255,.5);
            border-radius: 9px;
            transition: .2s;
        }

        .back:hover {
            background: #FFFFFF;
            color: #5D7B3D;
        }

        /* MAIN */

        .container {
            max-width: 1250px;
            margin: 45px auto 75px;
            padding: 0 6%;
        }

        .page-heading {
            margin-bottom: 30px;
        }

        .eyebrow {
            color: #E4568D;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 3px;
            margin-bottom: 8px;
        }

        .page-heading h1 {
            font-size: 32px;
            font-weight: 800;
            letter-spacing: -1px;
            color: #293321;
        }

        .page-heading p {
            color: #85877D;
            font-size: 13px;
            margin-top: 7px;
        }

        .checkout-layout {
            display: grid;
            grid-template-columns: minmax(0, 1.55fr) minmax(300px, .85fr);
            gap: 25px;
            align-items: start;
        }

        .checkout-left {
            min-width: 0;
        }

        .card {
            background: #FFFFFF;
            padding: 25px;
            border: 1px solid #EEE9DE;
            border-radius: 17px;
            margin-bottom: 20px;
            box-shadow: 0 5px 20px rgba(41,51,33,.04);
        }

        .card-heading {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
        }

        .heading-icon {
            width: 39px;
            height: 39px;
            display: grid;
            place-items: center;
            border-radius: 11px;
            background: #EDF3E7;
            color: #5D7B3D;
            font-size: 16px;
        }

        .card-heading h2 {
            color: #293321;
            font-size: 16px;
            font-weight: 700;
        }

        .card-heading p {
            color: #99998F;
            font-size: 11px;
            margin-top: 3px;
        }

        /* ADDRESS */

        .address-option {
            display: flex;
            gap: 13px;
            padding: 17px;
            border: 1px solid #EAE7DE;
            border-radius: 12px;
            margin-bottom: 12px;
            cursor: pointer;
            transition: .2s;
        }

        .address-option:last-child {
            margin-bottom: 0;
        }

        .address-option:hover {
            border-color: #A7C7E4;
            background: #FBFCF8;
        }

        .address-option:has(input:checked) {
            border: 1.5px solid #5D7B3D;
            background: #F5F8F0;
        }

        .address-option input {
            accent-color: #5D7B3D;
            margin-top: 4px;
            flex-shrink: 0;
        }

        .address-info {
            flex: 1;
            min-width: 0;
        }

        .address-name {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 9px;
            margin-bottom: 7px;
        }

        .address-name strong {
            color: #293321;
            font-size: 13px;
        }

        .default-badge {
            background: #EDF3E7;
            color: #5D7B3D;
            padding: 4px 8px;
            border-radius: 20px;
            font-size: 9px;
            font-weight: 700;
        }

        .address-info p {
            color: #85877D;
            font-size: 11px;
            line-height: 1.8;
            overflow-wrap: anywhere;
        }

        .address-phone {
            color: #514F46 !important;
            font-weight: 600;
            margin-bottom: 3px;
        }

        .add-address {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-top: 16px;
            color: #5D7B3D;
            font-size: 12px;
            font-weight: 700;
        }

        .add-address:hover {
            color: #E4568D;
        }

        .empty-address {
            background: #FFF9EF;
            border: 1px dashed #D9D4C7;
            border-radius: 12px;
            padding: 22px;
            text-align: center;
        }

        .empty-address i {
            color: #5D7B3D;
            font-size: 25px;
            margin-bottom: 10px;
        }

        .empty-address p {
            color: #85877D;
            font-size: 12px;
            line-height: 1.8;
        }

        /* PRODUCTS */

        .product-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 15px 0;
            border-bottom: 1px solid #F0EEE7;
        }

        .product-item:first-of-type {
            padding-top: 0;
        }

        .product-item:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .product-image {
            width: 82px;
            height: 82px;
            flex-shrink: 0;
            border-radius: 12px;
            overflow: hidden;
            background: #F5F1E8;
            display: grid;
            place-items: center;
            color: #5D7B3D;
            font-size: 25px;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .product-info {
            flex: 1;
            min-width: 0;
        }

        .product-info h3 {
            color: #293321;
            font-size: 13px;
            font-weight: 700;
            line-height: 1.6;
            overflow-wrap: anywhere;
        }

        .product-info p {
            color: #85877D;
            font-size: 11px;
            margin-top: 5px;
        }

        .product-price {
            color: #5D7B3D;
            font-size: 13px;
            font-weight: 800;
            white-space: nowrap;
            text-align: right;
        }

        /* SUMMARY */

        .summary-card {
            position: sticky;
            top: 20px;
        }

        .summary-card h2 {
            color: #293321;
            font-size: 17px;
            font-weight: 800;
            padding-bottom: 17px;
            border-bottom: 1px solid #F0EEE7;
            margin-bottom: 18px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            margin: 14px 0;
            color: #85877D;
            font-size: 12px;
        }

        .summary-row span:last-child {
            color: #514F46;
            font-weight: 600;
            text-align: right;
        }

        .summary-total {
            border-top: 1px dashed #DDD8CC;
            padding-top: 18px;
            margin-top: 20px;
            align-items: center;
        }

        .summary-total span:first-child {
            color: #293321;
            font-size: 13px;
            font-weight: 700;
        }

        .summary-total span:last-child {
            color: #5D7B3D;
            font-size: 19px;
            font-weight: 800;
        }

        .shipping-note {
            background: #FFF9EF;
            border-radius: 9px;
            padding: 11px;
            color: #85877D;
            font-size: 10px;
            line-height: 1.7;
            margin-top: 15px;
        }

        .btn-checkout {
            display: block;
            width: 100%;
            border: none;
            background: #5D7B3D;
            color: #FFFFFF;
            padding: 15px;
            border-radius: 11px;
            font-family: inherit;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            margin-top: 22px;
            transition: .2s;
        }

        .btn-checkout:hover:not(:disabled) {
            background: #48632E;
            transform: translateY(-1px);
        }

        .btn-checkout:disabled {
            background: #AAB99B;
            cursor: not-allowed;
            opacity: .75;
        }

        .secure-note {
            text-align: center;
            color: #99998F;
            font-size: 10px;
            margin-top: 13px;
        }

        .secure-note i {
            color: #5D7B3D;
            margin-right: 4px;
        }

        .error {
            color: #D64545;
            font-size: 11px;
            margin-top: 9px;
        }

        .alert-error {
            background: #FFF0EF;
            color: #B83F3F;
            border: 1px solid #F3D0CC;
            padding: 13px 16px;
            border-radius: 10px;
            font-size: 12px;
            margin-bottom: 20px;
        }

        /* FOOTER */

        footer {
            background: #FFFFFF;
            border-top: 1px solid #EEE9DE;
            text-align: center;
            padding: 25px 6%;
            color: #85877D;
            font-size: 11px;
        }

        @media(max-width: 850px) {
            .checkout-layout {
                grid-template-columns: 1fr;
            }

            .summary-card {
                position: static;
            }
        }

        @media(max-width: 600px) {
            header {
                padding: 15px 5%;
            }

            .logo {
                font-size: 21px;
            }

            .back {
                font-size: 10px;
                padding: 9px 11px;
            }

            .container {
                margin: 30px auto 55px;
                padding: 0 5%;
            }

            .page-heading h1 {
                font-size: 27px;
            }

            .card {
                padding: 18px;
                border-radius: 14px;
            }

            .product-image {
                width: 68px;
                height: 68px;
            }

            .product-info h3 {
                font-size: 12px;
            }

            .product-price {
                font-size: 11px;
            }
        }
    /* NAVBAR CHECKOUT - MENYESUAIKAN NAVBAR KERANJANG */
.header {
    display: block;
    background: #5D7B3D;
    padding: 17px 6% 0;
    border-bottom: none;
}

.top-header {
    display: grid;
    grid-template-columns: 210px minmax(180px, 1fr) auto;
    align-items: center;
    gap: 25px;
}

.header .logo {
    display: flex;
    align-items: center;
    gap: 9px;
    color: #fff;
    font-size: 24px;
    font-weight: 800;
    letter-spacing: 0;
}

.header .logo img {
    width: 58px;
    height: 58px;
    object-fit: contain;
}

.header .logo span {
    color: #fff;
}

.search-box {
    height: 46px;
    background: #FFFFFF;
    border: 1px solid rgba(255,255,255,.35);
    border-radius: 30px;
    display: flex;
    align-items: center;
    padding: 0 19px;
    gap: 12px;
}

.search-box i {
    color: #F6C94D;
}

.search-box input {
    width: 100%;
    min-width: 0;
    background: transparent;
    border: none;
    outline: none;
    color: white;
}

.search-box input::placeholder {
    color: #777777;
}

.header-actions {
    display: flex;
    align-items: center;
    gap: 15px;
    color: #fff;
}

.header-actions form {
    margin: 0;
}

.header-greeting {
    font-size: 12px;
    white-space: nowrap;
    color: #fff;
}

.cart-link {
    font-size: 20px;
    color: #fff;
    position: relative;
}

.cart-count {
    position: absolute;
    top: -9px;
    right: -10px;
    background: #F6C94D;
    color: #293321;
    border-radius: 50%;
    font-size: 9px;
    width: 17px;
    height: 17px;
    display: grid;
    place-items: center;
}

.btn-login {
    padding: 10px 21px;
    border-radius: 30px;
    font-size: 11px;
    font-weight: 700;
    border: 1px solid #fff;
    cursor: pointer;
    background: #fff;
    color: #5D7B3D;
}

.nav-links {
    display: flex;
    flex-wrap: wrap;
    gap: 27px;
    padding: 19px 0;
    margin-top: 10px;
    font-size: 12px;
}

.nav-links a {
    color: #fff;
    text-decoration: none;
}

.nav-links a:hover {
    color: #F6C94D;
}

@media(max-width: 850px) {
    .top-header {
        grid-template-columns: 1fr auto;
        gap: 15px;
    }

    .search-box {
        grid-column: 1 / -1;
        grid-row: 2;
    }

    .header-actions {
        justify-content: flex-end;
    }

    .nav-links {
        gap: 18px;
    }
}

@media(max-width: 600px) {
    .header {
        padding: 13px 5% 0;
    }

    .header .logo {
        font-size: 20px;
    }

    .header .logo img {
        width: 43px;
        height: 43px;
    }

    .header-actions {
        gap: 10px;
    }

    .header-greeting {
        display: none;
    }

    .btn-login {
        padding: 8px 13px;
    }

    .nav-links {
        flex-wrap: nowrap;
        overflow-x: auto;
        white-space: nowrap;
        gap: 20px;
        padding: 15px 0;
        scrollbar-width: none;
    }

    .nav-links::-webkit-scrollbar {
        display: none;
    }
}

/* CHECKOUT FULL WIDTH - MENYESUAIKAN HALAMAN KERANJANG */
.container {
    width: 100% !important;
    max-width: none !important;
    margin: 0 !important;
    padding: 35px 6% 60px !important;
    box-sizing: border-box;
}

@media (max-width: 850px) {
    .container {
        padding: 28px 4% 45px !important;
    }
}

@media (max-width: 600px) {
    .container {
        padding: 22px 5% 35px !important;
    }
}

/* PILIHAN PENGANTARAN DAN PEMBAYARAN */
.checkout-choice-card { margin-top: 22px; }
.checkout-choice-card h2 { margin-bottom: 9px; }
.checkout-choice-card h2 i { color: #5D7B3D; margin-right: 8px; }
.choice-description {
    display: block; color: #777; font-size: 12px;
    line-height: 1.6; margin: 5px 0 16px;
}
.checkout-choice-grid {
    display: grid; grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 12px;
}
.checkout-choice {
    display: flex; align-items: flex-start; gap: 10px;
    padding: 16px 13px; border: 1.5px solid #E2E7DC;
    border-radius: 12px; cursor: pointer; background: #fff;
}
.checkout-choice:has(input:checked) {
    border-color: #5D7B3D; background: #F4F8EF;
}
.checkout-choice input {
    accent-color: #5D7B3D; margin-top: 3px; flex-shrink: 0;
}
.choice-content {
    display: flex; flex-direction: column; gap: 6px; min-width: 0;
}
.choice-content strong { color: #293321; font-size: 13px; }
.choice-content small { color: #777; font-size: 11px; line-height: 1.5; }
.choice-content b { color: #5D7B3D; font-size: 11px; }
.payment-note { color: #777; font-size: 11px; line-height: 1.6; margin-top: 15px; }
@media(max-width: 600px) {
    .checkout-choice-grid { grid-template-columns: 1fr; }
    .checkout-choice { padding: 13px; }
}
</style>
</head>

<body>

<header class="header">
    <div class="top-header">
        <a href="{{ route('home') }}" class="logo">
            <img src="{{ asset('images/logo-downstairs.png') }}" alt="Logo Downstairs">
            <span>downstairs</span>
        </a>

        <form action="{{ route('products.index') }}" method="GET" class="search-box">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input
                type="search"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari furniture, dekorasi, atau toko..."
            >
        </form>

        <div class="header-actions">
            <a href="{{ route('cart.index') }}" class="cart-link">
                <i class="fa-solid fa-cart-shopping"></i>
                <span class="cart-count">{{ $carts->sum('quantity') }}</span>
            </a>

            <span class="header-greeting">
                Hi, {{ auth()->user()->name }}
            </span>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="btn btn-login" type="submit">Logout</button>
            </form>
        </div>
    </div>

    <nav class="nav-links">
        <a href="{{ route('products.index') }}">Semua Produk</a>
        <a href="{{ route('products.index') }}">Furniture</a>
        <a href="{{ route('products.index') }}">Dekorasi</a>
        <a href="{{ route('products.index') }}">Ruang Tamu</a>
        <a href="{{ route('products.index') }}">Ruang Makan</a>
        <a href="{{ route('products.index') }}">Penyimpanan</a>
    </nav>
</header>

<main class="container">

    <div class="page-heading">
        <div class="eyebrow">COMPLETE YOUR ORDER</div>
        <h1>Checkout</h1>
        <p>Pastikan alamat dan produk pesananmu sudah benar sebelum melanjutkan.</p>
    </div>

    @if(session('error'))
        <div class="alert-error">
            <i class="fa-solid fa-circle-exclamation"></i>
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert-error">
            <i class="fa-solid fa-circle-exclamation"></i>
            Periksa kembali data checkout kamu.
        </div>
    @endif

    @php
        $defaultAddress = $addresses->firstWhere('is_default', true) ?? $addresses->first();
        $selectedAddressId = old('address_id', $defaultAddress?->id);
    @endphp

    <form action="{{ route('checkout.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="checkout-layout">

            <div class="checkout-left">

                <!-- ALAMAT PENGIRIMAN -->
                <section class="card">
                    <div class="card-heading">
                        <div class="heading-icon">
                            <i class="fa-solid fa-location-dot"></i>
                        </div>
                        <div>
                            <h2>Alamat Pengiriman</h2>
                            <p>Pilih alamat tujuan pesananmu.</p>
                        </div>
                    </div>

                    @forelse($addresses as $address)
                        <label class="address-option">
                            <input
                                type="radio"
                                name="address_id"
                                value="{{ $address->id }}"
                                {{ (string) $selectedAddressId === (string) $address->id ? 'checked' : '' }}
                                required
                            >

                            <div class="address-info">
                                <div class="address-name">
                                    <strong>{{ $address->recipient_name }}</strong>

                                    @if($address->is_default)
                                        <span class="default-badge">ALAMAT UTAMA</span>
                                    @endif
                                </div>

                                <p class="address-phone">
                                    <i class="fa-solid fa-phone"></i>
                                    {{ $address->phone }}
                                </p>

                                <p>
                                    {{ $address->full_address }}<br>
                                    {{ $address->district }}, {{ $address->city }}<br>
                                    {{ $address->province }} {{ $address->postal_code }}
                                </p>
                            </div>
                        </label>
                    @empty
                        <div class="empty-address">
                            <i class="fa-solid fa-map-location-dot"></i>
                            <p>Kamu belum memiliki alamat pengiriman.</p>
                            <p>Tambahkan alamat terlebih dahulu agar pesanan dapat diproses.</p>
                        </div>
                    @endforelse

                    <a href="{{ route('customer.addresses') }}" class="add-address">
                        <i class="fa-solid fa-plus"></i>
                        {{ $addresses->isEmpty() ? 'Tambah Alamat Pengiriman' : 'Kelola Alamat Pengiriman' }}
                    </a>

                    @error('address_id')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </section>

                <!-- OPSI PENGANTARAN -->
                <section class="card checkout-choice-card">
                    <h2><i class="fa-solid fa-truck"></i> Opsi Pengantaran</h2>
                    <p class="choice-description">Semua pilihan gratis ongkir ke seluruh Indonesia.</p>

                    <div class="checkout-choice-grid">
                        <label class="checkout-choice">
                            <input type="radio" name="shipping_method" value="regular" {{ old('shipping_method', 'regular') === 'regular' ? 'checked' : '' }} required>
                            <span class="choice-content">
                                <strong>Reguler</strong>
                                <small>Pengantaran reguler</small>
                                <b>GRATIS</b>
                            </span>
                        </label>
                        <label class="checkout-choice">
                            <input type="radio" name="shipping_method" value="express" {{ old('shipping_method') === 'express' ? 'checked' : '' }} required>
                            <span class="choice-content">
                                <strong>Express</strong>
                                <small>Pengantaran lebih cepat</small>
                                <b>GRATIS</b>
                            </span>
                        </label>
                        <label class="checkout-choice">
                            <input type="radio" name="shipping_method" value="same_day" {{ old('shipping_method') === 'same_day' ? 'checked' : '' }} required>
                            <span class="choice-content">
                                <strong>Same Day</strong>
                                <small>Jika tersedia di wilayah tujuan</small>
                                <b>GRATIS</b>
                            </span>
                        </label>
                    </div>
                    @error('shipping_method')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </section>

                                <!-- METODE PEMBAYARAN -->
                <section class="card checkout-choice-card">
                    <h2><i class="fa-solid fa-wallet"></i> Metode Pembayaran</h2>
                    <p class="choice-description">Pilih metode pembayaran pesananmu.</p>

                    <div class="checkout-choice-grid">
                        <label class="checkout-choice">
                            <input type="radio" name="payment_method" value="bank_transfer" {{ old('payment_method', 'bank_transfer') === 'bank_transfer' ? 'checked' : '' }} required>
                            <span class="choice-content">
                                <strong>Transfer Bank Mandiri</strong>
                                <small>Transfer manual ke rekening Downstairs</small>
                            </span>
                        </label>

                        <label class="checkout-choice">
                            <input type="radio" name="payment_method" value="qris" {{ old('payment_method') === 'qris' ? 'checked' : '' }} required>
                            <span class="choice-content">
                                <strong>QRIS</strong>
                                <small>Bayar dengan scan kode QRIS</small>
                            </span>
                        </label>

                        <label class="checkout-choice">
                            <input type="radio" name="payment_method" value="cod" {{ old('payment_method') === 'cod' ? 'checked' : '' }} required>
                            <span class="choice-content">
                                <strong>COD</strong>
                                <small>Bayar saat pesanan diterima</small>
                            </span>
                        </label>
                    </div>

                    @error('payment_method')
                        <div class="error">{{ $message }}</div>
                    @enderror

                    <div id="payment-bank" class="payment-instruction" style="display:none; margin-top:18px; padding:18px; background:#FFF9EF; border-radius:12px;">
                        <h3>Instruksi Transfer Bank</h3>
                        <p>Silakan transfer pembayaran ke rekening berikut:</p>
                        <p><strong>Bank:</strong> Mandiri</p>
                        <p><strong>Nomor Rekening:</strong> 1050019833189</p>
                        <p><strong>Atas Nama:</strong> DOWNSTAIRS</p>
                        <p>Pastikan nominal transfer sesuai dengan total pembayaran pesanan.</p>
                    </div>

                    <div id="payment-qris" class="payment-instruction" style="display:none; margin-top:18px; padding:18px; background:#FFF9EF; border-radius:12px;">
                        <h3>Instruksi Pembayaran QRIS</h3>
                        <p>Scan kode QRIS Downstairs menggunakan aplikasi pembayaran yang mendukung QRIS.</p>
                        <img src="{{ asset('images/qris-downstairs.png') }}" alt="QRIS Downstairs" style="display:block; width:100%; max-width:280px; height:auto; margin:15px auto; border-radius:10px;">
                        <p>Pastikan pembayaran berhasil dan nominalnya sesuai dengan total pesanan.</p>
                    </div>

                    <div id="payment-cod" class="payment-instruction" style="display:none; margin-top:18px; padding:18px; background:#FFF9EF; border-radius:12px;">
                        <h3>Instruksi COD</h3>
                        <p>Silakan siapkan pembayaran tunai sesuai total pesanan. Pembayaran dilakukan saat pesanan diterima.</p>
                    </div>
                    <div id="payment-proof-wrap" style="display:none; margin-top:18px; padding:18px; background:#FFF9EF; border-radius:12px;">
                        <h3>Upload Bukti Pembayaran</h3>
                        <p>Upload bukti transfer atau pembayaran QRIS dalam format JPG, JPEG, atau PNG (maksimal 5 MB).</p>
                        <input
                            type="file"
                            id="payment-proof"
                            name="payment_proof"
                            accept=".jpg,.jpeg,.png,image/jpeg,image/png"
                        >
                        @error('payment_proof')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>
                </section>

                <script>
                    document.querySelectorAll('input[name="payment_method"]').forEach(function(input) {
                        input.addEventListener('change', updatePaymentInstruction);
                    });

                    function updatePaymentInstruction() {
                        document.querySelectorAll('.payment-instruction').forEach(function(element) {
                            element.style.display = 'none';
                        });

                        const selected = document.querySelector('input[name="payment_method"]:checked');
                        const proofWrap = document.getElementById('payment-proof-wrap');
                        const proofInput = document.getElementById('payment-proof');

                        if (selected) {
                            const instruction = document.getElementById('payment-' + selected.value);

                            if (instruction) {
                                instruction.style.display = 'block';
                            }

                            const needsProof = ['bank_transfer', 'qris'].includes(selected.value);

                            proofWrap.style.display = needsProof ? 'block' : 'none';
                            proofInput.required = needsProof;
                        }
                    }

                    updatePaymentInstruction();
                </script>
<!-- PRODUK PESANAN -->
                <section class="card">
                    <div class="card-heading">
                        <div class="heading-icon">
                            <i class="fa-solid fa-box-open"></i>
                        </div>
                        <div>
                            <h2>Produk yang Dipesan</h2>
                            <p>{{ $carts->sum('quantity') }} item dalam pesananmu.</p>
                        </div>
                    </div>

                    @foreach($carts as $cart)
                        @php
                            $product = $cart->product;
                            $price = $cart->sellerProduct
                                ? $cart->sellerProduct->final_price
                                : ($product->price ?? 0);
                            $itemSubtotal = $price * $cart->quantity;
                        @endphp

                        <div class="product-item">
                            <div class="product-image">
                                @if($product && $product->image)
                                    <img
                                        src="{{ asset('storage/' . $product->image) }}"
                                        alt="{{ $product->name }}"
                                    >
                                @else
                                    <i class="fa-solid fa-couch"></i>
                                @endif
                            </div>

                            <div class="product-info">
                                <h3>{{ $product->name ?? 'Produk tidak tersedia' }}</h3>
                                <p>
                                    {{ $cart->quantity }} barang
                                    @if($cart->sellerProduct && $cart->sellerProduct->seller)
                                        ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â· Seller: {{ $cart->sellerProduct->seller->name ?? 'Seller' }}
                                    @endif
                                </p>
                            </div>

                            <div class="product-price">
                                Rp {{ number_format($itemSubtotal, 0, ',', '.') }}
                            </div>
                        </div>
                    @endforeach
                </section>

            </div>

            <!-- RINGKASAN PESANAN -->
            <aside class="card summary-card">
                <h2>Ringkasan Pesanan</h2>

                <div class="summary-row">
                    <span>Total Produk</span>
                    <span>{{ $carts->sum('quantity') }} item</span>
                </div>

                <div class="summary-row">
                    <span>Subtotal Produk</span>
                    <span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                </div>

                <div class="summary-row">
                    <span>Biaya Pengiriman</span>
                    <span>Rp 0</span>
                </div>

                <div class="summary-row summary-total">
                    <span>Total Pembayaran</span>
                    <span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                </div>

                <div class="shipping-note">
                    <i class="fa-solid fa-circle-info"></i>
                    Biaya pengiriman belum dikenakan pada tahap checkout ini.
                </div>

                <button
                    type="submit"
                    class="btn-checkout"
                    {{ $addresses->isEmpty() ? 'disabled' : '' }}
                >
                    <i class="fa-solid fa-bag-shopping"></i>
                    Buat Pesanan
                </button>

                @if($addresses->isEmpty())
                    <p class="error">
                        Tambahkan alamat pengiriman terlebih dahulu.
                    </p>
                @endif

                <div class="secure-note">
                    <i class="fa-solid fa-shield-halved"></i>
                    Pastikan detail pesanan sudah benar.
                </div>
            </aside>

        </div>
    </form>

</main>

<footer>
    <p>ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â© {{ date('Y') }} Downstairs. All rights reserved.</p>
    <p>Made with love for your home.</p>
</footer>

</body>
</html>