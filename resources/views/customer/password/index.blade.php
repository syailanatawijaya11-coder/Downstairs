
@extends('customer.layouts.account')

@section('title', 'Change Password | Downstairs')
@section('heading', 'Change Password')
@section('description', 'Kelola keamanan akun Downstairs kamu.')

@section('content')

<div class="password-page">
    <div class="password-container">

        {{-- HEADER --}}
        <div class="password-heading">
            <div class="heading-icon">
                <svg viewBox="0 0 24 24">
                    <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11z"/>
                    <path d="m9 12 2 2 4-4"/>
                </svg>
            </div>

            <div>
                <span class="eyebrow">ACCOUNT SECURITY</span>
                <h2>Ubah Password</h2>
                <p>Pastikan akun kamu selalu terlindungi dengan password yang aman.</p>
            </div>
        </div>

        {{-- SUCCESS MESSAGE --}}
        @if(session('success'))
            <div class="alert-success">
                <svg viewBox="0 0 24 24">
                    <path d="m5 12 4 4L19 6"/>
                    <circle cx="12" cy="12" r="10"/>
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        {{-- ERROR MESSAGE --}}
        @if($errors->any())
            <div class="alert-error">
                <svg viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="10"/>
                    <path d="M12 8v4m0 4h.01"/>
                </svg>
                <div>
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- TWO COLUMN LAYOUT --}}
        <div class="password-layout">

            {{-- LEFT: PASSWORD FORM --}}
            <div class="form-panel">

                <div class="panel-heading">
                    <div>
                        <span class="panel-label">PASSWORD SETTINGS</span>
                        <h3>Ganti Password</h3>
                        <p>Masukkan password lama dan password baru kamu.</p>
                    </div>

                    <div class="panel-icon">
                        <svg viewBox="0 0 24 24">
                            <circle cx="8" cy="15" r="4"/>
                            <path d="m10.85 12.15 8.15-8.15 2 2-2 2 2 2-3 3-2-2-2 2"/>
                        </svg>
                    </div>
                </div>

                <form action="{{ route('customer.password.update') }}" method="POST" id="passwordForm">
                    @csrf
                    @method('PUT')

                    {{-- CURRENT PASSWORD --}}
                    <div class="form-group">
                        <label for="current_password">Password Saat Ini</label>

                        <div class="input-box">
                            <svg class="input-icon" viewBox="0 0 24 24">
                                <rect x="3" y="11" width="18" height="11" rx="2"/>
                                <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                            </svg>

                            <input
                                type="password"
                                id="current_password"
                                name="current_password"
                                placeholder="Masukkan password saat ini"
                                required
                            >

                            <button type="button" class="toggle-password"
                                aria-label="Tampilkan password"
                                onclick="togglePassword('current_password', this)">
                                <svg viewBox="0 0 24 24">
                                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    {{-- NEW PASSWORD --}}
                    <div class="form-group">
                        <label for="password">Password Baru</label>

                        <div class="input-box">
                            <svg class="input-icon" viewBox="0 0 24 24">
                                <circle cx="8" cy="15" r="4"/>
                                <path d="m10.85 12.15 8.15-8.15 2 2-2 2 2 2-3 3-2-2-2 2"/>
                            </svg>

                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="Masukkan password baru"
                                required
                            >

                            <button type="button" class="toggle-password"
                                aria-label="Tampilkan password"
                                onclick="togglePassword('password', this)">
                                <svg viewBox="0 0 24 24">
                                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                            </button>
                        </div>

                        <small>Gunakan minimal 8 karakter.</small>
                    </div>

                    {{-- CONFIRM PASSWORD --}}
                    <div class="form-group">
                        <label for="password_confirmation">Konfirmasi Password Baru</label>

                        <div class="input-box">
                            <svg class="input-icon" viewBox="0 0 24 24">
                                <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11z"/>
                                <path d="m9 12 2 2 4-4"/>
                            </svg>

                            <input
                                type="password"
                                id="password_confirmation"
                                name="password_confirmation"
                                placeholder="Ulangi password baru"
                                required
                            >

                            <button type="button" class="toggle-password"
                                aria-label="Tampilkan password"
                                onclick="togglePassword('password_confirmation', this)">
                                <svg viewBox="0 0 24 24">
                                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    {{-- BUTTONS --}}
                    <div class="form-buttons">
                        <button type="reset" class="btn-reset">Reset</button>

                        <button type="submit" class="btn-save">
                            <svg viewBox="0 0 24 24">
                                <path d="m5 12 4 4L19 6"/>
                            </svg>
                            Simpan Password
                        </button>
                    </div>

                </form>
            </div>

            {{-- RIGHT: SECURITY INFORMATION --}}
            <div class="security-panel">

                <div class="security-illustration">
                    <div class="shield-circle">
                        <svg viewBox="0 0 24 24">
                            <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11z"/>
                            <path d="m9 12 2 2 4-4"/>
                        </svg>
                    </div>

                    <span class="decor decor-one"></span>
                    <span class="decor decor-two"></span>
                    <span class="decor decor-three"></span>
                </div>

                <span class="security-label">STAY PROTECTED</span>

                <h3>Keamanan Akun Kamu</h3>

                <p class="security-description">
                    Password yang kuat membantu menjaga informasi dan aktivitas belanja kamu tetap aman.
                </p>

                <div class="security-list">

                    <div class="security-item">
                        <span class="check-icon">
                            <svg viewBox="0 0 24 24">
                                <path d="m5 12 4 4L19 6"/>
                            </svg>
                        </span>
                        <div>
                            <strong>Minimal 8 karakter</strong>
                            <small>Gunakan password yang cukup panjang.</small>
                        </div>
                    </div>

                    <div class="security-item">
                        <span class="check-icon">
                            <svg viewBox="0 0 24 24">
                                <path d="m5 12 4 4L19 6"/>
                            </svg>
                        </span>
                        <div>
                            <strong>Kombinasi huruf dan angka</strong>
                            <small>Buat password yang tidak mudah ditebak.</small>
                        </div>
                    </div>

                    <div class="security-item">
                        <span class="check-icon">
                            <svg viewBox="0 0 24 24">
                                <path d="m5 12 4 4L19 6"/>
                            </svg>
                        </span>
                        <div>
                            <strong>Jangan bagikan password</strong>
                            <small>Rahasiakan password dari orang lain.</small>
                        </div>
                    </div>

                </div>

                <div class="security-footer">
                    <svg viewBox="0 0 24 24">
                        <path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8l1.1 1.1L12 21l7.8-7.5 1.1-1.1a5.5 5.5 0 0 0-.1-7.8z"/>
                    </svg>
                    <span>Shop happily, stay securely with Downstairs.</span>
                </div>

            </div>

        </div>
    </div>
</div>

@endsection

@push('styles')
<style>
.password-page,
.password-page * {
    box-sizing: border-box;
    font-family: 'DM Sans', sans-serif;
}

.password-page {
    width: 100%;
    color: #493719;
}

.password-container {
    width: 100%;
    background: #FFF1B8;
    border: 1px solid #F6C94D;
    border-radius: 25px;
    padding: 32px;
    box-shadow: 0 8px 25px rgba(120, 91, 25, 0.07);
}

.password-heading {
    display: flex;
    align-items: center;
    gap: 18px;
    margin-bottom: 28px;
}

.heading-icon {
    width: 62px;
    height: 62px;
    flex-shrink: 0;
    border-radius: 19px;
    background: #F6C94D;
    display: flex;
    justify-content: center;
    align-items: center;
    color: #493719;
}

.heading-icon svg {
    width: 31px;
    height: 31px;
    fill: none;
    stroke: currentColor;
    stroke-width: 1.8;
    stroke-linecap: round;
    stroke-linejoin: round;
}

.eyebrow {
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 2px;
    color: #92732D;
}

.password-heading h2 {
    font-size: 24px;
    color: #493719;
    font-weight: 800;
    margin: 4px 0;
}

.password-heading p {
    font-size: 12px;
    color: #806B43;
    margin: 0;
    line-height: 1.6;
}

.password-layout {
    display: grid;
    grid-template-columns: minmax(0, 1.35fr) minmax(260px, 0.85fr);
    gap: 22px;
    align-items: stretch;
}

.form-panel {
    background: #FFFDF5;
    border: 1px solid #F0DFA8;
    border-radius: 20px;
    padding: 27px;
}

.panel-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 27px;
}

.panel-label {
    color: #9A813E;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 1.6px;
}

.panel-heading h3 {
    color: #493719;
    font-size: 19px;
    font-weight: 800;
    margin: 5px 0;
}

.panel-heading p {
    color: #95876A;
    font-size: 11px;
    margin: 0;
    line-height: 1.6;
}

.panel-icon {
    width: 43px;
    height: 43px;
    flex-shrink: 0;
    border-radius: 13px;
    background: #FFF1B8;
    display: flex;
    justify-content: center;
    align-items: center;
    color: #8B6C28;
}

.panel-icon svg {
    width: 21px;
    height: 21px;
    fill: none;
    stroke: currentColor;
    stroke-width: 1.8;
    stroke-linecap: round;
    stroke-linejoin: round;
}

.form-group {
    margin-bottom: 21px;
}

.form-group label {
    display: block;
    color: #493719;
    font-size: 12px;
    font-weight: 700;
    margin-bottom: 9px;
}

.input-box {
    position: relative;
    display: flex;
    align-items: center;
}

.input-box input {
    width: 100%;
    height: 49px;
    border: 1px solid #E8DDBD;
    border-radius: 11px;
    background: #FFFFFF;
    padding: 0 45px 0 42px;
    color: #493719;
    font-size: 12px;
    outline: none;
    transition: 0.2s;
}

.input-box input:focus {
    border-color: #5D7B3D;
    box-shadow: 0 0 0 3px rgba(93, 123, 61, 0.10);
}

.input-box input::placeholder {
    color: #B5AC99;
}

.input-icon {
    position: absolute;
    left: 15px;
    width: 17px;
    height: 17px;
    fill: none;
    stroke: #A18A52;
    stroke-width: 1.8;
    stroke-linecap: round;
    stroke-linejoin: round;
    pointer-events: none;
}

.input-box button {
    position: absolute;
    right: 13px;
    z-index: 2;
    background: transparent;
    border: none;
    color: #A18A52;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 7px;
    pointer-events: auto;
}

.input-box button svg {
    width: 18px;
    height: 18px;
    fill: none;
    stroke: currentColor;
    stroke-width: 1.8;
    stroke-linecap: round;
    stroke-linejoin: round;
    pointer-events: none;
}

.input-box button:hover {
    color: #5D7B3D;
}

.form-group small {
    display: block;
    margin-top: 7px;
    font-size: 10px;
    color: #9A8A69;
}

.form-buttons {
    display: flex;
    gap: 10px;
    margin-top: 27px;
}

.form-buttons button {
    height: 45px;
    padding: 0 18px;
    border-radius: 11px;
    font-size: 11px;
    font-weight: 700;
    cursor: pointer;
    transition: 0.2s;
}

.btn-reset {
    background: #FFF1B8;
    color: #806B43;
    border: 1px solid #EBD68E;
}

.btn-reset:hover {
    background: #F6E4A4;
}

.btn-save {
    flex: 1;
    background: #5D7B3D;
    color: white;
    border: none;
    box-shadow: 0 5px 12px rgba(93, 123, 61, 0.15);
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 8px;
}

.btn-save:hover {
    background: #48632E;
    transform: translateY(-2px);
}

.btn-save svg {
    width: 17px;
    height: 17px;
    fill: none;
    stroke: currentColor;
    stroke-width: 2.5;
    stroke-linecap: round;
    stroke-linejoin: round;
}

.security-panel {
    position: relative;
    overflow: hidden;
    background: #F6C94D;
    border-radius: 20px;
    padding: 27px 23px;
    display: flex;
    flex-direction: column;
}

.security-illustration {
    position: relative;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 125px;
    margin-bottom: 16px;
}

.shield-circle {
    width: 94px;
    height: 94px;
    border-radius: 50%;
    background: #FFF8DE;
    color: #5D7B3D;
    display: flex;
    justify-content: center;
    align-items: center;
    box-shadow: 0 8px 20px rgba(120, 91, 25, 0.10);
    z-index: 1;
}

.shield-circle svg {
    width: 48px;
    height: 48px;
    fill: none;
    stroke: currentColor;
    stroke-width: 1.7;
    stroke-linecap: round;
    stroke-linejoin: round;
}

.decor {
    position: absolute;
    border-radius: 50%;
    background: rgba(255, 253, 245, 0.45);
}

.decor-one {
    width: 18px;
    height: 18px;
    top: 8px;
    right: 24%;
}

.decor-two {
    width: 12px;
    height: 12px;
    bottom: 13px;
    left: 25%;
}

.decor-three {
    width: 9px;
    height: 9px;
    top: 35px;
    left: 20%;
}

.security-label {
    color: #80601E;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 2px;
}

.security-panel h3 {
    color: #493719;
    font-size: 19px;
    line-height: 1.4;
    font-weight: 800;
    margin: 7px 0;
}

.security-description {
    color: #715A2E;
    font-size: 11px;
    line-height: 1.8;
    margin: 0 0 22px;
}

.security-list {
    display: flex;
    flex-direction: column;
    gap: 17px;
}

.security-item {
    display: flex;
    gap: 11px;
    align-items: flex-start;
}

.check-icon {
    width: 25px;
    height: 25px;
    flex-shrink: 0;
    border-radius: 8px;
    background: #5D7B3D;
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
}

.check-icon svg {
    width: 14px;
    height: 14px;
    fill: none;
    stroke: currentColor;
    stroke-width: 2.5;
    stroke-linecap: round;
    stroke-linejoin: round;
}

.security-item strong {
    display: block;
    color: #493719;
    font-size: 10px;
    margin-bottom: 4px;
}

.security-item small {
    display: block;
    color: #806B43;
    font-size: 9px;
    line-height: 1.5;
}

.security-footer {
    display: flex;
    align-items: center;
    gap: 7px;
    margin-top: auto;
    padding-top: 24px;
    color: #715A2E;
    font-size: 9px;
    font-weight: 600;
}

.security-footer svg {
    width: 15px;
    height: 15px;
    flex-shrink: 0;
    fill: none;
    stroke: #A64F4F;
    stroke-width: 2;
    stroke-linecap: round;
    stroke-linejoin: round;
}

.alert-success,
.alert-error {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    padding: 13px 15px;
    border-radius: 11px;
    margin-bottom: 20px;
    font-size: 11px;
}

.alert-success {
    background: #E7F2DC;
    color: #45652F;
    border: 1px solid #C7DDB7;
}

.alert-error {
    background: #FCE1EB;
    color: #A83C64;
    border: 1px solid #F2BBD0;
}

.alert-success svg,
.alert-error svg {
    width: 17px;
    height: 17px;
    flex-shrink: 0;
    fill: none;
    stroke: currentColor;
    stroke-width: 2;
    stroke-linecap: round;
    stroke-linejoin: round;
}

.alert-error p {
    margin: 0 0 4px;
}

.alert-error p:last-child {
    margin-bottom: 0;
}

@media (max-width: 900px) {
    .password-layout {
        grid-template-columns: 1fr;
    }

    .security-panel {
        min-height: auto;
    }

    .security-illustration {
        min-height: 100px;
    }
}

@media (max-width: 600px) {
    .password-container {
        padding: 19px;
        border-radius: 18px;
    }

    .password-heading {
        align-items: flex-start;
        gap: 12px;
    }

    .heading-icon {
        width: 48px;
        height: 48px;
        border-radius: 14px;
    }

    .heading-icon svg {
        width: 24px;
        height: 24px;
    }

    .password-heading h2 {
        font-size: 19px;
    }

    .password-heading p {
        font-size: 10px;
        line-height: 1.6;
    }

    .form-panel,
    .security-panel {
        padding: 19px;
    }

    .form-buttons {
        flex-direction: column-reverse;
    }

    .form-buttons button {
        width: 100%;
        min-height: 44px;
    }

    .panel-heading h3 {
        font-size: 17px;
    }
}
</style>
@endpush

@push('scripts')
<script>
/*
|--------------------------------------------------------------------------
| SHOW / HIDE PASSWORD
|--------------------------------------------------------------------------
| Fungsi dibuat pada window agar bisa dipanggil oleh onclick di HTML.
*/
window.togglePassword = function(inputId, button) {
    const input = document.getElementById(inputId);

    if (!input) {
        console.error('Input password tidak ditemukan:', inputId);
        return;
    }

    const isPassword = input.type === 'password';

    input.type = isPassword ? 'text' : 'password';

    if (isPassword) {
        button.innerHTML = `
            <svg viewBox="0 0 24 24">
                <path d="M3 3l18 18"/>
                <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/>
                <path d="M9.9 5.2A11 11 0 0 1 12 5c6.5 0 10 7 10 7s-1.2 2.5-3.5 4.3"/>
                <path d="M6.2 6.2C3.5 8 2 12 2 12s3.5 7 10 7c1.4 0 2.7-.3 3.8-.8"/>
            </svg>
        `;
        button.setAttribute('aria-label', 'Sembunyikan password');
    } else {
        button.innerHTML = `
            <svg viewBox="0 0 24 24">
                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/>
                <circle cx="12" cy="12" r="3"/>
            </svg>
        `;
        button.setAttribute('aria-label', 'Tampilkan password');
    }
};

/*
|--------------------------------------------------------------------------
| PASSWORD CONFIRMATION VALIDATION
|--------------------------------------------------------------------------
*/
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('passwordForm');

    if (!form) return;

    form.addEventListener('submit', function(event) {
        const newPassword = document.getElementById('password');
        const confirmPassword = document.getElementById('password_confirmation');

        if (newPassword.value !== confirmPassword.value) {
            event.preventDefault();

            alert('Password Baru dan Konfirmasi Password tidak sesuai. Silakan periksa kembali.');

            confirmPassword.focus();
        }
    });
});
</script>
@endpush
