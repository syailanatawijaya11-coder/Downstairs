@extends('layouts.seller')

@section('title', 'Performa Toko')
@section('breadcrumb', 'Performa Toko')
@section('page-title', 'Performa Toko')

@section('intro')
    <div>
        <h2>Lihat Perkembangan Toko Kamu!</h2>
        <p>Pantau hasil penjualan, produk terlaris, dan perkembangan tokomu di Downstairs.</p>
    </div>
@endsection

@section('content')

@php
    $maxRevenue = max(1, $salesChart->max('revenue'));
@endphp

<style>
    .performance-summary {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 15px;
        margin-bottom: 23px;
    }

    .performance-card {
        background: white;
        border: 1px solid #EAE9E1;
        border-radius: 17px;
        padding: 19px;
    }

    .performance-card .label {
        display: block;
        color: #85877D;
        font-size: 10px;
        margin-bottom: 12px;
    }

    .performance-card strong {
        display: block;
        color: #5D7B3D;
        font-size: 24px;
        margin-bottom: 7px;
        overflow-wrap: anywhere;
    }

    .performance-card small {
        color: #85877D;
        font-size: 9px;
    }

    .performance-layout {
        display: grid;
        grid-template-columns: 1.5fr 1fr;
        gap: 18px;
        margin-bottom: 22px;
    }

    .performance-panel {
        background: white;
        border: 1px solid #EAE9E1;
        border-radius: 18px;
        padding: 22px;
        min-width: 0;
    }

    .panel-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 22px;
    }

    .panel-heading h2 {
        color: #5D7B3D;
        font-size: 16px;
        margin: 0;
    }

    .panel-heading span {
        color: #85877D;
        font-size: 10px;
    }

    .chart-list {
        display: flex;
        flex-direction: column;
        gap: 17px;
    }

    .chart-item {
        display: grid;
        grid-template-columns: 65px 1fr 125px;
        align-items: center;
        gap: 12px;
    }

    .chart-month {
        color: #85877D;
        font-size: 10px;
    }

    .chart-track {
        width: 100%;
        height: 12px;
        background: #F1F3EC;
        border-radius: 20px;
        overflow: hidden;
    }

    .chart-fill {
        height: 100%;
        min-width: 0;
        background: linear-gradient(90deg, #5D7B3D, #A7C7E4);
        border-radius: 20px;
    }

    .chart-value {
        color: #293321;
        font-size: 10px;
        font-weight: 700;
        text-align: right;
        white-space: nowrap;
    }

    .performance-note {
        background: #F6F8F1;
        border-radius: 11px;
        padding: 13px 15px;
        color: #687B3D;
        font-size: 10px;
        line-height: 1.6;
        margin-top: 22px;
    }

    .top-product-list {
        display: flex;
        flex-direction: column;
    }

    .top-product {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 15px 0;
        border-bottom: 1px solid #F0F0E9;
    }

    .top-product:last-child {
        border-bottom: none;
    }

    .product-rank {
        width: 34px;
        height: 34px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        background: #FCE8ED;
        color: #E4568D;
        border-radius: 11px;
        font-size: 12px;
        font-weight: 800;
    }

    .top-product-info {
        flex: 1;
        min-width: 0;
    }

    .top-product-info strong {
        display: block;
        color: #293321;
        font-size: 11px;
        margin-bottom: 5px;
        overflow-wrap: anywhere;
    }

    .top-product-info span {
        color: #85877D;
        font-size: 9px;
    }

    .top-product-revenue {
        color: #5D7B3D;
        font-size: 10px;
        font-weight: 700;
        text-align: right;
        white-space: nowrap;
    }

    .empty-performance {
        text-align: center;
        color: #85877D;
        font-size: 11px;
        padding: 35px 10px;
    }

    .performance-bottom {
        background: white;
        border: 1px solid #EAE9E1;
        border-radius: 18px;
        padding: 22px;
    }

    .performance-bottom h2 {
        color: #5D7B3D;
        font-size: 16px;
        margin: 0 0 10px;
    }

    .performance-bottom p {
        color: #85877D;
        font-size: 11px;
        line-height: 1.7;
        margin: 0;
    }

    @media(max-width: 1000px) {
        .performance-summary {
            grid-template-columns: repeat(2, 1fr);
        }

        .performance-layout {
            grid-template-columns: 1fr;
        }
    }

    @media(max-width: 560px) {
        .performance-summary {
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }

        .performance-card {
            padding: 15px;
        }

        .performance-card strong {
            font-size: 19px;
        }

        .performance-panel {
            padding: 15px;
        }

        .chart-item {
            grid-template-columns: 48px 1fr;
            gap: 8px;
        }

        .chart-value {
            grid-column: 2;
            text-align: left;
        }
    }
</style>

<div class="performance-summary">
    <div class="performance-card">
        <span class="label">Total Pesanan</span>
        <strong>{{ number_format($totalOrders, 0, ',', '.') }}</strong>
        <small>Pesanan dengan komisi aktif</small>
    </div>

    <div class="performance-card">
        <span class="label">Produk Terjual</span>
        <strong>{{ number_format($totalUnitsSold, 0, ',', '.') }}</strong>
        <small>Total unit produk terjual</small>
    </div>

    <div class="performance-card">
        <span class="label">Pendapatan Seller</span>
        <strong>Rp {{ number_format($totalRevenue, 0, ',', '.') }}</strong>
        <small>Pendapatan bersih 90%</small>
    </div>

    <div class="performance-card">
        <span class="label">Produk Aktif</span>
        <strong>{{ number_format($activeProducts, 0, ',', '.') }}</strong>
        <small>Dari {{ number_format($totalProducts, 0, ',', '.') }} produk terdaftar</small>
    </div>
</div>

<div class="performance-layout">

    <div class="performance-panel">
        <div class="panel-heading">
            <h2>Grafik Penjualan</h2>
            <span>6 bulan terakhir</span>
        </div>

        @if($salesChart->sum('revenue') > 0)
            <div class="chart-list">
                @foreach($salesChart as $month)
                    <div class="chart-item">
                        <span class="chart-month">{{ $month['label'] }}</span>

                        <div class="chart-track">
                            <div
                                class="chart-fill"
                                style="width: {{ ($month['revenue'] / $maxRevenue) * 100 }}%;"
                            ></div>
                        </div>

                        <span class="chart-value">
                            Rp {{ number_format($month['revenue'], 0, ',', '.') }}
                        </span>
                    </div>
                @endforeach
            </div>
        @else
            <div class="empty-performance">
                Belum ada data penjualan untuk ditampilkan.
            </div>
        @endif

        <div class="performance-note">
            Grafik menampilkan pendapatan bersih Seller dari transaksi yang
            komisinya tidak dibatalkan.
        </div>
    </div>

    <div class="performance-panel">
        <div class="panel-heading">
            <h2>Produk Terlaris</h2>
            <span>Top 5 produk</span>
        </div>

        <div class="top-product-list">
            @forelse($topProducts as $index => $product)
                <div class="top-product">
                    <div class="product-rank">{{ $index + 1 }}</div>

                    <div class="top-product-info">
                        <strong>{{ $product->product_name }}</strong>
                        <span>{{ number_format($product->total_sold, 0, ',', '.') }} unit terjual</span>
                    </div>

                    <div class="top-product-revenue">
                        Rp {{ number_format($product->total_revenue, 0, ',', '.') }}
                    </div>
                </div>
            @empty
                <div class="empty-performance">
                    Belum ada produk yang terjual.
                </div>
            @endforelse
        </div>
    </div>

</div>

<div class="performance-bottom">
    <h2>Informasi Performa Toko</h2>
    <p>
        Data performa dihitung dari transaksi produk Seller yang memiliki
        catatan komisi aktif. Pesanan yang dibatalkan atau direfund tidak
        dimasukkan ke dalam perhitungan. Terus tingkatkan kualitas produk dan
        pelayanan agar performa tokomu semakin baik!
    </p>
</div>

@endsection