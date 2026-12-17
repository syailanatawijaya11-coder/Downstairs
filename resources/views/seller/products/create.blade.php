
@extends('layouts.seller')

@section('title', 'Tambah Produk')
@section('breadcrumb', 'Produk / Tambah Produk')
@section('page-title', 'Tambah Produk')

@section('intro')
    <div>
        <h2>Tambahkan Produk ke Toko Kamu!</h2>
        <p>Lengkapi informasi produk dengan jelas agar pelanggan tertarik untuk membelinya.</p>
    </div>
@endsection

@section('content')

<style>
    .form-card {
        background: white;
        border: 1px solid #EAE9E1;
        border-radius: 20px;
        padding: 26px;
        max-width: 900px;
    }

    .form-heading {
        margin-bottom: 24px;
    }

    .form-heading h2 {
        color: #5D7B3D;
        font-size: 17px;
        margin-bottom: 6px;
    }

    .form-heading p {
        color: #85877D;
        font-size: 11px;
    }

    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group.full {
        grid-column: 1 / -1;
    }

    .form-group label {
        display: block;
        font-size: 11px;
        font-weight: 700;
        color: #293321;
        margin-bottom: 9px;
    }

    .form-group label span {
        color: #E4568D;
    }

    .form-control {
        width: 100%;
        padding: 13px 14px;
        border: 1px solid #E5E6DD;
        border-radius: 11px;
        background: #FFFEFA;
        color: #293321;
        font-family: inherit;
        font-size: 11px;
        outline: none;
        transition: .2s;
    }

    .form-control:focus {
        border-color: #5D7B3D;
        box-shadow: 0 0 0 3px rgba(93,123,61,.09);
    }

    textarea.form-control {
        min-height: 120px;
        resize: vertical;
    }

    .form-hint {
        display: block;
        color: #85877D;
        font-size: 9px;
        margin-top: 7px;
        line-height: 1.6;
    }

    .error-text {
        display: block;
        color: #D13F70;
        font-size: 10px;
        margin-top: 6px;
    }

    .upload-box {
        border: 2px dashed #DCE4D4;
        border-radius: 14px;
        padding: 25px;
        background: #FAFCF7;
        text-align: center;
    }

    .upload-box .upload-icon {
        font-size: 30px;
        margin-bottom: 10px;
    }

    .upload-box p {
        color: #85877D;
        font-size: 10px;
        line-height: 1.8;
    }

    .upload-box input {
        margin-top: 12px;
        max-width: 100%;
        font-size: 10px;
    }

    .notice {
        padding: 15px;
        border-radius: 12px;
        background: #FFF5D9;
        color: #87691F;
        font-size: 10px;
        line-height: 1.8;
        margin: 22px 0;
    }

    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        flex-wrap: wrap;
        border-top: 1px solid #F0EEE8;
        padding-top: 22px;
        margin-top: 10px;
    }

    .btn-form {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 12px 20px;
        border-radius: 10px;
        font-family: inherit;
        font-size: 11px;
        font-weight: 700;
        text-decoration: none;
        border: none;
        cursor: pointer;
    }

    .btn-cancel {
        background: #F1F1EB;
        color: #666B5E;
    }

    .btn-submit {
        background: #5D7B3D;
        color: white;
    }

    .btn-submit:hover {
        background: #49632E;
    }

    @media(max-width: 650px) {
        .form-card {
            padding: 18px;
        }

        .form-grid {
            grid-template-columns: 1fr;
            gap: 0;
        }

        .form-group.full {
            grid-column: auto;
        }

        .form-actions {
            display: grid;
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="form-card">

    <div class="form-heading">
        <h2>Informasi Produk</h2>
        <p>Isi semua informasi yang diperlukan sebelum mengirim produk.</p>
    </div>

    @if($errors->any())
        <div class="notice" style="background:#FCE8EF;color:#B63868;">
            <strong>Periksa kembali data produk kamu:</strong>
            <ul style="padding-left:18px;margin-top:7px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('seller.products.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <div class="form-grid">

            <div class="form-group">
                <label>Nama Produk <span>*</span></label>
                <input
                    type="text"
                    name="name"
                    class="form-control"
                    value="{{ old('name') }}"
                    placeholder="Contoh: Sofa Minimalis"
                    required
                >
                @error('name')
                    <small class="error-text">{{ $message }}</small>
                @enderror
            </div>

 <div class="form-group">
    <label>Kategori Produk <span>*</span></label>

    <select name="category_id" class="form-control" required>
        <option value="">Pilih kategori</option>

        @foreach($categories as $category)
            <option value="{{ $category->id }}"
                {{ old('category_id') == $category->id ? 'selected' : '' }}>
                {{ $category->name }}
            </option>
        @endforeach
    </select>

    @error('category_id')
        <small class="error-text">{{ $message }}</small>
    @enderror
</div>

            <div class="form-group">
                <label>Harga Produk <span>*</span></label>
                <input
                    type="number"
                    name="price"
                    class="form-control"
                    value="{{ old('price') }}"
                    placeholder="Contoh: 250000"
                    min="1"
                    required
                >
                <small class="form-hint">Masukkan harga dalam Rupiah tanpa titik atau koma.</small>

                @error('price')
                    <small class="error-text">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label>Stok Produk <span>*</span></label>
                <input
                    type="number"
                    name="stock"
                    class="form-control"
                    value="{{ old('stock', 1) }}"
                    placeholder="Contoh: 10"
                    min="0"
                    required
                >

                @error('stock')
                    <small class="error-text">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group full">
                <label>Deskripsi Produk <span>*</span></label>
                <textarea
                    name="description"
                    class="form-control"
                    placeholder="Jelaskan bahan, ukuran, warna, fungsi, dan informasi produk lainnya..."
                    required
                >{{ old('description') }}</textarea>

                @error('description')
                    <small class="error-text">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group full">
                <label>Foto Utama Produk <span>*</span></label>

                <div class="upload-box">
                    <div class="upload-icon">📷</div>
                    <p>
                        Pilih foto utama produk yang jelas dan menarik.<br>
                        Format gambar: JPG, JPEG, PNG.
                    </p>

                    <input
                        type="file"
                        name="image"
                        accept="image/jpeg,image/png,image/jpg"
                        required
                    >
                </div>

                @error('image')
                    <small class="error-text">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group full">
                <label>Foto Tambahan Produk</label>

                <div class="upload-box">
                    <div class="upload-icon">🖼️</div>
                    <p>
                        Kamu bisa menambahkan beberapa foto dari sudut berbeda.<br>
                        Bagian ini boleh dikosongkan.
                    </p>

                    <input
                        type="file"
                        name="images[]"
                        accept="image/jpeg,image/png,image/jpg"
                        multiple
                    >
                </div>

                <small class="form-hint">Pilih beberapa foto sekaligus jika diperlukan.</small>

                @error('images')
                    <small class="error-text">{{ $message }}</small>
                @enderror

                @error('images.*')
                    <small class="error-text">{{ $message }}</small>
                @enderror
            </div>

        </div>

        <div class="notice">
            <strong>Perlu diketahui:</strong><br>
            Produk yang kamu tambahkan akan langsung aktif dan tampil di toko Downstairs.
        </div>

        <div class="form-actions">
            <a href="{{ route('seller.products.index') }}" class="btn-form btn-cancel">
                Batal
            </a>

            <button type="submit" class="btn-form btn-submit">
                Tambah Produk
            </button>
        </div>

    </form>
</div>

@endsection
