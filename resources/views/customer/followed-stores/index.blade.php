@extends('customer.layouts.account')

@section('title', 'Toko yang Diikuti | Downstairs')
@section('heading', 'Toko yang Diikuti')
@section('description', 'Temukan kembali toko favorit yang kamu ikuti.')

@section('content')
<style>
    .followed-page {
        color: #293321;
    }

    .followed-intro {
        background: #FFF9EF;
        border: 1px solid #EEE9DE;
        border-radius: 18px;
        padding: 22px;
        margin-bottom: 22px;
    }

    .followed-intro h3 {
        margin: 0 0 7px;
        font-size: 17px;
        font-weight: 800;
    }

    .followed-intro p {
        margin: 0;
        color: #85877D;
        font-size: 13px;
    }

    .followed-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(230px, 1fr));
        gap: 18px;
    }

    .followed-card {
        background: #fff;
        border: 1px solid #EEE9DE;
        border-radius: 18px;
        padding: 20px;
        transition: .2s ease;
    }

    .followed-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(41, 51, 33, .08);
    }

    .followed-store-head {
        display: flex;
        align-items: center;
        gap: 13px;
        margin-bottom: 16px;
    }

    .followed-logo {
        width: 55px;
        height: 55px;
        flex-shrink: 0;
        border-radius: 15px;
        background: #A7C7E4;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        color: #293321;
        font-size: 21px;
        font-weight: 800;
    }

    .followed-logo img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .followed-store-name {
        font-size: 15px;
        font-weight: 800;
        margin: 0 0 5px;
        overflow-wrap: anywhere;
    }

    .followed-product-count {
        color: #85877D;
        font-size: 12px;
        margin: 0;
    }

    .followed-date {
        display: block;
        color: #85877D;
        font-size: 11px;
        margin-bottom: 15px;
    }

    .followed-visit {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
        padding: 11px;
        border-radius: 11px;
        background: #5D7B3D;
        color: #fff;
        text-decoration: none;
        font-size: 12px;
        font-weight: 700;
        transition: .2s;
    }

    .followed-visit:hover {
        background: #49632F;
        color: #fff;
    }

    .followed-empty {
        background: #fff;
        border: 1px dashed #D8DCCF;
        border-radius: 18px;
        padding: 55px 20px;
        text-align: center;
    }

    .followed-empty i {
        font-size: 38px;
        color: #E4568D;
        margin-bottom: 15px;
    }

    .followed-empty h3 {
        font-size: 17px;
        margin: 0 0 8px;
    }

    .followed-empty p {
        color: #85877D;
        font-size: 13px;
        margin: 0 0 18px;
    }

    .followed-pagination {
        margin-top: 22px;
    }

    @media (max-width: 600px) {
        .followed-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="followed-page">
    <div class="followed-intro">
        <h3>Toko Favoritmu 💚</h3>
        <p>Semua toko yang kamu ikuti tersimpan di sini. Kunjungi kembali kapan saja untuk melihat produk terbaru mereka.</p>
    </div>

    @if($follows->isNotEmpty())
        <div class="followed-grid">
            @foreach($follows as $follow)
                @if($follow->seller)
                    <article class="followed-card">
                        <div class="followed-store-head">
                            <div class="followed-logo">
                                @if($follow->seller->store_logo)
                                    <img
                                        src="{{ asset('storage/' . $follow->seller->store_logo) }}"
                                        alt="Logo {{ $follow->seller->store_name ?? $follow->seller->name }}"
                                    >
                                @else
                                    {{ strtoupper(substr($follow->seller->store_name ?? $follow->seller->name ?? 'T', 0, 1)) }}
                                @endif
                            </div>

                            <div>
                                <h3 class="followed-store-name">
                                    {{ $follow->seller->store_name ?? $follow->seller->name }}
                                </h3>
                                <p class="followed-product-count">
                                    {{ $follow->seller->products_count ?? 0 }} produk tersedia
                                </p>
                            </div>
                        </div>

                        <span class="followed-date">
                            <i class="fa-regular fa-calendar"></i>
                            Diikuti sejak {{ $follow->created_at->format('d M Y') }}
                        </span>

                        <a href="{{ route('seller.public-store', $follow->seller->id) }}" class="followed-visit">
                            Kunjungi Toko
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </article>
                @endif
            @endforeach
        </div>

        <div class="followed-pagination">
            {{ $follows->links() }}
        </div>
    @else
        <div class="followed-empty">
            <i class="fa-solid fa-store"></i>
            <h3>Belum Ada Toko yang Diikuti</h3>
            <p>Yuk, temukan toko menarik dan ikuti supaya mudah dikunjungi kembali.</p>
            <a href="{{ route('products.index') }}" class="followed-visit" style="max-width: 190px; margin: auto;">
                Jelajahi Produk
                <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>
    @endif
</div>
@endsection
