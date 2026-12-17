
@extends('layouts.seller')

@section('title', 'Kategori')
@section('breadcrumb', 'Kategori')
@section('page-title', 'Kategori Produk')

@section('intro')
    <div>
        <h2>Kategori Produk Downstairs</h2>
        <p>Pilih kategori yang sesuai saat menambahkan produk ke tokomu.</p>
    </div>
@endsection

@section('content')

<style>
    .category-info {
        background: #FFF5D9;
        border: 1px solid #F3E5B8;
        border-radius: 14px;
        padding: 16px 19px;
        margin-bottom: 22px;
        color: #725B24;
        font-size: 11px;
        line-height: 1.8;
    }

    .category-info strong {
        display: block;
        margin-bottom: 4px;
        color: #5D7B3D;
        font-size: 12px;
    }

    .category-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 20px;
    }

    .category-heading h3 {
        color: #5D7B3D;
        font-size: 15px;
    }

    .category-count {
        background: #FCE8EF;
        color: #D34D7D;
        padding: 7px 12px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
    }

    .category-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
    }

    .category-card {
        background: white;
        border: 1px solid #EAE9E1;
        border-radius: 16px;
        padding: 21px 15px;
        text-align: center;
        transition: .2s;
    }

    .category-card:hover {
        border-color: #E4568D;
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(41, 51, 33, .06);
    }

    .category-icon {
        width: 55px;
        height: 55px;
        margin: 0 auto 13px;
        border-radius: 17px;
        background: #EDF3E8;
        display: grid;
        place-items: center;
        color: #5D7B3D;
        font-size: 22px;
        font-weight: 800;
    }

    .category-card:nth-child(4n + 2) .category-icon {
        background: #FCE8EF;
        color: #E4568D;
    }

    .category-card:nth-child(4n + 3) .category-icon {
        background: #EAF2F9;
        color: #547B9E;
    }

    .category-card:nth-child(4n + 4) .category-icon {
        background: #FFF5D9;
        color: #A36B12;
    }

    .category-card h4 {
        color: #293321;
        font-size: 11px;
        margin-bottom: 6px;
        line-height: 1.6;
    }

    .category-card p {
        color: #85877D;
        font-size: 9px;
    }

    .category-empty {
        text-align: center;
        padding: 45px 15px;
        color: #85877D;
        font-size: 11px;
        line-height: 1.8;
    }

    .category-empty strong {
        display: block;
        color: #5D7B3D;
        font-size: 14px;
        margin-bottom: 7px;
    }

    .category-actions {
        margin-top: 22px;
        display: flex;
        justify-content: flex-end;
    }

    .category-actions a {
        display: inline-block;
        padding: 12px 19px;
        border-radius: 10px;
        background: #E4568D;
        color: white;
        font-size: 10px;
        font-weight: 700;
        text-decoration: none;
    }

    @media(max-width: 1000px) {
        .category-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    @media(max-width: 650px) {
        .category-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }

        .category-card {
            padding: 17px 10px;
        }
    }
</style>

<div class="category-info">
    <strong>Informasi Kategori</strong>
    Kategori dikelola oleh Admin Downstairs. Seller dapat memilih kategori
    yang sesuai ketika menambahkan produk, tetapi tidak dapat membuat atau
    mengubah kategori sendiri.
</div>

<div class="content-card">

    <div class="category-heading">
        <h3>Daftar Kategori</h3>

        <span class="category-count">
            {{ $categories->count() }} Kategori
        </span>
    </div>

    @if($categories->count() > 0)

        <div class="category-grid">
            @foreach($categories as $category)
                <div class="category-card">

                    <div class="category-icon">
                        {{ strtoupper(substr($category->name, 0, 1)) }}
                    </div>

                    <h4>{{ $category->name }}</h4>

                    <p>Kategori Downstairs</p>

                </div>
            @endforeach
        </div>

    @else

        <div class="category-empty">
            <strong>Belum Ada Kategori Aktif</strong>
            Kategori yang diaktifkan oleh Admin akan muncul di sini.
        </div>

    @endif

    <div class="category-actions">
        <a href="{{ route('seller.products.create') }}">
            + Tambah Produk
        </a>
    </div>

</div>

@endsection
