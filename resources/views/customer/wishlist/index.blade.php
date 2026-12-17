@extends('customer.layouts.account')

@section('title', 'Wishlist Saya | Downstairs')
@section('heading', 'Wishlist Saya')
@section('description', 'Simpan produk favoritmu dan temukan kembali kapan saja.')

@section('content')
<div class="wishlist-page">

    <div class="wishlist-banner">
        <div>
            <span class="wishlist-label">YOUR FAVORITES</span>
            <h2>Produk Favoritmu</h2>
            <p>Kumpulan produk yang menarik perhatianmu.</p>
        </div>
        <div class="wishlist-heart"><i class="fa-solid fa-heart"></i></div>
    </div>

    <div class="wishlist-section">
        <div class="wishlist-heading">
            <div>
                <h2>Produk Favorit Saya</h2>
                <p>Produk yang kamu simpan akan muncul di sini.</p>
            </div>
            <span class="wishlist-count">{{ $wishlists->count() }} Produk</span>
        </div>

        @if($wishlists->isNotEmpty())
            <div class="wishlist-grid">
                @foreach($wishlists as $wishlist)
                    @if($wishlist->product)
                        <div class="wishlist-card">
                            <a href="{{ route('products.show', $wishlist->product->slug) }}" class="wishlist-image">
                                @if($wishlist->product->image)
                                    <img src="{{ asset('storage/' . $wishlist->product->image) }}" alt="{{ $wishlist->product->name }}">
                                @else
                                    <div class="wishlist-placeholder"><i class="fa-solid fa-couch"></i></div>
                                @endif
                            </a>

                            <div class="wishlist-info">
                                <h3>
                                    <a href="{{ route('products.show', $wishlist->product->slug) }}">
                                        {{ $wishlist->product->name }}
                                    </a>
                                </h3>

                                @if($wishlist->product->price > 0 && $wishlist->product->sale_price > 0 && $wishlist->product->sale_price < $wishlist->product->price)
                                    <strong>Rp {{ number_format($wishlist->product->sale_price, 0, ',', '.') }}</strong>
                                    <del>Rp {{ number_format($wishlist->product->price, 0, ',', '.') }}</del>
                                @else
                                    <strong>Rp {{ number_format($wishlist->product->price, 0, ',', '.') }}</strong>
                                @endif

                                <form action="{{ route('customer.wishlist.toggle', $wishlist->product->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="wishlist-remove">
                                        <i class="fa-solid fa-heart-crack"></i> Hapus dari Wishlist
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        @else
            <div class="wishlist-empty">
                <div class="empty-heart"><i class="fa-regular fa-heart"></i></div>
                <h3>Belum Ada Produk Favorit</h3>
                <p>Yuk, cari produk yang kamu suka dan tambahkan ke Wishlist!</p>
                <a href="{{ route('products.index') }}" class="wishlist-button">
                    Jelajahi Produk
                </a>
            </div>
        @endif
    </div>
</div>
@endsection

@push('styles')
<style>
.wishlist-page{display:flex;flex-direction:column;gap:28px}
.wishlist-banner{background:linear-gradient(120deg,#F29BB9,#FCE0EA);border-radius:22px;padding:38px 42px;display:flex;justify-content:space-between;align-items:center;color:#392F2A}
.wishlist-label{font-size:12px;font-weight:800;letter-spacing:2px}
.wishlist-banner h2{font-size:30px;margin:10px 0}
.wishlist-banner p{margin:0;font-size:14px}
.wishlist-heart{font-size:75px;color:#E4568D}
.wishlist-section{background:#fff;border:1px solid #EEEAE2;border-radius:20px;padding:30px}
.wishlist-heading{display:flex;justify-content:space-between;align-items:center;gap:15px;margin-bottom:25px}
.wishlist-heading h2{font-size:21px;margin:0 0 7px;color:#293321}
.wishlist-heading p{margin:0;color:#85877D;font-size:13px}
.wishlist-count{background:#FCE1EB;color:#C83F76;padding:9px 15px;border-radius:30px;font-size:12px;font-weight:700;white-space:nowrap}
.wishlist-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:20px}
.wishlist-card{border:1px solid #EEE9DE;border-radius:14px;overflow:hidden;background:#fff}
.wishlist-image{height:190px;display:block;background:#F0F3EB}
.wishlist-image img{width:100%;height:100%;object-fit:cover}
.wishlist-placeholder{height:100%;display:flex;align-items:center;justify-content:center;font-size:40px;color:#85877D}
.wishlist-info{padding:15px}
.wishlist-info h3{font-size:15px;margin:0 0 10px}
.wishlist-info h3 a{color:#293321;text-decoration:none}
.wishlist-info strong{display:block;color:#5D7B3D;font-size:16px}
.wishlist-info del{display:block;color:#85877D;font-size:12px;margin-top:3px}
.wishlist-remove{margin-top:14px;width:100%;padding:10px;border:0;border-radius:9px;background:#FCE1EB;color:#C83F76;font-weight:700;cursor:pointer}
.wishlist-remove:hover{background:#E4568D;color:white}
.wishlist-empty{text-align:center;padding:45px 20px}
.empty-heart{font-size:55px;color:#E4568D;margin-bottom:15px}
.wishlist-empty h3{color:#293321}
.wishlist-empty p{color:#85877D}
.wishlist-button{display:inline-block;margin-top:12px;padding:12px 22px;background:#5D7B3D;color:white;border-radius:10px;text-decoration:none;font-weight:700}
@media(max-width:900px){.wishlist-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:550px){.wishlist-grid{grid-template-columns:1fr}.wishlist-banner{padding:25px}.wishlist-banner h2{font-size:23px}.wishlist-section{padding:18px}}
</style>
@endpush