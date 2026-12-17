<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Seller - Downstairs</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --green:#5D7B3D;
            --pink:#E4568B;
            --blue:#A7C7E4;
            --soft-pink:#F29BB9;
            --yellow:#F6C94D;
            --cream:#FFF9EF;
            --dark:#293321;
            --muted:#85877D;
        }

        * { margin:0; padding:0; box-sizing:border-box; }

        body {
            font-family:'Poppins',sans-serif;
            background:var(--cream);
            color:var(--dark);
        }

        /* SIDEBAR - MENGIKUTI DASHBOARD */
        .sidebar {
            position:fixed;
            width:250px;
            height:100vh;
            background:var(--green);
            padding:30px 20px;
            display:flex;
            flex-direction:column;
            z-index:10;
            overflow-y:auto;
        }

        .brand {
            color:white;
            font-size:27px;
            font-weight:800;
            padding:0 12px;
            letter-spacing:-1px;
        }

        .brand small {
            display:block;
            font-size:10px;
            letter-spacing:3px;
            margin-top:4px;
            font-weight:500;
            opacity:.8;
        }

        .menu-label {
            color:#DCE7D2;
            font-size:10px;
            letter-spacing:2px;
            font-weight:800;
            margin:42px 12px 14px;
        }

        .menu a {
            display:flex;
            align-items:center;
            gap:13px;
            color:#F0F4EA;
            text-decoration:none;
            padding:13px 14px;
            border-radius:12px;
            margin-bottom:7px;
            font-size:12px;
            font-weight:600;
            transition:.2s;
        }

        .menu a:hover,
        .menu a.active {
            background:var(--pink);
            color:white;
        }

        .menu-icon {
            font-size:17px;
            width:22px;
            text-align:center;
        }

        /* MAIN */
        .main {
            margin-left:250px;
            padding:35px 45px 55px;
            min-height:100vh;
        }

        .topbar {
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:32px;
            gap:20px;
        }

        .breadcrumb {
            color:var(--muted);
            font-size:11px;
            margin-bottom:8px;
        }

        .page-title {
            font-size:29px;
            color:var(--green);
            font-weight:800;
        }

        .admin-chip {
            display:flex;
            align-items:center;
            gap:11px;
            background:white;
            border:1px solid #EEE9DE;
            padding:9px 15px 9px 9px;
            border-radius:40px;
        }

        .admin-avatar {
            width:36px;
            height:36px;
            border-radius:50%;
            background:var(--yellow);
            display:grid;
            place-items:center;
            font-weight:800;
            color:var(--green);
        }

        .admin-chip strong { font-size:11px; }

        .admin-chip small {
            display:block;
            color:var(--muted);
            font-size:9px;
            margin-top:2px;
        }

        /* INTRO */
        .intro {
            background:var(--pink);
            border-radius:22px;
            padding:25px 30px;
            color:white;
            display:flex;
            align-items:center;
            justify-content:space-between;
            margin-bottom:25px;
            gap:20px;
        }

        .intro h2 {
            font-size:22px;
            font-weight:800;
            margin-bottom:7px;
        }

        .intro p {
            font-size:11px;
            line-height:1.8;
        }

        .intro-decoration {
            font-size:52px;
            flex-shrink:0;
        }

        /* CARD */
        .content-card {
            background:white;
            border:1px solid #EEE9DE;
            border-radius:20px;
            padding:25px;
            margin-bottom:22px;
        }

        .content-heading {
            display:flex;
            justify-content:space-between;
            align-items:center;
            gap:15px;
            margin-bottom:20px;
        }

        .content-heading h2 {
            font-size:17px;
            color:var(--green);
            font-weight:800;
        }

        .content-heading p {
            color:var(--muted);
            font-size:10px;
            margin-top:5px;
        }

        .card-tag {
            background:#F7DCE5;
            color:#B83D70;
            padding:8px 13px;
            border-radius:20px;
            font-size:9px;
            font-weight:800;
            white-space:nowrap;
        }

        /* PROFILE */
        .profile {
            display:flex;
            align-items:center;
            gap:18px;
            flex-wrap:wrap;
        }

        .avatar {
            width:76px;
            height:76px;
            border-radius:18px;
            background:#F7DCE5;
            display:grid;
            place-items:center;
            font-size:30px;
            font-weight:800;
            color:var(--pink);
        }

        .profile h2 { font-size:19px; font-weight:800; }
        .profile p { font-size:11px; color:var(--muted); margin-top:4px; }

        .status {
            display:inline-block;
            padding:7px 11px;
            border-radius:20px;
            font-size:9px;
            font-weight:800;
            margin-top:10px;
        }

        .pending { background:#FFF0C9; color:#9A711B; }
        .approved { background:#DCE8D0; color:#426B35; }
        .rejected { background:#F7DCE5; color:#B83D70; }

        /* INFORMATION */
        .info-grid {
            display:grid;
            grid-template-columns:repeat(2,minmax(0,1fr));
            gap:14px;
        }

        .info-item {
            background:#FAF9F4;
            border:1px solid #F0EEE7;
            padding:16px;
            border-radius:13px;
            min-width:0;
        }

        .info-item label {
            display:block;
            color:var(--muted);
            font-size:10px;
            margin-bottom:7px;
        }

        .info-item p {
            font-size:12px;
            font-weight:700;
            overflow-wrap:anywhere;
            line-height:1.7;
        }

        /* KTP PREVIEW */
        .ktp-preview {
            background:#F7F5ED;
            border:1px solid #EEE9DE;
            border-radius:15px;
            padding:15px;
            text-align:center;
        }

        .ktp-preview img {
            display:block;
            width:100%;
            max-width:650px;
            max-height:480px;
            object-fit:contain;
            margin:0 auto;
            border-radius:9px;
            background:white;
        }

        .ktp-caption {
            color:var(--muted);
            font-size:10px;
            margin-top:12px;
        }

        .btn-document {
            display:inline-block;
            margin-top:12px;
            padding:10px 17px;
            background:var(--blue);
            color:#29465F;
            text-decoration:none;
            border-radius:10px;
            font-size:10px;
            font-weight:800;
        }

        .ktp-empty {
            padding:30px 15px;
            text-align:center;
            color:var(--muted);
            background:#F7F5ED;
            border-radius:13px;
            font-size:11px;
        }

        /* ALERT */
        .alert {
            padding:14px 17px;
            border-radius:12px;
            font-size:11px;
            margin-bottom:18px;
        }

        .alert-success { background:#DCE8D0; color:#426B35; }
        .alert-error { background:#F7DCE5; color:#B83D70; }

        /* ACTION */
        .verification-note {
            font-size:11px;
            color:var(--muted);
            line-height:1.8;
            margin-bottom:18px;
        }

        .actions {
            display:flex;
            gap:12px;
            flex-wrap:wrap;
        }

        .actions form { flex:1; min-width:180px; }

        .btn {
            width:100%;
            border:none;
            padding:13px;
            border-radius:11px;
            color:white;
            font-family:inherit;
            font-size:11px;
            font-weight:800;
            cursor:pointer;
        }

        .btn-approve { background:var(--green); }
        .btn-reject { background:var(--pink); }
        .btn-disabled { background:#B7B9B0; cursor:not-allowed; }

        .footer {
            text-align:center;
            color:var(--muted);
            font-size:10px;
            padding:15px 0;
        }

        @media(max-width:1200px) {
            .main { padding:30px 25px; }
        }

        @media(max-width:750px) {
            .sidebar {
                position:static;
                width:100%;
                height:auto;
                padding:18px;
            }

            .menu-label { display:none; }

            .menu {
                display:flex;
                overflow-x:auto;
                margin-top:18px;
                gap:5px;
            }

            .menu a {
                white-space:nowrap;
                margin:0;
                padding:10px;
            }

            .main {
                margin-left:0;
                padding:25px 16px;
            }

            .admin-chip { display:none; }
            .page-title { font-size:24px; }
            .intro { padding:20px; }
            .intro-decoration { font-size:35px; }
            .info-grid { grid-template-columns:1fr; }
            .actions form { min-width:100%; }
            .content-card { padding:19px; }
        }
    </style>
</head>

<body>

<aside class="sidebar">
    <div class="brand">
        DOWNSTAIRS.
        <small>ADMIN DASHBOARD</small>
    </div>

    <div class="menu-label">MENU UTAMA</div>

    <nav class="menu">
        <a href="{{ route('admin.dashboard') }}">
            <span class="menu-icon">&#127968;</span> Dashboard
        </a>

        <a href="{{ route('admin.users.index') }}">
            <span class="menu-icon">&#128101;</span> Kelola Pengguna
        </a>

        <a href="{{ route('admin.resellers.index') }}" class="active">
            <span class="menu-icon">✿</span> Verifikasi Seller
        </a>

        <a href="{{ route('admin.categories.index') }}">
            <span class="menu-icon">▦</span> Kategori
        </a>

        <a href="{{ route('admin.products.index') }}">
            <span class="menu-icon">&#128717;&#65039;</span> Produk
        </a>

        <a href="{{ route('admin.orders.index') }}">
            <span class="menu-icon">&#128450;&#65039;</span> Pesanan
        </a>

        <a href="{{ route('admin.payments.index') }}">
            <span class="menu-icon">&#128179;</span> Pembayaran
        </a>

        <a href="{{ route('admin.commissions.index') }}">
            <span class="menu-icon">&#128176;</span> Komisi
        </a>
    </nav>
</aside>

<main class="main">

    <div class="topbar">
        <div>
            <div class="breadcrumb">Admin / Seller / Detail Seller</div>
            <h1 class="page-title">Detail Seller</h1>
        </div>

        <div class="admin-chip">
            <div class="admin-avatar">A</div>
            <div>
                <strong>Admin Downstairs</strong>
                <small>Administrator</small>
            </div>
        </div>
    </div>

    <section class="intro">
        <div>
            <h2>Informasi Pendaftaran Seller</h2>
            <p>Periksa data akun, informasi toko, dan dokumen identitas sebelum melakukan verifikasi.</p>
        </div>
        <div class="intro-decoration">✿</div>
    </section>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-error">
            <strong>Terjadi kesalahan:</strong>
            <ul style="margin:8px 0 0 18px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @php
        $status = $reseller->reseller_status ?? 'pending';

        $statusLabels = [
            'pending' => 'Menunggu Verifikasi',
            'approved' => 'Disetujui',
            'rejected' => 'Ditolak',
        ];

        $statusLabel = $statusLabels[$status] ?? 'Status Tidak Diketahui';
        $statusClass = in_array($status, ['pending', 'approved', 'rejected'])
            ? $status
            : 'pending';
    @endphp

    <div class="content-card">
        <div class="content-heading">
            <div>
                <h2>Profil Seller</h2>
                <p>Informasi akun yang mengajukan pendaftaran Seller.</p>
            </div>
            <span class="card-tag">ID #{{ $reseller->id }}</span>
        </div>

        <div class="profile">
            <div class="avatar">
                {{ strtoupper(substr($reseller->name ?? 'S', 0, 1)) }}
            </div>

            <div>
                <h2>{{ $reseller->name }}</h2>
                <p>{{ $reseller->email }}</p>
                <span class="status {{ $statusClass }}">{{ $statusLabel }}</span>
            </div>
        </div>
    </div>

    <div class="content-card">
        <div class="content-heading">
            <div>
                <h2>Informasi Pribadi</h2>
                <p>Data identitas pemilik toko.</p>
            </div>
            <span class="card-tag">DATA AKUN</span>
        </div>

        <div class="info-grid">
            <div class="info-item">
                <label>Nama Lengkap</label>
                <p>{{ $reseller->name }}</p>
            </div>

            <div class="info-item">
                <label>Email</label>
                <p>{{ $reseller->email }}</p>
            </div>

            <div class="info-item">
                <label>Nomor Telepon</label>
                <p>{{ $reseller->phone ?? '-' }}</p>
            </div>

            <div class="info-item">
                <label>Alamat</label>
                <p>{{ $reseller->address ?? '-' }}</p>
            </div>
        </div>
    </div>

    <div class="content-card">
        <div class="content-heading">
            <div>
                <h2>Informasi Toko</h2>
                <p>Detail toko yang didaftarkan.</p>
            </div>
            <span class="card-tag">PROFIL TOKO</span>
        </div>

        <div class="info-grid">
            <div class="info-item">
                <label>Nama Toko</label>
                <p>{{ $reseller->store_name ?? '-' }}</p>
            </div>

            <div class="info-item">
                <label>Status Pendaftaran</label>
                <p>{{ $statusLabel }}</p>
            </div>

            <div class="info-item">
                <label>Tanggal Pendaftaran</label>
                <p>{{ $reseller->created_at ? $reseller->created_at->format('d-m-Y H:i') : '-' }}</p>
            </div>
        </div>
    </div>

    <div class="content-card">
        <div class="content-heading">
            <div>
                <h2>Dokumen Identitas</h2>
                <p>Foto KTP yang diunggah saat pendaftaran Seller.</p>
            </div>
            <span class="card-tag">KTP</span>
        </div>

        @if($reseller->ktp_path)
            <div class="ktp-preview">
                <img
                    src="{{ route('admin.resellers.ktp', $reseller->id) }}"
                    alt="Foto KTP Seller"
                    onerror="this.style.display='none'; this.nextElementSibling.style.display='block';"
                >

                <div style="display:none; color:#B83D70; font-size:11px; padding:25px;">
                    Foto KTP tidak dapat dimuat. Periksa file dan akses dokumen.
                </div>

                <p class="ktp-caption">
                    Preview dokumen KTP. Klik tombol di bawah untuk membuka ukuran penuh.
                </p>

                <a
                    href="{{ route('admin.resellers.ktp', $reseller->id) }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="btn-document"
                >
                    Lihat Foto Ukuran Penuh ↗
                </a>
            </div>
        @else
            <div class="ktp-empty">
                Dokumen KTP belum tersedia untuk akun ini.
            </div>
        @endif
    </div>

    <div class="content-card">
        <div class="content-heading">
            <div>
                <h2>Verifikasi Pendaftaran</h2>
                <p>Keputusan admin terhadap pendaftaran Seller.</p>
            </div>
            <span class="card-tag">VERIFIKASI</span>
        </div>

        @if($status === 'pending')

            <p class="verification-note">
                Pastikan informasi pribadi, nama toko, alamat, dan foto KTP sudah sesuai
                sebelum menyetujui atau menolak pendaftaran.
            </p>

            <div class="actions">
                <form
                    action="{{ route('admin.resellers.updateStatus', $reseller->id) }}"
                    method="POST"
                    onsubmit="return confirm('Apakah kamu yakin ingin menyetujui Seller ini?')"
                >
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="reseller_status" value="approved">
                    <button type="submit" class="btn btn-approve">
                        ✓ Setujui Pendaftaran
                    </button>
                </form>

                <form
                    action="{{ route('admin.resellers.updateStatus', $reseller->id) }}"
                    method="POST"
                    onsubmit="return confirm('Apakah kamu yakin ingin menolak pendaftaran ini?')"
                >
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="reseller_status" value="rejected">
                    <button type="submit" class="btn btn-reject">
                        ✕ Tolak Pendaftaran
                    </button>
                </form>
            </div>

        @elseif($status === 'approved')

            <p class="verification-note">
                Pendaftaran Seller ini sudah disetujui. Seller sekarang dapat mengakses
                fitur pengelolaan tokonya.
            </p>

            <button class="btn btn-disabled" disabled>
                ✓ Pendaftaran Telah Disetujui
            </button>

        @elseif($status === 'rejected')

            <p class="verification-note">
                Pendaftaran Seller ini telah ditolak.
            </p>

            <button class="btn btn-disabled" disabled>
                Pendaftaran Telah Ditolak
            </button>

        @else

            <p class="verification-note">
                Status pendaftaran tidak dikenali. Periksa kembali data Seller.
            </p>

        @endif
    </div>

    <div class="footer">© {{ date('Y') }} Downstairs. Admin Dashboard.</div>

</main>

</body>
</html>