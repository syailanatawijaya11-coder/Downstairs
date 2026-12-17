@extends('layouts.seller')

@section('title', 'Pesanan Masuk')
@section('breadcrumb', 'Pesanan')
@section('page-title', 'Pesanan Masuk')

@section('intro')
<div>
    <h2>Kelola Pesanan</h2>
    <p>Atur dan pantau pesanan produk tokomu.</p>
</div>
@endsection

@section('content')

<style>
    .seller-orders-wrap {
        width: 100%;
    }

    .seller-order-card {
        background: #fff;
        border: 1px solid #eee9de;
        border-radius: 14px;
        padding: 17px 19px;
        margin-bottom: 13px;
        transition: .2s ease;
    }

    .seller-order-card:hover {
        border-color: #c9d9b8;
        box-shadow: 0 4px 15px rgba(41,51,33,.05);
    }

    .seller-order-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        padding-bottom: 12px;
        border-bottom: 1px solid #f0eee8;
    }

    .seller-order-number {
        font-size: 13px;
        font-weight: 700;
        color: #5D7B3D;
    }

    .seller-order-date {
        font-size: 11px;
        color: #92948b;
        margin-top: 4px;
    }

    .seller-order-status {
        display: inline-block;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    .seller-order-main {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        padding: 14px 0;
        flex-wrap: wrap;
    }

    .seller-product-name {
        color: #293321;
        font-size: 14px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .seller-product-info {
        font-size: 11px;
        color: #85877d;
    }

    .seller-product-total {
        text-align: right;
        font-size: 11px;
        color: #85877d;
    }

    .seller-product-total strong {
        display: block;
        font-size: 14px;
        color: #293321;
        margin-top: 4px;
    }

    .seller-order-details {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 9px 20px;
        padding: 12px 14px;
        background: #FFF9EF;
        border-radius: 10px;
    }

    .seller-detail-label {
        display: block;
        font-size: 10px;
        color: #99978e;
        margin-bottom: 3px;
    }

    .seller-detail-value {
        display: block;
        font-size: 11px;
        color: #42483a;
        font-weight: 600;
        overflow-wrap: anywhere;
    }

    .seller-order-bottom {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        margin-top: 13px;
    }

    .seller-order-bottom select {
        border: 1px solid #e5e2d9;
        border-radius: 8px;
        padding: 9px 11px;
        background: #fff;
        color: #293321;
        font-size: 11px;
        min-width: 155px;
    }

    .seller-order-bottom button {
        border: 0;
        border-radius: 8px;
        background: #5D7B3D;
        color: #fff;
        padding: 10px 16px;
        font-size: 11px;
        font-weight: 700;
        cursor: pointer;
    }

    .seller-order-bottom button:hover {
        background: #49652e;
    }

    .seller-order-payment {
        font-size: 10px;
        color: #85877d;
        margin-top: 10px;
    }

    @media(max-width:600px) {
        .seller-order-card {
            padding: 14px;
        }

        .seller-order-details {
            grid-template-columns: 1fr;
        }

        .seller-order-bottom {
            align-items: stretch;
        }

        .seller-order-bottom form {
            width: 100%;
        }

        .seller-order-bottom select,
        .seller-order-bottom button {
            width: 100%;
        }
    }
</style>

@php
    $statusLabels = [
        'pending' => 'Menunggu',
        'processing' => 'Diproses',
        'shipped' => 'Dikirim',
        'completed' => 'Selesai',
        'cancelled' => 'Dibatalkan',
    ];

    $statusColors = [
        'pending' => '#F6C94D',
        'processing' => '#A7C7E4',
        'shipped' => '#F29BB9',
        'completed' => '#DDEBCF',
        'cancelled' => '#e5e5e5',
    ];
@endphp

<div class="seller-orders-wrap">

    @if(session('success'))
        <div style="background:#E5F0DC;color:#42602D;padding:11px 15px;border-radius:9px;margin-bottom:15px;font-size:12px;">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div style="background:#FCE8EC;color:#A52D4A;padding:11px 15px;border-radius:9px;margin-bottom:15px;font-size:12px;">
            {{ $errors->first() }}
        </div>
    @endif

    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:15px;gap:10px;">
        <div>
            <h3 style="font-size:15px;color:#293321;font-weight:700;">Daftar Pesanan</h3>
            <p style="font-size:11px;color:#92948b;margin-top:4px;">Pesanan produk dari tokomu</p>
        </div>
        <span style="background:#edf3e7;color:#5D7B3D;padding:7px 11px;border-radius:20px;font-size:10px;font-weight:700;">
            {{ $orders->total() }} Pesanan
        </span>
    </div>

    @forelse($orders as $item)

        @php
            $currentStatus = $item->item_status ?? 'pending';
        @endphp

        <div class="seller-order-card">

            <div class="seller-order-top">
                <div>
                    <div class="seller-order-number">{{ $item->order_number }}</div>
                    <div class="seller-order-date">
                        {{ \Carbon\Carbon::parse($item->ordered_at)->format('d M Y • H:i') }}
                    </div>
                </div>

                <span class="seller-order-status"
                      style="background:{{ $statusColors[$currentStatus] ?? '#eee' }};color:#293321;">
                    {{ $statusLabels[$currentStatus] ?? ucfirst($currentStatus) }}
                </span>
            </div>

            <div class="seller-order-main">
                <div>
                    <div class="seller-product-name">{{ $item->product_name }}</div>
                    <div class="seller-product-info">
                        Rp{{ number_format($item->price, 0, ',', '.') }}
                        &nbsp; × &nbsp; {{ $item->quantity }} produk
                    </div>
                </div>

                <div class="seller-product-total">
                    Total produk
                    <strong>Rp{{ number_format($item->subtotal, 0, ',', '.') }}</strong>
                </div>
            </div>

            <div class="seller-order-details">
                <div>
                    <span class="seller-detail-label">Penerima</span>
                    <span class="seller-detail-value">{{ $item->recipient_name }}</span>
                </div>

                <div>
                    <span class="seller-detail-label">Nomor HP</span>
                    <span class="seller-detail-value">{{ $item->phone }}</span>
                </div>

                <div>
                    <span class="seller-detail-label">Metode Pembayaran</span>
                    <span class="seller-detail-value">
                        {{ strtoupper(str_replace('_', ' ', $item->payment_method ?? '-')) }}
                    </span>
                </div>

                <div>
                    <span class="seller-detail-label">Status Pembayaran</span>
                    <span class="seller-detail-value">{{ ucfirst($item->payment_status ?? '-') }}</span>
                </div>

                <div style="grid-column:1/-1;">
                    <span class="seller-detail-label">Alamat Pengiriman</span>
                    <span class="seller-detail-value">{{ $item->shipping_address }}</span>
                </div>
            </div>

            @if($item->payment_proof_path)
                <div style="margin-top:10px;">
                    <a href="{{ asset('storage/' . $item->payment_proof_path) }}"
                       target="_blank"
                       style="font-size:11px;color:#E4568D;font-weight:700;text-decoration:none;">
                        Lihat Bukti Pembayaran →
                    </a>
                </div>
            @endif

            @if(!in_array($currentStatus, ['completed', 'cancelled']))
                <div class="seller-order-bottom">

                    <form action="{{ route('seller.orders.updateStatus', $item->id) }}"
                          method="POST"
                          style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;">

                        @csrf
                        @method('PATCH')

                        <select name="status" required>
                            @foreach($statusLabels as $value => $label)
                                @if($value !== 'pending' && $value !== 'cancelled' && $value !== $currentStatus)
                                    <option value="{{ $value }}">{{ $label }}</option>
                                @endif
                            @endforeach

                            @if($currentStatus === 'pending')
                                <option value="cancelled">Dibatalkan</option>
                            @endif
                        </select>

                        <button type="submit">Simpan Status</button>
                    </form>

                </div>
            @else
                <div style="font-size:11px;color:#85877d;margin-top:13px;">
                    Pesanan sudah {{ strtolower($statusLabels[$currentStatus]) }}.
                </div>
            @endif

        </div>

    @empty

        <div style="text-align:center;background:#FFF9EF;padding:35px 15px;border-radius:13px;">
            <h3 style="font-size:15px;color:#5D7B3D;">Belum Ada Pesanan</h3>
            <p style="font-size:11px;color:#85877d;margin-top:6px;">
                Pesanan Customer untuk produk tokomu akan muncul di sini.
            </p>
        </div>

    @endforelse

    <div style="margin-top:18px;">
        {{ $orders->links() }}
    </div>

</div>
@endsection