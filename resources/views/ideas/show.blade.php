<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $idea->title }} | Downstairs</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *{box-sizing:border-box;margin:0;padding:0}
        body{font-family:Poppins,sans-serif;background:#FFFDF7;color:#231815}
        header{background:#4D0E12;padding:18px 6%;display:flex;justify-content:space-between}
        header a{color:white;text-decoration:none;font-size:13px;font-weight:600}
        .container{max-width:1100px;margin:auto;padding:35px 6% 70px}
        .back{color:#4D0E12;text-decoration:none;font-size:13px;font-weight:600}
        .category{color:#8B3035;font-size:11px;font-weight:800;letter-spacing:2px;margin-top:30px}
        h1{font-size:34px;margin:10px 0 15px}
        .description{font-size:14px;line-height:2;color:#6f6058;max-width:850px;margin-bottom:25px}
        .cover{width:100%;height:480px;object-fit:cover;border-radius:18px}
        .section-title{font-size:23px;margin:45px 0 8px}
        .sub{font-size:13px;color:#806f65;margin-bottom:22px}
        .grid{display:grid;grid-template-columns:repeat(4,1fr);gap:18px}
        .product{background:white;border-radius:14px;overflow:hidden;box-shadow:0 7px 22px #23181512}
        .product img{width:100%;height:175px;object-fit:cover}
        .product-info{padding:14px}
        .product h3{font-size:13px;margin-bottom:8px}
        .price{font-size:13px;color:#4D0E12;font-weight:800}
        .product a{display:block;margin-top:12px;color:#4D0E12;text-decoration:none;font-size:11px;font-weight:700}
        .empty{background:#F1DEA9;padding:25px;border-radius:12px;font-size:13px}
        @media(max-width:800px){.grid{grid-template-columns:repeat(2,1fr)}.cover{height:330px}}
        @media(max-width:500px){h1{font-size:27px}.grid{grid-template-columns:1fr 1fr}.product img{height:140px}}
    </style>
</head>
<body>
<header>
    <a href="{{ route('home') }}">DOWNSTAIRS</a>
    <a href="{{ route('ideas.index') }}">Ideas & Guides</a>
</header>

<main class="container">
    <a class="back" href="{{ route('ideas.index') }}">← Kembali ke Ideas & Guides</a>

    <div class="category">{{ strtoupper($idea->category) }}</div>
    <h1>{{ $idea->title }}</h1>
    <p class="description">{{ $idea->description }}</p>

    <img class="cover" src="{{ asset('storage/' . $idea->image) }}" alt="{{ $idea->title }}">

    <h2 class="section-title">Produk dalam Inspirasi Ini</h2>
    <p class="sub">Temukan produk yang digunakan untuk menciptakan tampilan ruangan ini.</p>

    @if($idea->products->isNotEmpty())
        <div class="grid">
            @foreach($idea->products as $product)
                <article class="product">
                    <a href="{{ route('products.show', $product->slug) }}">
                        <img src="{{ $product->image ? asset('storage/' . $product->image) : 'https://placehold.co/500x400?text=Downstairs' }}" alt="{{ $product->name }}">
                    </a>
                    <div class="product-info">
                        <h3>{{ $product->name }}</h3>
                        <div class="price">Rp{{ number_format($product->price, 0, ',', '.') }}</div>
                        <a href="{{ route('products.show', $product->slug) }}">Lihat Produk →</a>
                    </div>
                </article>
            @endforeach
        </div>
    @else
        <div class="empty">Produk untuk inspirasi ini belum ditambahkan.</div>
    @endif
</main>
</body>
</html>