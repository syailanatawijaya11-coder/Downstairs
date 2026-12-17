<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $seller->store_name ?? 'Toko Seller' }} - Downstairs</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --green: #5D7B3D;
            --pink: #E4568D;
            --blue: #A7C7E4;
            --yellow: #F6C94D;
            --soft-pink: #F29BB9;
            --cream: #FFF9EF;
            --dark: #293321;
            --muted: #858579;
            --white: #FFFFFF;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: var(--cream);
            color: var(--dark);
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        /* NAVBAR */
        .navbar {
            background: var(--green);
            min-height: 76px;
            padding: 0 7%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            box-shadow: 0 4px 15px rgba(41, 51, 33, .10);
        }

        .logo {
            color: white;
            font-size: 26px;
            font-weight: 800;
            letter-spacing: -1px;
        }

        .logo span {
            color: var(--yellow);
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 28px;
        }

        .nav-links a {
            color: white;
            font-size: 13px;
            font-weight: 500;
            transition: .2s;
        }

        .nav-links a:hover {
            color: var(--yellow);
        }

        .nav-back {
            border: 1px solid rgba(255,255,255,.65);
            padding: 10px 18px;
            border-radius: 30px;
        }

        /* PAGE */
        .container {
            max-width: 1250px;
            margin: 42px auto 75px;
            padding: 0 6%;
        }

        .page-heading {
            margin-bottom: 25px;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #FCE2EC;
            color: var(--pink);
            border-radius: 30px;
            padding: 7px 14px;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.2px;
            margin-bottom: 12px;
        }

        .eyebrow::before {
            content: '';
            width: 7px;
            height: 7px;
            background: var(--pink);
            border-radius: 50%;
        }

        .page-heading h1 {
            font-size: 32px;
            line-height: 1.3;
            font-weight: 800;
            letter-spacing: -.8px;
        }

        .page-heading h1 span {
            color: var(--pink);
        }

        .page-heading p {
            color: var(--muted);
            font-size: 13px;
            margin-top: 8px;
        }

        /* STORE CARD */
        .store-card {
            position: relative;
            overflow: hidden;
            background: white;
            border: 1px solid #F0E9DE;
            border-radius: 20px;
            padding: 27px;
            margin-bottom: 25px;
            box-shadow: 0 5px 20px rgba(41,51,33,.045);
        }

        .store-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 7px;
            background: linear-gradient(90deg,
                var(--pink) 0 30%,
                var(--yellow) 30% 55%,
                var(--blue) 55% 78%,
                var(--green) 78% 100%);
        }

        .store-card-heading {
            display: flex;
            align-items: center;
            gap: 13px;
            margin-bottom: 22px;
        }

        .heading-icon {
            width: 43px;
            height: 43px;
            border-radius: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
            background: #FCE2EC;
        }

        .store-card-heading h2 {
            font-size: 16px;
            font-weight: 700;
        }

        .store-card-heading p {
            color: var(--muted);
            font-size: 11px;
            margin-top: 3px;
        }

        .store-profile {
            display: flex;
            align-items: center;
            gap: 22px;
            padding: 22px;
            border-radius: 16px;
            background: linear-gradient(110deg, #FFF0F5 0%, #FFF9EF 55%, #EEF6FC 100%);
        }

        .store-logo {
            width: 105px;
            height: 105px;
            flex-shrink: 0;
            border-radius: 20px;
            background: white;
            border: 4px solid white;
            box-shadow: 0 3px 12px rgba(41,51,33,.09);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            color: var(--pink);
            font-size: 38px;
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

        .store-badge {
            display: inline-block;
            background: var(--yellow);
            color: #594719;
            border-radius: 20px;
            padding: 6px 12px;
            font-size: 10px;
            font-weight: 800;
            margin-bottom: 9px;
        }

        .store-info h3 {
            font-size: 23px;
            font-weight: 800;
            margin-bottom: 6px;
            overflow-wrap: anywhere;
        }

        .store-info p {
            color: #77776E;
            font-size: 12px;
            line-height: 1.8;
        }

        .store-decoration {
            display: flex;
            gap: 7px;
            margin-top: 13px;
        }

        .store-decoration span {
            width: 24px;
            height: 7px;
            border-radius: 10px;
        }

        .store-decoration span:nth-child(1) { background: var(--pink); }
        .store-decoration span:nth-child(2) { background: var(--yellow); }
        .store-decoration span:nth-child(3) { background: var(--blue); }
        .store-decoration span:nth-child(4) { background: var(--green); }
        .store-stats {
            display: flex;
            align-items: center;
            gap: 18px;
            margin-top: 15px;
            color: var(--muted);
            font-size: 12px;
        }

        .store-stats strong {
            color: var(--dark);
            font-size: 14px;
        }

        .store-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 17px;
        }

        .store-action-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 11px 20px;
            border: 0;
            border-radius: 12px;
            font-family: inherit;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            transition: .2s ease;
        }

        .follow-btn {
            background: var(--green);
            color: white;
        }

        .follow-btn:hover {
            background: #49632F;
            transform: translateY(-2px);
        }

        .follow-btn.following {
            background: var(--blue);
            color: var(--dark);
        }

        .chat-btn {
            background: var(--pink);
            color: white;
        }

        .chat-btn:hover {
            background: #D9477C;
            transform: translateY(-2px);
        }

        .store-action-btn:disabled {
            opacity: .7;
            cursor: not-allowed;
        }

        /* PRODUCT CARD */
        .products-card {
            background: white;
            border: 1px solid #F0E9DE;
            border-radius: 20px;
            padding: 27px;
            box-shadow: 0 5px 20px rgba(41,51,33,.045);
        }

        .products-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 22px;
        }

        .products-title {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .products-title .heading-icon {
            background: #EAF3FB;
        }

        .products-title h2 {
            font-size: 16px;
            font-weight: 700;
        }

        .products-title p {
            color: var(--muted);
            font-size: 11px;
            margin-top: 3px;
        }

        .product-count {
            background: #FFF2C9;
            color: #80621A;
            padding: 8px 14px;
            border-radius: 30px;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .product-list {
            display: flex;
            flex-direction: column;
        }

        .product-item {
            display: flex;
            align-items: center;
            gap: 20px;
            padding: 19px 0;
            border-bottom: 1px solid #F0EEE7;
        }

        .product-item:first-child {
            border-top: 1px solid #F0EEE7;
        }

        .product-image {
            width: 105px;
            height: 105px;
            flex-shrink: 0;
            overflow: hidden;
            border-radius: 15px;
            background: #EEF5FA;
            border: 1px solid #E6EDF2;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .3s;
        }

        .product-item:hover .product-image img {
            transform: scale(1.06);
        }

        .product-info {
            flex: 1;
            min-width: 0;
        }

        .category-label {
            display: inline-block;
            background: #E8F2FB;
            color: #477CA8;
            padding: 5px 11px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .product-info h3 {
            font-size: 15px;
            font-weight: 700;
            margin-bottom: 7px;
            overflow-wrap: anywhere;
        }

        .product-price {
            color: var(--pink);
            font-size: 16px;
            font-weight: 800;
        }

        .product-action {
            flex-shrink: 0;
        }

        .detail-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            background: var(--green);
            color: white;
            padding: 11px 18px;
            border-radius: 30px;
            font-size: 11px;
            font-weight: 700;
            transition: .2s;
        }

        .detail-button:hover {
            background: #49632E;
            transform: translateY(-2px);
        }

        .empty-state {
            text-align: center;
            padding: 55px 20px;
            background: #FFF8E7;
            border: 1px dashed #EBD58E;
            border-radius: 15px;
        }

        .empty-icon {
            font-size: 42px;
            margin-bottom: 12px;
        }

        .empty-state h3 {
            font-size: 16px;
            margin-bottom: 7px;
        }

        .empty-state p {
            font-size: 12px;
            color: var(--muted);
        }

        /* PAGINATION */
        .pagination-wrapper {
            margin-top: 25px;
            display: flex;
            justify-content: center;
        }

        .pagination-wrapper nav {
            display: flex;
            justify-content: center;
        }

        .pagination-wrapper svg {
            width: 17px;
            height: 17px;
        }

        .pagination-wrapper span,
        .pagination-wrapper a {
            font-size: 12px;
        }

        /* FOOTER */
        footer {
            background: var(--green);
            color: white;
            padding: 25px 7%;
            text-align: center;
            font-size: 11px;
        }

        footer strong {
            color: var(--yellow);
        }

        @media (max-width: 700px) {
            .navbar {
                padding: 15px 5%;
                flex-wrap: wrap;
            }

            .nav-links {
                gap: 15px;
            }

            .nav-links a {
                font-size: 11px;
            }

            .container {
                margin-top: 28px;
                padding: 0 5%;
            }

            .page-heading h1 {
                font-size: 26px;
            }

            .store-card,
            .products-card {
                padding: 19px;
            }

            .store-profile {
                align-items: flex-start;
                padding: 16px;
                gap: 14px;
            }

            .store-logo {
                width: 75px;
                height: 75px;
                border-radius: 15px;
                font-size: 28px;
            }

            .store-info h3 {
                font-size: 17px;
            }

            .store-info p {
                font-size: 11px;
            }

            .product-item {
                gap: 13px;
            }

            .product-image {
                width: 78px;
                height: 78px;
            }

            .product-info h3 {
                font-size: 12px;
            }

            .product-price {
                font-size: 14px;
            }

            .detail-button {
                padding: 9px 12px;
                font-size: 10px;
            }
        }

        @media (max-width: 450px) {
            .navbar {
                align-items: flex-start;
            }

            .logo {
                font-size: 23px;
            }

            .nav-links {
                width: 100%;
                justify-content: space-between;
            }

            .store-profile {
                flex-direction: column;
            }

            .products-heading {
                align-items: flex-start;
            }

            .product-item {
                flex-wrap: wrap;
            }

            .product-info {
                flex: 1;
                min-width: calc(100% - 100px);
            }

            .product-action {
                width: 100%;
                padding-left: 91px;
            }

            .detail-button {
                width: 100%;
            }
        }
    </style>
</head>

<body>

<header class="navbar">
    <a href="{{ url('/') }}" class="logo">Downstairs<span>.</span></a>

    <nav class="nav-links">
        <a href="{{ url('/') }}">Beranda</a>
        <a href="{{ route('products.index') }}">Produk</a>
        <a href="{{ route('cart.index') }}">Keranjang</a>
        <a href="{{ route('products.index') }}" class="nav-back">← Kembali</a>
    </nav>
</header>

<main class="container">

    <section class="page-heading">
        <div class="eyebrow">DOWNSTAIRS HOME & LIVING</div>
        <h1>Kenali <span>Toko Seller</span></h1>
        <p>Temukan berbagai pilihan produk menarik dari toko ini.</p>
    </section>

    <section class="store-card">
        <div class="store-card-heading">
            <div class="heading-icon">🏡</div>
            <div>
                <h2>Informasi Toko</h2>
                <p>Kenali lebih dekat toko pilihanmu</p>
            </div>
        </div>

        <div class="store-profile">
            <div class="store-logo">
                @if(!empty($seller->store_logo))
                    <img src="{{ asset('storage/' . $seller->store_logo) }}" alt="Logo {{ $seller->store_name }}">
                @else
                    {{ strtoupper(substr($seller->store_name ?? 'S', 0, 1)) }}
                @endif
            </div>

            <div class="store-info">
                <span class="store-badge">✦ SELLER DOWNSTAIRS</span>
                <h3>{{ $seller->store_name ?? 'Toko Seller' }}</h3>
                <p>{{ $seller->description ?: 'Selamat datang di toko kami. Temukan produk pilihan yang cocok untuk melengkapi rumahmu.' }}</p>

                <div class="store-decoration">
                    <span></span><span></span><span></span><span></span>
                </div>                <div class="store-stats">
                    <span><strong>{{ number_format($followerCount) }}</strong> Pengikut</span>
                    <span><strong>{{ $products->total() }}</strong> Produk</span>
                </div>

                <div class="store-actions">
                    @auth
                        @if(auth()->id() !== $seller->id)
                            <form action="{{ route('seller.store.follow', $seller->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="store-action-btn follow-btn {{ $isFollowing ? 'following' : '' }}">
                                    {{ $isFollowing ? '✓ Mengikuti' : '+ Ikuti Toko' }}
                                </button>
                            </form>

                            <form action="{{ route('chat.open', $seller->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="store-action-btn chat-btn">
                                    <i class="fa-regular fa-comments"></i>
                                    Chat Toko
                                </button>
                            </form>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="store-action-btn follow-btn">
                            + Ikuti Toko
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </section>

    <section class="products-card">
        <div class="products-heading">
            <div class="products-title">
                <div class="heading-icon">🛍️</div>
                <div>
                    <h2>Produk dari Toko Ini</h2>
                    <p>Pilihan produk yang tersedia di toko</p>
                </div>
            </div>

            <span class="product-count">{{ $products->total() }} Produk</span>
        </div>

        @if($products->count() > 0)
            <div class="product-list">
                @foreach($products as $product)
                    <article class="product-item">
                        <div class="product-image">
                            @if(!empty($product->image))
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                            @else
                                <div style="height:100%;display:flex;align-items:center;justify-content:center;font-size:30px;">🏠</div>
                            @endif
                        </div>

                        <div class="product-info">
                            <span class="category-label">
                                {{ $product->category->name ?? 'Home & Living' }}
                            </span>
                            <h3>{{ $product->name }}</h3>
                            <div class="product-price">
                                Rp{{ number_format($product->price, 0, ',', '.') }}
                            </div>
                        </div>

                        <div class="product-action">
                            <a href="{{ route('products.show', $product->slug) }}" class="detail-button">
                                Lihat Detail <span>→</span>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>

            @if(method_exists($products, 'links'))
                <div class="pagination-wrapper">
                    {{ $products->links() }}
                </div>
            @endif
        @else
            <div class="empty-state">
                <div class="empty-icon">🪴</div>
                <h3>Belum Ada Produk</h3>
                <p>Seller ini belum menambahkan produk untuk ditampilkan.</p>
            </div>
        @endif
    </section>

</main>

<footer>
    © {{ date('Y') }} <strong>Downstairs.</strong> A little place to feel at home.
</footer>

</body>
</html>