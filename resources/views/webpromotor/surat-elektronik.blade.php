<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Elektronik - Dashboard E-Government</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f3f5f9;
            color: #1e293b;
            display: flex;
            min-height: 100vh;
        }

        /* ================= SIDEBAR KIRI ================= */
        .sidebar {
            width: 256px;
            background: #ffffff;
            border-right: 1px solid #cbd5e1;
            box-shadow: 2px 0 12px rgba(15, 23, 42, 0.04);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            z-index: 50;
            transition: transform 0.3s ease;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        .sidebar.collapsed {
            transform: translateX(-256px);
        }

        .sidebar-header {
            height: 64px;
            padding: 0 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid #e2e8f0;
            background: #ffffff;
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }

        .sidebar-brand img {
            height: 38px;
            width: auto;
            object-fit: contain;
            image-rendering: -webkit-optimize-contrast;
        }

        .btn-close-sidebar {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            color: #2563eb;
            font-size: 16px;
            cursor: pointer;
            padding: 5px 9px;
            border-radius: 8px;
            transition: all 0.2s ease;
        }

        .btn-close-sidebar:hover {
            background: #eff6ff;
            border-color: #93c5fd;
            color: #1d4ed8;
        }

        .sidebar-section-title {
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.9px;
            color: #64748b;
            padding: 18px 20px 8px;
            text-transform: uppercase;
        }

        .sidebar-menu {
            list-style: none;
            padding: 0 12px 24px;
            overflow-y: auto;
            flex: 1;
        }

        .sidebar-menu li {
            margin-bottom: 5px;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10.5px 14px;
            border-radius: 9px;
            text-decoration: none;
            font-size: 12.5px;
            font-weight: 600;
            color: #1e293b;
            border: 1px solid transparent;
            transition: all 0.18s ease;
        }

        .sidebar-menu a i {
            width: 18px;
            text-align: center;
            font-size: 13.5px;
            color: #334155;
            flex-shrink: 0;
        }

        .sidebar-menu a:hover {
            background: #f1f5f9;
            border-color: #e2e8f0;
            color: #0f172a;
        }

        .sidebar-menu a:hover i {
            color: #1d4ed8;
        }

        .sidebar-menu a.active {
            background: #e0e7ff;
            border-color: #c7d2fe;
            color: #1d4ed8;
            font-weight: 700;
            box-shadow: 0 1px 3px rgba(29, 78, 216, 0.08);
        }

        .sidebar-menu a.active i {
            color: #1d4ed8;
        }

        /* ================= KONTEN KANAN ================= */
        .main-wrapper {
            flex: 1;
            margin-left: 250px;
            display: flex;
            flex-direction: column;
            min-width: 0;
            transition: margin-left 0.3s ease;
        }

        .main-wrapper.expanded {
            margin-left: 0;
        }

        /* TOPBAR */
        .topbar {
            height: 64px;
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            padding: 0 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 40;
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .btn-toggle-sidebar {
            display: none;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 7px 11px;
            color: #334155;
            cursor: pointer;
        }

        .btn-toggle-sidebar.visible {
            display: inline-flex;
        }

        .btn-back-menu {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 8px 16px;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 500;
            color: #334155;
            text-decoration: none;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
            transition: all 0.2s ease;
        }
        .btn-back-menu:hover {
            background: #f8fafc;
            border-color: #94a3b8;
            color: #1e293b;
        }

        /* ================= PROFIL & DROPDOWN LOGOUT ================= */
        .user-dropdown {
            position: relative;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 6px 10px;
            border-radius: 10px;
            cursor: pointer;
            user-select: none;
            transition: background-color 0.2s ease;
        }

        .user-profile:hover {
            background-color: #f1f5f9;
        }

        .user-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: #d1d5db;
            color: #9ca3af;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
        }

        .user-info {
            line-height: 1.25;
        }

        .user-name {
            font-size: 13px;
            font-weight: 700;
            color: #1e293b;
        }

        .user-role {
            font-size: 11px;
            color: #64748b;
        }

        .profile-dropdown-menu {
            position: absolute;
            top: calc(100% + 8px);
            right: 0;
            min-width: 170px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.12);
            padding: 6px;
            display: none;
            z-index: 60;
        }

        .profile-dropdown-menu.show {
            display: block;
            animation: dropdownFadeIn 0.18s ease-out;
        }

        @keyframes dropdownFadeIn {
            from { opacity: 0; transform: translateY(-6px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .dropdown-logout-btn {
            width: 100%;
            background: transparent;
            border: none;
            border-radius: 7px;
            padding: 9px 12px;
            font-size: 13px;
            font-weight: 600;
            color: #dc2626;
            display: flex;
            align-items: center;
            gap: 9px;
            cursor: pointer;
            text-align: left;
            transition: background-color 0.2s ease;
        }

        .dropdown-logout-btn:hover {
            background-color: #fef2f2;
        }

        /* ================= AREA SURAT ELEKTRONIK ================= */
        .content-area {
            padding: 24px 28px 24px;
            flex: 1;
        }

        .page-header {
            display: flex;
            align-items: center;
            gap: 16px;
            margin-bottom: 24px;
        }

        .page-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 5px;
            overflow: hidden;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.04);
            color: #0284c7;
            font-size: 18px;
            flex-shrink: 0;
        }

        .page-icon img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            display: block;
        }

        .page-title-box h1 {
            font-size: 16.5px;
            font-weight: 600;
            color: #334155;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .page-title-box p {
            font-size: 12.5px;
            color: #64748b;
            margin-top: 2px;
        }

        .surat-stack {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .surat-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 18px 20px 18px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
        }

        .surat-card-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 12px;
        }

        .surat-card-title {
            font-size: 12px;
            font-weight: 700;
            color: #334155;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .surat-reload-box {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 3px;
            flex-shrink: 0;
        }

        .btn-reload {
            background: #ffffff;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            padding: 5px 12px;
            font-size: 11.5px;
            font-weight: 500;
            color: #334155;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-reload:hover {
            background: #f8fafc;
            border-color: #94a3b8;
        }

        .surat-note-inline {
            font-size: 9.5px;
            color: #94a3b8;
            line-height: 1.2;
        }

        .surat-legend {
            display: flex;
            align-items: center;
            gap: 16px;
            margin-bottom: 6px;
            padding-left: 44px;
            font-size: 11px;
            font-weight: 500;
            color: #64748b;
        }

        .legend-item {
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .legend-line {
            width: 12px;
            height: 2.5px;
            border-radius: 2px;
            display: inline-block;
        }

        .legend-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            display: inline-block;
            margin-left: -3px;
        }

        .surat-chart-wrap {
            position: relative;
            height: 185px;
            margin-bottom: 14px;
        }

        .surat-caption-bar {
            background: #e5e7eb;
            border-radius: 6px;
            padding: 11px 16px;
            text-align: center;
            font-size: 11.5px;
            color: #64748b;
        }

        /* ================= HALAMAN SUREJO ================= */
        .surejo-portal-wrap {
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            overflow: hidden;
            background: #ffffff;
        }

        .surejo-hero {
            position: relative;
            min-height: 310px;
            padding: 24px 32px;
            background: linear-gradient(120deg, #1b99d6 0%, #1078b8 45%, #16a085 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .surejo-hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image:
                radial-gradient(circle at 18% 25%, rgba(255, 255, 255, 0.14) 0%, transparent 36%),
                radial-gradient(circle at 82% 72%, rgba(255, 255, 255, 0.14) 0%, transparent 40%);
            pointer-events: none;
        }

        .surejo-login-card {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 340px;
            background: rgba(15, 118, 158, 0.58);
            border: 2px dashed rgba(255, 255, 255, 0.55);
            border-radius: 10px;
            padding: 16px 20px 18px;
            text-align: center;
            color: #ffffff;
            backdrop-filter: blur(3px);
        }

        .surejo-badges {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            background: rgba(255, 255, 255, 0.94);
            color: #1e293b;
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 10px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .surejo-hero-title {
            font-size: 15px;
            font-weight: 800;
            line-height: 1.32;
            letter-spacing: 0.4px;
            text-transform: uppercase;
            margin-bottom: 6px;
        }

        .surejo-hero-sub {
            font-size: 10.5px;
            line-height: 1.4;
            color: rgba(255, 255, 255, 0.92);
            margin-bottom: 12px;
        }

        .surejo-form {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .surejo-input {
            width: 100%;
            height: 32px;
            padding: 0 11px;
            border: 1px solid #cbd5e1;
            border-radius: 4px;
            background: #ffffff;
            color: #1e293b;
            font-family: inherit;
            font-size: 11.5px;
        }

        .surejo-btn-login {
            width: 100%;
            height: 32px;
            border: none;
            border-radius: 4px;
            background: #f59e0b;
            color: #ffffff;
            font-family: inherit;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: background-color 0.2s ease;
        }

        .surejo-btn-login:hover {
            background: #d97706;
        }

        .surejo-hero-illus {
            position: absolute;
            right: 48px;
            bottom: 18px;
            z-index: 1;
            display: flex;
            align-items: flex-end;
            gap: 10px;
            pointer-events: none;
        }

        .surejo-laptop-mock {
            width: 150px;
            height: 92px;
            background: #e2e8f0;
            border: 5px solid #cbd5e1;
            border-radius: 8px 8px 0 0;
            padding: 8px;
            box-shadow: 0 10px 24px rgba(15, 23, 42, 0.22);
        }

        .surejo-doc-sheet {
            width: 100%;
            height: 100%;
            background: #ffffff;
            border-radius: 3px;
            padding: 6px;
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .surejo-doc-line {
            height: 3px;
            background: #cbd5e1;
            border-radius: 2px;
        }

        .surejo-intro-section {
            padding: 28px 32px 24px;
            background: #ffffff;
        }

        .surejo-intro-section h3 {
            font-size: 16px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 10px;
        }

        .surejo-intro-section p {
            font-size: 12.5px;
            line-height: 1.65;
            color: #475569;
            max-width: 780px;
        }

        .surejo-footer-bar {
            background: #f1f5f9;
            border-top: 1px solid #e2e8f0;
            padding: 16px 32px;
            font-size: 11px;
            line-height: 1.6;
            color: #475569;
        }

        .surejo-footer-bar strong {
            color: #1e293b;
        }

        .surejo-footer-bar a {
            color: #2563eb;
            font-weight: 700;
            text-decoration: none;
            font-size: 10px;
        }

        /* FOOTER HALAMAN */
        .page-footer {
            padding: 8px 28px 24px;
            font-size: 12px;
            color: #2563eb;
            display: flex;
            gap: 14px;
        }

        .page-footer a {
            color: #2563eb;
            text-decoration: none;
            font-weight: 500;
        }

        @media (max-width: 900px) {
            .sidebar {
                transform: translateX(-250px);
            }
            .sidebar.open {
                transform: translateX(0);
            }
            .main-wrapper {
                margin-left: 0;
            }
            .btn-toggle-sidebar {
                display: inline-flex;
            }
            .surejo-hero-illus {
                display: none;
            }
        }
    </style>
</head>
<body>

    <!-- SIDEBAR NAVIGASI -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <a href="{{ route('webpromotor.dashboard') }}" class="sidebar-brand">
                <img src="{{ asset('images/pwjsmcty.png') }}" alt="Purworejo Smart City">
            </a>
            <button class="btn-close-sidebar" id="closeSidebarBtn" title="Tutup Sidebar">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <div class="sidebar-section-title">DASHBOARDS</div>
        <ul class="sidebar-menu">
            <li>
                <a href="{{ route('webpromotor.keuangan.index') }}">
                    <i class="fa-solid fa-coins"></i>
                    <span>DATA KEUANGAN DAERAH</span>
                </a>
            </li>
            <li>
                <a href="{{ route('webpromotor.statistik.index') }}">
                    <i class="fa-solid fa-chart-column"></i>
                    <span>STATISTIK</span>
                </a>
            </li>
            <li>
                <a href="{{ route('webpromotor.barang-jasa.index') }}">
                    <i class="fa-solid fa-boxes-stacked"></i>
                    <span>DATA BARANG DAN JASA</span>
                </a>
            </li>
            <li>
                <a href="{{ route('webpromotor.pengaduan.index') }}">
                    <i class="fa-solid fa-headset"></i>
                    <span>PENGADUAN</span>
                </a>
            </li>
            <li>
                <a href="{{ route('webpromotor.perijinan.index') }}">
                    <i class="fa-solid fa-file-signature"></i>
                    <span>DATA LAYANAN PERIJINAN</span>
                </a>
            </li>
            <li>
                <a href="{{ route('webpromotor.surat-elektronik.index') }}" class="active">
                    <i class="fa-solid fa-envelope-open-text"></i>
                    <span>SURAT ELEKTRONIK</span>
                </a>
            </li>
            <li>
                <a href="{{ route('webpromotor.jdihn.index') }}">
                    <i class="fa-solid fa-scale-balanced"></i>
                    <span>JDIHN</span>
                </a>
            </li>
            <li>
                <a href="{{ route('webpromotor.kepegawaian.index') }}">
                    <i class="fa-solid fa-users-gear"></i>
                    <span>KEPEGAWAIAN</span>
                </a>
            </li>
            <li>
                <a href="{{ route('webpromotor.kependudukan.index') }}">
                    <i class="fa-solid fa-id-card"></i>
                    <span>Layanan Kependudukan</span>
                </a>
            </li>
            <li>
                <a href="{{ route('webpromotor.ppdb.index') }}">
                    <i class="fa-solid fa-graduation-cap"></i>
                    <span>PPDB Online</span>
                </a>
            </li>
            <li>
                <a href="{{ route('webpromotor.harga-komoditas.index') }}">
                    <i class="fa-solid fa-tags"></i>
                    <span>Harga Komoditas</span>
                </a>
            </li>
            <li>
                <a href="{{ route('webpromotor.realisasi-anggaran.index') }}">
                    <i class="fa-solid fa-chart-pie"></i>
                    <span>Realisasi Anggaran</span>
                </a>
            </li>
        </ul>
    </aside>

    <!-- MAIN CONTENT -->
    <div class="main-wrapper" id="mainWrapper">
        <!-- TOPBAR -->
        <header class="topbar">
            <div class="topbar-left">
                <button class="btn-toggle-sidebar" id="openSidebarBtn" title="Buka Sidebar">
                    <i class="fa-solid fa-bars"></i>
                </button>
                <a href="{{ route('webpromotor.dashboard') }}" class="btn-back-menu">
                    <i class="fa-solid fa-arrow-left"></i>
                    <span>Kembali Ke Menu Utama</span>
                </a>
            </div>

            <div class="user-dropdown" id="userDropdown">
                <div class="user-profile" id="userProfileBtn">
                    <div class="user-avatar">
                        <i class="fa-solid fa-user"></i>
                    </div>
                    <div class="user-info">
                        <div class="user-name">{{ Auth::user()->name ?? Auth::user()->nama ?? Auth::user()->username ?? 'khari' }}</div>
                        <div class="user-role">Pengguna dashboard</div>
                    </div>
                </div>

                <div class="profile-dropdown-menu" id="profileDropdownMenu">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="dropdown-logout-btn">
                            <i class="fa-solid fa-right-from-bracket"></i>
                            <span>Logout</span>
                        </button>
                    </form>
                </div>
            </div>
        </header>

        <!-- AREA SURAT ELEKTRONIK -->
        <main class="content-area">
            <div class="page-header">
                <div class="page-icon">
                    <img src="{{ asset('images/suratelektronik.png') }}" onerror="this.style.display='none'; this.parentElement.innerHTML='<i class=\'fa-solid fa-envelope-open-text\'></i>';" alt="Surat Elektronik">
                </div>
                <div class="page-title-box">
                    <h1>SURAT ELEKTRONIK</h1>
                    <p>Dashboard E-Government</p>
                </div>
            </div>

            <div class="surat-stack">
                <!-- 1. TOTAL SURAT MASUK MENGGUNAKAN APLIKASI TNDE -->
                <section class="surat-card">
                    <div class="surat-card-header">
                        <div class="surat-card-title">TOTAL SURAT MASUK MENGGUNAKAN APLIKASI TNDE</div>
                        <div class="surat-reload-box">
                            <button type="button" class="btn-reload" onclick="reloadSuratChart('chart-surat-masuk-tnde')">Muat Ulang</button>
                            <span class="surat-note-inline">*data ilustrasi</span>
                        </div>
                    </div>
                    <div class="surat-legend">
                        <span class="legend-item">
                            <span class="legend-line" style="background:#06b6d4;"></span>
                            <span class="legend-dot" style="background:#06b6d4;"></span>
                            <span>2025</span>
                        </span>
                        <span class="legend-item">
                            <span class="legend-line" style="background:#f59e0b;"></span>
                            <span class="legend-dot" style="background:#f59e0b;"></span>
                            <span>2026</span>
                        </span>
                    </div>
                    <div class="surat-chart-wrap">
                        <canvas id="chart-surat-masuk-tnde"></canvas>
                    </div>
                    <div class="surat-caption-bar">Grafik jumlah total surat masuk menggunakan aplikasi TNDE Surejo</div>
                </section>

                <!-- 2. TOTAL SURAT MASUK DARI LUAR APLIKASI -->
                <section class="surat-card">
                    <div class="surat-card-header">
                        <div class="surat-card-title">TOTAL SURAT MASUK DARI LUAR APLIKASI</div>
                        <div class="surat-reload-box">
                            <button type="button" class="btn-reload" onclick="reloadSuratChart('chart-surat-luar-app')">Muat Ulang</button>
                            <span class="surat-note-inline">*data ilustrasi</span>
                        </div>
                    </div>
                    <div class="surat-legend">
                        <span class="legend-item">
                            <span class="legend-line" style="background:#06b6d4;"></span>
                            <span class="legend-dot" style="background:#06b6d4;"></span>
                            <span>2025</span>
                        </span>
                        <span class="legend-item">
                            <span class="legend-line" style="background:#f59e0b;"></span>
                            <span class="legend-dot" style="background:#f59e0b;"></span>
                            <span>2026</span>
                        </span>
                    </div>
                    <div class="surat-chart-wrap">
                        <canvas id="chart-surat-luar-app"></canvas>
                    </div>
                    <div class="surat-caption-bar">Jumlah total surat masuk dari luar aplikasi TNDE surejo atau surat surat yang masih berupa surat fisik manual</div>
                </section>

                <!-- 3. TOTAL SURAT INTERNAL -->
                <section class="surat-card">
                    <div class="surat-card-header">
                        <div class="surat-card-title">TOTAL SURAT INTERNAL</div>
                        <div class="surat-reload-box">
                            <button type="button" class="btn-reload" onclick="reloadSuratChart('chart-surat-internal')">Muat Ulang</button>
                            <span class="surat-note-inline">*data ilustrasi</span>
                        </div>
                    </div>
                    <div class="surat-legend">
                        <span class="legend-item">
                            <span class="legend-line" style="background:#06b6d4;"></span>
                            <span class="legend-dot" style="background:#06b6d4;"></span>
                            <span>2025</span>
                        </span>
                        <span class="legend-item">
                            <span class="legend-line" style="background:#f59e0b;"></span>
                            <span class="legend-dot" style="background:#f59e0b;"></span>
                            <span>2026</span>
                        </span>
                    </div>
                    <div class="surat-chart-wrap">
                        <canvas id="chart-surat-internal"></canvas>
                    </div>
                    <div class="surat-caption-bar">Jumlah total surat elektronik yang dibuat menggunakan aplikasi TNDE Surejo yang berada di internal tiap- tiap OPD</div>
                </section>

                <!-- 4. TOTAL SURAT KELUAR OPD -->
                <section class="surat-card">
                    <div class="surat-card-header">
                        <div class="surat-card-title">TOTAL SURAT KELUAR OPD</div>
                        <div class="surat-reload-box">
                            <button type="button" class="btn-reload" onclick="reloadSuratChart('chart-surat-keluar-opd')">Muat Ulang</button>
                            <span class="surat-note-inline">*data ilustrasi</span>
                        </div>
                    </div>
                    <div class="surat-legend">
                        <span class="legend-item">
                            <span class="legend-line" style="background:#06b6d4;"></span>
                            <span class="legend-dot" style="background:#06b6d4;"></span>
                            <span>2025</span>
                        </span>
                        <span class="legend-item">
                            <span class="legend-line" style="background:#f59e0b;"></span>
                            <span class="legend-dot" style="background:#f59e0b;"></span>
                            <span>2026</span>
                        </span>
                    </div>
                    <div class="surat-chart-wrap">
                        <canvas id="chart-surat-keluar-opd"></canvas>
                    </div>
                    <div class="surat-caption-bar">Jumlah total surat keluar dari masing-masing OPD yang menggunakan aplikasi TNDE surejo</div>
                </section>

                <!-- 5. TOTAL SURAT OPD -->
                <section class="surat-card">
                    <div class="surat-card-header">
                        <div class="surat-card-title">TOTAL SURAT OPD</div>
                        <div class="surat-reload-box">
                            <button type="button" class="btn-reload" onclick="reloadSuratChart('chart-surat-opd')">Muat Ulang</button>
                            <span class="surat-note-inline">*data ilustrasi</span>
                        </div>
                    </div>
                    <div class="surat-legend">
                        <span class="legend-item">
                            <span class="legend-line" style="background:#06b6d4;"></span>
                            <span class="legend-dot" style="background:#06b6d4;"></span>
                            <span>2025</span>
                        </span>
                        <span class="legend-item">
                            <span class="legend-line" style="background:#f59e0b;"></span>
                            <span class="legend-dot" style="background:#f59e0b;"></span>
                            <span>2026</span>
                        </span>
                    </div>
                    <div class="surat-chart-wrap">
                        <canvas id="chart-surat-opd"></canvas>
                    </div>
                    <div class="surat-caption-bar">Jumlah total surat elektronik di tiap-tiap OPD</div>
                </section>

                <!-- 6. HALAMAN SUREJO -->
                <section class="surat-card" id="surejoSection">
                    <div class="surat-card-header">
                        <div class="surat-card-title">HALAMAN SUREJO</div>
                        <div class="surat-reload-box">
                            <button type="button" class="btn-reload" onclick="resetSurejoForm()">Muat Ulang</button>
                        </div>
                    </div>

                    <div class="surejo-portal-wrap">
                        <div class="surejo-hero">
                            <div class="surejo-login-card">
                                <div class="surejo-badges">
                                    <span><i class="fa-solid fa-envelope-open-text" style="color:#0284c7;"></i> E-Office</span>
                                    <span>|</span>
                                    <span><i class="fa-solid fa-shield-halved" style="color:#0284c7;"></i> BSrE</span>
                                </div>
                                <div class="surejo-hero-title">TATA NASKAH DINAS ELEKTRONIK PEMERINTAH KABUPATEN PURWOREJO</div>
                                <div class="surejo-hero-sub">Silahkan login untuk dapat mengelola tata naskah administrasi anda</div>
                                <form class="surejo-form" id="surejoLoginForm">
                                    <input type="text" class="surejo-input" id="surejoNip" placeholder="NIP" required>
                                    <input type="password" class="surejo-input" id="surejoPassword" placeholder="Password" required>
                                    <button type="submit" class="surejo-btn-login">Login</button>
                                </form>
                            </div>

                            <div class="surejo-hero-illus" aria-hidden="true">
                                <div class="surejo-laptop-mock">
                                    <div class="surejo-doc-sheet">
                                        <div class="surejo-doc-line" style="width:65%;background:#0284c7;"></div>
                                        <div class="surejo-doc-line" style="width:90%;"></div>
                                        <div class="surejo-doc-line" style="width:80%;"></div>
                                        <div class="surejo-doc-line" style="width:55%;"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="surejo-intro-section">
                            <h3>Introduction:</h3>
                            <p>Layanan e-Office memberikan kemudahan bagi perusahaan dan instansi dalam melakukan pengelolaan persuratan di dalam perusahaan. Electronic Office (e-office) adalah suatu sistem yang berhubungan dengan administrasi, secara maya memusatkan komponen-komponen sebuah organisasi dimana data, informasi, dan komunikasi dibuat melalui media telekomunikasi (Robles,2004).</p>
                        </div>

                        <div class="surejo-footer-bar">
                            <div><strong>Powered By Dinas Komunikasi dan Informatika Pemerintah Kabupaten Purworejo</strong></div>
                            <div style="color:#94a3b8;">© Dinas Komunikasi dan Informatika Kota Tangerang</div>
                            <div><a href="javascript:void(0)" onclick="resetSurejoForm()">SSO LOGIN</a></div>
                        </div>
                    </div>
                </section>
            </div>
        </main>

        <footer class="page-footer">
            <a href="javascript:void(0)">Copyright &copy; Diskominfo Kabupaten Purworejo</a>
            <a href="https://purworejokab.go.id" target="_blank">Purworejokab.go.id</a>
        </footer>
    </div>

    <script src="{{ asset('js/dashboard-sidebar-hover.js') }}"></script>
    <script>
        // Dropdown Profil -> Logout
        const userDropdown = document.getElementById('userDropdown');
        const userProfileBtn = document.getElementById('userProfileBtn');
        const profileDropdownMenu = document.getElementById('profileDropdownMenu');

        userProfileBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            profileDropdownMenu.classList.toggle('show');
        });

        document.addEventListener('click', (e) => {
            if (!userDropdown.contains(e.target)) {
                profileDropdownMenu.classList.remove('show');
            }
        });

        const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        const suratCharts = {};

        function createSuratLineChart(canvasId, series2025, series2026, stepSize, maxVal) {
            const ctx = document.getElementById(canvasId).getContext('2d');
            suratCharts[canvasId] = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: months,
                    datasets: [
                        {
                            label: '2025',
                            data: series2025,
                            borderColor: '#06b6d4',
                            backgroundColor: '#06b6d4',
                            borderWidth: 2,
                            pointRadius: 3.5,
                            pointHoverRadius: 5,
                            tension: 0.12,
                            fill: false
                        },
                        {
                            label: '2026',
                            data: series2026,
                            borderColor: '#f59e0b',
                            backgroundColor: '#f59e0b',
                            borderWidth: 2,
                            pointRadius: 3.5,
                            pointHoverRadius: 5,
                            tension: 0.12,
                            fill: false
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    animation: {
                        duration: 600,
                        easing: 'easeOutQuart'
                    },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#0f172a',
                            padding: 9,
                            cornerRadius: 6
                        }
                    },
                    scales: {
                        x: {
                            grid: { display: false },
                            border: { display: false },
                            ticks: {
                                color: '#64748b',
                                font: { size: 10.5 }
                            }
                        },
                        y: {
                            beginAtZero: true,
                            max: maxVal,
                            border: {
                                display: false,
                                dash: [3, 3]
                            },
                            grid: {
                                color: '#f1f5f9'
                            },
                            ticks: {
                                stepSize: stepSize,
                                color: '#64748b',
                                font: { size: 10 }
                            }
                        }
                    }
                }
            });
        }

        // 1. Total Surat Masuk Menggunakan Aplikasi TNDE
        createSuratLineChart(
            'chart-surat-masuk-tnde',
            [5600, 5800, 4700, 5600, 5700, 5300, 5500, 6400, 6500, 6300, 6250, 6300],
            [6300, 6600, 5600, 6800, 6400, 7300, 7200, 7600, 7100, 7150, 7650, null],
            2000,
            8500
        );

        // 2. Total Surat Masuk Dari Luar Aplikasi
        createSuratLineChart(
            'chart-surat-luar-app',
            [1650, 1700, 1500, 1850, 2100, 1750, 2050, 2000, 1980, 1900, 2020, 2320],
            [1900, 1980, 1580, 2220, 1700, 2120, 2420, 2350, 2520, 2480, 2550, null],
            500,
            2750
        );

        // 3. Total Surat Internal
        createSuratLineChart(
            'chart-surat-internal',
            [2450, 2680, 2250, 3020, 2850, 2520, 2780, 2980, 3020, 2920, 3380, 3220],
            [3650, 3480, 3050, 3720, 3250, 3520, 3780, 3750, 3880, 3820, 4280, null],
            1000,
            5200
        );

        // 4. Total Surat Keluar OPD
        createSuratLineChart(
            'chart-surat-keluar-opd',
            [3900, 4150, 3250, 4520, 4420, 3550, 4680, 4820, 4800, 4720, 4620, 4780],
            [5050, 5150, 4180, 5580, 4480, 5350, 5350, 5450, 5420, 5280, 6080, null],
            2000,
            6800
        );

        // 5. Total Surat OPD
        createSuratLineChart(
            'chart-surat-opd',
            [8800, 9100, 7200, 9800, 9100, 8400, 9300, 9600, 10800, 10400, 10200, 10900],
            [11500, 11200, 9900, 12100, 10100, 12100, 12600, 12900, 12200, 13400, 12200, null],
            2500,
            15500
        );

        function reloadSuratChart(id) {
            const chart = suratCharts[id];
            if (!chart) return;
            chart.reset();
            chart.update();
        }

        function resetSurejoForm() {
            const form = document.getElementById('surejoLoginForm');
            if (form) form.reset();
        }

        document.getElementById('surejoLoginForm').addEventListener('submit', function (e) {
            e.preventDefault();
            const nip = document.getElementById('surejoNip').value.trim();
            if (!nip) return;
            alert('Simulasi login SUREJO untuk NIP: ' + nip);
        });
    </script>

<script src="{{ asset('js/dashboard-add-data-btn.js') }}"></script>
</body>
</html>




