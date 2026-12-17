
@extends('customer.layouts.account')

@section('title', 'My Order | Downstairs')
@section('heading', 'My Order')
@section('description', 'Lihat dan pantau semua pesanan kamu di Downstairs.')

@push('styles')
<style>
    .orders-wrapper {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .order-card {
        background: #fff;
        border: 1px solid #eee8df;
        border-radius: 20px;
        padding: 24px;
        box-shadow: 0 5px 18px rgba(57, 47, 42, .045);
        transition: .2s ease;
    }

    .order-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 9px 24px rgba(57, 47, 42, .08);
    }

    .order-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        padding-bottom: 18px;
        border-bottom: 1px solid #eeeae2;
    }

    .order-number {
        font-size: 15px;
        font-weight: 800;
        color: #392f2a;
    }

    .order-date {
        color: #827970;
        font-size: 12px;
        margin-top: 6px;
    }

    .order-status {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 8px 15px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 700;
        text-transform: capitalize;
    }

    .status-pending {
        background: #fff1bd;
        color: #8a6500;
    }

    .status-processing {
        background: #e1effb;
        color: #326b96;
    }

    .status-shipped {
        background: #f5ddec;
        color: #a33e75;
    }

    .status-completed {
        background: #e4efd9;
        color: #4d7134;
    }

    .status-cancelled {
        background: #ffe2e2;
        color: #b33d3d;
    }

    .status-default {
        background: #f0eee9;
        color: #71675e;
    }

    .order-body {
        padding: 20px 0;
    }

    .product-info {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 15px;
        padding: 8px 0;
        color: #51463f;
        font-size: 13px;
    }

    .product-name {
        line-height: 1.6;
    }

    .product-price {
        font-weight: 700;
        white-space: nowrap;
        color: #392f2a;
    }

    .order-footer {
        border-top: 1px solid #eeeae2;
        padding-top: 18px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
    }

    .total-label {
        font-size: 11px;
        color: #827970;
        margin-bottom: 5px;
    }

    .total-price {
        font-size: 20px;
        font-weight: 800;
        color: #5D7B3D;
    }

    .detail-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        background: #5D7B3D;
        color: white;
        padding: 11px 19px;
        border-radius: 10px;
        text-decoration: none;
        font-size: 12px;
        font-weight: 700;
        transition: .2s ease;
    }

    .detail-btn:hover {
        background: #48632E;
        transform: translateY(-1px);
    }

    .empty-order {
        background: #FFF1B8;
        border: 1px solid #F6C94D;
        border-radius: 22px;
        padding: 55px 25px;
        text-align: center;
    }

    .empty-icon {
        width: 75px;
        height: 75px;
        border-radius: 22px;
        background: #fff9df;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        color: #5D7B3D;
    }

    .empty-order h2 {
        color: #392f2a;
        font-size: 21px;
        font-weight: 800;
        margin-bottom: 9px;
    }

    .empty-order p {
        color: #827970;
        font-size: 13px;
        line-height: 1.8;
        max-width: 380px;
        margin: 0 auto 22px;
    }

    .shop-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        background: #5D7B3D;
        color: white;
        padding: 12px 22px;
        border-radius: 10px;
        text-decoration: none;
        font-size: 12px;
        font-weight: 700;
        transition: .2s ease;
    }

    .shop-btn:hover {
        background: #48632E;
    }

    .order-alert {
        background: #e4efd9;
        color: #4d7134;
        border: 1px solid #c9dfb7;
        padding: 14px 17px;
        border-radius: 12px;
        font-size: 13px;
        margin-bottom: 20px;
    }

    .order-count {
        color: #827970;
        font-size: 12px;
        margin-bottom: 15px;
    }

    @media(max-width: 600px) {
        .order-card {
            padding: 18px;
            border-radius: 16px;
        }

        .order-header {
            align-items: flex-start;
        }

        .order-footer {
            align-items: flex-start;
        }

        .total-price {
            font-size: 18px;
        }

        .detail-btn {
            padding: 10px 13px;
        }

        .empty-order {
            padding: 40px 18px;
        }
    }
</style>
@endpush

@section('content')

<div class="orders-wrapper">

    @if(session('success'))
        <div class="order-alert">
            {{ session('success') }}
        </div>
    @endif

    @if($orders->count() > 0)

        <div class="order-count">
            Menampilkan {{ $orders->count() }} pesanan kamu.
        </div>

        @foreach($orders as $order)

            @php
                $status = strtolower(str_replace(' ', '-', $order->status ?? ''));

                $statusClass = match($status) {
                    'pending', 'menunggu-pembayaran' => 'status-pending',
                    'processing', 'diproses' => 'status-processing',
                    'shipped', 'dikirim' => 'status-shipped',
                    'completed', 'selesai' => 'status-completed',
                    'cancelled', 'dibatalkan' => 'status-cancelled',
                    default => 'status-default',
                };
            @endphp

            <div class="order-card">

                <div class="order-header">
                    <div>
                        <div class="order-number">
                            Pesanan #{{ $order->order_number }}
                        </div>

                        <div class="order-date">
                            <i class="fa-regular fa-calendar"></i>
                            {{ $order->created_at->format('d M Y, H:i') }}
                        </div>
                    </div>

                    <span class="order-status {{ $statusClass }}">
                        {{ $order->status }}
                    </span>
                </div>

                <div class="order-body">

                    @foreach($order->items as $item)

                        <div class="product-info">
                            <span class="product-name">
                                {{ $item->product_name }} × {{ $item->quantity }}
                            </span>

                            <span class="product-price">
                                Rp{{ number_format($item->subtotal, 0, ',', '.') }}
                            </span>
                        </div>

                    @endforeach

                </div>

                <div class="order-footer">

                    <div>
                        <div class="total-label">Total Pembayaran</div>

                        <div class="total-price">
                            Rp{{ number_format($order->total, 0, ',', '.') }}
                        </div>
                    </div>

                    <a href="{{ route('orders.show', $order->id) }}" class="detail-btn">
                        Lihat Detail
                        <span>→</span>
                    </a>

                </div>

            </div>

        @endforeach

    @else

        <div class="empty-order">

            <div class="empty-icon">
                <svg width="38" height="38" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="1.7"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 3h2l2.4 12.2a2 2 0 0 0 2 1.6h8.8a2 2 0 0 0 2-1.6L22 7H5"/>
                    <circle cx="10" cy="21" r="1"/>
                    <circle cx="19" cy="21" r="1"/>
                </svg>
            </div>

            <h2>Belum Ada Pesanan</h2>

            <p>
                Sepertinya kamu belum melakukan pembelian.
                Yuk, temukan produk favorit untuk membuat rumahmu semakin nyaman!
            </p>

            <a href="{{ route('home') }}" class="shop-btn">
                Mulai Belanja
                <span>→</span>
            </a>

        </div>

    @endif

</div>

@endsection
