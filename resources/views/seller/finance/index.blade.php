@extends('layouts.seller')

@section('title', 'Keuangan Toko')
@section('breadcrumb', 'Keuangan')
@section('page-title', 'Keuangan Toko')

@section('intro')
    <div>
        <h2>Kelola Keuangan Toko!</h2>
        <p>Pantau penjualan, komisi Downstairs, dan pendapatan dari produk tokomu.</p>
    </div>
@endsection

@section('content')

<style>
    .finance-summary {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
        margin-bottom: 22px;
    }

    .finance-card {
        background: white;
        border: 1px solid #EAE9E1;
        border-radius: 17px;
        padding: 20px;
    }

    .finance-card .card-label {
        display: block;
        color: #85877D;
        font-size: 11px;
        margin-bottom: 12px;
    }

    .finance-card strong {
        display: block;
        color: #293321;
        font-size: 23px;
        margin-bottom: 8px;
        overflow-wrap: anywhere;
    }

    .finance-card small {
        color: #85877D;
        font-size: 10px;
    }

    .finance-card.green strong {
        color: #5D7B3D;
    }

    .finance-card.pink strong {
        color: #E4568D;
    }

    .finance-card.blue strong {
        color: #5486A8;
    }

    .finance-extra {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
        margin-bottom: 25px;
    }

    .extra-card {
        background: #FFF9EF;
        border: 1px solid #EAE9E1;
        border-radius: 15px;
        padding: 17px 19px;
    }

    .extra-card span {
        display: block;
        color: #85877D;
        font-size: 10px;
        margin-bottom: 9px;
    }

    .extra-card strong {
        color: #5D7B3D;
        font-size: 18px;
    }

    .finance-panel {
        background: white;
        border: 1px solid #EAE9E1;
        border-radius: 18px;
        padding: 22px;
    }

    .finance-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 20px;
    }

    .finance-heading h2 {
        color: #5D7B3D;
        font-size: 16px;
        margin: 0;
    }

    .finance-filter {
        display: flex;
        gap: 9px;
        flex-wrap: wrap;
        margin-bottom: 20px;
    }

    .finance-filter input,
    .finance-filter select {
        border: 1px solid #E5E5DC;
        border-radius: 9px;
        padding: 11px 12px;
        color: #293321;
        background: #FFFEFA;
        font-family: inherit;
        font-size: 11px;
        outline: none;
    }

    .finance-filter input {
        flex: 1;
        min-width: 190px;
    }

    .finance-filter button {
        border: none;
        border-radius: 9px;
        padding: 11px 18px;
        background: #5D7B3D;
        color: white;
        font-family: inherit;
        font-size: 11px;
        font-weight: 700;
        cursor: pointer;
    }

    .finance-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .finance-table {
        width: 100%;
        min-width: 780px;
        border-collapse: collapse;
    }

    .finance-table th {
        background: #F6F8F1;
        color: #687B3D;
        font-size: 10px;
        text-align: left;
        padding: 13px 12px;
        white-space: nowrap;
    }

    .finance-table td {
        border-bottom: 1px solid #F0F0E9;
        color: #45483F;
        font-size: 11px;
        padding: 15px 12px;
        vertical-align: middle;
    }

    .finance-table tr:last-child td {
        border-bottom: none;
    }

    .transaction-name {
        color: #293321;
        font-weight: 700;
    }

    .transaction-sub {
        display: block;
        color: #999B92;
        font-size: 10px;
        margin-top: 5px;
    }

    .status-pill {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 9px;
        font-weight: 700;
        white-space: nowrap;
    }

    .status-pending {
        background: #FFF3D5;
        color: #A87817;
    }

    .status-paid {
        background: #E8F3E4;
        color: #5D7B3D;
    }

    .status-cancelled {
        background: #FCE8ED;
        color: #D64C76;
    }

    .empty-finance {
        text-align: center;
        padding: 45px 15px;
        color: #85877D;
        font-size: 12px;
    }

    .finance-note {
        background: #F6F8F1;
        border-radius: 12px;
        padding: 14px 16px;
        color: #687B3D;
        font-size: 10px;
        line-height: 1.7;
        margin-top: 18px;
    }

    .pagination-area {
        margin-top: 18px;
    }

    @media(max-width: 900px) {
        .finance-summary,
        .finance-extra {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media(max-width: 560px) {
        .finance-summary,
        .finance-extra {
            grid-template-columns: 1fr;
        }

        .finance-card strong {
            font-size: 21px;
        }

        .finance-panel {
            padding: 15px;
        }
    }
</style>

<div class="finance-summary">
    <div class="finance-card green">
        <span class="card-label">Total Penjualan</span>
        <strong>Rp {{ number_format($totalSales, 0, ',', '.') }}</strong>
        <small>Total penjualan dari transaksi yang tidak dibatalkan.</small>
    </div>

    <div class="finance-card pink">
        <span class="card-label">Komisi Downstairs (10%)</span>
        <strong>Rp {{ number_format($totalCommission, 0, ',', '.') }}</strong>
        <small>Komisi platform dari transaksi Seller.</small>
    </div>

    <div class="finance-card blue">
        <span class="card-label">Total Pendapatan Seller (90%)</span>
        <strong>Rp {{ number_format($totalRevenue, 0, ',', '.') }}</strong>
        <small>Pendapatan bersih dari penjualan produk.</small>
    </div>
</div>

<div class="finance-extra">
    <div class="extra-card">
        <span>Pendapatan Menunggu Pembayaran</span>
        <strong>Rp {{ number_format($pendingRevenue, 0, ',', '.') }}</strong>
    </div>

    <div class="extra-card">
        <span>Pendapatan Sudah Dibayarkan</span>
        <strong>Rp {{ number_format($paidRevenue, 0, ',', '.') }}</strong>
    </div>

    <div class="extra-card">
        <span>Total Transaksi</span>
        <strong>{{ number_format($totalTransactions, 0, ',', '.') }} transaksi</strong>
    </div>
</div>

<div class="finance-panel">
    <div class="finance-heading">
        <h2>Riwayat Transaksi</h2>
    </div>

    <form action="{{ route('seller.finance.index') }}" method="GET" class="finance-filter">
        <input
            type="text"
            name="search"
            placeholder="Cari nomor pesanan atau nama produk..."
            value="{{ request('search') }}"
        >

        <select name="status">
            <option value="">Semua Status</option>
            <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>
                Menunggu Pembayaran
            </option>
            <option value="paid" {{ request('status') === 'paid' ? 'selected' : '' }}>
                Sudah Dibayarkan
            </option>
            <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>
                Dibatalkan
            </option>
        </select>

        <button type="submit">Cari</button>
    </form>

    <div class="finance-table-wrap">
        <table class="finance-table">
            <thead>
                <tr>
                    <th>TRANSAKSI</th>
                    <th>TANGGAL</th>
                    <th>PENJUALAN</th>
                    <th>KOMISI 10%</th>
                    <th>PENDAPATAN 90%</th>
                    <th>STATUS</th>
                </tr>
            </thead>

            <tbody>
                @forelse($transactions as $transaction)
                    <tr>
                        <td>
                            <span class="transaction-name">
                                {{ $transaction->order->order_number ?? 'Pesanan tidak tersedia' }}
                            </span>
                            <span class="transaction-sub">
                                {{ $transaction->orderItem->product_name ?? 'Produk tidak tersedia' }}
                            </span>
                        </td>

                        <td>
                            {{ $transaction->created_at->format('d/m/Y') }}
                        </td>

                        <td>
                            Rp {{ number_format($transaction->sale_amount, 0, ',', '.') }}
                        </td>

                        <td>
                            Rp {{ number_format($transaction->commission_amount, 0, ',', '.') }}
                        </td>

                        <td>
                            <strong style="color:#5D7B3D;">
                                Rp {{ number_format($transaction->seller_revenue, 0, ',', '.') }}
                            </strong>
                        </td>

                        <td>
                            @if($transaction->status === 'pending')
                                <span class="status-pill status-pending">Menunggu Pembayaran</span>
                            @elseif($transaction->status === 'paid')
                                <span class="status-pill status-paid">Sudah Dibayarkan</span>
                            @else
                                <span class="status-pill status-cancelled">Dibatalkan</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">
                            <div class="empty-finance">
                                Belum ada transaksi keuangan yang tersedia.
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination-area">
        {{ $transactions->links() }}
    </div>

    <div class="finance-note">
        <strong>Informasi Komisi:</strong>
        Setiap transaksi produk Seller dikenakan komisi Downstairs sebesar 10%
        dari nilai penjualan produk. Seller menerima 90% sebagai pendapatan bersih.
        Pendapatan berstatus menunggu pembayaran akan berubah setelah Admin
        memperbarui status pembayaran komisi.
    </div>
</div>

@endsection