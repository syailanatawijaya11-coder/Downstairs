
@extends('customer.layouts.account')

@section('title', 'Detail Pesanan | Downstairs')
@section('heading', 'Detail Pesanan')
@section('description', 'Lihat informasi lengkap mengenai pesanan kamu.')

@push('styles')
<style>
    .detail-wrapper {
        display: flex;
        flex-direction: column;
        gap: 22px;
    }

    .detail-card {
        background: #fff;
        border: 1px solid #eee8df;
        border-radius: 20px;
        padding: 25px;
        box-shadow: 0 5px 18px rgba(57, 47, 42, .045);
    }

    .card-title {
        color: #392f2a;
        font-size: 16px;
        font-weight: 800;
        margin-bottom: 20px;
    }

    .order-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        padding-bottom: 20px;
        border-bottom: 1px solid #eeeae2;
    }

    .order-number {
        color: #392f2a;
        font-size: 19px;
        font-weight: 800;
    }

    .order-date {
        color: #827970;
        font-size: 12px;
        margin-top: 7px;
    }

    .order-status {
        padding: 9px 17px;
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

    .product-list {
        display: flex;
        flex-direction: column;
        gap: 0;
    }

    .product-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        padding: 18px 0;
        border-bottom: 1px solid #f0ece6;
    }

    .product-item:last-child {
        border-bottom: none;
    }

    .product-name {
        color: #392f2a;
        font-size: 14px;
        font-weight: 700;
        line-height: 1.6;
    }

    .product-quantity {
        color: #827970;
        font-size: 12px;
        margin-top: 5px;
    }

    .product-subtotal {
        color: #5D7B3D;
        font-size: 14px;
        font-weight: 800;
        white-space: nowrap;
    }

    .payment-summary {
        background: #FFF9DF;
        border: 1px solid #F6C94D;
        border-radius: 15px;
        padding: 20px;
        margin-top: 15px;
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        gap: 15px;
        color: #71675e;
        font-size: 13px;
        margin-bottom: 12px;
    }

    .summary-row strong {
        color: #392f2a;
        text-align: right;
    }

    .summary-total {
        border-top: 1px solid #eadca9;
        padding-top: 15px;
        margin-top: 5px;
        margin-bottom: 0;
    }

    .summary-total span {
        color: #392f2a;
        font-weight: 800;
        font-size: 14px;
    }

    .summary-total strong {
        color: #5D7B3D;
        font-size: 20px;
        font-weight: 800;
    }

    .back-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        background: #5D7B3D;
        color: white;
        padding: 12px 20px;
        border-radius: 10px;
        text-decoration: none;
        font-size: 12px;
        font-weight: 700;
        transition: .2s ease;
        width: fit-content;
    }

    .back-btn:hover {
        background: #48632E;
        transform: translateY(-1px);
    }

    .empty-products {
        color: #827970;
        font-size: 13px;
        text-align: center;
        padding: 25px 10px;
    }

    @media(max-width: 600px) {
        .detail-card {
            padding: 19px;
            border-radius: 16px;
        }

        .order-number {
            font-size: 16px;
        }

        .product-item {
            align-items: flex-start;
        }

        .product-name {
            font-size: 13px;
        }

        .product-subtotal {
            font-size: 12px;
        }

        .summary-total strong {
            font-size: 17px;
        }
    }

    .review-box {
        margin-top: 16px;
        padding: 18px;
        background: #FFF9EF;
        border: 1px solid #EEE9DE;
        border-radius: 14px;
    }
    .review-box h4 {
        color: #293321;
        font-size: 14px;
        font-weight: 800;
        margin-bottom: 12px;
    }
    .review-box label {
        display: block;
        color: #51463f;
        font-size: 12px;
        font-weight: 700;
        margin: 12px 0 7px;
    }
    .review-box select,
    .review-box textarea {
        width: 100%;
        padding: 11px 13px;
        border: 1px solid #DDD8CC;
        border-radius: 9px;
        background: #fff;
        color: #293321;
        font-size: 13px;
    }
    .review-box textarea {
        min-height: 85px;
        resize: vertical;
    }
    .review-submit {
        margin-top: 12px;
        padding: 11px 18px;
        border: none;
        border-radius: 9px;
        background: #5D7B3D;
        color: white;
        font-weight: 700;
        cursor: pointer;
    }
    .review-done {
        margin-top: 13px;
        color: #5D7B3D;
        font-size: 12px;
        font-weight: 700;
    }
    .review-alert {
        padding: 13px 16px;
        border-radius: 10px;
        font-size: 13px;
        margin-bottom: 5px;
    }
    .review-alert.success {
        background: #E4EFD9;
        color: #4D7134;
    }
    .review-alert.error {
        background: #FFE2E2;
        color: #B33D3D;
    }
</style>
@endpush

@section('content')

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

<div class="detail-wrapper">

    @if(session('success'))
        <div class="review-alert success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="review-alert error">{{ session('error') }}</div>
    @endif


    {{-- INFORMASI PESANAN --}}
    <div class="detail-card">

        <div class="order-top">
            <div>
                <div class="order-number">
                    Pesanan #{{ $order->order_number }}
                </div>

                <div class="order-date">
                    Dipesan pada {{ $order->created_at->format('d M Y, H:i') }}
                </div>
            </div>

            <span class="order-status {{ $statusClass }}">
                {{ $order->status }}
            </span>
        </div>

    </div>

    {{-- DAFTAR PRODUK --}}
    <div class="detail-card">

        <h3 class="card-title">Produk yang Dipesan</h3>

        <div class="product-list">

            @forelse($order->items as $item)

                <div class="product-item">

                    <div>
                        <div class="product-name">
                            {{ $item->product_name }}
                        </div>

                        <div class="product-quantity">
                            Jumlah: {{ $item->quantity }} produk
                        </div>
                    </div>

                    <div class="product-subtotal">
                        Rp{{ number_format($item->subtotal, 0, ',', '.') }}
                    </div>

                </div>
                @if($order->status === 'completed' && $order->payment_status === 'paid' && $item->product_id)
                    @php
                        $hasReviewed = \App\Models\ProductReview::where('product_id', $item->product_id)
                            ->where('user_id', auth()->id())
                            ->where('order_id', $order->id)
                            ->exists();
                    @endphp

                    @if($hasReviewed)
                        <div class="review-done">
                            <i class="fa-solid fa-circle-check"></i>
                            Kamu sudah memberikan penilaian untuk produk ini.
                        </div>
                    @else
                        <div class="review-box">
                            <h4><i class="fa-solid fa-star"></i> Berikan Penilaianmu</h4>

                            <form action="{{ route('products.reviews.store', ['orderId' => $order->id, 'productId' => $item->product_id]) }}" method="POST">
                                @csrf

                                <label for="rating-{{ $item->id }}">Rating Produk</label>
                                <select name="rating" id="rating-{{ $item->id }}" required>
                                    <option value="">Pilih rating</option>
                                    <option value="5">★★★★★ - Sangat baik</option>
                                    <option value="4">★★★★☆ - Baik</option>
                                    <option value="3">★★★☆☆ - Cukup</option>
                                    <option value="2">★★☆☆☆ - Kurang</option>
                                    <option value="1">★☆☆☆☆ - Sangat kurang</option>
                                </select>

                                <label for="review-{{ $item->id }}">Ulasan (Opsional)</label>
                                <textarea name="review" id="review-{{ $item->id }}" maxlength="2000" placeholder="Ceritakan pengalamanmu menggunakan produk ini..."></textarea>

                                <button type="submit" class="review-submit">
                                    <i class="fa-solid fa-paper-plane"></i>
                                    Kirim Penilaian
                                </button>
                            </form>
                        </div>
                    @endif
                @endif

            @empty

                <div class="empty-products">
                    Belum ada produk dalam pesanan ini.
                </div>

            @endforelse

        </div>

    </div>

    {{-- RINGKASAN PEMBAYARAN --}}
    <div class="detail-card">

        <h3 class="card-title">Ringkasan Pembayaran</h3>

        <div class="payment-summary">

            <div class="summary-row">
                <span>Jumlah jenis produk</span>
                <strong>{{ $order->items->count() }} produk</strong>
            </div>

            <div class="summary-row">
                <span>Total kuantitas</span>
                <strong>{{ $order->items->sum('quantity') }} item</strong>
            </div>

            <div class="summary-row summary-total">
                <span>Total Pembayaran</span>

                <strong>
                    Rp{{ number_format($order->total, 0, ',', '.') }}
                </strong>
            </div>

        </div>

    </div>

    <a href="{{ route('orders.index') }}" class="back-btn">
        <span>←</span>
        Kembali ke My Order
    </a>

</div>

@endsection
