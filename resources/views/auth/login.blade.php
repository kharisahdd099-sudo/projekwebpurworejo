<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin e-Government Purworejo Smart City</title>

    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #f2f4f7;
            padding: 20px;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        /* =========================
           CONTAINER UTAMA
        ========================== */
        .login-container {
            width: 100%;
            max-width: 1050px;
            min-height: 650px;
            display: grid;
            grid-template-columns: 1.2fr 0.95fr;
            background: white;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.10);
        }

        /* =========================
           BAGIAN KIRI
        ========================== */
        .left-panel {
            position: relative;
            min-height: 650px;
            background-image:
                linear-gradient(
                    rgba(75, 12, 91, 0.55),
                    rgba(88, 16, 103, 0.88)
                ),
                url('{{ asset("images/tugu.png") }}');
            background-size: cover;
            background-position: center;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 55px 50px 50px;
        }

        .logo-left {
            width: 220px;
            height: auto;
            object-fit: contain;
        }

        .left-content {
            color: white;
            max-width: 480px;
            text-shadow: 0 2px 8px rgba(0, 0, 0, 0.25);
        }

        .left-content h1 {
            font-size: 30px;
            line-height: 1.25;
            font-weight: 700;
            margin-bottom: 12px;
        }

        .left-content p {
            font-size: 14px;
            line-height: 1.7;
            color: rgba(255, 255, 255, 0.95);
            font-weight: 400;
        }

        /* =========================
           BAGIAN KANAN
        ========================== */
        .right-panel {
            background: #ffffff;
            padding: 45px 45px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .logo-right {
            width: 135px;
            margin: 0 auto 12px;
            display: block;
        }

        .title {
            text-align: center;
            font-size: 24px;
            font-weight: 700;
            color: #73158d;
            margin-bottom: 4px;
        }

        .subtitle {
            text-align: center;
            font-size: 12.5px;
            color: #555555;
            line-height: 1.5;
            margin-bottom: 24px;
        }

        /* =========================
           LABEL & INPUT
        ========================== */
        .form-group {
            margin-bottom: 15px;
        }

        .form-label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: #333333;
            letter-spacing: 0.3px;
            margin-bottom: 6px;
        }

        .input-wrapper {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 13px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 14px;
            color: #777777;
        }

        .form-input {
            width: 100%;
            height: 44px;
            border: 1.5px solid #d5dbe2;
            border-radius: 7px;
            outline: none;
            padding: 0 40px;
            font-family: 'Poppins', sans-serif;
            font-size: 13.5px;
            font-weight: 500;
            color: #222222;
            transition: all 0.3s ease;
        }

        .form-input::placeholder {
            color: #999999;
            font-weight: 400;
        }

        .form-input:focus {
            border-color: #8d2aa5;
            box-shadow: 0 0 0 3px rgba(141, 42, 165, 0.1);
        }

        /* =========================
           PASSWORD TOGGLE
        ========================== */
        .password-toggle {
            position: absolute;
            right: 13px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: #777777;
            cursor: pointer;
            font-size: 14px;
        }

        .password-toggle:hover {
            color: #73158d;
        }

        /* =========================
           CAPTCHA
        ========================== */
        .captcha-box {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 8px;
        }

        #captchaCanvas {
            border: 1.5px solid #d5dbe2;
            border-radius: 7px;
            background: #f8f9fa;
            height: 44px;
            width: 160px;
            flex-shrink: 0;
        }

        .btn-refresh-captcha {
            height: 44px;
            width: 44px;
            border: 1.5px solid #d5dbe2;
            border-radius: 7px;
            background: #f8f9fa;
            color: #73158d;
            cursor: pointer;
            font-size: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.25s ease;
            flex-shrink: 0;
        }

        .btn-refresh-captcha:hover {
            background: #f3e5f5;
            border-color: #8d2aa5;
        }

        .captcha-input {
            padding: 0 14px;
            letter-spacing: 2px;
            font-weight: 600;
        }

        .captcha-error-msg {
            color: #c62828;
            font-size: 11.5px;
            margin-top: 5px;
            display: none;
            font-weight: 500;
        }

        /* =========================
           REMEMBER
        ========================== */
        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 4px;
            margin-bottom: 20px;
            font-size: 12.5px;
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 7px;
            color: #444444;
            cursor: pointer;
        }

        .remember input {
            width: 15px;
            height: 15px;
            accent-color: #73158d;
            cursor: pointer;
        }

        /* =========================
           TOMBOL MASUK
        ========================== */
        .btn-login {
            width: 100%;
            height: 45px;
            border: none;
            border-radius: 8px;
            background: #f45b00;
            color: white;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            font-weight: 600;
            letter-spacing: 0.5px;
            cursor: pointer;
            position: relative;
            overflow: hidden;
            transition:
                background 0.35s ease,
                transform 0.25s ease,
                box-shadow 0.35s ease;
        }

        .btn-login:hover {
            background: #7b1fa2;
            transform: translateY(-2px);
            box-shadow: 0 7px 18px rgba(123, 31, 162, 0.30);
        }

        .btn-login::before {
            content: "";
            position: absolute;
            top: 0;
            left: -100%;
            width: 50%;
            height: 100%;
            background: linear-gradient(
                90deg,
                transparent,
                rgba(255, 255, 255, 0.25),
                transparent
            );
            transition: left 0.5s ease;
            pointer-events: none;
        }

        .btn-login:hover::before {
            left: 130%;
        }

        /* =========================
           ALERT
        ========================== */
        .alert {
            padding: 12px;
            border-radius: 7px;
            background: #fff0f0;
            color: #c62828;
            font-size: 12.5px;
            font-weight: 500;
            margin-bottom: 16px;
            text-align: center;
        }

        /* =========================
           DAFTAR AKUN
        ========================== */
        .register-link {
            display: block;
            width: 100%;
            margin-top: 18px;
            text-align: center;
            font-family: 'Poppins', sans-serif;
            font-size: 13px;
            color: #555555;
        }

        .register-link a {
            color: #f45b00;
            font-weight: 600;
            text-decoration: none;
            margin-left: 4px;
        }

        .register-link a:hover {
            color: #73158d;
            text-decoration: underline;
        }

        /* =========================
           RESPONSIVE
        ========================== */
        @media (max-width: 768px) {
            .login-container {
                grid-template-columns: 1fr;
                max-width: 450px;
            }

            .left-panel {
                min-height: 280px;
                padding: 30px;
            }

            .left-content h1 {
                font-size: 24px;
            }

            .right-panel {
                padding: 36px 28px;
            }

            .captcha-box {
                flex-wrap: wrap;
            }
        }
    </style>
</head>

<body>

<div class="login-container">

    <!-- BAGIAN KIRI -->
    <div class="left-panel">
        <img
            src="{{ asset('images/logo.png') }}"
            class="logo-left"
            alt="Logo Purworejo"
        >

        <div class="left-content">
            <h1>
                Sistem Pelayanan Digital
                <br>
                Terintegrasi
            </h1>

            <p>
                Mewujudkan tata kelola pemerintahan
                yang efektif, transparan, dan terpercaya
                menuju Purworejo Smart City yang berdaya saing.
            </p>
        </div>
    </div>

    <!-- BAGIAN KANAN -->
    <div class="right-panel">
        <img
            src="{{ asset('images/logo.png') }}"
            class="logo-right"
            alt="Logo Purworejo"
        >

        <h2 class="title">
            Dashboard e-Government
        </h2>

        <p class="subtitle">
            Silakan masuk untuk mengakses panel kendali &amp; modul layanan
        </p>

        <!-- ERROR -->
        @if(session('error'))
            <div class="alert">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert">
                {{ $errors->first() }}
            </div>
        @endif

        @if(session('success'))
            <div class="alert alert-success"
                style="background:#e8f5e9;color:#2e7d32;padding:12px;border-radius:7px;margin-bottom:16px;font-size:12.5px;font-weight:500;text-align:center;">
                {{ session('success') }}
            </div>
        @endif

        <!-- FORM LOGIN -->
        <form method="POST" action="{{ route('login.process') }}" id="loginForm">
            @csrf

            <!-- ROLE DIKUNCI KE ADMIN -->
            <input type="hidden" name="role" value="admin">

            <!-- USERNAME -->
            <div class="form-group">
                <label class="form-label">USERNAME ADMIN</label>
                <div class="input-wrapper">
                    <i class="fa-regular fa-user input-icon"></i>
                    <input
                        type="text"
                        name="username"
                        class="form-input"
                        placeholder="Masukkan username admin"
                        value="{{ old('username') }}"
                        required
                    >
                </div>
            </div>

            <!-- PASSWORD -->
            <div class="form-group">
                <label class="form-label">KATA SANDI</label>
                <div class="input-wrapper">
                    <i class="fa-solid fa-key input-icon"></i>
                    <input
                        type="password"
                        name="password"
                        id="password"
                        class="form-input"
                        placeholder="Ketik kata sandi Anda"
                        required
                    >
                    <button
                        type="button"
                        class="password-toggle"
                        onclick="togglePassword()"
                    >
                        <i class="fa-regular fa-eye" id="eyeIcon"></i>
                    </button>
                </div>
            </div>

            <!-- CAPTCHA -->
            <div class="form-group">
                <label class="form-label">KODE KEAMANAN (CAPTCHA)</label>
                <div class="captcha-box">
                    <canvas id="captchaCanvas" width="160" height="44"></canvas>
                    <button type="button" class="btn-refresh-captcha" onclick="generateCaptcha()" title="Muat ulang kode">
                        <i class="fa-solid fa-arrows-rotate"></i>
                    </button>
                    <input
                        type="text"
                        id="captchaInput"
                        class="form-input captcha-input"
                        placeholder="Kode"
                        maxlength="6"
                        autocomplete="off"
                        required
                    >
                </div>
                <div class="captcha-error-msg" id="captchaError">
                    <i class="fa-solid fa-circle-exclamation"></i> Kode captcha tidak sesuai, silakan coba lagi.
                </div>
            </div>

            <!-- OPTIONS -->
            <div class="form-options">
                <label class="remember">
                    <input type="checkbox" name="remember">
                    Ingat perangkat
                </label>
            </div>

            <!-- LOGIN -->
            <button type="submit" class="btn-login">
                LOGIN
            </button>

            <!-- DAFTAR AKUN -->
            <div class="register-link">
                Belum punya akun?
                <a href="{{ route('register') }}">Daftar Akun</a>
            </div>
        </form>
    </div>

</div>

<script>
    let currentCaptcha = '';

    // Fungsi Generate Captcha Canvas
    function generateCaptcha() {
        const canvas = document.getElementById('captchaCanvas');
        const ctx = canvas.getContext('2d');
        const chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789'; // Tanpa I, O, 0, 1 agar tidak membingungkan
        currentCaptcha = '';

        // Bersihkan & beri warna latar
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        ctx.fillStyle = '#f4eef7';
        ctx.fillRect(0, 0, canvas.width, canvas.height);

        // Tambahkan garis acak sebagai pengacak (noise)
        for (let i = 0; i < 6; i++) {
            ctx.strokeStyle = i % 2 === 0 ? 'rgba(115, 21, 141, 0.25)' : 'rgba(244, 91, 0, 0.25)';
            ctx.lineWidth = 1.5;
            ctx.beginPath();
            ctx.moveTo(Math.random() * canvas.width, Math.random() * canvas.height);
            ctx.lineTo(Math.random() * canvas.width, Math.random() * canvas.height);
            ctx.stroke();
        }

        // Gambar 5 karakter acak
        ctx.font = 'bold 22px Poppins, sans-serif';
        ctx.textBaseline = 'middle';

        for (let i = 0; i < 5; i++) {
            const char = chars.charAt(Math.floor(Math.random() * chars.length));
            currentCaptcha += char;

            ctx.save();
            const x = 22 + i * 27;
            const y = 23 + (Math.random() * 6 - 3);
            const angle = (Math.random() * 0.4) - 0.2;

            ctx.translate(x, y);
            ctx.rotate(angle);
            ctx.fillStyle = i % 2 === 0 ? '#73158d' : '#333333';
            ctx.fillText(char, 0, 0);
            ctx.restore();
        }

        // Sembunyikan pesan error & kosongkan input saat refresh
        document.getElementById('captchaError').style.display = 'none';
        document.getElementById('captchaInput').value = '';
    }

    // Validasi Captcha saat Form Disubmit
    document.getElementById('loginForm').addEventListener('submit', function(e) {
        const userInput = document.getElementById('captchaInput').value.trim().toUpperCase();
        const errorMsg = document.getElementById('captchaError');

        if (userInput !== currentCaptcha) {
            e.preventDefault(); // Batalkan pengiriman form
            errorMsg.style.display = 'block';
            generateCaptcha(); // Buat kode baru agar tidak di-brute force
            document.getElementById('captchaInput').focus();
        }
    });

    // Toggle Lihat/Sembunyikan Password
    function togglePassword() {
        const password = document.getElementById('password');
        const eyeIcon = document.getElementById('eyeIcon');

        if (password.type === 'password') {
            password.type = 'text';
            eyeIcon.classList.remove('fa-eye');
            eyeIcon.classList.add('fa-eye-slash');
        } else {
            password.type = 'password';
            eyeIcon.classList.remove('fa-eye-slash');
            eyeIcon.classList.add('fa-eye');
        }
    }

    // Jalankan captcha pertama kali saat halaman dimuat
    window.onload = generateCaptcha;
</script>

</body>
</html>