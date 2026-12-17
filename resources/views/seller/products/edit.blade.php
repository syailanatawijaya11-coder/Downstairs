@extends('layouts.seller')

@section('title', 'Edit Produk')
@section('breadcrumb', 'Produk / Edit Produk')
@section('page-title', 'Edit Produk')

@section('intro')
    <div>
        <h2>Atur Produk Toko Kamu!</h2>
        <p>Perbarui informasi, harga, stok, dan foto produk tokomu.</p>
    </div>
<script>
(function () {
    const mainInput = document.getElementById('main-photo-input');
    const mainWrap = document.getElementById('main-photo-wrap');
    const mainPreview = document.getElementById('main-photo-preview');
    const removeMain = document.getElementById('remove-main-photo');
    const deleteMain = document.getElementById('delete-main-image');

    if (mainInput) {
        mainInput.addEventListener('change', function () {
            if (this.files && this.files[0]) {
                mainPreview.src = URL.createObjectURL(this.files[0]);
                deleteMain.value = '0';
                mainWrap.style.display = 'block';
                removeMain.style.display = 'flex';
            }
        });
    }

    if (removeMain) {
        removeMain.addEventListener('click', function () {
            deleteMain.value = '1';
            mainWrap.style.display = 'none';
            if (mainInput) mainInput.value = '';
        });
    }

    document.querySelectorAll('.remove-extra-photo').forEach(function (button) {
        button.addEventListener('click', function () {
            const item = this.closest('.photo-item');
            const checkbox = item.querySelector('.photo-delete-input');

            checkbox.checked = true;
            item.classList.add('is-marked-delete');
        });
    });
})();
</script>
@endsection

@section('content')

@php
    $product = $sellerProduct->product;
@endphp

<style>
    .edit-card {
        width: 100%;
        max-width: 1200px;
        background: #fff;
        border: 1px solid #EAE9E1;
        border-radius: 20px;
        padding: 30px;
    }

    .edit-section {
        margin-bottom: 28px;
        padding-bottom: 25px;
        border-bottom: 1px solid #F0EEE8;
    }

    .section-title {
        color: #5D7B3D;
        font-size: 18px;
        font-weight: 800;
        margin-bottom: 20px;
    }

    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 18px;
    }

    .form-group {
        margin-bottom: 17px;
    }

    .form-group.full {
        grid-column: 1 / -1;
    }

    .form-group label {
        display: block;
        color: #293321;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 9px;
    }

    .form-control {
        width: 100%;
        padding: 13px 14px;
        border: 1px solid #E5E6DD;
        border-radius: 10px;
        background: #FFFEFA;
        color: #293321;
        font-family: inherit;
        font-size: 13px;
        outline: none;
    }

    .form-control:focus {
        border-color: #5D7B3D;
        box-shadow: 0 0 0 3px rgba(93,123,61,.10);
    }

    textarea.form-control {
        min-height: 125px;
        resize: vertical;
    }

    .form-hint {
        display: block;
        color: #85877D;
        font-size: 11px;
        margin-top: 7px;
        line-height: 1.6;
    }

    .error-text {
        display: block;
        color: #D13F70;
        font-size: 11px;
        margin-top: 6px;
    }

    .photo-box {
        background: #FFF9EF;
        border: 1px solid #EAE9E1;
        border-radius: 15px;
        padding: 20px;
        margin-bottom: 18px;
    }

    .photo-box h3 {
        font-size: 14px;
        color: #293321;
        margin-bottom: 15px;
    }

    .main-photo {
        width: 150px;
        height: 150px;
        object-fit: cover;
        border-radius: 13px;
        border: 1px solid #E5E6DD;
        display: block;
        margin-bottom: 12px;
        background: #F0EEE8;
    }

    .photo-gallery {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(145px, 1fr));
        gap: 15px;
        margin-bottom: 20px;
    }

    .photo-item {
        border: 1px solid #EAE9E1;
        border-radius: 12px;
        padding: 9px;
        background: white;
    }

    .photo-item img {
        width: 100%;
        height: 125px;
        object-fit: cover;
        border-radius: 8px;
        display: block;
        margin-bottom: 10px;
    }

    .delete-photo {
        display: flex;
        align-items: center;
        gap: 7px;
        color: #D13F70;
        font-size: 11px;
        font-weight: 700;
        cursor: pointer;
    }

    .delete-photo input {
        accent-color: #E4568D;
        width: 15px;
        height: 15px;
    }

    .price-preview {
        background: #EDF3E8;
        border-radius: 12px;
        padding: 16px;
        margin: 5px 0 20px;
        color: #5D7B3D;
        font-size: 12px;
    }

    .price-preview strong {
        display: block;
        font-size: 22px;
        margin-top: 5px;
    }

    .commission-info {
        background: #FCE8EF;
        color: #A83D68;
        padding: 16px;
        border-radius: 12px;
        font-size: 12px;
        line-height: 1.8;
        margin-bottom: 20px;
    }

    .notice {
        background: #FFF5D9;
        color: #87691F;
        border-radius: 11px;
        padding: 15px;
        font-size: 12px;
        line-height: 1.8;
        margin-bottom: 20px;
    }

    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        flex-wrap: wrap;
        padding-top: 20px;
    }

    .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 13px 21px;
        border: none;
        border-radius: 10px;
        font-family: inherit;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
    }

    .btn-back {
        background: #F1F1EB;
        color: #666B5E;
    }

    .btn-save {
        background: #5D7B3D;
        color: white;
    }

    .btn-save:hover {
        background: #49652E;
    }

    @media(max-width: 650px) {
        .edit-card {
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

        .photo-gallery {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    .photo-container-row {
        display: grid;
        grid-template-columns: minmax(0, .8fr) minmax(0, 1.2fr);
        gap: 18px;
        align-items: stretch;
    }

    .photo-box {
        margin-bottom: 0;
        min-width: 0;
    }

    .photo-preview-wrap,
    .photo-item {
        position: relative;
    }

    .photo-preview-wrap {
        width: 100%;
        max-width: 180px;
    }

    .main-photo {
        width: 100%;
        height: 165px;
        margin-bottom: 0;
    }

    .photo-gallery {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 18px;
    }

    .photo-item {
        width: 115px;
        max-width: 115px;
        padding: 6px;
    }

    .photo-item img {
        width: 100%;
        height: 100px;
        margin-bottom: 0;
    }

    .photo-remove-btn {
        position: absolute;
        top: 5px;
        right: 5px;
        width: 28px;
        height: 28px;
        border: none;
        border-radius: 50%;
        background: #E4568D;
        color: white;
        font-size: 20px;
        font-weight: 700;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 2px 7px rgba(0,0,0,.18);
        z-index: 2;
    }

    .photo-remove-btn:hover {
        background: #c83d74;
        transform: scale(1.06);
    }

    .photo-delete-input {
        display: none !important;
    }

    .photo-item.is-marked-delete {
        display: none;
    }

    .photo-upload-area {
        margin-top: 16px;
    }

    @media (max-width: 650px) {
        .photo-container-row {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="edit-card">

    @if($errors->any())
        <div class="notice" style="background:#FCE8EF;color:#B63868;">
            <strong>Ada data yang perlu diperbaiki:</strong>
            <ul style="padding-left:18px;margin-top:7px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('seller.products.update', $sellerProduct->id) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="edit-section">
            <h2 class="section-title">Informasi Produk</h2>

            <div class="form-grid">

                <div class="form-group full">
                    <label>Nama Produk</label>
                    <input type="text"
                           name="name"
                           class="form-control"
                           value="{{ old('name', $product->name) }}"
                           placeholder="Masukkan nama produk"
                           required>
                    @error('name')
                        <small class="error-text">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group full">
                    <label>Kategori Produk</label>
                    <select name="category_id" class="form-control" required>
                        <option value="">Pilih kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <small class="error-text">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group full">
                    <label>Deskripsi Produk</label>
                    <textarea name="description"
                              class="form-control"
                              placeholder="Jelaskan detail produk kamu..."
                              required>{{ old('description', $product->description) }}</textarea>
                    @error('description')
                        <small class="error-text">{{ $message }}</small>
                    @enderror
                </div>

            </div>
        </div>

        <div class="edit-section">
    <h2 class="section-title">Harga dan Persediaan</h2>

    <div class="form-grid">
        <div class="form-group">
            <label>Harga Jual Toko (Rp)</label>
            <input type="number"
                   name="selling_price"
                   class="form-control selling-price"
                   min="1"
                   step="1"
                   value="{{ old('selling_price', $sellerProduct->selling_price) }}"
                   required>
            @error('selling_price')
                <small class="error-text">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label>Diskon (%)</label>
            <input type="number"
                   name="discount_percent"
                   class="form-control discount-percent"
                   min="0"
                   max="100"
                   step="0.01"
                   value="{{ old('discount_percent', $sellerProduct->discount_percent) }}">
            @error('discount_percent')
                <small class="error-text">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label>Stok Produk</label>
            <input type="number"
                   name="stock"
                   class="form-control"
                   min="0"
                   value="{{ old('stock', $product->stock) }}"
                   required>
            @error('stock')
                <small class="error-text">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label>Status Produk</label>
            <select name="is_active" class="form-control" required>
                <option value="1" {{ old('is_active', $sellerProduct->is_active) ? 'selected' : '' }}>Aktif</option>
                <option value="0" {{ !old('is_active', $sellerProduct->is_active) ? 'selected' : '' }}>Nonaktif</option>
            </select>
            @error('is_active')
                <small class="error-text">{{ $message }}</small>
            @enderror
        </div>
    </div>

    <div class="price-preview">
        Harga setelah diskon
        <strong id="final-price">Rp0</strong>
    </div>

    <div class="commission-info">
        <strong>Rincian Penjualan</strong><br>
        Komisi Downstairs (10%): <strong id="commission">Rp0</strong><br>
        Estimasi pendapatan toko (90%): <strong id="revenue">Rp0</strong>
    </div>
</div>

<div class="edit-section">
    <h2 class="section-title">Foto Produk</h2>

    <div class="photo-container-row">
        <div class="photo-box">
            <h3>Foto Utama</h3>

            <div class="photo-preview-wrap" id="main-photo-wrap">
                @if($product->image)
                    <img id="main-photo-preview"
                         class="main-photo"
                         src="{{ asset('storage/' . $product->image) }}"
                         alt="{{ $product->name }}">
                    <button type="button"
                            class="photo-remove-btn"
                            id="remove-main-photo"
                            title="Hapus foto utama">&times;</button>
                @else
                    <img id="main-photo-preview"
                         class="main-photo"
                         src="https://placehold.co/180x165?text=Foto+Produk"
                         alt="Preview foto utama">
                    <button type="button"
                            class="photo-remove-btn"
                            id="remove-main-photo"
                            style="display:none;"
                            title="Hapus foto utama">&times;</button>
                @endif
            </div>

            <input type="hidden"
                   name="delete_main_image"
                   id="delete-main-image"
                   value="0">

            <div class="form-group photo-upload-area">
                <label for="main-photo-input">Ganti Foto Utama</label>
                <input type="file"
                       name="image"
                       id="main-photo-input"
                       class="form-control"
                       accept="image/jpeg,image/png,image/jpg,image/webp">
                <small class="form-hint">Format JPG, PNG, atau WEBP. Maksimal 5 MB.</small>
                @error('image')
                    <small class="error-text">{{ $message }}</small>
                @enderror
            </div>
        </div>

        <div class="photo-box">
            <h3>Foto Tambahan</h3>

            @if($product->images->count())
                <div class="photo-gallery">
                    @foreach($product->images as $photo)
                        <div class="photo-item">
                            <img src="{{ asset('storage/' . $photo->image) }}"
                                 alt="Foto tambahan produk">
                            <input type="checkbox"
                                   class="photo-delete-input"
                                   name="delete_images[]"
                                   value="{{ $photo->id }}">
                            <button type="button"
                                    class="photo-remove-btn remove-extra-photo"
                                    title="Hapus foto">&times;</button>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="form-hint" style="margin-bottom:15px;">
                    Belum ada foto tambahan.
                </p>
            @endif

            @error('delete_images')
                <small class="error-text">{{ $message }}</small>
            @enderror

            <div class="form-group photo-upload-area">
                <label>Tambah Foto Tambahan</label>
                <input type="file"
                       name="images[]"
                       class="form-control"
                       accept="image/jpeg,image/png,image/jpg,image/webp"
                       multiple>
                <small class="form-hint">
                    Kamu bisa memilih beberapa foto sekaligus. Maksimal 10 foto tambahan setiap kali menyimpan.
                </small>
                @error('images')
                    <small class="error-text">{{ $message }}</small>
                @enderror
                @error('images.*')
                    <small class="error-text">{{ $message }}</small>
                @enderror
            </div>
        </div>
    </div>
</div>
<div class="notice">
            Perubahan produk akan langsung disimpan ke tokomu. Produk tidak perlu menunggu persetujuan Admin.
        </div>

        <div class="form-actions">
            <a href="{{ route('seller.products.index') }}" class="btn btn-back">
                Kembali
            </a>

            <button type="submit" class="btn btn-save">
                Simpan Perubahan
            </button>
        </div>

    </form>
</div>

<script>
(function() {
    const priceInput = document.querySelector('.selling-price');
    const discountInput = document.querySelector('.discount-percent');

    const finalPrice = document.getElementById('final-price');
    const commission = document.getElementById('commission');
    const revenue = document.getElementById('revenue');

    function rupiah(value) {
        return 'Rp' + Math.round(value).toLocaleString('id-ID');
    }

    function calculate() {
        const price = Number(priceInput.value) || 0;
        const discount = Math.min(100, Math.max(0, Number(discountInput.value) || 0));

        const final = price - (price * discount / 100);
        const fee = final * 0.10;

        finalPrice.textContent = rupiah(final);
        commission.textContent = rupiah(fee);
        revenue.textContent = rupiah(final - fee);
    }

    priceInput.addEventListener('input', calculate);
    discountInput.addEventListener('input', calculate);
    calculate();

    const mainInput = document.getElementById('main-photo-input');
    const mainPreview = document.getElementById('main-photo-preview');

    mainInput.addEventListener('change', function() {
        if (this.files && this.files[0]) {
            mainPreview.src = URL.createObjectURL(this.files[0]);
        }
    });
})();
</script>

<script>
(function () {
    const mainInput = document.getElementById('main-photo-input');
    const mainWrap = document.getElementById('main-photo-wrap');
    const mainPreview = document.getElementById('main-photo-preview');
    const removeMain = document.getElementById('remove-main-photo');
    const deleteMain = document.getElementById('delete-main-image');

    if (mainInput) {
        mainInput.addEventListener('change', function () {
            if (this.files && this.files[0]) {
                mainPreview.src = URL.createObjectURL(this.files[0]);
                deleteMain.value = '0';
                mainWrap.style.display = 'block';
                removeMain.style.display = 'flex';
            }
        });
    }

    if (removeMain) {
        removeMain.addEventListener('click', function () {
            deleteMain.value = '1';
            mainWrap.style.display = 'none';
            if (mainInput) mainInput.value = '';
        });
    }

    document.querySelectorAll('.remove-extra-photo').forEach(function (button) {
        button.addEventListener('click', function () {
            const item = this.closest('.photo-item');
            const checkbox = item.querySelector('.photo-delete-input');

            checkbox.checked = true;
            item.classList.add('is-marked-delete');
        });
    });
})();
</script>
@endsection