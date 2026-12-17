
@extends('layouts.admin')

@section('title', 'Detail Pesanan')

@section('content')

@php
    $orderStatus = [
        'pending' => 'Pending',
        'processing' => 'Processing',
        'shipped' => 'Shipped',
        'completed' => 'Completed',
        'cancelled' => 'Cancelled',
    ];

    $paymentStatus = [
        'unpaid' => 'Belum Dibayar',
        'paid' => 'Sudah Dibayar',
        'failed' => 'Gagal',
        'refunded' => 'Dikembalikan',
    ];

    $recipientPhone = $order->getAttribute('recipient_phone')
        ?? $order->getAttribute('phone');

    $shippingAddress = $order->getAttribute('shipping_address')
        ?? $order->getAttribute('recipient_address')
        ?? $order->getAttribute('address');

    $city = $order->getAttribute('city');
    $province = $order->getAttribute('province');
    $postalCode = $order->getAttribute('postal_code');
@endphp

<style>
    .detail-page {
        color: #442215;
        padding: 10px;
    }

    .detail-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 22px;
    }

    .detail-header h2 {
        font-size: 25px;
        font-weight: 700;
        margin: 0;
    }

    .detail-header p {
        color: #8b796e;
        margin: 5px 0 0;
    }

    .back-btn {
        text-decoration: none;
        background: #f3eee8;
        color: #442215;
        padding: 10px 16px;
        border-radius: 9px;
        font-weight: 600;
    }

    .back-btn:hover {
        background: #e9dfd5;
        color: #442215;
    }

    .detail-grid {
        display: grid;
        grid-template-columns: 1.5fr 1fr;
        gap: 20px;
        align-items: start;
    }

    .detail-card {
        background: white;
        border-radius: 14px;
        padding: 22px;
        margin-bottom: 20px;
        box-shadow: 0 3px 12px rgba(68, 34, 21, .05);
    }

    .detail-card h3 {
        font-size: 17px;
        font-weight: 700;
        margin: 0 0 18px;
        padding-bottom: 12px;
        border-bottom: 1px solid #f0ebe5;
    }

    .info-row {
        display: flex;
        justify-content: space-between;
        gap: 15px;
        padding: 9px 0;
        font-size: 14px;
    }

    .info-label {
        color: #99877b;
        flex-shrink: 0;
    }

    .info-value {
        font-weight: 600;
        text-align: right;
        overflow-wrap: anywhere;
    }

    .product-table {
        width: 100%;
        border-collapse: collapse;
    }

    .product-table th {
        text-align: left;
        background: #f7f5ec;
        padding: 12px;
        font-size: 12px;
    }

    .product-table td {
        padding: 13px 12px;
        border-bottom: 1px solid #f0ebe5;
        font-size: 13px;
    }

    .product-table tr:last-child td {
        border-bottom: none;
    }

    .product-name {
        font-weight: 700;
    }

    .product-seller {
        color: #99877b;
        font-size: 12px;
        margin-top: 4px;
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        padding: 10px 0;
        font-size: 14px;
    }

    .summary-total {
        border-top: 1px solid #eee5dc;
        margin-top: 8px;
        padding-top: 16px;
        font-size: 17px;
        font-weight: 700;
    }

    .status-form label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .status-form select {
        width: 100%;
        padding: 11px;
        border: 1px solid #e6ddd5;
        border-radius: 9px;
        color: #442215;
        background: white;
        margin-bottom: 12px;
    }

    .btn-update {
        width: 100%;
        border: none;
        background: #687B58;
        color: white;
        padding: 12px;
        border-radius: 9px;
        cursor: pointer;
        font-weight: 600;
    }

    .btn-update:hover {
        background: #526444;
    }

    .alert-success {
        background: #e4f5e8;
        color: #287344;
        padding: 13px 16px;
        border-radius: 10px;
        margin-bottom: 18px;
    }

    .alert-error {
        background: #ffe5e5;
        color: #b33b3b;
        padding: 13px 16px;
        border-radius: 10px;
        margin-bottom: 18px;
    }

    .empty-info {
        color: #99877b;
        font-size: 13px;
        text-align: center;
        padding: 20px !important;
    }

    @media (max-width: 850px) {
        .detail-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 600px) {
        .product-table {
            min-width: 600px;
        }

        .product-table-wrapper {
            overflow-x: auto;
        }

        .detail-card {
            padding: 16px;
        }

        .info-row {
            font-size: 13px;
        }
    }
</style>

<div class="detail-page">

    {{-- HEADER --}}
    <div class="detail-header">
        <div>
            <h2>Detail Pesanan</h2>
            <p>Informasi lengkap pesanan pelanggan Downstairs.</p>
        </div>

        <a href="{{ route('admin.orders.index') }}" class="back-btn">
            ← Kembali
        </a>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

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

    <div class="detail-grid">

        {{-- KOLOM KIRI --}}
        <div>

            {{-- INFORMASI PESANAN --}}
            <div class="detail-card">
                <h3>Informasi Pesanan</h3>

                <div class="info-row">
                    <span class="info-label">Nomor Pesanan</span>
                    <span class="info-value">
                        {{ $order->order_number ?? '-' }}
                    </span>
                </div>

                <div class="info-row">
                    <span class="info-label">Tanggal Pesanan</span>
                    <span class="info-value">
                        {{ $order->created_at?->format('d M Y, H:i') ?? '-' }}
                    </span>
                </div>

                <div class="info-row">
                    <span class="info-label">Status Pesanan</span>
                    <span class="info-value">
                        {{ $orderStatus[$order->status] ?? ucfirst($order->status ?? '-') }}
                    </span>
                </div>

                <div class="info-row">
                    <span class="info-label">Status Pembayaran</span>
                    <span class="info-value">
                        {{ $paymentStatus[$order->payment_status] ?? ucfirst($order->payment_status ?? '-') }}
                    </span>
                </div>
            </div>

            {{-- INFORMASI PELANGGAN --}}
            <div class="detail-card">
                <h3>Informasi Pelanggan</h3>

                <div class="info-row">
                    <span class="info-label">Nama Pelanggan</span>
                    <span class="info-value">
                        {{ $order->user->name ?? $order->recipient_name ?? '-' }}
                    </span>
                </div>

                <div class="info-row">
                    <span class="info-label">Email</span>
                    <span class="info-value">
                        {{ $order->user->email ?? '-' }}
                    </span>
                </div>

                <div class="info-row">
                    <span class="info-label">Nama Penerima</span>
                    <span class="info-value">
                        {{ $order->recipient_name ?? '-' }}
                    </span>
                </div>

                <div class="info-row">
                    <span class="info-label">Nomor Telepon</span>
                    <span class="info-value">
                        {{ $recipientPhone ?: '-' }}
                    </span>
                </div>

                <div class="info-row">
                    <span class="info-label">Alamat Pengiriman</span>
                    <span class="info-value">
                        {{ $shippingAddress ?: '-' }}
                    </span>
                </div>

                @if($city || $province || $postalCode)
                    <div class="info-row">
                        <span class="info-label">Kota / Provinsi</span>
                        <span class="info-value">
                            {{ collect([$city, $province])->filter()->implode(', ') ?: '-' }}
                        </span>
                    </div>

                    <div class="info-row">
                        <span class="info-label">Kode Pos</span>
                        <span class="info-value">
                            {{ $postalCode ?: '-' }}
                        </span>
                    </div>
                @endif
            </div>

            {{-- PRODUK YANG DIBELI --}}
            <div class="detail-card">
                <h3>Produk yang Dibeli</h3>

                <div class="product-table-wrapper">
                    <table class="product-table">

                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Harga</th>
                                <th>Jumlah</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($order->items as $item)
                                <tr>
                                    <td>
                                        <div class="product-name">
                                            {{ $item->product_name }}
                                        </div>

                                        @if($item->seller)
                                            <div class="product-seller">
                                                Reseller:
                                                {{ $item->seller->store_name ?? $item->seller->name }}
                                            </div>
                                        @elseif($item->seller_id)
                                            <div class="product-seller">
                                                Produk reseller
                                            </div>
                                        @else
                                            <div class="product-seller">
                                                Produk Downstairs
                                            </div>
                                        @endif
                                    </td>

                                    <td>
                                        Rp{{ number_format((float) $item->price, 0, ',', '.') }}
                                    </td>

                                    <td>
                                        {{ $item->quantity }}
                                    </td>

                                    <td>
                                        Rp{{ number_format((float) $item->subtotal, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="empty-info">
                                        Belum ada rincian produk.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>
            </div>

        </div>

        {{-- KOLOM KANAN --}}
        <div>

            {{-- RINGKASAN PEMBAYARAN --}}
            <div class="detail-card">
                <h3>Ringkasan Pembayaran</h3>

                <div class="summary-row">
                    <span>Total Produk</span>
                    <strong>
                        {{ $order->items->sum('quantity') }} item
                    </strong>
                </div>

                <div class="summary-row summary-total">
                    <span>Total Pembayaran</span>
                    <strong>
                        Rp{{ number_format((float) $order->total_amount, 0, ',', '.') }}
                    </strong>
                </div>
            </div>

            {{-- UPDATE STATUS PESANAN --}}
            <div class="detail-card">
                <h3>Perbarui Status Pesanan</h3>

                <form
                    action="{{ route('admin.orders.updateStatus', $order->id) }}"
                    method="POST"
                    class="status-form"
                >
                    @csrf
                    @method('PATCH')

                    <label>Status Pesanan</label>

                    <select name="status" required>
                        @foreach($orderStatus as $value => $label)
                            <option
                                value="{{ $value }}"
                                @selected($order->status === $value)
                            >
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>

                    <button type="submit" class="btn-update">
                        Simpan Status Pesanan
                    </button>
                </form>
            </div>

            {{-- UPDATE STATUS PEMBAYARAN --}}
            <div class="detail-card">
                <h3>Perbarui Status Pembayaran</h3>

                <form
                    action="{{ route('admin.orders.updatePaymentStatus', $order->id) }}"
                    method="POST"
                    class="status-form"
                >
                    @csrf
                    @method('PATCH')

                    <label>Status Pembayaran</label>

                    <select name="payment_status" required>
                        @foreach($paymentStatus as $value => $label)
                            <option
                                value="{{ $value }}"
                                @selected($order->payment_status === $value)
                            >
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>

                    <button type="submit" class="btn-update">
                        Simpan Status Pembayaran
                    </button>
                </form>
            </div>

        </div>

    </div>

</div>

@endsection
