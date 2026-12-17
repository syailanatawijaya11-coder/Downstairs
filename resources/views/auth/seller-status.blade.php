
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Pendaftaran Seller | Downstairs</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --green: #5D7B3D;
            --green-dark: #405B2B;
            --pink: #E4568B;
            --soft-pink: #F29BB9;
            --blue: #A7C7E4;
            --yellow: #F6C94D;
            --cream: #FFF9EF;
            --dark: #293321;
            --muted: #85877D;
            --white: #FFFFFF;
        }

        body {
            min-height: 100vh;
            background: #F8F5EB;
            color: var(--dark);
            font-family: 'Poppins', sans-serif;
            overflow-x: hidden;
        }

        /* ================= NAVBAR ================= */

        .navbar {
            width: 100%;
            min-height: 88px;
            background: var(--green);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 15px 7%;
            position: relative;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(41, 51, 33, .12);
        }

        .navbar::before {
            content: "";
            position: absolute;
            width: 190px;
            height: 190px;
            border: 1px solid rgba(255,255,255,.12);
            border-radius: 50%;
            right: 27%;
            top: -125px;
        }

        .navbar::after {
            content: "✦";
            position: absolute;
            right: 22%;
            top: 22px;
            color: var(--yellow);
            font-size: 28px;
            transform: rotate(15deg);
        }

        .logo {
            text-decoration: none;
            color: var(--cream);
            font-size: 31px;
            font-weight: 800;
            letter-spacing: -1.8px;
            position: relative;
            z-index: 2;
        }

        .logo span {
            color: var(--soft-pink);
        }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 25px;
            position: relative;
            z-index: 2;
        }

        .nav-caption {
            color: rgba(255,255,255,.78);
            font-size: 10px;
            font-weight: 500;
            letter-spacing: 1.5px;
        }

        .nav-label {
            background: var(--cream);
            color: var(--green);
            padding: 11px 19px;
            border-radius: 30px;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .8px;
            box-shadow: 0 4px 12px rgba(0,0,0,.08);
        }

        /* ================= MAIN ================= */

        .main {
            width: 100%;
            max-width: 1450px;
            margin: 0 auto;
            padding: 38px 45px 25px;
        }

        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 9px;
            font-size: 11px;
            color: #999B90;
            margin-bottom: 23px;
        }

        .breadcrumb span {
            color: var(--green);
            font-weight: 700;
        }

        /* ================= HERO BANNER ================= */

        .hero-banner {
            position: relative;
            background: #FCE8EF;
            border-radius: 22px;
            padding: 23px 30px;
            margin-bottom: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            overflow: hidden;
            border: 1px solid #F8D5E1;
        }

        .hero-banner::after {
            content: "✿";
            position: absolute;
            right: 34%;
            top: -30px;
            font-size: 110px;
            color: rgba(228,86,139,.09);
        }

        .hero-text {
            position: relative;
            z-index: 1;
        }

        .hero-eyebrow {
            color: var(--pink);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.5px;
            margin-bottom: 5px;
        }

        .hero-title {
            font-size: 20px;
            font-weight: 700;
            color: var(--dark);
        }

        .hero-subtitle {
            color: #8D737D;
            font-size: 11px;
            margin-top: 4px;
        }

        .hero-decoration {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .decoration-circle {
            width: 43px;
            height: 43px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
        }

        .decoration-circle.yellow {
            background: var(--yellow);
            transform: rotate(-9deg);
        }

        .decoration-circle.blue {
            background: var(--blue);
            transform: rotate(8deg);
        }

        .decoration-circle.pink {
            background: var(--soft-pink);
            transform: rotate(-5deg);
        }

        /* ================= CONTENT GRID ================= */

        .content-grid {
            display: grid;
            grid-template-columns: .95fr 1.15fr;
            gap: 28px;
            align-items: stretch;
        }

        /* ================= LEFT PANEL ================= */

       .visual-panel {
    background: var(--green);
    border-radius: 25px;
    padding: 45px 42px;
    color: white;
    position: relative;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    min-height: 700px;
}

        .visual-panel::before {
            content: "";
            position: absolute;
            width: 280px;
            height: 280px;
            border: 1px solid rgba(255,255,255,.15);
            border-radius: 50%;
            right: -150px;
            top: -100px;
        }

        .visual-panel::after {
            content: "";
            position: absolute;
            width: 220px;
            height: 220px;
            border-radius: 50%;
            background: rgba(255,255,255,.045);
            left: -110px;
            bottom: -90px;
        }

        .visual-content,
        .visual-bottom,
        .illustration {
            position: relative;
            z-index: 1;
        }

        .mini-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 13px;
            background: rgba(255,255,255,.13);
            border: 1px solid rgba(255,255,255,.12);
            border-radius: 30px;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 1.3px;
        }

        .mini-dot {
            width: 7px;
            height: 7px;
            background: var(--yellow);
            border-radius: 50%;
        }

        .visual-heading {
            font-size: 32px;
            font-weight: 700;
            line-height: 1.45;
            color: #FFFFFF; 
            margin-top: 24px;
            max-width: 330px;
        }

        .visual-description {
            font-size: 12px;
            font-weight: 400;
            line-height: 1.9;
            color: rgba(255,255,255,.78);
            margin-top: 13px;
            max-width: 310px;
        }

        /* SHOP ILLUSTRATION */

.illustration {
    height: 340px;
    display: flex;
    justify-content: center;
    align-items: center;
    position: relative;
    margin: 20px 0;
}

.illustration-circle {
    width: 290px;
    height: 290px;
}

.visual-heading {
    font-size: 37px;
    font-weight: 700;
    line-height: 1.45;
     color: #FFFFFF;
    margin-top: 28px;
    max-width: 380px;
}

.shop {
    width: 158px;
    height: 116px;
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%) scale(1.35);
    margin: 0;
    background: var(--cream);
    border-radius: 7px 7px 13px 13px;
    box-shadow: 0 17px 28px rgba(0,0,0,.18);
}

        .shop-roof {
            position: absolute;
            width: 174px;
            height: 47px;
            left: -8px;
            top: -35px;
            background: var(--pink);
            border-radius: 10px 10px 4px 4px;
            border-bottom: 5px solid #C94376;
        }

        .shop-roof::after {
            content: "";
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 100%;
            height: 14px;
            background: repeating-linear-gradient(
                90deg,
                var(--cream) 0 29px,
                var(--pink) 29px 58px
            );
            border-radius: 0 0 6px 6px;
        }

        .shop-window {
            position: absolute;
            width: 42px;
            height: 48px;
            top: 22px;
            left: 16px;
            background: var(--blue);
            border: 4px solid var(--green);
            border-radius: 5px;
        }

        .shop-window::after {
            content: "";
            position: absolute;
            height: 100%;
            width: 3px;
            background: var(--green);
            left: 50%;
        }

        .shop-door {
            position: absolute;
            width: 39px;
            height: 72px;
            bottom: 0;
            right: 18px;
            background: var(--soft-pink);
            border: 4px solid var(--green);
            border-bottom: 0;
            border-radius: 7px 7px 0 0;
        }

        .shop-door::after {
            content: "";
            position: absolute;
            width: 5px;
            height: 5px;
            background: var(--green);
            border-radius: 50%;
            right: 4px;
            top: 36px;
        }

        .sparkle {
            position: absolute;
            color: white;
            font-size: 27px;
        }

        .sparkle.one {
            top: 15px;
            left: 30px;
        }

        .sparkle.two {
            right: 22px;
            bottom: 22px;
            color: var(--yellow);
            font-size: 32px;
        }

        .sparkle.three {
            right: 35px;
            top: 20px;
            color: var(--soft-pink);
            font-size: 18px;
        }

        .visual-bottom {
            border-top: 1px solid rgba(255,255,255,.2);
            padding-top: 19px;
        }

        .visual-bottom strong {
            display: block;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .visual-bottom p {
            font-size: 10px;
            color: rgba(255,255,255,.72);
            line-height: 1.8;
        }

        /* ================= RIGHT PANEL ================= */

        .content-panel {
    background: white;
    border-radius: 25px;
    padding: 45px 45px;
    border: 1px solid #EFEEE6;
    box-shadow: 0 12px 35px rgba(41,51,33,.045);
    min-height: 700px;
}

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            background: #FCE8EF;
            color: var(--pink);
            padding: 9px 14px;
            border-radius: 30px;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: .7px;
        }

        .status-dot {
            width: 8px;
            height: 8px;
            background: var(--pink);
            border-radius: 50%;
            box-shadow: 0 0 0 4px rgba(228,86,139,.13);
        }

        .content-panel h1 {
            font-size: 26px;
            font-weight: 700;
            line-height: 1.5;
            margin-top: 19px;
            color: var(--dark);
        }

        .greeting {
            color: var(--muted);
            font-size: 11px;
            line-height: 1.9;
            margin-top: 9px;
        }

        .greeting strong {
            color: var(--green);
            font-weight: 700;
        }

        /* INFO CARD */

        .section-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin: 27px 0 13px;
        }

        .section-heading h3 {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .5px;
        }

        .section-heading span {
            color: var(--pink);
            font-size: 9px;
            font-weight: 600;
        }

        .info-card {
            padding: 5px 17px;
            background: #FAFAF6;
            border: 1px solid #EEEE E7;
            border-radius: 15px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            padding: 13px 0;
            border-bottom: 1px solid #ECEDE6;
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .info-label {
            color: var(--muted);
            font-size: 10px;
            font-weight: 400;
        }

        .info-value {
            color: var(--dark);
            font-size: 10px;
            font-weight: 600;
            text-align: right;
            overflow-wrap: anywhere;
        }

        .info-value.pending {
            color: var(--pink);
            background: #FCE8EF;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 9px;
        }

        /* PROCESS */

        .process-title {
            font-size: 11px;
            font-weight: 700;
            margin: 27px 0 16px;
        }

        .process-item {
            display: flex;
            gap: 12px;
            margin-bottom: 15px;
            position: relative;
        }

        .process-icon {
            width: 27px;
            height: 27px;
            min-width: 27px;
            border-radius: 50%;
            background: #EAF0E3;
            color: var(--green);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            font-weight: 700;
            position: relative;
            z-index: 1;
        }

        .process-icon.waiting {
            background: #FCE8EF;
            color: var(--pink);
        }

        .process-icon.future {
            background: #EEF3F7;
            color: #7796B0;
        }

        .process-text strong {
            display: block;
            font-size: 10px;
            font-weight: 700;
            margin-bottom: 3px;
        }

        .process-text p {
            font-size: 9px;
            line-height: 1.8;
            color: var(--muted);
        }

        /* NOTICE */

        .notice {
            display: flex;
            align-items: flex-start;
            gap: 11px;
            padding: 14px 15px;
            background: #FFF8E6;
            border: 1px solid #F7E9BE;
            border-radius: 13px;
            margin-top: 22px;
        }

        .notice-icon {
            width: 27px;
            height: 27px;
            min-width: 27px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #F6E8B9;
            border-radius: 8px;
            font-size: 13px;
        }

        .notice p {
            font-size: 9px;
            line-height: 1.9;
            color: #826B35;
        }

        .notice strong {
            font-weight: 700;
        }

        /* BUTTON */

        .button {
            width: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            margin-top: 20px;
            padding: 14px 18px;
            border-radius: 12px;
            background: var(--green);
            color: white;
            text-decoration: none;
            font-size: 11px;
            font-weight: 700;
            transition: .25s;
        }

        .button:hover {
            background: var(--green-dark);
            transform: translateY(-2px);
            box-shadow: 0 8px 18px rgba(93,123,61,.2);
        }

        .button span {
            font-size: 16px;
        }

        /* FOOTER */

        .footer {
            text-align: center;
            color: #A2A397;
            font-size: 9px;
            padding: 28px 10px 15px;
        }

        .footer span {
            color: var(--pink);
        }

        /* ================= RESPONSIVE ================= */

        @media (max-width: 900px) {
            .main {
                padding: 30px 22px 20px;
            }

            .content-grid {
                grid-template-columns: 1fr;
            }

            .visual-panel {
                min-height: 470px;
            }

            .illustration {
                height: 190px;
            }

            .visual-heading {
                max-width: 450px;
            }

            .visual-description {
                max-width: 430px;
            }
        }

        @media (max-width: 600px) {
            .navbar {
                min-height: 75px;
                padding: 13px 20px;
            }

            .navbar::after {
                right: 38%;
                top: 17px;
                font-size: 20px;
            }

            .logo {
                font-size: 25px;
            }

            .nav-right {
                gap: 0;
            }

            .nav-caption {
                display: none;
            }

            .nav-label {
                font-size: 8px;
                padding: 9px 12px;
            }

            .main {
                padding: 23px 15px 15px;
            }

            .breadcrumb {
                font-size: 9px;
                margin-bottom: 17px;
            }

            .hero-banner {
                padding: 18px;
                border-radius: 17px;
                margin-bottom: 17px;
            }

            .hero-title {
                font-size: 15px;
            }

            .hero-subtitle {
                font-size: 9px;
                max-width: 220px;
            }

            .hero-decoration {
                gap: 5px;
            }

            .decoration-circle {
                width: 30px;
                height: 30px;
                font-size: 15px;
                border-radius: 10px;
            }

            .visual-panel {
                min-height: 450px;
                padding: 27px 23px;
                border-radius: 19px;
            }

            .visual-heading {
                font-size: 27px;
            }

            .visual-description {
                font-size: 10px;
            }

            .illustration {
                height: 180px;
            }

            .illustration-circle {
                width: 155px;
                height: 155px;
            }

            .shop {
                transform: scale(1.05);
            }

            .content-panel {
                padding: 26px 21px;
                border-radius: 19px;
            }

            .content-panel h1 {
                font-size: 22px;
            }

            .greeting {
                font-size: 10px;
            }

            .info-row {
                align-items: flex-start;
            }

            .info-label,
            .info-value {
                font-size: 9px;
            }

            .info-value.pending {
                font-size: 8px;
            }
        }

        @media (max-width: 370px) {
            .hero-decoration {
                display: none;
            }

            .content-panel {
                padding: 23px 17px;
            }

            .info-row {
                flex-direction: column;
                gap: 5px;
            }

            .info-value {
                text-align: left;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar">
        <a href="{{ route('home') }}" class="logo">
            downstairs<span>.</span>
        </a>

        <div class="nav-right">
            <div class="nav-caption">
                HOME & LIVING MARKETPLACE
            </div>

            <div class="nav-label">
                SELLER CENTER
            </div>
        </div>
    </nav>

    <main class="main">

        <!-- BREADCRUMB -->
        <div class="breadcrumb">
            Beranda <span>/</span> Seller Center <span>/</span>
            <span>Status Pendaftaran</span>
        </div>

        <!-- TOP BANNER -->
        <section class="hero-banner">
            <div class="hero-text">
                <div class="hero-eyebrow">A NEW JOURNEY BEGINS</div>

                <h2 class="hero-title">
                    Selamat datang di komunitas Seller!
                </h2>

                <p class="hero-subtitle">
                    Satu langkah lebih dekat untuk membangun tokomu bersama Downstairs.
                </p>
            </div>

            <div class="hero-decoration">
                <div class="decoration-circle yellow">✦</div>
                <div class="decoration-circle blue">⌂</div>
                <div class="decoration-circle pink">♡</div>
            </div>
        </section>

        <!-- MAIN CONTENT -->
        <div class="content-grid">

            <!-- LEFT PANEL -->
            <section class="visual-panel">

                <div class="visual-content">

                    <div class="mini-label">
                        <span class="mini-dot"></span>
                        SELLER COMMUNITY
                    </div>

                    <h2 class="visual-heading">
                        Your little store, your big dreams.
                    </h2>

                    <p class="visual-description">
                        Setiap toko punya cerita. Kami tidak sabar untuk melihat
                        produk dan ide kreatifmu menjadi bagian dari Downstairs.
                    </p>

                </div>

                <!-- ILUSTRASI TOKO -->
                <div class="illustration">
                    <div class="illustration-circle"></div>

                    <span class="sparkle one">✦</span>
                    <span class="sparkle two">✧</span>
                    <span class="sparkle three">✦</span>

                    <div class="shop">
                        <div class="shop-roof"></div>
                        <div class="shop-window"></div>
                        <div class="shop-door"></div>
                    </div>
                </div>

                <div class="visual-bottom">
                    <strong>Made for your little business ♡</strong>
                    <p>
                        Tumbuh, berkembang, dan temukan lebih banyak peluang
                        bersama marketplace Downstairs.
                    </p>
                </div>

            </section>

            <!-- RIGHT PANEL -->
            <section class="content-panel">

                <div class="status-badge">
                    <span class="status-dot"></span>
                    MENUNGGU VERIFIKASI
                </div>

                <h1>
                    Pendaftaranmu sedang ditinjau!
                </h1>

                <p class="greeting">
                    Halo, <strong>{{ $user->name }}</strong>! Terima kasih
                    sudah mendaftarkan tokomu. Informasi dan dokumen yang
                    kamu kirimkan sedang diperiksa oleh Admin Downstairs.
                </p>

                <!-- INFORMASI PENDAFTARAN -->
                <div class="section-heading">
                    <h3>INFORMASI PENDAFTARAN</h3>
                    <span>Seller Account</span>
                </div>

                <div class="info-card">

                    <div class="info-row">
                        <div class="info-label">Nama pemilik</div>
                        <div class="info-value">
                            {{ $user->name }}
                        </div>
                    </div>

                    <div class="info-row">
                        <div class="info-label">Nama toko</div>
                        <div class="info-value">
                            {{ $user->store_name ?: '-' }}
                        </div>
                    </div>

                    <div class="info-row">
                        <div class="info-label">Email</div>
                        <div class="info-value">
                            {{ $user->email }}
                        </div>
                    </div>

                    <div class="info-row">
                        <div class="info-label">Status</div>
                        <div class="info-value pending">
                            Menunggu Verifikasi
                        </div>
                    </div>

                </div>

                <!-- TAHAPAN -->
                <h3 class="process-title">
                    TAHAPAN PENDAFTARAN
                </h3>

                <div class="process">

                    <div class="process-item">
                        <div class="process-icon">✓</div>

                        <div class="process-text">
                            <strong>Pendaftaran berhasil dikirim</strong>
                            <p>
                                Data dan dokumen pendaftaran sudah diterima
                                oleh sistem Downstairs.
                            </p>
                        </div>
                    </div>

                    <div class="process-item">
                        <div class="process-icon waiting">2</div>

                        <div class="process-text">
                            <strong>Pemeriksaan oleh Admin</strong>
                            <p>
                                Admin sedang memeriksa informasi dan
                                dokumen yang kamu berikan.
                            </p>
                        </div>
                    </div>

                    <div class="process-item">
                        <div class="process-icon future">3</div>

                        <div class="process-text">
                            <strong>Aktivasi Seller</strong>
                            <p>
                                Setelah disetujui, kamu dapat mulai
                                mengelola dan mengembangkan tokomu.
                            </p>
                        </div>
                    </div>

                </div>

                <!-- NOTIFICATION -->
                <div class="notice">
                    <div class="notice-icon">💡</div>

                    <p>
                        <strong>Informasi penting</strong><br>
                        Selama proses verifikasi berlangsung, akses
                        pengelolaan toko belum tersedia. Silakan kembali
                        ke halaman ini untuk melihat status pendaftaranmu.
                    </p>
                </div>

                <!-- BUTTON -->
                <a href="{{ route('home') }}" class="button">
                    Kembali ke Beranda
                    <span>→</span>
                </a>

            </section>

        </div>

        <!-- FOOTER -->
        <footer class="footer">
            © {{ date('Y') }} <strong>Downstairs.</strong>
            Made with <span>♥</span> for a sweeter home.
        </footer>

    </main>

</body>
</html>
