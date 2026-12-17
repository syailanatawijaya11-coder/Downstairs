
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Become a Seller - Downstairs</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 30px 18px;
            background: #F8F5EC;
            font-family: 'Poppins', sans-serif;
            color: #231815;
        }

        .wrapper {
            max-width: 1100px;
            margin: auto;
            display: grid;
            grid-template-columns: .85fr 1.15fr;
            background: white;
            border-radius: 25px;
            overflow: hidden;
            box-shadow: 0 15px 50px rgba(68,34,21,.09);
        }

        .left-panel {
            background: #4D0E12;
            color: white;
            padding: 48px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
            min-height: 800px;
        }

        .brand {
            color: #F1DEA9;
            font-size: 29px;
            font-weight: 700;
            letter-spacing: -1px;
        }

        .left-content {
            position: relative;
            z-index: 1;
        }

        .left-content small {
            color: #F1DEA9;
            font-size: 11px;
            letter-spacing: 1px;
        }

        .left-content h1 {
            font-size: 38px;
            line-height: 1.35;
            margin: 15px 0;
        }

        .left-content p {
            color: #F8F5EC;
            font-size: 12px;
            line-height: 2;
        }

        .decor {
            position: absolute;
            background: rgba(165,188,214,.20);
            border-radius: 50%;
        }

        .decor.one {
            width: 300px;
            height: 300px;
            right: -130px;
            top: 100px;
        }

        .decor.two {
            width: 200px;
            height: 200px;
            left: -100px;
            bottom: 100px;
        }

        .left-footer {
            font-size: 10px;
            color: #F1DEA9;
        }

        .right-panel {
            padding: 42px 55px;
        }

        .heading h2 {
            font-size: 25px;
            margin: 0 0 7px;
        }

        .heading p {
            color: #81766E;
            font-size: 11px;
            margin: 0 0 27px;
            line-height: 1.8;
        }

        .section-title {
            font-size: 13px;
            font-weight: 700;
            margin: 25px 0 15px;
            padding-bottom: 10px;
            border-bottom: 1px solid #EEECE4;
        }

        .field {
            margin-bottom: 15px;
        }

        label {
            display: block;
            font-size: 11px;
            font-weight: 600;
            margin-bottom: 7px;
        }

        input, textarea {
            width: 100%;
            border: 1px solid #E6DCC6;
            border-radius: 10px;
            padding: 12px 14px;
            font-family: inherit;
            font-size: 11px;
            background: #FFFCF5;
            color: #231815;
        }

        input {
            height: 45px;
        }

        textarea {
            min-height: 85px;
            resize: vertical;
        }

        input:focus, textarea:focus {
            outline: none;
            border-color: #4D0E12;
            box-shadow: 0 0 0 3px rgba(77,14,18,.10);
        }

        input::placeholder, textarea::placeholder {
            color: #B3AD9F;
        }

        .readonly-field {
            background: #EEF2F6;
            color: #746F63;
            cursor: not-allowed;
        }

        .account-note {
            font-size: 10px;
            color: #81766E;
            margin-top: 6px;
            line-height: 1.7;
        }

        .upload-box {
            border: 1.5px dashed #A5BCD6;
            border-radius: 12px;
            padding: 20px;
            background: #F0F5FA;
            text-align: center;
        }

        .upload-box strong {
            font-size: 12px;
        }

        .upload-box p {
            font-size: 10px;
            color: #81766E;
            line-height: 1.8;
        }

        .upload-box input {
            height: auto;
            border: none;
            background: transparent;
            padding: 5px;
        }

        .file-preview {
            display: none;
            margin-top: 10px;
            font-size: 10px;
            color: #4D0E12;
        }

        .error-box {
            background: #FFF0EB;
            color: #A74632;
            border: 1px solid #F4D0C5;
            border-radius: 10px;
            padding: 12px;
            font-size: 11px;
            margin-bottom: 18px;
            line-height: 1.8;
        }

        .submit-btn {
            width: 100%;
            height: 49px;
            margin-top: 12px;
            background: #4D0E12;
            border: none;
            border-radius: 11px;
            color: white;
            font-family: inherit;
            font-weight: 600;
            font-size: 12px;
            cursor: pointer;
            transition: .2s;
        }

        .submit-btn:hover {
            background: #4A2E27;
        }

        .submit-btn:disabled {
            opacity: .7;
            cursor: wait;
        }

        .note {
            color: #81766E;
            font-size: 10px;
            line-height: 1.8;
            margin-top: 12px;
        }

        .footer {
            text-align: center;
            font-size: 11px;
            color: #81766E;
            margin-top: 22px;
        }

        a {
            color: #4D0E12;
            text-decoration: none;
            font-weight: 600;
        }

        .back-home {
            display: block;
            text-align: center;
            font-size: 11px;
            margin-top: 13px;
        }

        @media(max-width: 800px) {
            .wrapper {
                max-width: 550px;
                grid-template-columns: 1fr;
            }

            .left-panel {
                min-height: 250px;
                padding: 25px;
            }

            .left-content {
                margin-top: 25px;
            }

            .left-content h1 {
                font-size: 26px;
                margin: 8px 0;
            }

            .left-content p {
                margin: 0;
            }

            .left-footer {
                display: none;
            }

            .right-panel {
                padding: 30px 25px;
            }
        }
    </style>
</head>

<body>

<div class="wrapper">

    <section class="left-panel">
        <div class="decor one"></div>
        <div class="decor two"></div>

        <div class="brand">downstairs.</div>

        <div class="left-content">
            <small>GROW YOUR BUSINESS WITH US</small>

            <h1>Make room for your business.</h1>

            <p>
                Punya produk home & living yang menarik?
                Bergabunglah bersama Downstairs dan
                mulai kembangkan tokomu bersama komunitas kami.
            </p>
        </div>

        <div class="left-footer">
            Make yourself at home. © Downstairs
        </div>
    </section>

    <section class="right-panel">

        <div class="heading">
            <h2>Become a Seller</h2>
            <p>
                Lengkapi informasi berikut untuk mendaftarkan tokomu
                di marketplace Downstairs.
            </p>
        </div>

        @if ($errors->any())
            <div class="error-box">
                @foreach ($errors->all() as $error)
                    <div>â€¢ {{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form
            action="{{ route('seller.register.process') }}"
            method="POST"
            enctype="multipart/form-data"
            id="sellerForm"
        >
            @csrf

            <div class="section-title">01 â€” Informasi akun</div>

            <div class="field">
                <label>Nama lengkap</label>
                <input
                    type="text"
                    value="{{ $user->name }}"
                    class="readonly-field"
                    readonly
                >
            </div>

            <div class="field">
                <label>Email address</label>
                <input
                    type="email"
                    value="{{ $user->email }}"
                    class="readonly-field"
                    readonly
                >
            </div>

            <p class="account-note">
                Informasi akun diambil otomatis dari akun Downstairs
                yang sedang kamu gunakan.
            </p>

            <div class="section-title">02 â€” Informasi toko</div>

            <div class="field">
                <label for="phone">Nomor telepon</label>
                <input
                    type="tel"
                    name="phone"
                    id="phone"
                    value="{{ old('phone', $user->phone) }}"
                    placeholder="Contoh: 081234567890"
                    maxlength="20"
                    required
                >
            </div>

            <div class="field">
                <label for="store_name">Nama toko</label>
                <input
                    type="text"
                    name="store_name"
                    id="store_name"
                    value="{{ old('store_name', $user->store_name) }}"
                    placeholder="Contoh: Cozy Living Store"
                    maxlength="255"
                    required
                >
            </div>

            <div class="field">
                <label for="address">Alamat lengkap</label>
                <textarea
                    name="address"
                    id="address"
                    placeholder="Masukkan alamat lengkap toko atau tempat tinggal"
                    required
                >{{ old('address', $user->address) }}</textarea>
            </div>

            <div class="section-title">03 â€” Verifikasi identitas</div>

            <div class="field">
                <label for="ktp">Foto KTP</label>

                <div class="upload-box">
                    <strong>Upload foto KTP kamu</strong>
                    <p>
                        Pastikan tulisan dan foto pada KTP terlihat jelas.
                        Format JPG, JPEG, atau PNG. Maksimal 5 MB.
                    </p>

                    <input
                        type="file"
                        name="ktp"
                        id="ktp"
                        accept=".jpg,.jpeg,.png,image/jpeg,image/png"
                        required
                    >

                    <div class="file-preview" id="filePreview"></div>
                </div>
            </div>

            <p class="note">
                Dengan mengirim formulir ini, kamu mengajukan pendaftaran
                sebagai seller Downstairs. Akun seller baru dapat digunakan
                setelah admin menyelesaikan verifikasi.
            </p>

            <button type="submit" class="submit-btn" id="submitBtn">
                <span id="buttonText">Submit Seller Application</span>
            </button>

        </form>

        <div class="footer">
            Data akunmu tetap digunakan untuk berbelanja di Downstairs.
        </div>

        <a href="{{ route('home') }}" class="back-home">
            ← Kembali ke beranda
        </a>

    </section>

</div>

<script>
    // Preview nama file KTP
    document.getElementById('ktp').addEventListener('change', function () {
        const preview = document.getElementById('filePreview');

        if (this.files.length > 0) {
            preview.style.display = 'block';
            preview.textContent = 'File dipilih: ' + this.files[0].name;
        } else {
            preview.style.display = 'none';
        }
    });

    // Loading saat submit
    document.getElementById('sellerForm').addEventListener('submit', function () {
        const button = document.getElementById('submitBtn');
        button.disabled = true;
        document.getElementById('buttonText').textContent = 'Mengirim pendaftaran...';
    });
</script>

</body>
</html>
