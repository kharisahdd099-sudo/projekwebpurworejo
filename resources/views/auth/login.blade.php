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
        *,
        *::before,
        *::after {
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
            background: #f3f6f9;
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
            background: #ffffff;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.08);
        }

        /* =========================
           BAGIAN KIRI
        ========================== */
        .left-panel {
            position: relative;
            min-height: 650px;
            background-image:
                linear-gradient(
                    180deg,
                    rgba(126, 34, 206, 0.14) 0%,
                    rgba(107, 33, 168, 0.45) 60%,
                    rgba(88, 28, 135, 0.85) 100%
                ),
                url('{{ asset("images/tugu.png") }}');
            background-size: cover;
            background-position: center;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 45px 45px 45px;
        }

        .logo-left {
            width: 210px;
            height: auto;
            object-fit: contain;
        }

        .left-content {
            color: #ffffff;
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
            color: rgba(255, 255, 255, 0.96);
            font-weight: 400;
        }

        /* =========================
           BAGIAN KANAN
        ========================== */
        .right-panel {
            background: #ffffff;
            padding: 42px 45px;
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
            color: #7e22ce;
            margin-bottom: 4px;
        }

        .subtitle {
            text-align: center;
            font-size: 12.5px;
            color: #64748b;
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
            font-size: 11.5px;
            font-weight: 700;
            color: #1e293b;
            letter-spacing: 0.4px;
            margin-bottom: 6px;
        }

        .input-wrapper {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 14px;
            color: #64748b;
            pointer-events: none;
        }

        .form-input {
            width: 100%;
            height: 44px;
            background: #eef2ff;
            border: 1.5px solid #dbe4ff;
            border-radius: 8px;
            outline: none;
            padding: 0 42px;
            font-family: 'Poppins', sans-serif;
            font-size: 13.5px;
            font-weight: 500;
            color: #1e293b;
            transition: all 0.25s ease;
        }

        .form-select {
            appearance: none;
            cursor: pointer;
        }

        .form-input::placeholder {
            color: #94a3b8;
            font-weight: 400;
        }

        .form-input:focus {
            background: #ffffff;
            border-color: #7e22ce;
            box-shadow: 0 0 0 3px rgba(126, 34, 206, 0.12);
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
            color: #64748b;
            cursor: pointer;
            font-size: 14px;
            padding: 4px;
        }

        .password-toggle:hover {
            color: #7e22ce;
        }

        /* =========================
           CAPTCHA
        ========================== */
        .captcha-box {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 6px;
        }

        #captchaCanvas {
            border: 1.5px solid #dbe4ff;
            border-radius: 8px;
            background: #eef2ff;
            height: 44px;
            width: 155px;
            flex-shrink: 0;
        }

        .btn-refresh-captcha {
            height: 44px;
            width: 44px;
            border: 1.5px solid #e2e8f0;
            border-radius: 8px;
            background: #ffffff;
            color: #1e293b;
            cursor: pointer;
            font-size: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.25s ease;
            flex-shrink: 0;
        }

        .btn-refresh-captcha:hover {
            background: #f3e8ff;
            border-color: #7e22ce;
            color: #7e22ce;
        }

        .captcha-input {
            background: #ffffff;
            border-color: #e2e8f0;
            padding: 0 14px;
            letter-spacing: 1.5px;
            font-weight: 500;
        }

        .captcha-error-msg {
            color: #dc2626;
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
            margin-top: 6px;
            margin-bottom: 20px;
            font-size: 12.5px;
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #334155;
            cursor: pointer;
        }

        .remember input {
            width: 15px;
            height: 15px;
            accent-color: #7e22ce;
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
            background: #ff5500;
            color: #ffffff;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            font-weight: 700;
            letter-spacing: 0.6px;
            cursor: pointer;
            position: relative;
            overflow: hidden;
            transition:
                background 0.3s ease,
                transform 0.2s ease,
                box-shadow 0.3s ease;
        }

        .btn-login:hover {
            background: #7e22ce;
            transform: translateY(-1px);
            box-shadow: 0 7px 18px rgba(126, 34, 206, 0.28);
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
            border-radius: 8px;
            background: #fef2f2;
            color: #dc2626;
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
            color: #64748b;
        }

        .register-link a {
            color: #ff5500;
            font-weight: 600;
            text-decoration: none;
            margin-left: 4px;
        }

        .register-link a:hover {
            color: #7e22ce;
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
            Dashboard Admin e-Government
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
                style="background:#ecfdf5;color:#15803d;padding:12px;border-radius:8px;margin-bottom:16px;font-size:12.5px;font-weight:500;text-align:center;">
                {{ session('success') }}
            </div>
        @endif

        <!-- FORM LOGIN -->
        <form method="POST" action="{{ route('login.process') }}" id="loginForm">
            @csrf

            <!-- JENIS PENGGUNA -->
            <div class="form-group">
                <label class="form-label" for="role">JENIS PENGGUNA</label>
                <div class="input-wrapper">
                    <i class="fa-solid fa-user-shield input-icon"></i>
                    <select name="role" id="role" class="form-input form-select" required>
                        <option value="admin" {{ old('role', 'admin') === 'admin' ? 'selected' : '' }}>Admin Sistem</option>
                        <option value="pegawai" {{ old('role') === 'pegawai' ? 'selected' : '' }}>Pegawai</option>
                    </select>
                </div>
            </div>

            <!-- USERNAME -->
            <div class="form-group">
                <label class="form-label">USERNAME</label>
                <div class="input-wrapper">
                    <i class="fa-regular fa-user input-icon"></i>
                    <input
                        type="text"
                        name="username"
                        class="form-input"
                        placeholder="Masukkan username"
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
                    <canvas id="captchaCanvas" width="155" height="44"></canvas>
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
        const chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        currentCaptcha = '';

        // Bersihkan & beri warna latar lembut
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        ctx.fillStyle = '#eef2ff';
        ctx.fillRect(0, 0, canvas.width, canvas.height);

        // Tambahkan garis acak tipis seperti pada referensi
        for (let i = 0; i < 4; i++) {
            ctx.strokeStyle = i % 2 === 0 ? 'rgba(126, 34, 206, 0.30)' : 'rgba(168, 85, 247, 0.25)';
            ctx.lineWidth = 1.4;
            ctx.beginPath();
            ctx.moveTo(Math.random() * canvas.width, Math.random() * canvas.height);
            ctx.lineTo(Math.random() * canvas.width, Math.random() * canvas.height);
            ctx.stroke();
        }

        // Gambar 5 karakter acak
        ctx.font = 'bold 21px Poppins, sans-serif';
        ctx.textBaseline = 'middle';

        for (let i = 0; i < 5; i++) {
            const char = chars.charAt(Math.floor(Math.random() * chars.length));
            currentCaptcha += char;

            ctx.save();
            const x = 20 + i * 26;
            const y = 22 + (Math.random() * 5 - 2.5);
            const angle = (Math.random() * 0.35) - 0.175;

            ctx.translate(x, y);
            ctx.rotate(angle);
            ctx.fillStyle = i % 2 === 0 ? '#7e22ce' : '#1e293b';
            ctx.fillText(char, 0, 0);
            ctx.restore();
        }

        document.getElementById('captchaError').style.display = 'none';
        document.getElementById('captchaInput').value = '';
    }

    // Validasi Captcha saat Form Disubmit
    document.getElementById('loginForm').addEventListener('submit', function(e) {
        const userInput = document.getElementById('captchaInput').value.trim().toUpperCase();
        const errorMsg = document.getElementById('captchaError');

        if (userInput !== currentCaptcha) {
            e.preventDefault();
            errorMsg.style.display = 'block';
            generateCaptcha();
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