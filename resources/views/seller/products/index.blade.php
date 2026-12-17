
@extends('layouts.seller')

@section('title', 'Produk Saya')
@section('breadcrumb', 'Produk')
@section('page-title', 'Kelola Produk')

@section('intro')
    <div>
        <h2>Atur Produk Toko Kamu!</h2>
        <p>Kelola semua produk yang kamu daftarkan di toko Downstairs.</p>
    </div>
@endsection

@section('content')

<style>
    .product-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 25px;
    }

    .action-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 12px 18px;
        border-radius: 12px;
        text-decoration: none;
        font-size: 11px;
        font-weight: 700;
        border: none;
        cursor: pointer;
        transition: .2s;
    }

    .action-btn:hover {
        transform: translateY(-2px);
        opacity: .9;
    }

    .btn-green {
        background: var(--green);
        color: white;
    }

    .btn-pink {
        background: var(--pink);
        color: white;
    }

    .btn-light {
        background: #EDF3E8;
        color: var(--green);
    }

    .section-card {
        background: white;
        border: 1px solid var(--border);
        border-radius: 20px;
        padding: 23px;
        margin-bottom: 25px;
    }

    .section-title {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 20px;
    }

    .section-title h2 {
        color: var(--green);
        font-size: 17px;
    }

    .section-title p {
        color: var(--muted);
        font-size: 10px;
        margin-top: 4px;
    }

    .count-badge {
        background: #FCE8EF;
        color: var(--pink);
        padding: 7px 12px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
    }

    .product-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .product-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 700px;
    }

    .product-table th {
        background: #F7F8F3;
        color: var(--muted);
        font-size: 10px;
        font-weight: 600;
        text-align: left;
        padding: 13px;
    }

    .product-table td {
        border-bottom: 1px solid #F0EEE8;
        padding: 14px 13px;
        font-size: 11px;
        vertical-align: middle;
    }

    .product-info {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 180px;
    }

    .product-info img {
        width: 52px;
        height: 52px;
        object-fit: cover;
        border-radius: 11px;
        background: #F4F1E9;
    }

    .product-info strong {
        display: block;
        color: var(--dark);
        font-size: 11px;
        max-width: 180px;
    }

    .product-info small {
        display: block;
        color: var(--muted);
        font-size: 9px;
        margin-top: 4px;
    }

    .status {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 9px;
        font-weight: 700;
        white-space: nowrap;
    }

    .status-pending {
        color: #A77B14;
        background: #FFF3CB;
    }

    .status-active {
        color: #4D7735;
        background: #E8F3DF;
    }

    .status-rejected {
        color: #B63868;
        background: #FCE8EF;
    }

    .status-inactive {
        color: #777;
        background: #EEEEEE;
    }

    .table-action {
        display: flex;
        gap: 7px;
    }

    .small-btn {
        padding: 7px 10px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 9px;
        font-weight: 700;
        border: none;
        cursor: pointer;
    }

    .edit-btn {
        color: var(--green);
        background: #EDF3E8;
    }

    .delete-btn {
        color: #C43F70;
        background: #FCE8EF;
    }

    .empty-state {
        text-align: center;
        padding: 40px 15px;
    }

    .empty-icon {
        width: 65px;
        height: 65px;
        border-radius: 20px;
        background: #FCE8EF;
        color: var(--pink);
        display: grid;
        place-items: center;
        font-size: 27px;
        margin: 0 auto 15px;
    }

    .empty-state h3 {
        color: var(--green);
        font-size: 14px;
        margin-bottom: 7px;
    }

    .empty-state p {
        color: var(--muted);
        font-size: 10px;
        line-height: 1.8;
        margin-bottom: 15px;
    }

    .price {
        font-weight: 700;
        color: var(--green);
        white-space: nowrap;
    }

    .notice {
        background: #EDF4FA;
        color: #426987;
        padding: 13px 16px;
        border-radius: 12px;
        font-size: 10px;
        line-height: 1.8;
        margin-bottom: 20px;
    }

    @media(max-width: 600px) {
        .section-card {
            padding: 16px;
        }

        .product-actions {
            display: grid;
            grid-template-columns: 1fr;
        }

        .action-btn {
            width: 100%;
        }
    }
</style>

<div class="product-actions">
    <a href="{{ route('seller.products.create') }}" class="action-btn btn-green">
        + Tambah Produk Sendiri
    </a>
</div>

<div class="notice">
    <strong>Informasi Seller:</strong>
    Produk yang kamu tambahkan langsung aktif dan dapat dikelola melalui halaman ini.
    Setiap transaksi produk Seller dikenakan komisi platform sebesar 10% dari harga jual setelah diskon.
</div>

{{-- PRODUK SENDIRI --}}
<section class="section-card">

    <div class="section-title">
        <div>
            <h2>Produk Saya</h2>
            <p>Produk yang kamu tambahkan sendiri ke Downstairs.</p>
        </div>

        <span class="count-badge">
            {{ $myProducts->count() }} Produk
        </span>
    </div>

    @if($myProducts->count() > 0)

        <div class="product-table-wrap">
            <table class="product-table">
                <thead>
                    <tr>
                        <th>PRODUK</th>
                        <th>KATEGORI</th>
                        <th>HARGA</th>
                        <th>STOK</th>
                        <th>STATUS</th>
                        <th>AKSI</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($myProducts as $product)
                        @php
                            $offer = $product->sellerProducts->first();
                        @endphp

                        <tr>
                            <td>
                                <div class="product-info">
                                    @if($product->image)
                                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                                    @else
                                        <img src="https://placehold.co/100x100?text=Produk" alt="Produk">
                                    @endif

                                    <div>
                                        <strong>{{ $product->name }}</strong>
                                        <small>Produk buatan sendiri</small>
                                    </div>
                                </div>
                            </td>

                            <td>{{ $product->category->name ?? '-' }}</td>

                            <td class="price">
                                Rp{{ number_format($product->price, 0, ',', '.') }}
                            </td>

                            <td>{{ $product->stock }}</td>

                            <td>
                                @if($offer && $offer->is_active)
                                    <span class="status status-active">Aktif</span>
                                @else
                                    <span class="status status-inactive">Nonaktif</span>
                                @endif
                            </td>

                            <td>
                                <div class="table-action">
                                    @if($offer)
                                        <a href="{{ route('seller.products.edit', $offer->id) }}"
                                           class="small-btn edit-btn">
                                            Edit
                                        </a>

                                        <form action="{{ route('seller.products.destroy', $offer->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="small-btn delete-btn">
                                                Hapus
                                            </button>
                                        </form>
                                    @else
                                        <span class="status status-inactive">Belum tersedia</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    @else

        <div class="empty-state">
            <div class="empty-icon">+</div>
            <h3>Belum Ada Produk Sendiri</h3>
            <p>Mulai tambahkan produk buatanmu agar bisa dijual melalui Downstairs.</p>

            <a href="{{ route('seller.products.create') }}" class="action-btn btn-green">
                Tambah Produk Pertama
            </a>
        </div>

    @endif

</section>

@endsection
