<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $loginTitle ?? 'Login Downstairs' }}</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px;
            background: #F8F5EC;
            font-family: 'Poppins', sans-serif;
            color: #231815;
        }

        .auth-wrapper {
            width: 100%;
            max-width: 1050px;
            min-height: 640px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: #fff;
            border-radius: 28px;
            overflow: hidden;
            box-shadow: 0 18px 55px rgba(68, 34, 21, .10);
        }

        /* PANEL KIRI */
        .welcome-panel {
            position: relative;
            overflow: hidden;
            padding: 55px;
            background: #5D7B3D;
            color: #fff;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .brand {
            font-size: 28px;
            font-weight: 700;
            letter-spacing: -1px;
            color: #F1DEA9;
        }

        .welcome-content {
            position: relative;
            z-index: 2;
        }

        .welcome-content .small-text {
            font-size: 13px;
            color: #F1DEA9;
            margin-bottom: 12px;
        }

        .welcome-content h1 {
            font-size: 38px;
            line-height: 1.35;
            margin: 0 0 18px;
            color: #fff;
        }

        .welcome-content p {
            font-size: 14px;
            line-height: 1.9;
            color: #F1DEA9;
            max-width: 350px;
        }

        .decor {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, .22);
        }

        .decor.one {
            width: 300px;
            height: 300px;
            right: -100px;
            top: 80px;
        }

        .decor.two {
            width: 220px;
            height: 220px;
            left: -100px;
            bottom: 20px;
        }

        .panel-footer {
            font-size: 12px;
            color: #F1DEA9;
            position: relative;
            z-index: 2;
        }

        /* PANEL KANAN */
        .form-panel {
            padding: 55px 65px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-heading h2 {
            font-size: 29px;
            margin: 0 0 8px;
            color: #231815;
        }

        .form-heading p {
            font-size: 13px;
            color: #81766E;
            margin: 0 0 30px;
        }

        .field {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 9px;
            color: #231815;
        }

        .input-wrapper {
            position: relative;
        }

        input[type="email"],
        input[type="password"],
        input[type="text"] {
            width: 100%;
            height: 49px;
            padding: 0 15px;
            border: 1px solid #E6DCC6;
            border-radius: 11px;
            background: #FFFCF5;
            font-family: inherit;
            font-size: 13px;
            color: #231815;
            transition: .2s;
        }

        input:focus {
            outline: none;
            border-color: #5D7B3D;
            box-shadow: 0 0 0 3px rgba(93, 123, 61, .10);
        }

        input::placeholder {
            color: #9B8C80;
        }

        .password-input {
            padding-right: 48px !important;
        }

        .toggle-password {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: none;
            cursor: pointer;
            color: #5D7B3D;
            padding: 5px;
            width: auto;
            margin: 0;
        }

        .toggle-password svg {
            width: 19px;
            height: 19px;
        }

        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 12px;
            margin-top: -3px;
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 7px;
            color: #777;
        }

        .remember input {
            accent-color: #5D7B3D;
        }

        a {
            color: #5D7B3D;
            text-decoration: none;
            font-weight: 600;
        }

        a:hover {
            color: #231815;
        }

        .submit-btn {
            width: 100%;
            height: 50px;
            margin-top: 27px;
            border: none;
            border-radius: 11px;
            background: #5D7B3D;
            color: white;
            font-family: inherit;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: .2s;
        }

        .submit-btn:hover {
            background: #5D7B3D;
        }

        .submit-btn:disabled {
            opacity: .8;
            cursor: wait;
        }

        .spinner {
            display: none;
            width: 17px;
            height: 17px;
            border: 2px solid rgba(255,255,255,.4);
            border-top-color: white;
            border-radius: 50%;
            animation: spin .7s linear infinite;
            vertical-align: middle;
            margin-right: 8px;
        }

        .submit-btn.loading .spinner {
            display: inline-block;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        .error-message {
            padding: 12px 14px;
            margin-bottom: 20px;
            background: #FFF0EB;
            border: 1px solid #F4D0C5;
            color: #A74632;
            border-radius: 10px;
            font-size: 12px;
            line-height: 1.6;
        }

        .shake {
            animation: shake .35s ease;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            20%, 60% { transform: translateX(-5px); }
            40%, 80% { transform: translateX(5px); }
        }

        .footer {
            text-align: center;
            margin-top: 25px;
            font-size: 12px;
            color: #81766E;
            line-height: 2;
        }

        .back-home {
            display: block;
            margin-top: 15px;
            text-align: center;
            font-size: 12px;
        }

        @media (max-width: 760px) {
            body {
                padding: 15px;
            }

            .auth-wrapper {
                grid-template-columns: 1fr;
                max-width: 470px;
                min-height: auto;
            }

            .welcome-panel {
                min-height: 230px;
                padding: 27px 30px;
            }

            .welcome-content {
                margin-top: 25px;
            }

            .welcome-content h1 {
                font-size: 25px;
            }

            .welcome-content p {
                font-size: 12px;
                margin-bottom: 0;
            }

            .panel-footer {
                display: none;
            }

            .form-panel {
                padding: 35px 28px;
            }

            .form-heading h2 {
                font-size: 25px;
            }
        }
    </style>
</head>

<body>

<div class="auth-wrapper" id="authWrapper">

    <section class="welcome-panel">
        <div class="decor one"></div>
        <div class="decor two"></div>

        <div class="brand">downstairs.</div>

        <div class="welcome-content">
            <div class="small-text">A little place to feel at home</div>
            <h1>Hello,<br>welcome home!</h1>
            <p>
                Temukan inspirasi, barang kesukaan, dan kenyamanan
                kecil untuk membuat rumah terasa lebih istimewa.
            </p>
        </div>

        <div class="panel-footer">
            Make yourself at home. © Downstairs
        </div>
    </section>

    <div class="form-panel">

    @if (session('success'))
        <div style="background:#FFF3C4;color:#5D7B3D;padding:13px;border-radius:10px;font-size:12px;margin-bottom:18px;line-height:1.7;">
            {{ session('success') }}
        </div>
    @endif

    <div class="form-heading">
        <h2>{{ $loginTitle ?? 'Welcome Back!' }}</h2>
        <p>Masuk ke akunmu dan lanjutkan perjalanan bersama Downstairs.</p>
    </div>

        @if ($errors->any())
            <div class="error-message" id="loginError">
                Password belum cocok. Coba lagi atau reset lewat email.
            </div>
        @endif

        <form
            id="loginForm"
            action="{{ route($loginRoute ?? 'login.process') }}"
            method="POST"
        >
            @csrf

            <div class="field">
                <label for="email">Email address</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="Masukkan email kamu"
                    autocomplete="username"
                    required
                >
            </div>

            <div class="field">
                <label for="password">Password</label>

                <div class="input-wrapper">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="password-input"
                        placeholder="Masukkan password"
                        autocomplete="current-password"
                        required
                    >

                    <button
                        type="button"
                        class="toggle-password"
                        id="togglePassword"
                        aria-label="Tampilkan password"
                    >
                        <svg id="eyeIcon" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2"
                             stroke-linecap="round" stroke-linejoin="round">
                            <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                    </button>
                </div>
            </div>

            <div class="form-options">
                <label class="remember">
                    <input type="checkbox" name="remember" value="1">
                    Ingat saya
                </label>

                <span style="color:#9B8C80;">Lupa password?</span>
            </div>

            <button type="submit" class="submit-btn" id="submitBtn">
                <span class="spinner"></span>
                <span id="buttonText">Sign in</span>
            </button>
        </form>

        <div class="footer">
            Belum punya akun?
            <a href="{{ route('register') }}">Daftar sekarang</a>
        </div>

        <a href="{{ route('home') }}" class="back-home">
        </a>

    </section>
</div>

<script>
    const passwordInput = document.getElementById('password');
    const togglePassword = document.getElementById('togglePassword');
    const eyeIcon = document.getElementById('eyeIcon');
    const loginForm = document.getElementById('loginForm');
    const submitBtn = document.getElementById('submitBtn');
    const buttonText = document.getElementById('buttonText');
    const authWrapper = document.getElementById('authWrapper');

    // Tampilkan / sembunyikan password
    togglePassword.addEventListener('click', function () {
        const showing = passwordInput.type === 'text';

        passwordInput.type = showing ? 'password' : 'text';

        eyeIcon.innerHTML = showing
            ? '<path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/>'
            : '<path d="M3 3l18 18"/><path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/><path d="M9.9 5.2A11 11 0 0 1 12 5c6.4 0 10 7 10 7a16 16 0 0 1-3.1 3.9"/><path d="M6.2 6.2C3.5 8 2 12 2 12s3.6 7 10 7c1.4 0 2.7-.3 3.8-.8"/>';
    });

    // Animasi loading saat form dikirim
    loginForm.addEventListener('submit', function () {
        submitBtn.disabled = true;
        submitBtn.classList.add('loading');
        buttonText.textContent = 'Memeriksa akun...';
    });

    // Jika login gagal, goyangkan panel dan fokus kembali ke password
    @if ($errors->any())
        authWrapper.classList.add('shake');

        window.addEventListener('load', function () {
            passwordInput.focus();
        });
    @endif
</script>

</body>
</html>

