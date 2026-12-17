
@extends('layouts.seller')

@section('title', 'Katalog Downstairs')
@section('breadcrumb', 'Produk / Katalog Downstairs')
@section('page-title', 'Katalog Produk')

@section('intro')
    <div>
        <h2>Temukan Produk untuk Toko Kamu!</h2>
        <p>Pilih produk dari katalog Downstairs, tentukan harga jual, lalu tambahkan ke tokomu.</p>
    </div>
@endsection

@section('content')

<style>
    .catalog-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        margin-bottom: 22px;
    }

    .catalog-top p {
        color: #85877D;
        font-size: 11px;
    }

    .back-btn {
        display: inline-flex;
        padding: 11px 16px;
        background: #EDF3E8;
        color: #5D7B3D;
        text-decoration: none;
        border-radius: 10px;
        font-size: 10px;
        font-weight: 700;
    }

    .catalog-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 20px;
    }

    .catalog-card {
        background: white;
        border: 1px solid #EAE9E1;
        border-radius: 18px;
        overflow: hidden;
        transition: .2s;
    }

    .catalog-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(41,51,33,.07);
    }

    .catalog-image {
        width: 100%;
        height: 190px;
        object-fit: cover;
        background: #F4F1E9;
        display: block;
    }

    .catalog-body {
        padding: 17px;
    }

    .category-label {
        display: inline-block;
        background: #FCE8EF;
        color: #E4568D;
        border-radius: 20px;
        padding: 6px 10px;
        font-size: 9px;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .catalog-body h3 {
        color: #293321;
        font-size: 13px;
        margin-bottom: 7px;
    }

    .catalog-description {
        color: #85877D;
        font-size: 10px;
        line-height: 1.7;
        min-height: 34px;
        margin-bottom: 12px;
    }

    .original-price {
        color: #85877D;
        font-size: 10px;
    }

    .original-price strong {
        color: #5D7B3D;
        font-size: 14px;
    }

    .stock-info {
        color: #85877D;
        font-size: 9px;
        margin-top: 7px;
    }

    .seller-form {
        border-top: 1px solid #F0EEE8;
        margin-top: 15px;
        padding-top: 15px;
    }

    .seller-form label {
        display: block;
        font-size: 10px;
        font-weight: 700;
        color: #293321;
        margin-bottom: 7px;
    }

    .seller-input {
        width: 100%;
        padding: 11px;
        border: 1px solid #E5E6DD;
        border-radius: 9px;
        font-family: inherit;
        font-size: 11px;
        margin-bottom: 12px;
        outline: none;
    }

    .seller-input:focus {
        border-color: #5D7B3D;
    }

    .final-price {
        background: #EDF3E8;
        color: #5D7B3D;
        border-radius: 10px;
        padding: 11px;
        margin-bottom: 13px;
        font-size: 10px;
    }

    .final-price strong {
        display: block;
        font-size: 15px;
        margin-top: 5px;
    }

    .add-btn {
        display: block;
        width: 100%;
        padding: 12px;
        background: #E4568D;
        color: white;
        border: none;
        border-radius: 10px;
        font-family: inherit;
        font-size: 10px;
        font-weight: 700;
        cursor: pointer;
    }

    .add-btn:hover {
        background: #CF3D76;
    }

    .empty-state {
        background: white;
        border: 1px solid #EAE9E1;
        border-radius: 18px;
        text-align: center;
        padding: 55px 20px;
        grid-column: 1 / -1;
    }

    .empty-state h3 {
        color: #5D7B3D;
        font-size: 15px;
        margin-bottom: 8px;
    }

    .empty-state p {
        color: #85877D;
        font-size: 11px;
        line-height: 1.8;
    }

    .alert-error {
        background: #FCE8EF;
        color: #B63868;
        border-radius: 11px;
        padding: 13px 16px;
        font-size: 11px;
        margin-bottom: 18px;
    }

    .pagination {
        margin-top: 25px;
    }

    @media(max-width: 950px) {
        .catalog-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media(max-width: 600px) {
        .catalog-grid {
            grid-template-columns: 1fr;
        }

        .catalog-image {
            height: 210px;
        }
    }
</style>

<div class="catalog-top">
    <p>Produk yang tersedia untuk ditambahkan ke tokomu.</p>

    <a href="{{ route('seller.products.index') }}" class="back-btn">
        ← Kembali ke Produk Saya
    </a>
</div>

@if(session('error'))
    <div class="alert-error">
        {{ session('error') }}
    </div>
@endif

@if($errors->any())
    <div class="alert-error">
        @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

<div class="catalog-grid">

    @forelse($products as $product)

        <div class="catalog-card">

            @if($product->image)
                <img
                    src="{{ asset('storage/' . $product->image) }}"
                    class="catalog-image"
                    alt="{{ $product->name }}"
                >
            @else
                <img
                    src="https://placehold.co/500x350?text=Downstairs"
                    class="catalog-image"
                    alt="Produk Downstairs"
                >
            @endif

            <div class="catalog-body">

                <span class="category-label">
                    {{ $product->category->name ?? 'Tanpa Kategori' }}
                </span>

                <h3>{{ $product->name }}</h3>

                <p class="catalog-description">
                    {{ \Illuminate\Support\Str::limit($product->description ?? 'Tidak ada deskripsi produk.', 90) }}
                </p>

                <div class="original-price">
                    Harga produk Downstairs
                    <br>
                    <strong>
                        Rp{{ number_format($product->price, 0, ',', '.') }}
                    </strong>
                </div>

                <div class="stock-info">
                    Stok tersedia: {{ $product->stock }}
                </div>

                <form
                    action="{{ route('seller.products.add-catalog', $product->id) }}"
                    method="POST"
                    class="seller-form"
                    onsubmit="return confirm('Tambahkan produk ini ke tokomu?')"
                >
                    @csrf

                    <label>Harga Jual Toko (Rp)</label>

                    <input
                        type="number"
                        name="selling_price"
                        class="seller-input selling-price"
                        min="1"
                        step="1"
                        value="{{ old('selling_price') }}"
                        placeholder="Masukkan harga jual"
                        required
                    >

                    <label>Diskon (%)</label>

                    <input
                        type="number"
                        name="discount_percent"
                        class="seller-input discount-percent"
                        min="0"
                        max="100"
                        step="0.01"
                        value="{{ old('discount_percent', 0) }}"
                        placeholder="Contoh: 10"
                    >

                    <div class="final-price">
                        Harga setelah diskon
                        <strong class="final-price-value">Rp0</strong>
                    </div>

                    <button type="submit" class="add-btn">
                        + Tambahkan ke Toko
                    </button>

                </form>

            </div>
        </div>

    @empty

        <div class="empty-state">
            <h3>Belum Ada Produk Tersedia</h3>
            <p>
                Saat ini belum ada produk aktif dari Downstairs
                yang bisa kamu tambahkan ke toko.
            </p>
        </div>

    @endforelse

</div>

<div class="pagination">
    {{ $products->links() }}
</div>

<script>
document.querySelectorAll('.seller-form').forEach(function(form) {
    const priceInput = form.querySelector('.selling-price');
    const discountInput = form.querySelector('.discount-percent');
    const result = form.querySelector('.final-price-value');

    function calculatePrice() {
        let price = Number(priceInput.value) || 0;
        let discount = Number(discountInput.value) || 0;

        discount = Math.min(100, Math.max(0, discount));

        let finalPrice = price - (price * discount / 100);

        result.textContent = 'Rp' + Math.round(finalPrice).toLocaleString('id-ID');
    }

    priceInput.addEventListener('input', calculatePrice);
    discountInput.addEventListener('input', calculatePrice);

    calculatePrice();
});
</script>

@endsection
