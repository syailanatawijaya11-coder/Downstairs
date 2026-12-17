
@extends('layouts.admin')

@section('title', 'Detail Pengguna')

@section('content')

<style>
    .detail-page {
        padding: 10px;
        color: #442215;
    }

    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 25px;
    }

    .page-header h2 {
        font-size: 25px;
        font-weight: 700;
        margin: 0;
    }

    .page-header p {
        color: #8b796e;
        font-size: 13px;
        margin-top: 5px;
    }

    .btn-back {
        display: inline-block;
        background: #687B58;
        color: white;
        padding: 10px 17px;
        border-radius: 9px;
        text-decoration: none;
        font-size: 12px;
        font-weight: 600;
    }

    .detail-grid {
        display: grid;
        grid-template-columns: 1fr 1.5fr;
        gap: 20px;
        margin-bottom: 22px;
    }

    .card {
        background: white;
        padding: 23px;
        border-radius: 14px;
        box-shadow: 0 3px 12px rgba(68, 34, 21, .05);
        margin-bottom: 22px;
    }

    .profile-card {
        text-align: center;
    }

    .avatar {
        width: 85px;
        height: 85px;
        margin: 0 auto 15px;
        background: #A7C7E4;
        color: #442215;
        border-radius: 25px;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 32px;
        font-weight: 800;
    }

    .profile-card h3 {
        font-size: 19px;
        margin-bottom: 5px;
    }

    .profile-card p {
        font-size: 12px;
        color: #99877b;
        margin-bottom: 15px;
    }

    .role,
    .status {
        display: inline-block;
        padding: 7px 12px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
    }

    .role-customer {
        background: #e4f0fa;
        color: #47779e;
    }

    .role-reseller {
        background: #fce1ea;
        color: #b73e6c;
    }

    .role-admin {
        background: #fcecb9;
        color: #84651a;
    }

    .status-pending {
        background: #fff0c9;
        color: #9a711b;
    }

    .status-approved {
        background: #e1f0db;
        color: #4f793e;
    }

    .status-rejected {
        background: #f9dfdf;
        color: #b84e4e;
    }

    .status-none {
        background: #f0f0ec;
        color: #777;
    }

    .card-title {
        font-size: 17px;
        font-weight: 700;
        margin-bottom: 20px;
    }

    .info-list {
        display: flex;
        flex-direction: column;
        gap: 17px;
    }

    .info-item {
        display: flex;
        justify-content: space-between;
        gap: 15px;
        padding-bottom: 13px;
        border-bottom: 1px solid #f0ebe5;
        font-size: 12px;
    }

    .info-item:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    .info-label {
        color: #99877b;
    }

    .info-value {
        font-weight: 600;
        text-align: right;
        overflow-wrap: anywhere;
    }

    .store-box {
        background: #f7f5ec;
        padding: 16px;
        border-radius: 10px;
        margin-top: 18px;
        text-align: left;
    }

    .store-box small {
        display: block;
        color: #99877b;
        font-size: 11px;
        margin-bottom: 6px;
    }

    .store-box strong {
        font-size: 14px;
        color: #687B58;
    }

    /* PENGATURAN ROLE */
    .role-form {
        display: flex;
        align-items: end;
        gap: 15px;
        flex-wrap: wrap;
    }

    .form-group {
        flex: 1;
        min-width: 220px;
    }

    .form-group label {
        display: block;
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 9px;
    }

    .form-control {
        width: 100%;
        padding: 12px 13px;
        border: 1px solid #e5ddd5;
        border-radius: 9px;
        color: #442215;
        background: white;
        outline: none;
        font-size: 12px;
    }

    .form-control:focus {
        border-color: #687B58;
    }

    .btn-save {
        background: #687B58;
        color: white;
        border: none;
        padding: 13px 20px;
        border-radius: 9px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
    }

    .btn-save:hover {
        background: #526443;
    }

    .role-note {
        margin-top: 15px;
        padding: 12px 14px;
        background: #f7f5ec;
        border-radius: 9px;
        color: #806c60;
        font-size: 11px;
        line-height: 1.7;
    }

    .alert {
        padding: 13px 16px;
        border-radius: 9px;
        margin-bottom: 18px;
        font-size: 12px;
    }

    .alert-success {
        background: #e1f0db;
        color: #4f793e;
    }

    .alert-error {
        background: #f9dfdf;
        color: #b84e4e;
    }

    .alert-validation {
        background: #fff0c9;
        color: #9a711b;
    }

    .order-table-wrapper {
        overflow-x: auto;
    }

    .order-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 650px;
    }

    .order-table th {
        background: #f7f5ec;
        padding: 13px;
        text-align: left;
        font-size: 11px;
        color: #806c60;
    }

    .order-table td {
        padding: 14px 13px;
        border-bottom: 1px solid #f0ebe5;
        font-size: 12px;
    }

    .order-status {
        display: inline-block;
        padding: 6px 9px;
        border-radius: 20px;
        background: #e4f0fa;
        color: #47779e;
        font-size: 10px;
        font-weight: 700;
    }

    .payment-paid {
        background: #e1f0db;
        color: #4f793e;
    }

    .payment-unpaid {
        background: #fff0c9;
        color: #9a711b;
    }

    .payment-other {
        background: #f9dfdf;
        color: #b84e4e;
    }

    .empty {
        text-align: center;
        padding: 35px !important;
        color: #99877b;
    }

    @media (max-width: 850px) {
        .detail-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 550px) {
        .card {
            padding: 17px;
        }

        .page-header h2 {
            font-size: 21px;
        }

        .info-item {
            flex-direction: column;
            gap: 5px;
        }

        .info-value {
            text-align: left;
        }

        .role-form {
            align-items: stretch;
            flex-direction: column;
        }

        .btn-save {
            width: 100%;
        }
    }
</style>

<div class="detail-page">

    {{-- HEADER --}}
    <div class="page-header">
        <div>
            <h2>Detail Pengguna</h2>
            <p>Informasi lengkap akun pengguna Downstairs.</p>
        </div>

        <a href="{{ route('admin.users.index') }}" class="btn-back">
            ← Kembali
        </a>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-validation">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="detail-grid">

        {{-- PROFIL PENGGUNA --}}
        <section class="card profile-card">

            <div class="avatar">
                {{ strtoupper(substr($user->name ?? 'U', 0, 1)) }}
            </div>

            <h3>{{ $user->name }}</h3>

            <p>{{ $user->email }}</p>

            @if($user->role === 'customer')
                <span class="role role-customer">Customer</span>
            @elseif($user->role === 'reseller')
                <span class="role role-reseller">Reseller</span>
            @else
                <span class="role role-admin">Administrator</span>
            @endif

            @if($user->role === 'reseller')

                <div style="margin-top:15px;">

                    @if($user->reseller_status === 'pending')
                        <span class="status status-pending">Menunggu Verifikasi</span>
                    @elseif($user->reseller_status === 'approved')
                        <span class="status status-approved">Disetujui</span>
                    @elseif($user->reseller_status === 'rejected')
                        <span class="status status-rejected">Ditolak</span>
                    @else
                        <span class="status status-none">Belum Diatur</span>
                    @endif

                </div>

                <div class="store-box">
                    <small>Nama Toko Reseller</small>
                    <strong>{{ $user->store_name ?: 'Belum ada nama toko' }}</strong>
                </div>

            @endif

        </section>

        {{-- INFORMASI PENGGUNA --}}
        <section class="card">

            <h3 class="card-title">Informasi Akun</h3>

            <div class="info-list">

                <div class="info-item">
                    <span class="info-label">Nama Lengkap</span>
                    <span class="info-value">{{ $user->name }}</span>
                </div>

                <div class="info-item">
                    <span class="info-label">Email</span>
                    <span class="info-value">{{ $user->email }}</span>
                </div>

                <div class="info-item">
                    <span class="info-label">Nomor HP</span>
                    <span class="info-value">{{ $user->phone ?: '-' }}</span>
                </div>

                <div class="info-item">
                    <span class="info-label">Alamat</span>
                    <span class="info-value">{{ $user->address ?: '-' }}</span>
                </div>

                <div class="info-item">
                    <span class="info-label">Jenis Akun</span>
                    <span class="info-value">{{ ucfirst($user->role) }}</span>
                </div>

                <div class="info-item">
                    <span class="info-label">Tanggal Bergabung</span>
                    <span class="info-value">
                        {{ $user->created_at?->format('d M Y, H:i') ?? '-' }}
                    </span>
                </div>

                <div class="info-item">
                    <span class="info-label">Terakhir Diperbarui</span>
                    <span class="info-value">
                        {{ $user->updated_at?->format('d M Y, H:i') ?? '-' }}
                    </span>
                </div>

            </div>

        </section>

    </div>

    {{-- PENGATURAN ROLE --}}
    <section class="card">

        <h3 class="card-title">Pengaturan Role Akun</h3>

        @if($user->id === auth()->id())

            <div class="role-note">
                Role akun administrator yang sedang digunakan tidak dapat diubah.
            </div>

        @else

            <form
                action="{{ route('admin.users.updateRole', $user->id) }}"
                method="POST"
                class="role-form"
                onsubmit="return confirm('Apakah kamu yakin ingin mengubah role pengguna ini?')"
            >

                @csrf
                @method('PATCH')

                <div class="form-group">

                    <label for="role">Pilih Jenis Akun</label>

                    <select name="role" id="role" class="form-control" required>

                        <option value="customer" {{ $user->role === 'customer' ? 'selected' : '' }}>
                            Customer
                        </option>

                        <option value="reseller" {{ $user->role === 'reseller' ? 'selected' : '' }}>
                            Reseller
                        </option>

                        <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>
                            Administrator
                        </option>

                    </select>

                </div>

                <button type="submit" class="btn-save">
                    Simpan Perubahan
                </button>

            </form>

            <div class="role-note">
                <strong>Perhatian:</strong>
                Jika akun diubah menjadi Reseller melalui pengaturan ini,
                status verifikasinya akan otomatis menjadi Menunggu Verifikasi.
                Persetujuan reseller tetap dilakukan melalui halaman Kelola Reseller.
            </div>

        @endif

    </section>

    {{-- RIWAYAT PESANAN CUSTOMER --}}
    @if($user->role === 'customer')

        <section class="card">

            <h3 class="card-title">Riwayat Pesanan</h3>

            <div class="order-table-wrapper">

                <table class="order-table">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nomor Pesanan</th>
                            <th>Tanggal</th>
                            <th>Total</th>
                            <th>Status Pesanan</th>
                            <th>Pembayaran</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($user->orders as $index => $order)

                            <tr>
                                <td>{{ $index + 1 }}</td>

                                <td>{{ $order->order_number ?? '-' }}</td>

                                <td>
                                    {{ $order->created_at?->format('d M Y') ?? '-' }}
                                </td>

                                <td>
                                    Rp{{ number_format((float) $order->total_amount, 0, ',', '.') }}
                                </td>

                                <td>
                                    <span class="order-status">
                                        {{ ucfirst($order->status ?? 'pending') }}
                                    </span>
                                </td>

                                <td>
                                    @php
                                        $paymentStatus = $order->payment_status ?? 'unpaid';
                                    @endphp

                                    @if($paymentStatus === 'paid')
                                        <span class="status payment-paid">Sudah Dibayar</span>
                                    @elseif($paymentStatus === 'unpaid')
                                        <span class="status payment-unpaid">Belum Dibayar</span>
                                    @else
                                        <span class="status payment-other">
                                            {{ ucfirst($paymentStatus) }}
                                        </span>
                                    @endif
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="empty">
                                    Pengguna ini belum memiliki pesanan.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </section>

    @endif

</div>

@endsection
