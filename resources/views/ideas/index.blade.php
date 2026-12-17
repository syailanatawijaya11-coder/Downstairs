<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ideas & Guides | Downstairs</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *{box-sizing:border-box;margin:0;padding:0}
        body{font-family:Poppins,sans-serif;background:#FFFDF7;color:#231815}
        .top{background:#4D0E12;color:white;padding:18px 6%;display:flex;justify-content:space-between;align-items:center}
        .logo{font-size:22px;font-weight:800;letter-spacing:1px}
        .top a{color:white;text-decoration:none;font-size:13px}
        .hero{background:#A5BCD6;padding:65px 7%;text-align:center}
        .eyebrow{font-size:11px;letter-spacing:3px;font-weight:700;color:#4D0E12}
        h1{font-size:38px;margin:12px 0;color:#231815}
        .hero p{font-size:14px;color:#4A2E27;max-width:650px;margin:auto;line-height:1.8}
        .container{max-width:1250px;margin:auto;padding:45px 6%}
        .filters{display:flex;gap:10px;flex-wrap:wrap;margin-bottom:30px}
        .filters a{padding:9px 17px;border:1px solid #ddd2c4;border-radius:30px;text-decoration:none;color:#4A2E27;font-size:12px}
        .filters a.active,.filters a:hover{background:#4D0E12;color:white;border-color:#4D0E12}
        .grid{display:grid;grid-template-columns:repeat(3,1fr);gap:25px}
        .card{background:white;border-radius:16px;overflow:hidden;box-shadow:0 8px 25px #23181512;transition:.25s}
        .card:hover{transform:translateY(-5px);box-shadow:0 14px 30px #23181520}
        .card img{width:100%;height:235px;object-fit:cover}
        .info{padding:20px}
        .category{font-size:10px;font-weight:800;letter-spacing:1.5px;color:#8B3035}
        h2{font-size:18px;margin:9px 0;color:#231815}
        .desc{font-size:12px;line-height:1.8;color:#76665e;min-height:65px}
        .link{display:inline-block;margin-top:16px;color:#4D0E12;font-size:12px;font-weight:700;text-decoration:none}
        .empty{text-align:center;padding:60px 15px;color:#76665e;grid-column:1/-1}
        .pagination{margin-top:30px}
        @media(max-width:850px){.grid{grid-template-columns:repeat(2,1fr)}}
        @media(max-width:560px){h1{font-size:28px}.grid{grid-template-columns:1fr}.card img{height:220px}}
    </style>
</head>
<body>
<header class="top">
    <a class="logo" href="{{ route('home') }}">DOWNSTAIRS</a>
    <a href="{{ route('home') }}">← Kembali ke Home</a>
</header>

<section class="hero">
    <div class="eyebrow">GET INSPIRED WITH DOWNSTAIRS</div>
    <h1>Ideas & Guides</h1>
    <p>Temukan inspirasi desain ruangan, ide dekorasi, dan produk pilihan untuk membuat rumah terasa lebih nyaman.</p>
</section>

<main class="container">
    <nav class="filters">
        <a href="{{ route('ideas.index') }}" class="{{ !request('category') ? 'active' : '' }}">Semua</a>
        @foreach($categories as $category)
            <a href="{{ route('ideas.index', ['category' => $category]) }}"
               class="{{ request('category') === $category ? 'active' : '' }}">
                {{ $category }}
            </a>
        @endforeach
    </nav>

    <div class="grid">
        @forelse($ideas as $idea)
            <article class="card">
                <a href="{{ route('ideas.show', $idea->slug) }}">
                    <img src="{{ asset('storage/' . $idea->image) }}" alt="{{ $idea->title }}">
                </a>
                <div class="info">
                    <div class="category">{{ strtoupper($idea->category) }}</div>
                    <h2>{{ $idea->title }}</h2>
                    <p class="desc">{{ \Illuminate\Support\Str::limit($idea->description, 125) }}</p>
                    <a class="link" href="{{ route('ideas.show', $idea->slug) }}">Lihat Inspirasi →</a>
                </div>
            </article>
        @empty
            <div class="empty">
                <h2>Belum ada inspirasi desain</h2>
                <p>Inspirasi ruangan akan segera hadir di Downstairs.</p>
            </div>
        @endforelse
    </div>

    <div class="pagination">{{ $ideas->links() }}</div>
</main>
</body>
</html>