@extends('layouts.seller')

@section('title', 'Profil Toko')
@section('breadcrumb', 'Profil Toko')
@section('page-title', 'Profil Toko')

@section('intro')
    <div>
        <h2>Atur Identitas Toko Kamu</h2>
        <p>Kelola nama dan foto toko agar pelanggan lebih mudah mengenali tokomu.</p>
    </div>
@endsection

@section('content')

<style>
    .profile-wrapper {
        display: grid;
        grid-template-columns: minmax(0, 1.5fr) minmax(260px, .8fr);
        gap: 22px;
        align-items: start;
    }

    .profile-card {
        background: #fff;
        border: 1px solid #EAE9E1;
        border-radius: 18px;
        padding: 25px;
    }

    .profile-card h3 {
        color: #5D7B3D;
        font-size: 15px;
        margin-bottom: 7px;
    }

    .profile-subtitle {
        color: #85877D;
        font-size: 11px;
        line-height: 1.7;
        margin-bottom: 25px;
    }

    .logo-section {
        display: flex;
        align-items: center;
        gap: 20px;
        padding: 20px;
        background: #FFF9EF;
        border: 1px dashed #D8DDCD;
        border-radius: 15px;
        margin-bottom: 25px;
    }

    .logo-preview {
        width: 100px;
        height: 100px;
        flex-shrink: 0;
        border-radius: 22px;
        background: #EDF3E8;
        color: #5D7B3D;
        display: grid;
        place-items: center;
        font-size: 35px;
        font-weight: 800;
        overflow: hidden;
    }

    .logo-preview img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .logo-details strong {
        display: block;
        color: #293321;
        font-size: 12px;
        margin-bottom: 7px;
    }

    .logo-details p {
        color: #85877D;
        font-size: 10px;
        line-height: 1.7;
        margin-bottom: 10px;
    }

    .upload-label {
        display: inline-block;
        background: #FCE8EF;
        color: #D34D7D;
        padding: 9px 13px;
        border-radius: 9px;
        font-size: 10px;
        font-weight: 700;
        cursor: pointer;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        color: #293321;
        font-size: 11px;
        font-weight: 700;
        margin-bottom: 9px;
    }

    .form-group input {
        width: 100%;
        padding: 13px 14px;
        border: 1px solid #E5E6DE;
        border-radius: 10px;
        outline: none;
        color: #293321;
        background: #fff;
        font-family: inherit;
        font-size: 11px;
        transition: .2s;
    }

    .form-group input:focus {
        border-color: #5D7B3D;
        box-shadow: 0 0 0 3px rgba(93, 123, 61, .09);
    }

    .form-hint {
        display: block;
        color: #999B92;
        font-size: 9px;
        margin-top: 7px;
    }

    .field-error {
        color: #D34D5D;
        font-size: 10px;
        margin-top: 7px;
    }

    .save-button {
        border: none;
        background: #5D7B3D;
        color: white;
        padding: 13px 22px;
        border-radius: 10px;
        font-family: inherit;
        font-size: 11px;
        font-weight: 700;
        cursor: pointer;
        transition: .2s;
    }

    .save-button:hover {
        background: #49632E;
        transform: translateY(-1px);
    }

    .profile-preview {
        text-align: center;
    }

    .preview-cover {
        height: 95px;
        background: linear-gradient(120deg, #5D7B3D, #A7C7E4);
        border-radius: 14px 14px 0 0;
    }

    .preview-body {
        border: 1px solid #EAE9E1;
        border-top: none;
        border-radius: 0 0 14px 14px;
        padding: 0 20px 23px;
        background: white;
    }

    .preview-logo {
        width: 75px;
        height: 75px;
        border: 5px solid white;
        border-radius: 20px;
        margin: -38px auto 12px;
        position: relative;
        overflow: hidden;
        display: grid;
        place-items: center;
        background: #EDF3E8;
        color: #5D7B3D;
        font-size: 27px;
        font-weight: 800;
    }

    .preview-logo img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .preview-body h4 {
        font-size: 14px;
        color: #293321;
        margin-bottom: 6px;
        overflow-wrap: anywhere;
    }

    .preview-body p {
        color: #85877D;
        font-size: 10px;
    }

    .success-message {
        background: #EDF5E8;
        color: #49632E;
        border: 1px solid #D6E6CB;
        padding: 13px 16px;
        border-radius: 11px;
        font-size: 11px;
        margin-bottom: 20px;
    }

    @media(max-width: 850px) {
        .profile-wrapper {
            grid-template-columns: 1fr;
        }
    }

    @media(max-width: 500px) {
        .profile-card {
            padding: 18px;
        }

        .logo-section {
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>

@if(session('success'))
    <div class="success-message">
        ✓ {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="success-message" style="background:#FCE8EF;color:#B83D69;border-color:#F3C8D8;">
        Periksa kembali data yang kamu masukkan.
    </div>
@endif

<div class="profile-wrapper">

    <div class="profile-card">
        <h3>Informasi Toko</h3>
        <p class="profile-subtitle">
            Perbarui identitas toko yang akan ditampilkan kepada pelanggan Downstairs.
        </p>

        <form action="{{ route('seller.store-profile.update') }}"
              method="POST"
              enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="logo-section">
                <div class="logo-preview" id="logoPreview">
                    @if($seller->store_logo)
                        <img src="{{ asset('storage/' . $seller->store_logo) }}" alt="Logo Toko">
                    @else
                        {{ strtoupper(substr($seller->store_name ?? 'T', 0, 1)) }}
                    @endif
                </div>

                <div class="logo-details">
                    <strong>Foto Profil Toko</strong>
                    <p>Gunakan logo atau foto yang mewakili tokomu.<br>JPG, PNG, atau WEBP. Maksimal 2 MB.</p>

                    <label for="store_logo" class="upload-label">
                        Pilih Foto
                    </label>

                    <input type="file"
                           name="store_logo"
                           id="store_logo"
                           accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                           hidden>

                    @error('store_logo')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-group">
                <label for="store_name">Nama Toko</label>
                <input type="text"
                       name="store_name"
                       id="store_name"
                       value="{{ old('store_name', $seller->store_name) }}"
                       placeholder="Masukkan nama tokomu"
                       maxlength="100"
                       required>

                <span class="form-hint">Nama ini akan ditampilkan di halaman toko dan Seller Center.</span>

                @error('store_name')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="save-button">
                Simpan Perubahan
            </button>
        </form>
    </div>

    <div class="profile-preview">
        <div class="preview-cover"></div>

        <div class="preview-body">
            <div class="preview-logo" id="storePreviewLogo">
                @if($seller->store_logo)
                    <img src="{{ asset('storage/' . $seller->store_logo) }}" alt="Logo Toko">
                @else
                    {{ strtoupper(substr($seller->store_name ?? 'T', 0, 1)) }}
                @endif
            </div>

            <h4 id="storePreviewName">{{ $seller->store_name ?? 'Nama Toko Kamu' }}</h4>
            <p>Seller Downstairs</p>
        </div>

        <p style="font-size:10px;color:#85877D;margin-top:13px;line-height:1.7;">
            Tampilan pratinjau identitas tokomu.
        </p>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const nameInput = document.getElementById('store_name');
    const fileInput = document.getElementById('store_logo');
    const logoPreview = document.getElementById('logoPreview');
    const storePreviewLogo = document.getElementById('storePreviewLogo');
    const storePreviewName = document.getElementById('storePreviewName');

    nameInput.addEventListener('input', function () {
        storePreviewName.textContent = this.value.trim() || 'Nama Toko Kamu';

        if (!fileInput.files.length) {
            const initial = (this.value.trim() || 'T').charAt(0).toUpperCase();
            logoPreview.textContent = initial;
            storePreviewLogo.textContent = initial;
        }
    });

    fileInput.addEventListener('change', function () {
        const file = this.files[0];

        if (!file) return;

        if (!file.type.startsWith('image/')) {
            alert('Pilih file gambar yang valid.');
            this.value = '';
            return;
        }

        const imageUrl = URL.createObjectURL(file);

        [logoPreview, storePreviewLogo].forEach(function (element) {
            const img = document.createElement('img');
            img.src = imageUrl;
            img.alt = 'Preview Logo Toko';
            element.replaceChildren(img);
        });
    });
});
</script>

@endsection