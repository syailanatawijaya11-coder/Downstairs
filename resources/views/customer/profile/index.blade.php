
@extends('customer.layouts.account')

@section('title', 'My Profile | Downstairs')
@section('heading', 'My Profile')

@section('content')
<div class="profile-page">

    {{-- PROFILE PHOTO --}}
    <div class="profile-card photo-card">
        <div class="section-heading">
            <div>
                <span class="section-label">YOUR PROFILE</span>
                <h3>Foto Profil</h3>
                <p>Gunakan foto terbaik untuk akun Downstairs kamu.</p>
            </div>
            <div class="heading-icon photo-icon">
                <i class="fa-solid fa-camera"></i>
            </div>
        </div>

        <div class="photo-content">
            <div class="profile-photo-wrapper">
                @if($user->photo)
                    <img
                        src="{{ asset('storage/' . $user->photo) }}"
                        alt="Foto Profil"
                        id="profilePreview"
                        class="profile-photo"
                    >
                    <div id="profileInitial" class="profile-initial" style="display:none;">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                @else
                    <div id="profileInitial" class="profile-initial">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                    <img
                        src=""
                        alt="Foto Profil"
                        id="profilePreview"
                        class="profile-photo"
                        style="display:none;"
                    >
                @endif
                <span class="photo-status"></span>
            </div>

            <div class="photo-info">
                <h4>{{ $user->name }}</h4>
                <p>{{ $user->email }}</p>
                <small>Format JPG, JPEG, PNG atau WEBP. Maksimal 2 MB.</small>

                <form
                    action="{{ route('customer.profile.photo') }}"
                    method="POST"
                    enctype="multipart/form-data"
                    class="photo-form"
                >
                    @csrf

                    <label for="photoInput" class="choose-photo-btn">
                        <i class="fa-solid fa-image"></i>
                        Pilih Foto
                    </label>

                    <input
                        type="file"
                        name="photo"
                        id="photoInput"
                        accept="image/png,image/jpeg,image/jpg,image/webp"
                        hidden
                        required
                    >

                    <button type="submit" class="upload-photo-btn">
                        <i class="fa-solid fa-cloud-arrow-up"></i>
                        Simpan Foto
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- PERSONAL INFORMATION --}}
    <div class="profile-card information-card">
        <div class="section-heading">
            <div>
                <span class="section-label">PERSONAL DETAILS</span>
                <h3>Informasi Pribadi</h3>
                <p>Pastikan informasi akun kamu selalu terbaru.</p>
            </div>
            <div class="heading-icon information-icon">
                <i class="fa-solid fa-user-pen"></i>
            </div>
        </div>

        <form
            action="{{ route('customer.profile.update') }}"
            method="POST"
            class="profile-form"
        >
            @csrf
            @method('PUT')

            <div class="form-grid">

                <div class="form-group">
                    <label for="name">Nama Lengkap</label>
                    <div class="input-wrapper">
                        <i class="fa-regular fa-user"></i>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name', $user->name) }}"
                            placeholder="Masukkan nama lengkap"
                            required
                        >
                    </div>
                    @error('name')
                        <small class="field-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="phone">Nomor Handphone</label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-phone"></i>
                        <input
                            type="text"
                            id="phone"
                            name="phone"
                            value="{{ old('phone', $user->phone) }}"
                            placeholder="Masukkan nomor handphone"
                        >
                    </div>
                    @error('phone')
                        <small class="field-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group full-width">
                    <label for="email">Email Address</label>
                    <div class="input-wrapper readonly-wrapper">
                        <i class="fa-regular fa-envelope"></i>
                        <input
                            type="email"
                            id="email"
                            value="{{ $user->email }}"
                            readonly
                            class="readonly-input"
                        >
                        <i class="fa-solid fa-lock lock-icon"></i>
                    </div>
                    <small class="input-note">
                        Email akun tidak dapat diubah melalui halaman ini.
                    </small>
                </div>

            </div>

            <div class="form-footer">
                <p>
                    <i class="fa-solid fa-circle-info"></i>
                    Pastikan data yang kamu masukkan sudah benar.
                </p>

                <button type="submit" class="save-profile-btn">
                    Simpan Perubahan
                    <i class="fa-solid fa-arrow-right"></i>
                </button>
            </div>
        </form>
    </div>

</div>
@endsection

@push('styles')
<style>
/* PROFILE PAGE */
.profile-page {
    display: flex;
    flex-direction: column;
    gap: 25px;
    font-family: 'Poppins', sans-serif;
}

.profile-card {
    background: #FFFFFF;
    border: 1px solid #EAEDE3;
    border-radius: 22px;
    padding: 28px;
    box-shadow: 0 8px 25px rgba(41, 51, 33, 0.045);
}

.section-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    margin-bottom: 25px;
}

.section-label {
    display: inline-block;
    color: #5D7B3D;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 2px;
    margin-bottom: 8px;
}

.section-heading h3 {
    color: #293321;
    font-size: 21px;
    font-weight: 800;
    margin-bottom: 6px;
}

.section-heading p {
    color: #85877D;
    font-size: 13px;
    line-height: 1.6;
}

.heading-icon {
    width: 48px;
    height: 48px;
    flex-shrink: 0;
    border-radius: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
}

.photo-icon {
    color: #5D7B3D;
    background: #EAF1DF;
}

.information-icon {
    color: #E4568D;
    background: #FCE7EF;
}

/* PHOTO CARD */
.photo-card {
    background: linear-gradient(135deg, #F0F5E9, #FFFFFF 75%);
    border-color: #DCE8CF;
}

.photo-content {
    display: flex;
    align-items: center;
    gap: 27px;
    padding: 23px;
    background: #FFFFFF;
    border: 1px solid #E7EDE0;
    border-radius: 18px;
}

.profile-photo-wrapper {
    position: relative;
    width: 112px;
    height: 112px;
    flex-shrink: 0;
}

.profile-photo,
.profile-initial {
    width: 112px;
    height: 112px;
    border-radius: 50%;
    object-fit: cover;
    border: 4px solid #F6C94D;
}

.profile-initial {
    display: flex;
    align-items: center;
    justify-content: center;
    background: #FCE1EB;
    color: #E4568D;
    font-size: 42px;
    font-weight: 800;
}

.photo-status {
    position: absolute;
    right: 5px;
    bottom: 5px;
    width: 19px;
    height: 19px;
    border-radius: 50%;
    background: #5D7B3D;
    border: 3px solid #FFFFFF;
}

.photo-info {
    min-width: 0;
}

.photo-info h4 {
    color: #293321;
    font-size: 19px;
    font-weight: 800;
    margin-bottom: 5px;
    overflow-wrap: anywhere;
}

.photo-info p {
    color: #85877D;
    font-size: 13px;
    margin-bottom: 9px;
    overflow-wrap: anywhere;
}

.photo-info small {
    color: #99978D;
    font-size: 11px;
}

.photo-form {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-top: 17px;
}

.choose-photo-btn,
.upload-photo-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 11px 17px;
    border-radius: 10px;
    font-family: inherit;
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
    transition: .2s ease;
}

.choose-photo-btn {
    background: #FCE7EF;
    color: #D9437B;
    border: 1px solid #F6C7D8;
}

.choose-photo-btn:hover {
    background: #F29BB9;
    color: white;
}

.upload-photo-btn {
    background: #5D7B3D;
    color: white;
    border: 1px solid #5D7B3D;
}

.upload-photo-btn:hover {
    background: #48632E;
    transform: translateY(-2px);
}

/* INFORMATION CARD */
.information-card {
    background: #FFFFFF;
    border-color: #F3DDE6;
}

.form-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 22px;
}

.form-group {
    display: flex;
    flex-direction: column;
    min-width: 0;
}

.full-width {
    grid-column: 1 / -1;
}

.form-group label {
    color: #493D37;
    font-size: 13px;
    font-weight: 700;
    margin-bottom: 9px;
}

.input-wrapper {
    position: relative;
    display: flex;
    align-items: center;
}

.input-wrapper > i:first-child {
    position: absolute;
    left: 15px;
    color: #9A9E8F;
    font-size: 14px;
    pointer-events: none;
}

.input-wrapper input {
    width: 100%;
    height: 49px;
    padding: 0 15px 0 43px;
    border: 1px solid #E7E8DE;
    border-radius: 11px;
    background: #FFFDF7;
    color: #293321;
    font-family: inherit;
    font-size: 13px;
    outline: none;
    transition: .2s ease;
}

.input-wrapper input:focus {
    border-color: #5D7B3D;
    background: #FFFFFF;
    box-shadow: 0 0 0 3px rgba(93, 123, 61, .10);
}

.input-wrapper input::placeholder {
    color: #B5B3AA;
}

.readonly-wrapper {
    background: #F4F5F0;
    border-radius: 11px;
}

.input-wrapper input.readonly-input {
    background: #F4F5F0;
    color: #85877D;
    cursor: not-allowed;
    padding-right: 43px;
}

.lock-icon {
    position: absolute;
    right: 15px;
    color: #A4A79B;
    font-size: 13px;
}

.input-note {
    color: #99978D;
    font-size: 11px;
    margin-top: 7px;
}

.field-error {
    color: #D94363;
    font-size: 11px;
    margin-top: 7px;
}

/* FORM FOOTER */
.form-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
    border-top: 1px solid #F0EDE6;
    margin-top: 28px;
    padding-top: 22px;
}

.form-footer p {
    color: #85877D;
    font-size: 11px;
}

.form-footer p i {
    color: #A7C7E4;
    margin-right: 5px;
}

.save-profile-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    padding: 13px 21px;
    border: none;
    border-radius: 11px;
    background: #E4568D;
    color: #FFFFFF;
    font-family: inherit;
    font-size: 12px;
    font-weight: 800;
    cursor: pointer;
    transition: .2s ease;
}

.save-profile-btn:hover {
    background: #CE3F78;
    transform: translateY(-2px);
    box-shadow: 0 6px 15px rgba(228, 86, 141, .20);
}

/* RESPONSIVE */
@media (max-width: 700px) {
    .profile-card {
        padding: 21px 17px;
    }

    .photo-content {
        align-items: flex-start;
        gap: 17px;
        padding: 17px;
    }

    .profile-photo-wrapper,
    .profile-photo,
    .profile-initial {
        width: 85px;
        height: 85px;
    }

    .profile-initial {
        font-size: 32px;
    }

    .photo-info h4 {
        font-size: 16px;
    }

    .form-grid {
        grid-template-columns: 1fr;
        gap: 18px;
    }

    .full-width {
        grid-column: auto;
    }

    .form-footer {
        align-items: stretch;
        flex-direction: column;
    }

    .save-profile-btn {
        width: 100%;
    }
}

@media (max-width: 450px) {
    .photo-content {
        flex-direction: column;
        align-items: center;
        text-align: center;
    }

    .photo-form {
        justify-content: center;
    }

    .section-heading h3 {
        font-size: 18px;
    }

    .heading-icon {
        width: 42px;
        height: 42px;
    }
}

/* FINAL PROFILE POLISH */
.profile-page {
    font-family: 'Poppins', sans-serif;
}

.profile-card {
    border-radius: 20px;
    box-shadow: 0 8px 28px rgba(41, 51, 33, 0.055);
}

.section-heading h3 {
    letter-spacing: -0.4px;
}

.profile-photo,
.profile-initial {
    box-shadow: 0 5px 16px rgba(93, 123, 61, 0.12);
}

.choose-photo-btn,
.upload-photo-btn,
.save-profile-btn {
    border-radius: 12px;
    font-family: 'Poppins', sans-serif;
}

.input-wrapper input {
    font-family: 'Poppins', sans-serif;
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const photoInput = document.getElementById('photoInput');
    const profilePreview = document.getElementById('profilePreview');
    const profileInitial = document.getElementById('profileInitial');

    if (!photoInput) return;

    photoInput.addEventListener('change', function () {
        const file = this.files[0];

        if (!file) return;

        const allowedTypes = [
            'image/jpeg',
            'image/png',
            'image/webp'
        ];

        if (!allowedTypes.includes(file.type)) {
            alert('Format foto harus JPG, JPEG, PNG, atau WEBP.');
            this.value = '';
            return;
        }

        if (file.size > 2 * 1024 * 1024) {
            alert('Ukuran foto maksimal 2 MB.');
            this.value = '';
            return;
        }

        const reader = new FileReader();

        reader.onload = function (event) {
            profilePreview.src = event.target.result;
            profilePreview.style.display = 'block';

            if (profileInitial) {
                profileInitial.style.display = 'none';
            }
        };

        reader.readAsDataURL(file);
    });
});
</script>
@endpush
    