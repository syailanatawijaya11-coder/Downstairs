
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pelanggan - Downstairs</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #F7F5EC;
            color: #442215;
        }

        .navbar {
            background: #E4568B;
            padding: 20px 6%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            color: white;
            font-size: 25px;
            font-weight: 800;
        }

        .navbar a {
            color: white;
            text-decoration: none;
            font-weight: 600;
        }

        .container {
            max-width: 1100px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 25px;
        }

        .header h1 {
            font-size: 27px;
            font-weight: 800;
        }

        .header p {
            font-size: 13px;
            color: #88776C;
            margin-top: 5px;
        }

        .back {
            background: #687B58;
            color: white;
            padding: 11px 18px;
            border-radius: 9px;
            text-decoration: none;
            font-size: 12px;
            font-weight: 600;
        }

        .card {
            background: white;
            border-radius: 18px;
            padding: 25px;
            margin-bottom: 22px;
            box-shadow: 0 4px 15px rgba(68,34,21,.05);
        }

        .card h3 {
            font-size: 17px;
            margin-bottom: 20px;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .avatar {
            width: 75px;
            height: 75px;
            border-radius: 50%;
            background: #F29BB9;
            color: white;
            font-size: 30px;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .profile h2 {
            font-size: 21px;
        }

        .profile p {
            color: #88776C;
            font-size: 13px;
            margin-top: 5px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 22px;
        }

        .info-item label {
            display: block;
            font-size: 11px;
            color: #88776C;
            margin-bottom: 6px;
        }

        .info-item p {
            font-size: 14px;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .address-box {
            padding: 17px;
            border-radius: 12px;
            background: #F7F5EC;
            margin-bottom: 12px;
        }

        .address-box h4 {
            font-size: 13px;
            margin-bottom: 7px;
        }

        .address-box p {
            color: #77675D;
            font-size: 12px;
            line-height: 1.7;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 700px;
        }

        th {
            background: #F7F5EC;
            padding: 13px;
            text-align: left;
            font-size: 12px;
        }

        td {
            padding: 14px 13px;
            border-bottom: 1px solid #F0EBE5;
            font-size: 12px;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
        }

        .status-pending {
            background: #FFF1C7;
            color: #9B7000;
        }

        .status-paid {
            background: #E1F1DF;
            color: #39713B;
        }

        .status-processing {
            background: #E3EDF8;
            color: #426A94;
        }

        .status-completed {
            background: #DCEFE8;
            color: #32745B;
        }

        .status-cancelled,
        .status-refunded {
            background: #FCE1E5;
            color: #B43C55;
        }

        .empty {
            text-align: center;
            padding: 30px;
            color: #88776C;
        }

        .order-count {
            color: #687B58;
            font-size: 13px;
            font-weight: 700;
            margin-top: -10px;
            margin-bottom: 18px;
        }

        @media(max-width: 600px) {
            .info-grid {
                grid-template-columns: 1fr;
            }

            .card {
                padding: 18px;
            }

            .profile {
                align-items: flex-start;
            }
        }
    </style>
</head>

<body>

<nav class="navbar">
    <div class="logo">DOWNSTAIRS.</div>
    <a href="{{ route('admin.dashboard') }}">Dashboard Admin</a>
</nav>

<div class="container">

    <div class="header">
        <div>
            <h1>Detail Pelanggan</h1>
            <p>Informasi akun dan aktivitas pelanggan Downstairs.</p>
        </div>

        <a href="{{ route('admin.customers.index') }}" class="back">
            Kembali
        </a>
    </div>

    <!-- PROFIL PELANGGAN -->
    <div class="card">

        <div class="profile">

            <div class="avatar">
                {{ strtoupper(substr($customer->name, 0, 1)) }}
            </div>

            <div>
                <h2>{{ $customer->name }}</h2>
                <p>{{ $customer->email }}</p>
            </div>

        </div>

    </div>

    <!-- INFORMASI PRIBADI -->
    <div class="card">

        <h3>Informasi Pribadi</h3>

        <div class="info-grid">

            <div class="info-item">
                <label>Nama Lengkap</label>
                <p>{{ $customer->name }}</p>
            </div>

            <div class="info-item">
                <label>Email</label>
                <p>{{ $customer->email }}</p>
            </div>

            <div class="info-item">
                <label>Nomor Telepon</label>
                <p>{{ $customer->phone ?? '-' }}</p>
            </div>

            <div class="info-item">
                <label>Tanggal Bergabung</label>
                <p>{{ $customer->created_at?->format('d M Y') ?? '-' }}</p>
            </div>

        </div>

    </div>

    <!-- ALAMAT PELANGGAN -->
    <div class="card">

        <h3>Alamat Pengiriman</h3>

        @forelse($customer->addresses as $address)

            <div class="address-box">

                <h4>
                    {{ $address->label ?? 'Alamat Pengiriman' }}
                </h4>

                <p>
                    {{ $address->recipient_name ?? $customer->name }}
                    <br>

                    {{ $address->phone ?? $customer->phone ?? '-' }}
                    <br>

                    {{ $address->address ?? '-' }}

                    @if(!empty($address->city))
                        , {{ $address->city }}
                    @endif

                    @if(!empty($address->province))
                        , {{ $address->province }}
                    @endif

                    @if(!empty($address->postal_code))
                        {{ $address->postal_code }}
                    @endif
                </p>

            </div>

        @empty

            <p style="font-size:13px; color:#88776C;">
                Pelanggan belum memiliki alamat pengiriman.
            </p>

        @endforelse

    </div>

    <!-- RIWAYAT PESANAN -->
    <div class="card">

        <h3>Riwayat Pesanan</h3>

        <p class="order-count">
            Total {{ $customer->orders->count() }} pesanan
        </p>

        <div class="table-wrapper">

            <table>

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nomor Pesanan</th>
                        <th>Tanggal</th>
                        <th>Total Pembayaran</th>
                        <th>Status Pesanan</th>
                        <th>Status Pembayaran</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($customer->orders as $index => $order)

                        @php
                            $orderStatus = strtolower($order->status ?? 'pending');
                            $paymentStatus = strtolower($order->payment_status ?? 'pending');

                            $statusLabels = [
                                'pending' => 'Menunggu',
                                'processing' => 'Diproses',
                                'shipped' => 'Dikirim',
                                'delivered' => 'Terkirim',
                                'completed' => 'Selesai',
                                'cancelled' => 'Dibatalkan',
                                'paid' => 'Lunas',
                                'refunded' => 'Dikembalikan',
                            ];
                        @endphp

                        <tr>
                            <td>{{ $index + 1 }}</td>

                            <td>
                                <strong>
                                    {{ $order->order_number ?? '#' . $order->id }}
                                </strong>
                            </td>

                            <td>
                                {{ $order->created_at?->format('d M Y') ?? '-' }}
                            </td>

                            <td>
                                Rp{{ number_format((float) $order->total_amount, 0, ',', '.') }}
                            </td>

                            <td>
                                <span class="status status-{{ $orderStatus }}">
                                    {{ $statusLabels[$orderStatus] ?? ucfirst($orderStatus) }}
                                </span>
                            </td>

                            <td>
                                <span class="status status-{{ $paymentStatus }}">
                                    {{ $statusLabels[$paymentStatus] ?? ucfirst($paymentStatus) }}
                                </span>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="empty">
                                Pelanggan belum memiliki riwayat pesanan.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

</body>
</html>
