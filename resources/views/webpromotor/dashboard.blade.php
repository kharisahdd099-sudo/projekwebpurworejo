<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PROMOTOR - Purworejo Dalam Monitor</title>
    <!-- Google Fonts: Orbitron (Judul Futuristik) & Plus Jakarta Sans (Teks Modul) -->
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Font Awesome untuk Ikon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            background-color: #091322;
            color: #ffffff;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow-x: hidden;
        }

        /* ================= KEYFRAMES ANIMASI ================= */
        @keyframes fadeDownIn {
            0% {
                opacity: 0;
                transform: translateY(-22px);
            }
            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeUpScale {
            0% {
                opacity: 0;
                transform: translateY(24px) scale(0.92);
            }
            100% {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        @keyframes logoPulseGlow {
            0%, 100% {
                transform: translateY(0);
                filter: drop-shadow(0 0 10px rgba(56, 189, 248, 0.45));
            }
            50% {
                transform: translateY(-4px);
                filter: drop-shadow(0 0 22px rgba(56, 189, 248, 0.9));
            }
        }

        @keyframes dividerShimmer {
            0% {
                background-position: -200% center;
            }
            100% {
                background-position: 200% center;
            }
        }

        @keyframes iconFloat {
            0%, 100% {
                transform: translateY(0px);
            }
            50% {
                transform: translateY(-5px);
            }
        }

        @keyframes auroraDrift {
            0%, 100% {
                transform: translate(0, 0) scale(1);
                opacity: 0.25;
            }
            50% {
                transform: translate(3%, -2%) scale(1.08);
                opacity: 0.4;
            }
        }

        /* ================= BACKGROUND VIDEO & AURORA OVERLAY ================= */
        .bg-media-wrapper {
            position: fixed;
            inset: 0;
            width: 100vw;
            height: 100vh;
            z-index: 0;
            overflow: hidden;
            pointer-events: none;
            background: radial-gradient(circle at top center, #132847 0%, #091322 65%, #050b14 100%);
        }

        .bg-media-wrapper video {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            opacity: 0.9;
        }

        .bg-overlay {
            position: fixed;
            inset: 0;
            width: 100vw;
            height: 100vh;
            pointer-events: none;
            background: linear-gradient(
                180deg,
                rgba(11, 24, 43, 0.18) 0%,
                rgba(9, 19, 34, 0.24) 50%,
                rgba(6, 13, 24, 0.35) 100%
            );
            z-index: 1;
        }

        .bg-aurora {
            position: fixed;
            inset: -10%;
            z-index: 2;
            pointer-events: none;
            background:
                radial-gradient(circle at 20% 25%, rgba(29, 155, 240, 0.14), transparent 42%),
                radial-gradient(circle at 80% 75%, rgba(56, 189, 248, 0.12), transparent 45%);
            animation: auroraDrift 10s ease-in-out infinite;
        }

        .video-now-playing {
            position: fixed;
            left: 16px;
            bottom: 14px;
            z-index: 4;
            display: none;
            align-items: center;
            gap: 8px;
            padding: 6px 12px;
            border-radius: 999px;
            background: rgba(9, 19, 34, 0.78);
            border: 1px solid rgba(56, 189, 248, 0.35);
            color: #cbd5e1;
            font-size: 11px;
            letter-spacing: 0.4px;
            pointer-events: none;
        }

        .video-now-playing.visible {
            display: inline-flex;
        }

        .video-now-playing i {
            color: #38bdf8;
        }

        /* ================= HEADER UTAMA ================= */
        .main-container {
            position: relative;
            z-index: 3;
            width: 100%;
            max-width: 1480px;
            margin: 0 auto;
            padding: 30px 32px 22px;
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .header-banner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
            margin-bottom: 24px;
            animation: fadeDownIn 0.8s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        .header-logo-left,
        .header-logo-right {
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            background: transparent;
        }

        .header-logo-left img {
            height: 98px;
            width: auto;
            object-fit: contain;
            animation: logoPulseGlow 4.5s ease-in-out infinite;
        }

        .header-logo-right img {
            height: 110px;
            width: auto;
            object-fit: contain;
            animation: logoPulseGlow 4.5s ease-in-out 1.2s infinite;
        }

        .header-title-group {
            text-align: center;
            flex: 1;
        }

        .header-title-group h1 {
            font-family: 'Orbitron', sans-serif;
            font-size: 34px;
            font-weight: 800;
            letter-spacing: 1.8px;
            color: #ffffff;
            text-shadow: 0 0 18px rgba(56, 189, 248, 0.65);
            margin-bottom: 7px;
        }

        .header-title-group p {
            font-family: 'Orbitron', sans-serif;
            font-size: 15px;
            font-weight: 700;
            letter-spacing: 2px;
            color: #e2e8f0;
        }

        .title-divider {
            width: 68%;
            max-width: 620px;
            height: 2px;
            margin: 14px auto 0;
            background: linear-gradient(90deg, transparent, #38bdf8, #ffffff, #38bdf8, transparent);
            background-size: 200% auto;
            box-shadow: 0 0 10px rgba(56, 189, 248, 0.8);
            animation: dividerShimmer 3.5s linear infinite;
        }

        /* ================= SEARCH BAR ================= */
        .search-wrapper {
            display: flex;
            justify-content: center;
            margin-bottom: 28px;
            animation: fadeDownIn 0.85s cubic-bezier(0.22, 1, 0.36, 1) 0.15s both;
        }

        .search-box {
            position: relative;
            width: 100%;
            max-width: 600px;
        }

        .search-box i {
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 15px;
            transition: color 0.25s ease, transform 0.25s ease;
        }

        .search-box:focus-within i {
            color: #38bdf8;
            transform: translateY(-50%) scale(1.12);
        }

        .search-input {
            width: 100%;
            height: 46px;
            background: rgba(15, 29, 51, 0.62);
            border: 1px solid rgba(56, 189, 248, 0.45);
            border-radius: 999px;
            padding: 0 24px 0 48px;
            color: #ffffff;
            font-size: 14.5px;
            transition: all 0.3s ease;
            box-shadow: inset 0 2px 6px rgba(0, 0, 0, 0.3);
        }

        .search-input::placeholder {
            color: #94a3b8;
            font-style: italic;
        }

        .search-input:focus {
            outline: none;
            border-color: #38bdf8;
            background: rgba(18, 38, 66, 0.85);
            box-shadow: 0 0 22px rgba(56, 189, 248, 0.45);
            transform: scale(1.015);
        }

        /* ================= PANEL UTAMA BORDER NEON HALUS ================= */
        .apps-panel {
            position: relative;
            overflow: hidden;
            border-radius: 24px;
            border: 1.5px solid rgba(56, 189, 248, 0.55);
            background: linear-gradient(
                180deg,
                rgba(11, 26, 48, 0.42) 0%,
                rgba(8, 19, 36, 0.48) 100%
            );
            backdrop-filter: blur(2px);
            -webkit-backdrop-filter: blur(2px);
            box-shadow:
                0 0 24px rgba(29, 155, 240, 0.22),
                inset 0 0 18px rgba(56, 189, 248, 0.12);
            animation: fadeUpScale 0.85s cubic-bezier(0.22, 1, 0.36, 1) 0.25s both;
        }

        .apps-grid {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 30px 24px;
            padding: 34px;
            position: relative;
            z-index: 1;
        }

        /* ================= ITEM IKON BEBAS TANPA KOTAK ================= */
        .app-card {
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            text-decoration: none;
            color: #ffffff;
            flex: 0 1 calc(20% - 24px);
            min-width: 190px;
            max-width: 250px;
            padding: 10px 8px;
            background: transparent;
            border: none;
            box-shadow: none;
            transition: transform 0.35s cubic-bezier(0.34, 1.56, 0.64, 1);
            animation: fadeUpScale 0.65s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        .app-card:nth-child(1)  { animation-delay: 0.15s; }
        .app-card:nth-child(2)  { animation-delay: 0.20s; }
        .app-card:nth-child(3)  { animation-delay: 0.25s; }
        .app-card:nth-child(4)  { animation-delay: 0.30s; }
        .app-card:nth-child(5)  { animation-delay: 0.35s; }
        .app-card:nth-child(6)  { animation-delay: 0.40s; }
        .app-card:nth-child(7)  { animation-delay: 0.45s; }
        .app-card:nth-child(8)  { animation-delay: 0.50s; }
        .app-card:nth-child(9)  { animation-delay: 0.55s; }
        .app-card:nth-child(10) { animation-delay: 0.60s; }
        .app-card:nth-child(11) { animation-delay: 0.65s; }
        .app-card:nth-child(12) { animation-delay: 0.70s; }

        .app-card:hover {
            transform: translateY(-8px);
            background: transparent;
            border: none;
            box-shadow: none;
        }

        .app-card:active {
            transform: translateY(-2px) scale(0.96);
        }

        .app-icon-box {
            position: relative;
            width: 102px;
            height: 102px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 14px;
            background: transparent;
            border: none;
            box-shadow: none;
            overflow: visible;
            padding: 0;
            transition: transform 0.35s cubic-bezier(0.34, 1.56, 0.64, 1), filter 0.3s ease;
            animation: iconFloat 4.2s ease-in-out infinite;
        }

        .app-card:nth-child(even) .app-icon-box {
            animation-delay: 1.4s;
        }
        .app-card:nth-child(3n) .app-icon-box {
            animation-delay: 2.6s;
        }

        .app-icon-box::after {
            content: '';
            position: absolute;
            inset: 6px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(56, 189, 248, 0.35) 0%, transparent 70%);
            opacity: 0;
            transform: scale(0.7);
            transition: opacity 0.3s ease, transform 0.35s ease;
            z-index: -1;
        }

        .app-card:hover .app-icon-box {
            animation-play-state: paused;
            transform: scale(1.12);
            filter: drop-shadow(0 6px 16px rgba(56, 189, 248, 0.65));
        }

        .app-card:hover .app-icon-box::after {
            opacity: 1;
            transform: scale(1.25);
        }

        .app-icon-box img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            filter: drop-shadow(0 3px 8px rgba(0, 0, 0, 0.5));
        }

        .app-title {
            font-size: 12.5px;
            font-weight: 700;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            line-height: 1.35;
            color: #f8fafc;
            text-shadow: 0 2px 6px rgba(0, 0, 0, 0.75);
            transition: color 0.25s ease, text-shadow 0.25s ease;
        }

        .app-card:hover .app-title {
            color: #ffffff;
            text-shadow: 0 0 12px rgba(56, 189, 248, 0.85);
        }

        .app-subtitle {
            font-size: 10.5px;
            color: #38bdf8;
            margin-top: 3px;
            font-weight: 600;
            text-shadow: 0 1px 4px rgba(0, 0, 0, 0.7);
            transition: color 0.25s ease, letter-spacing 0.25s ease;
        }

        .app-card:hover .app-subtitle {
            color: #7dd3fc;
            letter-spacing: 0.6px;
        }

        .empty-state {
            display: none;
            position: relative;
            z-index: 1;
            text-align: center;
            padding: 30px;
            color: #94a3b8;
            font-size: 14px;
            animation: fadeUpScale 0.35s ease both;
        }

        /* ================= FOOTER ================= */
        .footer-bar {
            position: relative;
            z-index: 3;
            text-align: center;
            padding: 16px 20px 22px;
            font-size: 13px;
            color: #cbd5e1;
            letter-spacing: 0.4px;
        }

        /* ================= RESPONSIF ================= */
        @media (max-height: 860px) and (min-width: 992px) {
            .main-container {
                padding: 14px 24px 10px;
            }
            .header-banner {
                margin-bottom: 14px;
            }
            .header-logo-left img {
                height: 78px;
            }
            .header-logo-right img {
                height: 86px;
            }
            .header-title-group h1 {
                font-size: 29px;
            }
            .header-title-group p {
                font-size: 13.5px;
            }
            .title-divider {
                margin-top: 10px;
            }
            .search-wrapper {
                margin-bottom: 16px;
            }
            .search-box {
                max-width: 540px;
            }
            .search-input {
                height: 40px;
                font-size: 13.5px;
            }
            .apps-grid {
                gap: 16px 20px;
                padding: 20px 24px;
            }
            .app-icon-box {
                width: 84px;
                height: 84px;
                margin-bottom: 8px;
            }
            .app-title {
                font-size: 11.5px;
            }
            .app-subtitle {
                font-size: 10px;
            }
            .footer-bar {
                padding: 8px 20px 12px;
            }
        }

        @media (max-width: 991px) {
            .apps-grid {
                gap: 26px 20px;
                padding: 28px 24px;
            }
            .app-card {
                flex: 0 1 calc(33.333% - 20px);
                min-width: 170px;
            }
            .app-icon-box {
                width: 94px;
                height: 94px;
            }
            .header-title-group h1 {
                font-size: 23px;
            }
            .header-title-group p {
                font-size: 13px;
            }
            .header-logo-left img {
                height: 74px;
            }
            .header-logo-right img {
                height: 82px;
            }
        }

        @media (max-width: 640px) {
            .main-container {
                padding: 20px 16px 16px;
            }
            .header-banner {
                flex-direction: column;
                gap: 12px;
                margin-bottom: 20px;
            }
            .header-logo-left img {
                height: 66px;
            }
            .header-logo-right img {
                height: 72px;
            }
            .header-title-group h1 {
                font-size: 18px;
                letter-spacing: 1.2px;
            }
            .header-title-group p {
                font-size: 11.5px;
                letter-spacing: 1.4px;
            }
            .search-wrapper {
                margin-bottom: 24px;
            }
            .search-input {
                height: 42px;
                font-size: 13px;
                padding: 0 18px 0 42px;
            }
            .search-box i {
                left: 16px;
                font-size: 13px;
            }
            .apps-grid {
                gap: 22px 14px;
                padding: 24px 16px;
            }
            .app-card {
                flex: 0 1 calc(50% - 14px);
                min-width: 125px;
                max-width: none;
                padding: 6px 4px;
            }
            .app-icon-box {
                width: 84px;
                height: 84px;
                margin-bottom: 12px;
            }
            .app-title {
                font-size: 11.5px;
            }
            .app-subtitle {
                font-size: 9.5px;
            }
        }
    </style>
</head>
<body>

    <!-- BACKGROUND VIDEO & AURORA GLOW -->
    <div class="bg-media-wrapper">
        <video id="bgVideo" autoplay muted loop playsinline preload="metadata">
            <source src="{{ asset('video/PROFIL PURWOREJO.mp4') }}" type="video/mp4" data-label="PROFIL PURWOREJO">
            <source src="{{ asset('video/purworejo.mp4') }}" type="video/mp4" data-label="PROFIL PURWOREJO">
        </video>
    </div>
    <div class="bg-overlay"></div>
    <div class="bg-aurora"></div>

    <div id="videoNowPlaying" class="video-now-playing">
        <i class="fa-solid fa-film"></i>
        <span>PROFIL PURWOREJO</span>
    </div>

    <!-- KONTEN UTAMA -->
    <main class="main-container">
        <!-- HEADER BANNER -->
        <header class="header-banner">
            <div class="header-logo-left">
                <img id="logoPwj" src="{{ asset('images/PWJ.jpg') }}" alt="Logo Kabupaten Purworejo">
            </div>

            <div class="header-title-group">
                <h1>SELAMAT DATANG DI PROMOTOR</h1>
                <p>(PURWOREJO DALAM MONITOR)</p>
                <div class="title-divider"></div>
            </div>

            <div class="header-logo-right">
                <img id="logoPromotor" src="{{ asset('images/PROMOTOR.jpg') }}" alt="Logo Promotor Purworejo Dalam Monitor">
            </div>
        </header>

        <!-- SEARCH BAR -->
        <div class="search-wrapper">
            <div class="search-box">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" id="searchInput" class="search-input" placeholder="Cari layanan atau aplikasi...">
            </div>
        </div>

        <!-- PANEL DAFTAR APLIKASI / MODUL -->
        <section class="apps-panel">
            <div class="apps-grid" id="appsGrid">

                <!-- 1. DATA KEUANGAN DAERAH -->
                <a href="{{ route('webpromotor.keuangan.index') }}" class="app-card" data-name="data keuangan daerah simral siskeudes simda anggaran">
                    <div class="app-icon-box">
                        <img class="remove-white-bg" src="{{ asset('images/Datakeuangandaerah.jpg') }}" alt="Logo Data Keuangan Daerah">
                    </div>
                    <div class="app-title">DATA KEUANGAN DAERAH</div>
                    <div class="app-subtitle">SISKEUDES &amp; SIMD@</div>
                </a>

                <!-- 2. STATISTIK (SATU DATA PURWOREJO) -->
                <a href="{{ route('webpromotor.statistik.index') }}" class="app-card" data-name="statistik satu data purworejo">
                    <div class="app-icon-box">
                        <img class="remove-white-bg" src="{{ asset('images/satudata.png') }}" alt="Logo Satu Data Purworejo">
                    </div>
                    <div class="app-title">STATISTIK</div>
                    <div class="app-subtitle">SATU DATA PURWOREJO</div>
                </a>

                <!-- 3. DATA BARANG DAN JASA (LPSE) -->
                <a href="{{ route('webpromotor.barang-jasa.index') }}" class="app-card" data-name="data barang dan jasa lpse pengadaan">
                    <div class="app-icon-box">
                        <img class="remove-white-bg" src="{{ asset('images/LPSE.jpg') }}" alt="Logo LPSE">
                    </div>
                    <div class="app-title">DATA BARANG DAN JASA</div>
                    <div class="app-subtitle">LPSE</div>
                </a>

                <!-- 4. PENGADUAN -->
                <a href="{{ route('webpromotor.pengaduan.index') }}" class="app-card" data-name="pengaduan masyarakat lapor porjo">
                    <div class="app-icon-box">
                        <img class="remove-white-bg" src="{{ asset('images/Pengaduan.jpg') }}" alt="Logo Pengaduan">
                    </div>
                    <div class="app-title">PENGADUAN</div>
                    <div class="app-subtitle">LAYANAN ADUAN</div>
                </a>

                <!-- 5. DATA LAYANAN PERIJINAN (SI IDA) -->
                <a href="{{ route('webpromotor.perijinan.index') }}" class="app-card" data-name="data layanan perijinan si ida izin daring">
                    <div class="app-icon-box">
                        <img class="remove-white-bg" src="{{ asset('images/Si Ida.jpg') }}" alt="Logo Si Ida">
                    </div>
                    <div class="app-title">DATA LAYANAN PERIJINAN</div>
                    <div class="app-subtitle">SI IDA</div>
                </a>

                <!-- 6. SURAT ELEKTRONIK (TNDE) -->
                <a href="{{ route('webpromotor.surat-elektronik.index') }}" class="app-card" data-name="surat elektronik tnde persuratan">
                    <div class="app-icon-box">
                        <img src="{{ asset('images/suratelektronik.png') }}" alt="Logo Surat Elektronik">
                    </div>
                    <div class="app-title">SURAT ELEKTRONIK</div>
                    <div class="app-subtitle">E-OFFICE / TNDE</div>
                </a>

                <!-- 7. JDIHN -->
                <a href="{{ route('webpromotor.jdihn.index') }}" class="app-card" data-name="jdihn jaringan dokumentasi informasi hukum">
                    <div class="app-icon-box">
                        <img class="remove-white-bg" src="{{ asset('images/JDIHN.jpg') }}" alt="Logo JDIHN">
                    </div>
                    <div class="app-title">JDIHN</div>
                    <div class="app-subtitle">DOKUMENTASI HUKUM</div>
                </a>

                <!-- 8. KEPEGAWAIAN (SIMPEG) -->
                <a href="{{ route('webpromotor.kepegawaian.index') }}" class="app-card" data-name="kepegawaian simpeg kab purworejo asn">
                    <div class="app-icon-box">
                        <img class="remove-white-bg" src="{{ asset('images/SIMPEG.jpg') }}" alt="Logo SIMPEG">
                    </div>
                    <div class="app-title">KEPEGAWAIAN</div>
                    <div class="app-subtitle">SIMPEG</div>
                </a>

                <!-- 9. LAYANAN KEPENDUDUKAN (DISDUKCAPIL) -->
                <a href="{{ route('webpromotor.kependudukan.index') }}" class="app-card" data-name="layanan kependudukan disdukcapil ktp kk">
                    <div class="app-icon-box">
                        <img class="remove-white-bg" src="{{ asset('images/DISDUKCAPIL.jpg') }}" alt="Logo Disdukcapil">
                    </div>
                    <div class="app-title">LAYANAN KEPENDUDUKAN</div>
                    <div class="app-subtitle">DISDUKCAPIL</div>
                </a>

                <!-- 10. PPDB ONLINE -->
                <a href="{{ route('webpromotor.ppdb.index') }}" class="app-card" data-name="ppdb online pendidikan sekolah">
                    <div class="app-icon-box">
                        <img class="remove-white-bg" src="{{ asset('images/PPDB.jpg') }}" alt="Logo PPDB Online">
                    </div>
                    <div class="app-title">PPDB ONLINE</div>
                    <div class="app-subtitle">DINDIKBUD</div>
                </a>

                <!-- 11. HARGA KOMODITAS (SIHATI) -->
                <a href="{{ route('webpromotor.harga-komoditas.index') }}" class="app-card" data-name="harga komoditas sihati pangan pasar">
                    <div class="app-icon-box">
                        <img class="remove-white-bg" src="{{ asset('images/SiHati.jpg') }}" alt="Logo SiHaTi">
                    </div>
                    <div class="app-title">HARGA KOMODITAS</div>
                    <div class="app-subtitle">SIHATI</div>
                </a>

                <!-- 12. REALISASI ANGGARAN -->
                <a href="{{ route('webpromotor.realisasi-anggaran.index') }}" class="app-card" data-name="realisasi anggaran apbd keuangan">
                    <div class="app-icon-box">
                        <img class="remove-white-bg" src="{{ asset('images/realisasi-anggaran.jpg') }}" alt="Logo Realisasi Anggaran">
                    </div>
                    <div class="app-title">REALISASI ANGGARAN</div>
                    <div class="app-subtitle">MONITORING APBD</div>
                </a>

            </div>

            <div class="empty-state" id="emptyState">
                <i class="fa-regular fa-folder-open" style="font-size: 28px; margin-bottom: 8px; display: block;"></i>
                Layanan atau aplikasi yang Anda cari tidak ditemukan.
            </div>
        </section>
    </main>

    <!-- FOOTER -->
    <footer class="footer-bar">
        Kabupaten Purworejo &copy; 2026
    </footer>

    <!-- SCRIPT PENGHAPUS BACKGROUND HITAM/PUTIH & LIVE SEARCH -->
    <script>
        // Kontrol video latar & tampilkan indikator judul saat video aktif
        const bgVideo = document.getElementById('bgVideo');
        const videoNowPlaying = document.getElementById('videoNowPlaying');

        if (bgVideo) {
            bgVideo.muted = true;

            const tryPlayVideo = () => {
                bgVideo.play().catch(() => {});
            };

            bgVideo.addEventListener('canplay', () => {
                tryPlayVideo();
            });

            bgVideo.addEventListener('playing', () => {
                if (videoNowPlaying) {
                    videoNowPlaying.classList.add('visible');
                }
            });

            bgVideo.addEventListener('error', () => {
                if (videoNowPlaying) {
                    videoNowPlaying.classList.remove('visible');
                }
            });

            document.addEventListener('click', () => {
                if (bgVideo.paused) {
                    tryPlayVideo();
                }
            }, { once: true });
        }

        // 1. Hapus background hitam pada logo header (PWJ & PROMOTOR)
        function removeBlackBackground(imgId) {
            const img = document.getElementById(imgId);
            if (!img) return;

            const processImage = () => {
                try {
                    if (!img.naturalWidth || !img.naturalHeight) return;
                    const canvas = document.createElement('canvas');
                    const ctx = canvas.getContext('2d');
                    canvas.width = img.naturalWidth;
                    canvas.height = img.naturalHeight;

                    ctx.drawImage(img, 0, 0);
                    const imgData = ctx.getImageData(0, 0, canvas.width, canvas.height);
                    const data = imgData.data;

                    for (let i = 0; i < data.length; i += 4) {
                        const maxVal = Math.max(data[i], data[i + 1], data[i + 2]);
                        if (maxVal < 35) {
                            data[i + 3] = 0;
                        } else if (maxVal < 85) {
                            data[i + 3] = Math.round(((maxVal - 35) / 50) * 255);
                        }
                    }

                    ctx.putImageData(imgData, 0, 0);
                    img.src = canvas.toDataURL('image/png');
                } catch (err) {
                    // Biarkan gambar tampil normal bila canvas diblokir
                }
            };

            if (img.complete) processImage();
            else img.addEventListener('load', processImage, { once: true });
        }

        // 2. Hapus background putih luar & rongga dalam pada logo terbuka
        function removeWhiteOuterBackground(img) {
            const processImage = () => {
                try {
                    const w = img.naturalWidth;
                    const h = img.naturalHeight;
                    if (!w || !h) return;

                    const canvas = document.createElement('canvas');
                    const ctx = canvas.getContext('2d');
                    canvas.width = w;
                    canvas.height = h;
                    ctx.drawImage(img, 0, 0);

                    const imgData = ctx.getImageData(0, 0, w, h);
                    const data = imgData.data;
                    const src = (img.getAttribute('src') || '').toLowerCase();

                    const clearAllWhite = src.includes('jdihn') ||
                                          src.includes('anggaran') ||
                                          src.includes('lpse') ||
                                          src.includes('si%20ida') ||
                                          src.includes('si ida') ||
                                          src.includes('datakeuangandaerah') ||
                                          src.includes('satudata');

                    if (clearAllWhite) {
                        const isSatuData = src.includes('satudata');
                        for (let i = 0; i < data.length; i += 4) {
                            const r = data[i], g = data[i + 1], b = data[i + 2];
                            const minVal = Math.min(r, g, b);
                            const maxVal = Math.max(r, g, b);

                            if (minVal > 235) {
                                data[i + 3] = 0;
                            } else if (minVal > 205) {
                                data[i + 3] = Math.round(((235 - minVal) / 30) * 255);
                            } else if (isSatuData && maxVal < 60) {
                                data[i] = 248;
                                data[i + 1] = 250;
                                data[i + 2] = 252;
                            }
                        }
                    } else {
                        const visited = new Uint8Array(w * h);
                        const queue = new Int32Array(w * h);
                        let head = 0, tail = 0;

                        const isNearWhite = (idx) => {
                            const p = idx * 4;
                            return data[p] > 232 && data[p + 1] > 232 && data[p + 2] > 232;
                        };

                        for (let x = 0; x < w; x++) {
                            const top = x, bottom = (h - 1) * w + x;
                            if (isNearWhite(top) && !visited[top]) { visited[top] = 1; queue[tail++] = top; }
                            if (isNearWhite(bottom) && !visited[bottom]) { visited[bottom] = 1; queue[tail++] = bottom; }
                        }
                        for (let y = 0; y < h; y++) {
                            const left = y * w, right = y * w + (w - 1);
                            if (isNearWhite(left) && !visited[left]) { visited[left] = 1; queue[tail++] = left; }
                            if (isNearWhite(right) && !visited[right]) { visited[right] = 1; queue[tail++] = right; }
                        }

                        while (head < tail) {
                            const curr = queue[head++];
                            data[curr * 4 + 3] = 0;
                            const cx = curr % w, cy = (curr - cx) / w;

                            if (cx > 0 && !visited[curr - 1] && isNearWhite(curr - 1)) { visited[curr - 1] = 1; queue[tail++] = curr - 1; }
                            if (cx < w - 1 && !visited[curr + 1] && isNearWhite(curr + 1)) { visited[curr + 1] = 1; queue[tail++] = curr + 1; }
                            if (cy > 0 && !visited[curr - w] && isNearWhite(curr - w)) { visited[curr - w] = 1; queue[tail++] = curr - w; }
                            if (cy < h - 1 && !visited[curr + w] && isNearWhite(curr + w)) { visited[curr + w] = 1; queue[tail++] = curr + w; }
                        }
                    }

                    let minX = w, minY = h, maxX = 0, maxY = 0;
                    for (let y = 0; y < h; y++) {
                        for (let x = 0; x < w; x++) {
                            if (data[(y * w + x) * 4 + 3] > 20) {
                                if (x < minX) minX = x;
                                if (x > maxX) maxX = x;
                                if (y < minY) minY = y;
                                if (y > maxY) maxY = y;
                            }
                        }
                    }

                    ctx.putImageData(imgData, 0, 0);

                    if (maxX > minX && maxY > minY) {
                        const cropW = maxX - minX + 1;
                        const cropH = maxY - minY + 1;
                        const cropCanvas = document.createElement('canvas');
                        cropCanvas.width = cropW;
                        cropCanvas.height = cropH;
                        cropCanvas.getContext('2d').drawImage(canvas, minX, minY, cropW, cropH, 0, 0, cropW, cropH);
                        img.src = cropCanvas.toDataURL('image/png');
                    } else {
                        img.src = canvas.toDataURL('image/png');
                    }
                } catch (err) {
                    // Biarkan gambar tampil normal bila canvas diblokir
                }
            };

            if (img.complete) processImage();
            else img.addEventListener('load', processImage, { once: true });
        }

        window.addEventListener('DOMContentLoaded', () => {
            removeBlackBackground('logoPwj');
            removeBlackBackground('logoPromotor');
            document.querySelectorAll('.remove-white-bg').forEach(removeWhiteOuterBackground);
        });

        // 3. Live Search Modul
        const searchInput = document.getElementById('searchInput');
        const appCards = document.querySelectorAll('.app-card');
        const emptyState = document.getElementById('emptyState');

        searchInput.addEventListener('input', function () {
            const keyword = this.value.toLowerCase().trim();
            let visibleCount = 0;

            appCards.forEach(card => {
                const name = card.getAttribute('data-name') || '';
                const title = card.querySelector('.app-title').textContent.toLowerCase();

                if (name.includes(keyword) || title.includes(keyword)) {
                    card.style.display = 'flex';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });

            emptyState.style.display = visibleCount === 0 ? 'block' : 'none';
        });
    </script>

</body>
</html>