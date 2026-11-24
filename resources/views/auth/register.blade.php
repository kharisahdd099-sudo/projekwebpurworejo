
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Daftar Akun </title>

    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap"
          rel="stylesheet">

    <!-- Font Awesome untuk ikon mata -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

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
            padding: 20px;
            background: #f2f4f7;
            font-family: 'Poppins', sans-serif;
        }

        /* KARTU PENDAFTARAN */
        .register-card {
            width: 100%;
            max-width: 420px;
            padding: 35px;
            background: #fff;
            border-radius: 14px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, .10);
        }

        h2 {
            text-align: center;
            color: #73158d;
            font-size: 23px;
            font-weight: 700;
            margin: 0 0 8px;
        }

        .subtitle {
            text-align: center;
            color: #777;
            font-size: 12px;
            margin: 0 0 25px;
        }

        /* LABEL */
        .form-group {
            margin-bottom: 16px;
        }

        .form-group label {
            display: block;
            font-size: 12px;
            margin-bottom: 6px;
            color: #555;
        }

        /* INPUT */
        .form-group input {
            width: 100%;
            height: 42px;
            padding: 10px;
            border: 1px solid #dfe3e8;
            border-radius: 6px;
            font-family: inherit;
            font-size: 12px;
            color: #333;
            background: #fff;
            transition: border-color .3s, box-shadow .3s;
        }

        .form-group input:focus {
            outline: none;
            border-color: #73158d;
            box-shadow: 0 0 0 3px rgba(115, 21, 141, .08);
        }

        /* PEMBUNGKUS INPUT PASSWORD */
        .password-wrapper {
            position: relative;
            width: 100%;
        }

        .password-wrapper input {
            padding-right: 42px;
        }

        /* TOMBOL IKON MATA */
        .toggle-password {
            position: absolute;
            top: 50%;
            right: 10px;
            transform: translateY(-50%);
            width: 26px;
            height: 26px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0;
            border: none;
            background: transparent;
            color: #888;
            cursor: pointer;
            font-size: 13px;
        }

        .toggle-password:hover {
            color: #73158d;
            background: transparent;
        }

        .toggle-password:focus-visible {
            outline: 2px solid #73158d;
            border-radius: 4px;
        }

        /* TOMBOL DAFTAR */
        .btn-register {
            display: block;
            width: 100%;
            height: 42px;
            margin-top: 5px;
            border: none;
            border-radius: 7px;
            background: #f45b00;
            color: #fff;
            font-family: inherit;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: background .3s, transform .2s;
        }

        .btn-register:hover {
            background: #73158d;
            transform: translateY(-1px);
        }

        .btn-register:active {
            transform: translateY(0);
        }

        /* PESAN ERROR */
        .alert-error {
            padding: 10px 12px;
            margin-bottom: 16px;
            border-radius: 6px;
            background: #fff0f0;
            color: #c62828;
            font-size: 11px;
        }

        /* LINK KEMBALI KE LOGIN */
        .back-link {
            margin-top: 18px;
            text-align: center;
            font-size: 12px;
            color: #333;
        }

        .back-link a {
            color: #f45b00;
            font-weight: 500;
            text-decoration: none;
        }

        .back-link a:hover {
            color: #73158d;
            text-decoration: underline;
        }

        /* RESPONSIVE */
        @media (max-width: 480px) {
            .register-card {
                padding: 28px 22px;
            }

            h2 {
                font-size: 21px;
            }
        }
    </style>
</head>

<body>

<div class="register-card">

    <h2>Daftar Akun</h2>

    <p class="subtitle">

    <!-- PESAN ERROR -->
    @if(session('error'))
        <div class="alert-error">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert-error">
            {{ $errors->first() }}
        </div>
    @endif

    <!-- FORM PENDAFTARAN -->
    <form method="POST" action="{{ route('register.process') }}">
        @csrf

        <!-- USERNAME -->
        <div class="form-group">
            <label for="username">Username</label>

            <input
                type="text"
                id="username"
                name="username"
                value="{{ old('username') }}"
                placeholder="Masukkan username"
                autocomplete="username"
                maxlength="100"
                required
                autofocus
            >
        </div>

        <!-- KATA SANDI -->
        <div class="form-group">
            <label for="password">Kata Sandi</label>

            <div class="password-wrapper">
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Minimal 8 karakter"
                    autocomplete="new-password"
                    minlength="8"
                    required
                >

                <button
                    type="button"
                    class="toggle-password"
                    onclick="togglePassword('password', 'eyePassword', this)"
                    aria-label="Lihat kata sandi"
                    aria-pressed="false"
                >
                    <i class="fa-regular fa-eye" id="eyePassword"></i>
                </button>
            </div>
        </div>

        <!-- KONFIRMASI KATA SANDI -->
        <div class="form-group">
            <label for="password_confirmation">
                Konfirmasi Kata Sandi
            </label>

            <div class="password-wrapper">
                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    placeholder="Ulangi kata sandi"
                    autocomplete="new-password"
                    minlength="8"
                    required
                >

                <button
                    type="button"
                    class="toggle-password"
                    onclick="togglePassword('password_confirmation', 'eyeConfirmation', this)"
                    aria-label="Lihat konfirmasi kata sandi"
                    aria-pressed="false"
                >
                    <i class="fa-regular fa-eye" id="eyeConfirmation"></i>
                </button>
            </div>
        </div>

        <!-- TOMBOL DAFTAR -->
        <button type="submit" class="btn-register">
            DAFTAR AKUN
        </button>

    </form>

    <!-- LINK LOGIN -->
    <div class="back-link">
        Sudah punya akun?
        <a href="{{ route('login') }}">Masuk</a>
    </div>

</div>

<script>
    function togglePassword(inputId, iconId, button) {
        const input = document.getElementById(inputId);
        const icon = document.getElementById(iconId);

        if (!input || !icon) {
            return;
        }

        const tampilkan = input.type === 'password';

        input.type = tampilkan ? 'text' : 'password';

        icon.classList.toggle('fa-eye', !tampilkan);
        icon.classList.toggle('fa-eye-slash', tampilkan);

        button.setAttribute('aria-pressed', String(tampilkan));
        button.setAttribute(
            'aria-label',
            tampilkan ? 'Sembunyikan kata sandi' : 'Lihat kata sandi'
        );
    }
</script>

</body>
</html>
