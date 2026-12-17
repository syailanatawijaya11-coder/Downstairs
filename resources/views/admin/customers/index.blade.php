
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pelanggan - Downstairs</title>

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
            max-width: 1250px;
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
            color: #88776C;
            font-size: 13px;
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

        .stats {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 18px;
            margin-bottom: 25px;
        }

        .stat-card {
            background: white;
            padding: 23px;
            border-radius: 16px;
            box-shadow: 0 4px 15px rgba(68,34,21,.05);
        }

        .stat-card p {
            color: #88776C;
            font-size: 12px;
        }

        .stat-card h2 {
            font-size: 28px;
            margin-top: 8px;
        }

        .stat-card:first-child {
            border-bottom: 5px solid #A7C7E4;
        }

        .stat-card:last-child {
            border-bottom: 5px solid #F6C94D;
        }

        .content {
            background: white;
            padding: 25px;
            border-radius: 18px;
            box-shadow: 0 4px 15px rgba(68,34,21,.05);
        }

        .content h3 {
            font-size: 18px;
            margin-bottom: 20px;
        }

        .filter {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }

        .filter input {
            flex: 1;
            min-width: 0;
            padding: 12px 14px;
            border: 1px solid #E6DED5;
            border-radius: 9px;
            font-family: inherit;
            outline: none;
        }

        .filter button {
            background: #687B58;
            color: white;
            border: none;
            border-radius: 9px;
            padding: 12px 22px;
            font-family: inherit;
            font-weight: 600;
            cursor: pointer;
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
            text-align: left;
            padding: 14px;
            font-size: 12px;
        }

        td {
            padding: 15px 14px;
            border-bottom: 1px solid #F0EBE5;
            font-size: 12px;
        }

        .detail {
            display: inline-block;
            background: #A7C7E4;
            color: #263B50;
            padding: 8px 13px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 11px;
            font-weight: 700;
        }

        .empty {
            text-align: center;
            padding: 35px;
            color: #88776C;
        }

        .pagination {
            margin-top: 20px;
        }

        @media(max-width: 600px) {
            .stats {
                grid-template-columns: 1fr;
            }

            .content {
                padding: 15px;
            }

            .filter {
                flex-direction: column;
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
            <h1>Data Pelanggan</h1>
            <p>Kelola informasi dan aktivitas pelanggan Downstairs.</p>
        </div>

        <a href="{{ route('admin.dashboard') }}" class="back">
            Kembali ke Dashboard
        </a>
    </div>

    <div class="stats">

        <div class="stat-card">
            <p>Total Pelanggan</p>
            <h2>{{ number_format($totalCustomers) }}</h2>
        </div>

        <div class="stat-card">
            <p>Total Pesanan Pelanggan</p>
            <h2>{{ number_format($totalOrders) }}</h2>
        </div>

    </div>

    <div class="content">

        <h3>Daftar Pelanggan</h3>

        <form action="{{ route('admin.customers.index') }}" method="GET" class="filter">

            <input
                type="text"
                name="search"
                placeholder="Cari nama, email, atau nomor telepon..."
                value="{{ request('search') }}"
            >

            <button type="submit">Cari Pelanggan</button>

        </form>

        <div class="table-wrapper">
            <table>

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Pelanggan</th>
                        <th>Email</th>
                        <th>No. Telepon</th>
                        <th>Total Pesanan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($customers as $index => $customer)

                        <tr>
                            <td>{{ $customers->firstItem() + $index }}</td>

                            <td>
                                <strong>{{ $customer->name }}</strong>
                            </td>

                            <td>{{ $customer->email }}</td>

                            <td>{{ $customer->phone ?? '-' }}</td>

                            <td>{{ $customer->orders_count }} pesanan</td>

                            <td>
                                <a
                                    href="{{ route('admin.customers.show', $customer->id) }}"
                                    class="detail"
                                >
                                    Lihat Detail
                                </a>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="empty">
                                Belum ada data pelanggan.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>
        </div>

        <div class="pagination">
            {{ $customers->links() }}
        </div>

    </div>

</div>

</body>
</html>
