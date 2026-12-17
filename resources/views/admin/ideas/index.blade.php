<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Kelola Ideas & Guides | Downstairs</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
*{box-sizing:border-box;margin:0;padding:0}body{font-family:Poppins,sans-serif;background:#FFFDF7;color:#231815}
.sidebar{position:fixed;inset:0 auto 0 0;width:245px;background:#4D0E12;padding:30px 20px;color:white}
.brand{font-size:25px;font-weight:800}.brand small{display:block;font-size:10px;letter-spacing:3px}
.menu{margin-top:45px;display:grid;gap:9px}.menu a{color:white;text-decoration:none;padding:13px;border-radius:9px;font-size:12px;font-weight:600}.menu a.active,.menu a:hover{background:#A5BCD6;color:#231815}
.main{margin-left:245px;padding:35px;min-height:100vh}
.header{display:flex;justify-content:space-between;align-items:center;margin-bottom:25px;gap:15px}
h1{font-size:25px}.muted{color:#88776d;font-size:12px;margin-top:5px}
.btn{display:inline-block;background:#4D0E12;color:white;text-decoration:none;padding:12px 18px;border-radius:9px;font-size:12px;font-weight:700;border:0;cursor:pointer}
.alert{padding:13px 16px;border-radius:9px;background:#e5f3df;color:#315b27;margin-bottom:18px;font-size:13px}
.table-wrap{background:white;border-radius:14px;box-shadow:0 7px 25px #2318150c;overflow:auto}
table{width:100%;border-collapse:collapse;min-width:650px}th,td{text-align:left;padding:15px;border-bottom:1px solid #eee;font-size:12px}th{background:#A5BCD6;color:#231815}
.thumb{width:75px;height:58px;object-fit:cover;border-radius:7px}
.status{padding:5px 9px;border-radius:20px;background:#f1dea9;font-size:10px;font-weight:700}
.actions{display:flex;gap:7px;align-items:center}.edit{color:#4D0E12;font-weight:700;text-decoration:none}
.delete{background:#a32c32;color:white;border:0;padding:7px 10px;border-radius:6px;cursor:pointer;font-size:10px}
.pagination{padding:20px}
@media(max-width:750px){.sidebar{position:static;width:100%;height:auto;padding:18px}.menu{display:flex;flex-wrap:wrap;margin-top:15px}.main{margin:0;padding:22px 15px}.header{align-items:flex-start;flex-direction:column}}
</style>
</head>
<body>
<aside class="sidebar">
    <div class="brand">DOWNSTAIRS<small>ADMIN PANEL</small></div>
    <nav class="menu">
        <a href="{{ route('admin.dashboard') }}">Dashboard</a>
        <a href="{{ route('admin.products.index') }}">Kelola Produk</a>
        <a href="{{ route('admin.categories.index') }}">Kelola Kategori</a>
        <a href="{{ route('admin.orders.index') }}">Kelola Pesanan</a>
        <a href="{{ route('admin.ideas.index') }}" class="active">Ideas & Guides</a>
        <a href="{{ route('home') }}">Lihat Website ↗</a>
    </nav>
</aside>
<main class="main">
    <div class="header">
        <div><h1>Ideas & Guides</h1><p class="muted">Kelola inspirasi desain ruangan dan produk yang digunakan.</p></div>
        <a class="btn" href="{{ route('admin.ideas.create') }}">+ Tambah Inspirasi</a>
    </div>

    @if(session('success'))<div class="alert">{{ session('success') }}</div>@endif

    <div class="table-wrap">
        <table>
            <thead><tr><th>Foto</th><th>Nama Inspirasi</th><th>Kategori</th><th>Produk</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
            @forelse($ideas as $idea)
                <tr>
                    <td><img class="thumb" src="{{ asset('storage/' . $idea->image) }}" alt=""></td>
                    <td><strong>{{ $idea->title }}</strong></td>
                    <td>{{ $idea->category }}</td>
                    <td>{{ $idea->products_count }} produk</td>
                    <td><span class="status">{{ $idea->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                    <td>
                        <div class="actions">
                            <a class="edit" href="{{ route('admin.ideas.edit', $idea->id) }}">Edit</a>
                            <form method="POST" action="{{ route('admin.ideas.destroy', $idea->id) }}" onsubmit="return confirm('Hapus inspirasi ini?')">
                                @csrf @method('DELETE')
                                <button class="delete" type="submit">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6">Belum ada inspirasi desain.</td></tr>
            @endforelse
            </tbody>
        </table>
        <div class="pagination">{{ $ideas->links() }}</div>
    </div>
</main>
</body>
</html>