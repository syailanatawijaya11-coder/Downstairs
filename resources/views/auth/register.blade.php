
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Akun - Downstairs</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            padding: 25px;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #F8F5EC;
            font-family: 'Poppins', sans-serif;
            color: #231815;
        }

        .wrapper {
            width: 100%;
            max-width: 1050px;
            display: grid;
            grid-template-columns: .9fr 1.1fr;
            background: white;
            border-radius: 26px;
            overflow: hidden;
            box-shadow: 0 18px 55px rgba(68,34,21,.09);
        }

        .left-panel {
            background: #5D7B3D;
            color: white;
            padding: 50px;
            min-height: 620px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .brand {
            font-size: 29px;
            font-weight: 700;
            color: #F1DEA9;
            letter-spacing: -1px;
        }

        .left-content {
            position: relative;
            z-index: 2;
        }

        .left-content small {
            font-size: 11px;
            color: #F1DEA9;
        }

        .left-content h1 {
            font-size: 39px;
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
            border-radius: 50%;
            background: rgba(165,188,214,.20);
        }

        .decor.one {
            width: 300px;
            height: 300px;
            right: -120px;
            top: 100px;
        }

        .decor.two {
            width: 200px;
            height: 200px;
            left: -100px;
            bottom: 50px;
        }

        .left-footer {
            font-size: 10px;
            color: #F1DEA9;
            position: relative;
            z-index: 2;
        }

        .right-panel {
            padding: 55px 65px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .heading h2 {
            font-size: 27px;
            margin: 0 0 7px;
        }

        .heading p {
            color: #81766E;
            font-size: 12px;
            line-height: 1.8;
            margin: 0 0 28px;
        }

        .field {
            margin-bottom: 18px;
        }

        label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        input {
            width: 100%;
            height: 48px;
            padding: 12px 14px;
            border: 1px solid #E6DCC6;
            border-radius: 10px;
            background: #FFFCF5;
            font-family: inherit;
            font-size: 12px;
            color: #231815;
        }

        input:focus {
            outline: none;
            border-color: #5D7B3D;
            box-shadow: 0 0 0 3px rgba(77,14,18,.10);
        }

        input::placeholder {
            color: #9B8C80;
        }

        .two-columns {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 13px;
        }

        .password-wrap {
            position: relative;
        }

        .password-wrap input {
            padding-right: 45px;
        }

        .eye {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: none;
            color: #5D7B3D;
            font-size: 17px;
            cursor: pointer;
        }

        .eye-icon { width: 19px; height: 19px; }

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
            margin-top: 8px;
            background: #5D7B3D;
            border: none;
            border-radius: 11px;
            color: white;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: .2s;
        }

        .submit-btn:hover {
            background: #5D7B3D;
        }

        .submit-btn:disabled {
            opacity: .7;
            cursor: wait;
        }

        .footer {
            text-align: center;
            font-size: 11px;
            color: #81766E;
            margin-top: 23px;
        }

        a {
            color: #5D7B3D;
            text-decoration: none;
            font-weight: 600;
        }

        .back-home {
            display: block;
            text-align: center;
            font-size: 11px;
            margin-top: 14px;
        }

        @media(max-width: 800px) {
            body {
                padding: 12px;
                align-items: flex-start;
            }

            .wrapper {
                max-width: 520px;
                grid-template-columns: 1fr;
            }

            .left-panel {
                min-height: 240px;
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
                font-size: 11px;
                margin: 0;
            }

            .left-footer {
                display: none;
            }

            .right-panel {
                padding: 30px 25px;
            }
        }

        @media(max-width: 420px) {
            .two-columns {
                grid-template-columns: 1fr;
                gap: 0;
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
            <small>A LITTLE PLACE TO FEEL AT HOME</small>

            <h1>Your home,<br>your happy place.</h1>

            <p>
                Temukan berbagai kebutuhan home & living
                yang membuat setiap sudut rumah terasa
                lebih nyaman dan menyenangkan.
            </p>
        </div>

        <div class="left-footer">
            Make yourself at home. © Downstairs
        </div>
    </section>

    <section class="right-panel">

        <div class="heading">
            <h2>Buat Akun</h2>
            <p>
                Buat akun Downstairs dan mulai temukan
                berbagai inspirasi untuk rumahmu.
            </p>
        </div>

        @if ($errors->any())
            <div class="error-box">
                @foreach ($errors->all() as $error)
                    <div>Ã¢â‚¬Â¢ {{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form
            action="{{ route('register.process') }}"
            method="POST"
            id="registerForm"
        >
            @csrf

            <div class="two-columns">

                <div class="field">
                    <label for="first_name">Nama depan</label>
                    <input
                        type="text"
                        id="first_name"
                        name="first_name"
                        value="{{ old('first_name') }}"
                        placeholder="Nama depan"
                        maxlength="100"
                        autocomplete="given-name"
                        required
                    >
                </div>

                <div class="field">
                    <label for="last_name">Nama belakang</label>
                    <input
                        type="text"
                        id="last_name"
                        name="last_name"
                        value="{{ old('last_name') }}"
                        placeholder="Nama belakang"
                        maxlength="100"
                        autocomplete="family-name"
                        required
                    >
                </div>

            </div>

            <div class="field">
                <label for="email">Email address</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="nama@email.com"
                    autocomplete="email"
                    required
                >
            </div>

            <div class="field">
                <label for="password">Password</label>

                <div class="password-wrap">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Minimal 8 karakter"
                        autocomplete="new-password"
                        required
                    >

                    <button
                        type="button"
                        class="eye"
                        data-target="password"
                        aria-label="Tampilkan password"
                    ><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg></button>
                </div>
            </div>

            <div class="field">
                <label for="password_confirmation">Konfirmasi password</label>

                <div class="password-wrap">
                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        placeholder="Ulangi password"
                        autocomplete="new-password"
                        required
                    >

                    <button
                        type="button"
                        class="eye"
                        data-target="password_confirmation"
                        aria-label="Tampilkan konfirmasi password"
                    ><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg></button>
                </div>
            </div>

            <button type="submit" class="submit-btn" id="submitBtn">
                <span id="buttonText">Buat Akun</span>
            </button>

        </form>

        <div class="footer">
            Sudah punya akun?
            <a href="{{ route('login') }}">Login</a>
        </div>

        <a href="{{ route('home') }}" class="back-home">
            Kembali ke beranda
        </a>

    </section>

</div>



<script>
document.querySelectorAll('.eye').forEach(function(button) {
    const input = document.getElementById(button.dataset.target);
    const icon = button.querySelector('.eye-icon');

    button.addEventListener('click', function () {
        const showing = input.type === 'text';
        input.type = showing ? 'password' : 'text';

        icon.innerHTML = showing
            ? '<path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/>'
            : '<path d="M3 3l18 18"/><path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/><path d="M9.9 5.2A11 11 0 0 1 12 5c6.4 0 10 7 10 7a16 16 0 0 1-3.1 3.9"/><path d="M6.2 6.2C3.5 8 2 12 2 12s3.6 7 10 7c1.4 0 2.7-.3 3.8-.8"/>';
    });
});
</script>
</body>
</html>

