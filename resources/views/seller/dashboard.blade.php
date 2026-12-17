
@extends('layouts.seller')

@section('title', 'Dashboard Seller')
@section('breadcrumb', 'Dashboard')
@section('page-title', 'Dashboard Seller')

@section('intro')
    <div>
        <h2>Selamat Datang di Seller Center!</h2>
        <p>Kelola tokomu, pantau pesanan, dan lihat perkembangan penjualanmu di Downstairs.</p>
    </div>
@endsection

@section('content')

<style>
    .welcome-card {
        background: linear-gradient(120deg, #5D7B3D, #789653);
        color: white;
        padding: 25px;
        border-radius: 18px;
        margin-bottom: 24px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
    }

    .welcome-card h2 {
        font-size: 18px;
        margin-bottom: 7px;
    }

    .welcome-card p {
        font-size: 11px;
        opacity: .9;
        line-height: 1.7;
    }

    .welcome-store {
        background: rgba(255,255,255,.17);
        border-radius: 13px;
        padding: 12px 16px;
        font-size: 11px;
        font-weight: 700;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 15px;
        margin-bottom: 23px;
    }

    .stat-card {
        background: white;
        border: 1px solid #EAE9E1;
        border-radius: 16px;
        padding: 19px;
    }

    .stat-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 16px;
    }

    .stat-icon {
        width: 39px;
        height: 39px;
        border-radius: 12px;
        display: grid;
        place-items: center;
        font-size: 18px;
    }

    .green-icon {
        background: #EDF3E8;
    }

    .pink-icon {
        background: #FCE8EF;
    }

    .blue-icon {
        background: #EAF2F9;
    }

    .yellow-icon {
        background: #FFF5D9;
    }

    .stat-label {
        color: #85877D;
        font-size: 10px;
    }

    .stat-value {
        color: #293321;
        font-size: 23px;
        font-weight: 800;
        margin-top: 7px;
    }

    .stat-note {
        color: #85877D;
        font-size: 9px;
        margin-top: 6px;
    }

    .dashboard-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 22px;
    }

    .dashboard-card {
        background: white;
        border: 1px solid #EAE9E1;
        border-radius: 17px;
        padding: 21px;
        min-width: 0;
    }

    .card-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 19px;
    }

    .card-heading h3 {
        color: #5D7B3D;
        font-size: 14px;
    }

    .card-heading a {
        color: #E4568D;
        font-size: 10px;
        font-weight: 700;
        text-decoration: none;
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        padding: 12px 0;
        border-bottom: 1px solid #F0EEE8;
        font-size: 10px;
    }

    .summary-row:last-child {
        border-bottom: none;
    }

    .summary-label {
        color: #85877D;
    }

    .summary-value {
        color: #293321;
        font-weight: 700;
        text-align: right;
    }

    .revenue-card {
        background: #FFF9EF;
        border: 1px solid #F3E9D4;
        border-radius: 16px;
        padding: 18px;
        margin-bottom: 15px;
    }

    .revenue-card p {
        color: #85877D;
        font-size: 10px;
    }

    .revenue-card strong {
        display: block;
        color: #5D7B3D;
        font-size: 21px;
        margin-top: 7px;
    }

    .table-wrap {
        overflow-x: auto;
    }

    .recent-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 430px;
    }

    .recent-table th {
        text-align: left;
        padding: 12px 10px;
        color: #85877D;
        background: #F7F8F3;
        font-size: 9px;
    }

    .recent-table td {
        padding: 13px 10px;
        border-bottom: 1px solid #F0EEE8;
        color: #293321;
        font-size: 10px;
    }

    .status-label {
        display: inline-block;
        padding: 6px 9px;
        border-radius: 20px;
        background: #EDF3E8;
        color: #5D7B3D;
        font-size: 9px;
        font-weight: 700;
    }

    .product-list {
        display: flex;
        flex-direction: column;
        gap: 13px;
    }

    .product-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding-bottom: 13px;
        border-bottom: 1px solid #F0EEE8;
    }

    .product-item:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    .product-item img {
        width: 48px;
        height: 48px;
        border-radius: 10px;
        object-fit: cover;
        background: #F4F1E9;
    }

    .product-item-info {
        flex: 1;
        min-width: 0;
    }

    .product-item-info strong {
        display: block;
        color: #293321;
        font-size: 11px;
        margin-bottom: 5px;
    }

    .product-item-info small {
        color: #85877D;
        font-size: 9px;
    }

    .empty-small {
        text-align: center;
        padding: 25px 10px;
        color: #85877D;
        font-size: 10px;
        line-height: 1.8;
    }

    .quick-actions {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 13px;
        margin-top: 22px;
    }

    .quick-action {
        background: white;
        border: 1px solid #EAE9E1;
        border-radius: 14px;
        padding: 17px;
        text-decoration: none;
        transition: .2s;
    }

    .quick-action:hover {
        border-color: #E4568D;
        transform: translateY(-2px);
    }

    .quick-action strong {
        display: block;
        color: #5D7B3D;
        font-size: 11px;
        margin-bottom: 6px;
    }

    .quick-action span {
        color: #85877D;
        font-size: 9px;
        line-height: 1.6;
    }

    @media(max-width: 1050px) {
        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media(max-width: 700px) {
        .dashboard-grid {
            grid-template-columns: 1fr;
        }

        .quick-actions {
            grid-template-columns: 1fr;
        }

        .welcome-card {
            align-items: flex-start;
            flex-direction: column;
        }
    }

    @media(max-width: 450px) {
        .stats-grid {
            grid-template-columns: 1fr 1fr;
            gap: 9px;
        }

        .stat-card {
            padding: 13px;
        }

        .stat-value {
            font-size: 18px;
        }
    }
</style>

{{-- SAMBUTAN SELLER --}}
<div class="welcome-card">
    <div>
        <h2>Halo, {{ $reseller->name }}! 👋</h2>
        <p>
            Selamat datang kembali di Seller Center Downstairs.
            Yuk, pantau perkembangan tokomu hari ini!
        </p>
    </div>

    <div class="welcome-store">
        {{ $reseller->store_name ?: 'Toko Seller' }}
    </div>
</div>

{{-- RINGKASAN --}}
<div class="stats-grid">

    <div class="stat-card">
        <div class="stat-top">
            <span class="stat-icon green-icon">▣</span>
        </div>
        <div class="stat-label">Total Produk</div>
        <div class="stat-value">{{ $totalProducts }}</div>
        <div class="stat-note">Produk di tokomu</div>
    </div>

    <div class="stat-card">
        <div class="stat-top">
            <span class="stat-icon pink-icon">✓</span>
        </div>
        <div class="stat-label">Produk Aktif</div>
        <div class="stat-value">{{ $activeProducts }}</div>
        <div class="stat-note">Produk yang ditawarkan</div>
    </div>

    <div class="stat-card">
        <div class="stat-top">
            <span class="stat-icon blue-icon">▤</span>
        </div>
        <div class="stat-label">Total Pesanan</div>
        <div class="stat-value">{{ $totalOrders }}</div>
        <div class="stat-note">Pesanan yang melibatkan tokomu</div>
    </div>

    <div class="stat-card">
        <div class="stat-top">
            <span class="stat-icon yellow-icon">↗</span>
        </div>
        <div class="stat-label">Perlu Dikirim</div>
        <div class="stat-value">{{ $needToShip }}</div>
        <div class="stat-note">Pesanan berstatus processing</div>
    </div>

</div>

{{-- RINGKASAN KEUANGAN DAN PESANAN --}}
<div class="dashboard-grid">

    <div class="dashboard-card">
        <div class="card-heading">
            <h3>Ringkasan Keuangan</h3>
        </div>

        <div class="revenue-card">
            <p>Total Pendapatan Seller</p>
            <strong>
                Rp{{ number_format($totalRevenue, 0, ',', '.') }}
            </strong>
        </div>

        <div class="summary-row">
            <span class="summary-label">Pendapatan yang sudah dibayar</span>
            <span class="summary-value">
                Rp{{ number_format($paidRevenue, 0, ',', '.') }}
            </span>
        </div>

        <div class="summary-row">
            <span class="summary-label">Total Komisi Downstairs (10%)</span>
            <span class="summary-value">
                Rp{{ number_format($totalCommission, 0, ',', '.') }}
            </span>
        </div>

        <div class="summary-row">
            <span class="summary-label">Persentase Komisi</span>
            <span class="summary-value">10%</span>
        </div>
    </div>

    <div class="dashboard-card">
        <div class="card-heading">
            <h3>Ringkasan Pesanan</h3>
        </div>

        <div class="summary-row">
            <span class="summary-label">Total Pesanan</span>
            <span class="summary-value">{{ $totalOrders }}</span>
        </div>

        <div class="summary-row">
            <span class="summary-label">Perlu Dikirim</span>
            <span class="summary-value">{{ $needToShip }}</span>
        </div>

        <div class="summary-row">
            <span class="summary-label">Pesanan Dibatalkan</span>
            <span class="summary-value">{{ $cancelledOrders }}</span>
        </div>

        <div class="summary-row">
            <span class="summary-label">Pengembalian</span>
            <span class="summary-value">{{ $returnOrders }}</span>
        </div>

        <div class="summary-row">
            <span class="summary-label">Total Ulasan</span>
            <span class="summary-value">{{ $totalReviews }}</span>
        </div>
    </div>

</div>

{{-- PESANAN TERBARU --}}
<div class="dashboard-card" style="margin-bottom:22px;">

    <div class="card-heading">
        <h3>Pesanan Terbaru</h3>
        <a href="{{ route('seller.orders.index') }}">Lihat Semua</a>
    </div>

    @if($recentOrders->count() > 0)

        <div class="table-wrap">
            <table class="recent-table">
                <thead>
                    <tr>
                        <th>ID PESANAN</th>
                        <th>PELANGGAN</th>
                        <th>PRODUK</th>
                        <th>STATUS</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($recentOrders as $item)
                        <tr>
                            <td>#{{ $item->order_id }}</td>

                            <td>
                                {{ $item->order->user->name ?? 'Pelanggan' }}
                            </td>

                            <td>
                                {{ $item->product->name ?? 'Produk' }}
                            </td>

                            <td>
                                <span class="status-label">
                                    {{ ucfirst($item->order->status ?? 'Diproses') }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    @else
        <div class="empty-small">
            Belum ada pesanan untuk ditampilkan.
        </div>
    @endif

</div>

{{-- PRODUK TERBARU --}}
<div class="dashboard-card">

    <div class="card-heading">
        <h3>Produk Terbaru</h3>
        <a href="{{ route('seller.products.index') }}">Kelola Produk</a>
    </div>

    @if($recentProducts->count() > 0)

        <div class="product-list">
            @foreach($recentProducts as $item)
                <div class="product-item">

                    @if($item->product && $item->product->image)
                        <img
                            src="{{ asset('storage/' . $item->product->image) }}"
                            alt="{{ $item->product->name }}"
                        >
                    @else
                        <img
                            src="https://placehold.co/100x100?text=Produk"
                            alt="Produk"
                        >
                    @endif

                    <div class="product-item-info">
                        <strong>
                            {{ $item->product->name ?? 'Produk tidak tersedia' }}
                        </strong>

                        <small>
                            Harga jual: Rp{{ number_format($item->selling_price, 0, ',', '.') }}
                        </small>
                    </div>

                    @if($item->is_active)
                        <span class="status-label">Aktif</span>
                    @else
                        <span class="status-label" style="background:#F1F1EB;color:#777;">
                            Nonaktif
                        </span>
                    @endif

                </div>
            @endforeach
        </div>

    @else
        <div class="empty-small">
            Belum ada produk di tokomu.
        </div>
    @endif

</div>
@endsection
