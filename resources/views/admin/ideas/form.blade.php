<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ $editing ? 'Edit' : 'Tambah' }} Inspirasi | Downstairs</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
*{box-sizing:border-box}body{margin:0;background:#FFFDF7;color:#231815;font-family:Poppins,sans-serif}
.sidebar{position:fixed;inset:0 auto 0 0;width:245px;background:#4D0E12;padding:30px 20px;color:white}
.brand{font-size:25px;font-weight:800}.brand small{display:block;font-size:10px;letter-spacing:3px}
.menu{margin-top:45px;display:grid;gap:9px}.menu a{color:white;text-decoration:none;padding:13px;border-radius:9px;font-size:12px;font-weight:600}.menu a.active,.menu a:hover{background:#A5BCD6;color:#231815}
.main{margin-left:245px;padding:35px;max-width:1100px}
h1{font-size:25px}.muted{font-size:12px;color:#88776d;margin:6px 0 25px}
.panel{background:white;border-radius:15px;padding:25px;box-shadow:0 7px 25px #2318150c}
label{display:block;font-size:12px;font-weight:700;margin:17px 0 8px}
input[type=text],textarea,select{width:100%;padding:12px;border:1px solid #ddd4ca;border-radius:8px;font:13px Poppins,sans-serif}
textarea{min-height:125px;resize:vertical}
.products{display:grid;grid-template-columns:repeat(2,1fr);gap:10px;margin-top:10px}
.product-option{border:1px solid #eee4dc;border-radius:9px;padding:10px;display:flex;gap:9px;align-items:center;font-size:11px}
.product-option input{accent-color:#4D0E12}
.preview{width:180px;max-width:100%;height:120px;object-fit:cover;border-radius:9px;margin-top:10px}
.actions{display:flex;gap:10px;margin-top:25px;align-items:center}
.btn{border:0;background:#4D0E12;color:white;padding:12px 20px;border-radius:8px;font:700 12px Poppins;cursor:pointer;text-decoration:none}
.cancel{color:#4D0E12;text-decoration:none;font-size:12px;font-weight:700}
.error{color:#a32c32;font-size:11px;margin-top:5px}
@media(max-width:750px){.sidebar{position:static;width:auto;padding:18px}.menu{display:flex;flex-wrap:wrap;margin-top:15px}.main{margin:0;padding:20px 14px}.products{grid-template-columns:1fr}}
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
    <h1>{{ $editing ? 'Edit Inspirasi Desain' : 'Tambah Inspirasi Desain' }}</h1>
    <p class="muted">Isi informasi desain ruangan dan pilih produk yang digunakan.</p>

    <div class="panel">
        <form method="POST"
              action="{{ $editing ? route('admin.ideas.update', $idea->id) : route('admin.ideas.store') }}"
              enctype="multipart/form-data">
            @csrf
            @if($editing) @method('PUT') @endif

            <label>Nama Inspirasi</label>
            <input type="text" name="title" value="{{ old('title', $idea->title) }}" placeholder="Contoh: Warm Minimalist Living Room" required>
            @error('title')<div class="error">{{ $message }}</div>@enderror

            <label>Kategori Ruangan</label>
            <select name="category" required>
                <option value="">Pilih kategori</option>
                @foreach(['Living Room','Bedroom','Dining Room','Kitchen','Workspace','Small Space','Outdoor'] as $category)
                    <option value="{{ $category }}" @selected(old('category', $idea->category) === $category)>{{ $category }}</option>
                @endforeach
            </select>
            @error('category')<div class="error">{{ $message }}</div>@enderror

            <label>Deskripsi Desain</label>
            <textarea name="description" placeholder="Jelaskan konsep desain, warna, suasana, dan tips penataan ruangan..." required>{{ old('description', $idea->description) }}</textarea>
            @error('description')<div class="error">{{ $message }}</div>@enderror

            <label>Foto Desain Ruangan {{ $editing ? '(opsional jika tidak ingin diganti)' : '' }}</label>
            <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp" {{ $editing ? '' : 'required' }}>
            @if($editing && $idea->image)
                <img class="preview" src="{{ asset('storage/' . $idea->image) }}" alt="Foto saat ini">
            @endif
            @error('image')<div class="error">{{ $message }}</div>@enderror

            <label>Produk yang Digunakan</label>
            <p class="muted">Pilih satu atau beberapa produk aktif dari katalog Downstairs.</p>

            <div class="products">
                @foreach($products as $product)
                    <label class="product-option">
                        <input type="checkbox" name="product_ids[]" value="{{ $product->id }}"
                            @checked(in_array($product->id, old('product_ids', $idea->products->pluck('id')->all())))>
                        <span>{{ $product->name }}<br>Rp{{ number_format($product->price, 0, ',', '.') }}</span>
                    </label>
                @endforeach
            </div>
            @if($products->isEmpty())
                <p class="error">Belum ada produk aktif untuk dipilih.</p>
            @endif
            @error('product_ids.*')<div class="error">{{ $message }}</div>@enderror

            <label>Status Inspirasi</label>
            <select name="is_active" required>
                <option value="1" @selected((string)old('is_active', $idea->exists ? (int)$idea->is_active : 1) === '1')>Aktif - Tampilkan ke Customer</option>
                <option value="0" @selected((string)old('is_active', $idea->exists ? (int)$idea->is_active : 1) === '0')>Nonaktif - Sembunyikan</option>
            </select>

            <div class="actions">
                <button class="btn" type="submit">{{ $editing ? 'Simpan Perubahan' : 'Simpan Inspirasi' }}</button>
                <a class="cancel" href="{{ route('admin.ideas.index') }}">Batal</a>
            </div>
        </form>
    </div>
</main>
</body>
</html>