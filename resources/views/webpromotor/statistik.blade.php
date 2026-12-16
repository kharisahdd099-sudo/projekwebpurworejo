<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Statistik - Dashboard E-Government</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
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
            background: #e2e8f0;
            color: #64748b;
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

        /* ================= AREA DASHBOARD STATISTIK ================= */
        .content-area {
            padding: 24px 28px 32px;
            flex: 1;
        }

        .page-header-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 22px;
        }

        .page-header {
            display: flex;
            align-items: center;
            gap: 16px;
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
            flex-shrink: 0;
        }

        .page-icon img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            background: #ffffff;
            display: block;
        }

        .page-title-box h1 {
            font-size: 17px;
            font-weight: 700;
            color: #1e293b;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .page-title-box p {
            font-size: 12.5px;
            color: #64748b;
            margin-top: 2px;
        }

        /* TOMBOL TAMBAH DATA */
        .btn-add-data {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            height: 38px;
            padding: 0 16px;
            background: #1d4ed8;
            border: none;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            color: #ffffff;
            cursor: pointer;
            box-shadow: 0 2px 8px rgba(29, 78, 216, 0.25);
            transition: all 0.2s ease;
        }

        .btn-add-data:hover {
            background: #1e40af;
            transform: translateY(-1px);
        }

        /* KARTU BESAR KELOMPOK GRAFIK (KONDISI MAKRO EKONOMI & SOSIAL) */
        .macro-section-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 18px 22px 20px;
            margin-bottom: 24px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
        }

        .macro-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 18px;
        }

        .macro-card-title {
            font-size: 12px;
            font-weight: 700;
            color: #334155;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }

        .btn-reload {
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            padding: 5px 12px;
            font-size: 11.5px;
            font-weight: 600;
            color: #334155;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-reload:hover {
            background: #f1f5f9;
            border-color: #94a3b8;
        }

        /* GRID 4 GRAFIK LINE SEJAJAR */
        .charts-grid-4 {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 24px;
            align-items: start;
        }

        .mini-chart-box {
            display: flex;
            flex-direction: column;
        }

        .mini-chart-title {
            font-size: 13px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 6px;
        }

        .mini-chart-legend {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 12px;
            min-height: 20px;
            margin-bottom: 6px;
            font-size: 11px;
            font-weight: 600;
            color: #475569;
        }

        .mini-legend-item {
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .mini-legend-line {
            width: 14px;
            height: 2.5px;
            border-radius: 2px;
            position: relative;
            display: inline-block;
        }

        .mini-legend-line::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: inherit;
            transform: translate(-50%, -50%);
        }

        .mini-canvas-wrap {
            position: relative;
            height: 360px;
            width: 100%;
        }

        .macro-disclaimer {
            font-size: 11.5px;
            font-style: italic;
            color: #94a3b8;
            margin: 16px 0 14px 18px;
        }

        .macro-bottom-bar {
            height: 34px;
            background: #e5e7eb;
            border-radius: 6px;
            width: 100%;
        }

        /* ================= MODAL TAMBAH DATA ================= */
        .modal-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.55);
            backdrop-filter: blur(2px);
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
            z-index: 100;
        }

        .modal-backdrop.show {
            display: flex;
            animation: fadeInModal 0.2s ease-out;
        }

        @keyframes fadeInModal {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .modal-box {
            width: 100%;
            max-width: 550px;
            max-height: 92vh;
            background: #ffffff;
            border-radius: 14px;
            box-shadow: 0 20px 45px rgba(15, 23, 42, 0.22);
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .modal-header {
            padding: 18px 22px;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-shrink: 0;
        }

        .modal-header h3 {
            font-size: 16px;
            font-weight: 700;
            color: #1e293b;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .modal-header h3 i {
            color: #1d4ed8;
        }

        .btn-close-modal {
            background: none;
            border: none;
            color: #64748b;
            font-size: 18px;
            cursor: pointer;
        }

        .modal-body {
            padding: 20px 22px;
            overflow-y: auto;
        }

        .date-preview-banner {
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            border-radius: 8px;
            padding: 10px 14px;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 13px;
            font-weight: 600;
            color: #1e40af;
        }

        .date-grid-4 {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
            margin-bottom: 16px;
        }

        .form-field {
            margin-bottom: 14px;
        }

        .form-field label {
            display: block;
            font-size: 11px;
            font-weight: 700;
            color: #475569;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            margin-bottom: 6px;
        }

        .form-input, .form-select {
            width: 100%;
            height: 40px;
            padding: 0 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-family: inherit;
            font-size: 13px;
            color: #1e293b;
            background: #ffffff;
        }

        .form-input:focus, .form-select:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }

        .dynamic-section-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 14px 16px;
        }

        .dynamic-grid-2 {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }

        .dynamic-grid-3 {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
        }

        .modal-footer {
            padding: 14px 22px;
            background: #f8fafc;
            border-top: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            flex-shrink: 0;
        }

        .btn-reset-default {
            height: 36px;
            padding: 0 12px;
            background: #ffffff;
            border: 1px solid #fecaca;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
            color: #dc2626;
            cursor: pointer;
        }

        .btn-reset-default:hover {
            background: #fef2f2;
        }

        .modal-footer-right {
            display: flex;
            gap: 10px;
        }

        .btn-cancel {
            height: 38px;
            padding: 0 16px;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            color: #475569;
            cursor: pointer;
        }

        .btn-save {
            height: 38px;
            padding: 0 18px;
            background: #1d4ed8;
            border: none;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            color: #ffffff;
            cursor: pointer;
        }

        .btn-save:hover {
            background: #1e40af;
        }

        /* TOAST NOTIFIKASI */
        .toast-alert {
            position: fixed;
            bottom: 24px;
            right: 24px;
            background: #0f172a;
            color: #ffffff;
            padding: 12px 18px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 12px 28px rgba(15, 23, 42, 0.25);
            transform: translateY(100px);
            opacity: 0;
            transition: all 0.25s ease;
            z-index: 150;
        }

        .toast-alert.show {
            transform: translateY(0);
            opacity: 1;
        }

        /* FOOTER HALAMAN */
        .page-footer {
            padding: 6px 28px 24px;
            font-size: 12px;
            color: #64748b;
            display: flex;
            gap: 14px;
        }

        .page-footer a {
            color: #2563eb;
            text-decoration: none;
            font-weight: 500;
        }

        @media (max-width: 1280px) {
            .charts-grid-4 {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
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
            .date-grid-4 {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 640px) {
            .charts-grid-4 {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

    <!-- SIDEBAR NAVIGASI -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <a href="{{ route('webpromotor.perijinan.index') }}" class="sidebar-brand">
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
                <a href="{{ route('webpromotor.statistik.index') }}" class="active">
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
                <a href="javascript:void(0)">
                    <i class="fa-solid fa-headset"></i>
                    <span>PENGADUAN</span>
                </a>
            </li>
            <li>
                <a href="javascript:void(0)">
                    <i class="fa-solid fa-file-signature"></i>
                    <span>DATA LAYANAN PERIJINAN</span>
                </a>
            </li>
            <li>
                <a href="javascript:void(0)">
                    <i class="fa-solid fa-envelope-open-text"></i>
                    <span>SURAT ELEKTRONIK</span>
                </a>
            </li>
            <li>
                <a href="javascript:void(0)">
                    <i class="fa-solid fa-scale-balanced"></i>
                    <span>JDIHN</span>
                </a>
            </li>
            <li>
                <a href="javascript:void(0)">
                    <i class="fa-solid fa-users-gear"></i>
                    <span>KEPEGAWAIAN</span>
                </a>
            </li>
            <li>
                <a href="javascript:void(0)">
                    <i class="fa-solid fa-id-card"></i>
                    <span>Layanan Kependudukan</span>
                </a>
            </li>
            <li>
                <a href="javascript:void(0)">
                    <i class="fa-solid fa-graduation-cap"></i>
                    <span>PPDB Online</span>
                </a>
            </li>
            <li>
                <a href="javascript:void(0)">
                    <i class="fa-solid fa-tags"></i>
                    <span>Harga Komoditas</span>
                </a>
            </li>
            <li>
                <a href="javascript:void(0)">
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

        <!-- AREA STATISTIK -->
        <main class="content-area">
            <div class="page-header-row">
                <div class="page-header">
                    <div class="page-icon">
                        <img src="{{ asset('images/satudata.png') }}" alt="Satu Data Purworejo">
                    </div>
                    <div class="page-title-box">
                        <h1>STATISTIK</h1>
                        <p>Dashboard E-Government</p>
                    </div>
                </div>

                <button type="button" class="btn-add-data" id="openAddModalBtn">
                    <i class="fa-solid fa-plus"></i>
                    <span>Tambah Data</span>
                </button>
            </div>

            <!-- KARTU 1: KONDISI MAKRO EKONOMI -->
            <section class="macro-section-card">
                <div class="macro-card-header">
                    <div class="macro-card-title">KONDISI MAKRO EKONOMI</div>
                    <button type="button" class="btn-reload" onclick="reloadMacroSection('ekonomi')">Muat Ulang</button>
                </div>

                <div class="charts-grid-4">
                    <div class="mini-chart-box">
                        <div class="mini-chart-title">Pertumbuhan Ekonomi &amp; Inflasi (%)</div>
                        <div class="mini-chart-legend"></div>
                        <div class="mini-canvas-wrap">
                            <canvas id="chart-lpe-inflasi"></canvas>
                        </div>
                    </div>

                    <div class="mini-chart-box">
                        <div class="mini-chart-title">Kontribusi Sektor PDRB (%)</div>
                        <div class="mini-chart-legend">
                            <span class="mini-legend-item"><span class="mini-legend-line" style="background:#7c3aed;"></span> Pertanian</span>
                            <span class="mini-legend-item"><span class="mini-legend-line" style="background:#10b981;"></span> Industri</span>
                            <span class="mini-legend-item"><span class="mini-legend-line" style="background:#f97316;"></span> Perdagangan</span>
                        </div>
                        <div class="mini-canvas-wrap">
                            <canvas id="chart-pdrb-sektor"></canvas>
                        </div>
                    </div>

                    <div class="mini-chart-box">
                        <div class="mini-chart-title">Realisasi PAD (Rp miliar)</div>
                        <div class="mini-chart-legend"></div>
                        <div class="mini-canvas-wrap">
                            <canvas id="chart-realisasi-pad"></canvas>
                        </div>
                    </div>

                    <div class="mini-chart-box">
                        <div class="mini-chart-title">PDRB per Kapita (Rp juta)</div>
                        <div class="mini-chart-legend"></div>
                        <div class="mini-canvas-wrap">
                            <canvas id="chart-pdrb-kapita"></canvas>
                        </div>
                    </div>
                </div>

                <div class="macro-disclaimer">* Data contoh (ilustrasi) - ganti dengan data resmi</div>
                <div class="macro-bottom-bar"></div>
            </section>

            <!-- KARTU 2: KONDISI MAKRO SOSIAL -->
            <section class="macro-section-card">
                <div class="macro-card-header">
                    <div class="macro-card-title">KONDISI MAKRO SOSIAL</div>
                    <button type="button" class="btn-reload" onclick="reloadMacroSection('sosial')">Muat Ulang</button>
                </div>

                <div class="charts-grid-4">
                    <div class="mini-chart-box">
                        <div class="mini-chart-title">Indeks Pembangunan Manusia</div>
                        <div class="mini-chart-legend"></div>
                        <div class="mini-canvas-wrap">
                            <canvas id="chart-ipm"></canvas>
                        </div>
                    </div>

                    <div class="mini-chart-box">
                        <div class="mini-chart-title">Penduduk Miskin (%)</div>
                        <div class="mini-chart-legend"></div>
                        <div class="mini-canvas-wrap">
                            <canvas id="chart-kemiskinan"></canvas>
                        </div>
                    </div>

                    <div class="mini-chart-box">
                        <div class="mini-chart-title">Jumlah Penduduk (ribu jiwa)</div>
                        <div class="mini-chart-legend">
                            <span class="mini-legend-item"><span class="mini-legend-line" style="background:#2563eb;"></span> Laki-laki</span>
                            <span class="mini-legend-item"><span class="mini-legend-line" style="background:#7c3aed;"></span> Perempuan</span>
                        </div>
                        <div class="mini-canvas-wrap">
                            <canvas id="chart-penduduk"></canvas>
                        </div>
                    </div>

                    <div class="mini-chart-box">
                        <div class="mini-chart-title">Rata-rata Lama Sekolah (tahun)</div>
                        <div class="mini-chart-legend"></div>
                        <div class="mini-canvas-wrap">
                            <canvas id="chart-rls"></canvas>
                        </div>
                    </div>
                </div>

                <div class="macro-disclaimer">* Data contoh (ilustrasi) - ganti dengan data resmi</div>
                <div class="macro-bottom-bar"></div>
            </section>
        </main>

        <footer class="page-footer">
            <a href="javascript:void(0)">Copyright &copy; Diskominfo Kabupaten Purworejo</a>
            <a href="https://purworejokab.go.id" target="_blank">Purworejokab.go.id</a>
        </footer>
    </div>

    <!-- MODAL TAMBAH DATA -->
    <div class="modal-backdrop" id="addDataModal">
        <div class="modal-box">
            <div class="modal-header">
                <h3><i class="fa-solid fa-calendar-plus"></i> Tambah Data Statistik</h3>
                <button type="button" class="btn-close-modal" id="closeAddModalBtn">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <form id="addDataForm">
                <div class="modal-body">
                    <div class="date-preview-banner">
                        <i class="fa-regular fa-calendar-check"></i>
                        <span id="fullDatePreview">Rabu, 2 Desember 2026</span>
                    </div>

                    <div class="date-grid-4">
                        <div class="form-field" style="margin-bottom:0;">
                            <label for="inputHari">Hari</label>
                            <select id="inputHari" class="form-select" required>
                                <option value="Senin">Senin</option>
                                <option value="Selasa">Selasa</option>
                                <option value="Rabu" selected>Rabu</option>
                                <option value="Kamis">Kamis</option>
                                <option value="Jumat">Jumat</option>
                                <option value="Sabtu">Sabtu</option>
                                <option value="Minggu">Minggu</option>
                            </select>
                        </div>

                        <div class="form-field" style="margin-bottom:0;">
                            <label for="inputTanggal">Tanggal</label>
                            <select id="inputTanggal" class="form-select" required></select>
                        </div>

                        <div class="form-field" style="margin-bottom:0;">
                            <label for="inputBulan">Bulan</label>
                            <select id="inputBulan" class="form-select" required>
                                <option value="0">Januari</option>
                                <option value="1">Februari</option>
                                <option value="2">Maret</option>
                                <option value="3">April</option>
                                <option value="4">Mei</option>
                                <option value="5">Juni</option>
                                <option value="6">Juli</option>
                                <option value="7">Agustus</option>
                                <option value="8">September</option>
                                <option value="9">Oktober</option>
                                <option value="10">November</option>
                                <option value="11" selected>Desember</option>
                            </select>
                        </div>

                        <div class="form-field" style="margin-bottom:0;">
                            <label for="inputTahun">Tahun</label>
                            <select id="inputTahun" class="form-select" required></select>
                        </div>
                    </div>

                    <div class="form-field">
                        <label for="statCategorySelect">Indikator Statistik</label>
                        <select id="statCategorySelect" class="form-select" required>
                            <optgroup label="KONDISI MAKRO EKONOMI">
                                <option value="lpe_inflasi">1. Pertumbuhan Ekonomi &amp; Inflasi (%)</option>
                                <option value="pdrb_sektor">2. Kontribusi Sektor PDRB (%)</option>
                                <option value="realisasi_pad">3. Realisasi PAD (Rp miliar)</option>
                                <option value="pdrb_kapita">4. PDRB per Kapita (Rp juta)</option>
                            </optgroup>
                            <optgroup label="KONDISI MAKRO SOSIAL">
                                <option value="ipm">5. Indeks Pembangunan Manusia (IPM)</option>
                                <option value="kemiskinan">6. Penduduk Miskin (%)</option>
                                <option value="penduduk">7. Jumlah Penduduk (ribu jiwa)</option>
                                <option value="rls">8. Rata-rata Lama Sekolah (tahun)</option>
                            </optgroup>
                        </select>
                    </div>

                    <div class="dynamic-section-box" id="dynamicStatFields"></div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn-reset-default" id="resetDefaultBtn">Reset Default</button>
                    <div class="modal-footer-right">
                        <button type="button" class="btn-cancel" id="cancelAddModalBtn">Batal</button>
                        <button type="submit" class="btn-save">Simpan &amp; Perbarui Grafik</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- TOAST NOTIFIKASI -->
    <div class="toast-alert" id="toastAlert">
        <i class="fa-solid fa-circle-check" style="color: #4ade80;"></i>
        <span id="toastMessage">Data statistik berhasil diperbarui!</span>
    </div>

    <script>
        const sidebar = document.getElementById('sidebar');
        const mainWrapper = document.getElementById('mainWrapper');
        const closeSidebarBtn = document.getElementById('closeSidebarBtn');
        const openSidebarBtn = document.getElementById('openSidebarBtn');

        closeSidebarBtn.addEventListener('click', () => {
            sidebar.classList.add('collapsed');
            sidebar.classList.remove('open');
            mainWrapper.classList.add('expanded');
            openSidebarBtn.classList.add('visible');
        });

        openSidebarBtn.addEventListener('click', () => {
            sidebar.classList.remove('collapsed');
            sidebar.classList.add('open');
            mainWrapper.classList.remove('expanded');
            openSidebarBtn.classList.remove('visible');
        });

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

        const STORAGE_KEY = 'webpromotor_statistik_charts_v1';
        const bulanFull = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        const hariNames = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

        const defaultStatsState = {
            years: ['2025', '2026'],
            lpe_inflasi: { lpe: [5.4, 5.5], inflasi: [2.4, 2.6] },
            pdrb_sektor: { pertanian: [27.0, 26.8], industri: [16.1, 16.3], perdagangan: [14.1, 14.2] },
            realisasi_pad: [335, 362],
            pdrb_kapita: [33.0, 35.1],
            ipm: [73.9, 74.4],
            kemiskinan: [9.9, 9.5],
            penduduk: { laki: [438, 440], perempuan: [435, 437] },
            rls: [8.3, 8.4]
        };

        function loadStatsState() {
            try {
                const raw = localStorage.getItem(STORAGE_KEY);
                if (raw) return JSON.parse(raw);
            } catch (err) {}
            return JSON.parse(JSON.stringify(defaultStatsState));
        }

        function saveStatsState() {
            try {
                localStorage.setItem(STORAGE_KEY, JSON.stringify(statsState));
            } catch (err) {}
        }

        let statsState = loadStatsState();

        const linePointLabelPlugin = {
            id: 'linePointLabelPlugin',
            afterDatasetsDraw(chart) {
                const { ctx, options } = chart;
                const labelCfg = options.plugins.linePointLabelPlugin || {};
                const positions = labelCfg.positions || [];

                ctx.save();
                ctx.font = '600 11px "Plus Jakarta Sans", sans-serif';
                ctx.textAlign = 'center';

                chart.data.datasets.forEach((ds, dsIdx) => {
                    const meta = chart.getDatasetMeta(dsIdx);
                    if (meta.hidden) return;
                    const pos = positions[dsIdx] || 'top';

                    meta.data.forEach((pt, idx) => {
                        const val = ds.data[idx];
                        if (val === null || val === undefined) return;
                        ctx.fillStyle = ds.borderColor || '#334155';
                        if (pos === 'bottom') {
                            ctx.textBaseline = 'top';
                            ctx.fillText(String(val), pt.x, pt.y + 8);
                        } else {
                            ctx.textBaseline = 'bottom';
                            ctx.fillText(String(val), pt.x, pt.y - 8);
                        }
                    });
                });
                ctx.restore();
            }
        };

        const bottomRightLegendPlugin = {
            id: 'bottomRightLegendPlugin',
            afterDraw(chart) {
                const legendItems = chart.options.plugins.bottomRightLegendPlugin?.items;
                if (!legendItems || !legendItems.length) return;

                const { ctx, chartArea } = chart;
                ctx.save();
                ctx.font = '600 11px "Plus Jakarta Sans", sans-serif';
                ctx.textAlign = 'left';
                ctx.textBaseline = 'middle';

                const startX = chartArea.right - 68;
                let startY = chartArea.bottom - (legendItems.length * 18) - 2;

                legendItems.forEach(item => {
                    ctx.strokeStyle = item.color;
                    ctx.lineWidth = 2.5;
                    ctx.beginPath();
                    ctx.moveTo(startX, startY);
                    ctx.lineTo(startX + 16, startY);
                    ctx.stroke();

                    ctx.fillStyle = item.color;
                    ctx.beginPath();
                    ctx.arc(startX + 8, startY, 3.5, 0, Math.PI * 2);
                    ctx.fill();

                    ctx.fillStyle = '#334155';
                    ctx.fillText(item.label, startX + 22, startY);
                    startY += 18;
                });

                ctx.restore();
            }
        };

        Chart.register(linePointLabelPlugin, bottomRightLegendPlugin);

        const chartMap = {};

        function makeLineDataset(label, data, color) {
            return {
                label,
                data,
                borderColor: color,
                backgroundColor: color,
                pointBackgroundColor: color,
                pointBorderColor: '#ffffff',
                pointBorderWidth: 1.5,
                pointRadius: 4.5,
                pointHoverRadius: 6,
                borderWidth: 2.4,
                tension: 0,
                fill: false
            };
        }

        function createStatLineChart(canvasId, datasets, yOptions, labelPositions = [], innerLegend = []) {
            if (chartMap[canvasId]) {
                chartMap[canvasId].destroy();
            }
            const ctx = document.getElementById(canvasId).getContext('2d');
            chartMap[canvasId] = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: statsState.years,
                    datasets
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    layout: {
                        padding: { left: 4, right: 16, top: 14, bottom: 4 }
                    },
                    animation: {
                        duration: 700,
                        easing: 'easeOutQuart'
                    },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#0f172a',
                            padding: 10,
                            cornerRadius: 6
                        },
                        linePointLabelPlugin: { positions: labelPositions },
                        bottomRightLegendPlugin: { items: innerLegend }
                    },
                    scales: {
                        x: {
                            offset: true,
                            grid: { display: false },
                            border: { color: '#cbd5e1' },
                            ticks: {
                                color: '#475569',
                                font: { size: 11.5, weight: '500' },
                                padding: 6
                            }
                        },
                        y: {
                            min: yOptions.min,
                            max: yOptions.max,
                            border: { color: '#cbd5e1' },
                            grid: { color: '#f1f5f9', tickLength: 5 },
                            ticks: {
                                stepSize: yOptions.step,
                                color: '#475569',
                                font: { size: 11 },
                                callback: yOptions.format || (val => val)
                            }
                        }
                    }
                }
            });
        }

        function renderAllStatCharts() {
            createStatLineChart(
                'chart-lpe-inflasi',
                [
                    makeLineDataset('LPE', statsState.lpe_inflasi.lpe, '#2563eb'),
                    makeLineDataset('Inflasi', statsState.lpe_inflasi.inflasi, '#ea580c')
                ],
                { min: 0, max: 7, step: 1 },
                ['top', 'bottom'],
                [
                    { label: 'LPE', color: '#2563eb' },
                    { label: 'Inflasi', color: '#ea580c' }
                ]
            );

            createStatLineChart(
                'chart-pdrb-sektor',
                [
                    makeLineDataset('Pertanian', statsState.pdrb_sektor.pertanian, '#7c3aed'),
                    makeLineDataset('Industri', statsState.pdrb_sektor.industri, '#10b981'),
                    makeLineDataset('Perdagangan', statsState.pdrb_sektor.perdagangan, '#f97316')
                ],
                { min: 10, max: 31.5, step: 2.5, format: v => v === 31.5 ? '' : v.toFixed(1) },
                ['top', 'bottom', 'bottom']
            );

            createStatLineChart(
                'chart-realisasi-pad',
                [makeLineDataset('Realisasi PAD', statsState.realisasi_pad, '#2563eb')],
                { min: 300, max: 390, step: 10 },
                ['top']
            );

            createStatLineChart(
                'chart-pdrb-kapita',
                [makeLineDataset('PDRB per Kapita', statsState.pdrb_kapita, '#10b981')],
                { min: 30, max: 37, step: 1 },
                ['top']
            );

            createStatLineChart(
                'chart-ipm',
                [makeLineDataset('IPM', statsState.ipm, '#2563eb')],
                { min: 73.00, max: 75.00, step: 0.25, format: v => v.toFixed(2) },
                ['top']
            );

            createStatLineChart(
                'chart-kemiskinan',
                [makeLineDataset('Penduduk Miskin', statsState.kemiskinan, '#f97316')],
                { min: 9.0, max: 10.2, step: 0.2, format: v => v.toFixed(1) },
                ['top']
            );

            createStatLineChart(
                'chart-penduduk',
                [
                    makeLineDataset('Laki-laki', statsState.penduduk.laki, '#2563eb'),
                    makeLineDataset('Perempuan', statsState.penduduk.perempuan, '#7c3aed')
                ],
                { min: 430, max: 445, step: 2, format: v => v === 445 ? '' : v },
                ['top', 'bottom']
            );

            createStatLineChart(
                'chart-rls',
                [makeLineDataset('RLS', statsState.rls, '#10b981')],
                { min: 8.1, max: 8.6, step: 0.1, format: v => v.toFixed(1) },
                ['top']
            );
        }

        renderAllStatCharts();

        function reloadMacroSection(section) {
            const ids = section === 'ekonomi'
                ? ['chart-lpe-inflasi', 'chart-pdrb-sektor', 'chart-realisasi-pad', 'chart-pdrb-kapita']
                : ['chart-ipm', 'chart-kemiskinan', 'chart-penduduk', 'chart-rls'];
            ids.forEach(id => {
                if (chartMap[id]) {
                    chartMap[id].reset();
                    chartMap[id].update();
                }
            });
        }

        function showToast(msg) {
            const toast = document.getElementById('toastAlert');
            document.getElementById('toastMessage').textContent = msg;
            toast.classList.add('show');
            setTimeout(() => toast.classList.remove('show'), 3200);
        }

        const addDataModal = document.getElementById('addDataModal');
        const openAddModalBtn = document.getElementById('openAddModalBtn');
        const closeAddModalBtn = document.getElementById('closeAddModalBtn');
        const cancelAddModalBtn = document.getElementById('cancelAddModalBtn');
        const inputHari = document.getElementById('inputHari');
        const inputTanggal = document.getElementById('inputTanggal');
        const inputBulan = document.getElementById('inputBulan');
        const inputTahun = document.getElementById('inputTahun');
        const fullDatePreview = document.getElementById('fullDatePreview');
        const statCategorySelect = document.getElementById('statCategorySelect');
        const dynamicStatFields = document.getElementById('dynamicStatFields');

        for (let d = 1; d <= 31; d++) {
            const opt = document.createElement('option');
            opt.value = d;
            opt.textContent = d;
            inputTanggal.appendChild(opt);
        }
        for (let y = 2020; y <= 2030; y++) {
            const opt = document.createElement('option');
            opt.value = y;
            opt.textContent = y;
            if (y === 2026) opt.selected = true;
            inputTahun.appendChild(opt);
        }

        function syncDayFromDate() {
            const d = parseInt(inputTanggal.value, 10);
            const m = parseInt(inputBulan.value, 10);
            const y = parseInt(inputTahun.value, 10);
            const dateObj = new Date(y, m, d);
            if (!isNaN(dateObj.getTime())) {
                inputHari.value = hariNames[dateObj.getDay()];
            }
            updateDatePreview();
        }

        function updateDatePreview() {
            fullDatePreview.textContent = `${inputHari.value}, ${inputTanggal.value} ${bulanFull[parseInt(inputBulan.value, 10)]} ${inputTahun.value}`;
        }

        inputTanggal.addEventListener('change', syncDayFromDate);
        inputBulan.addEventListener('change', syncDayFromDate);
        inputTahun.addEventListener('change', () => {
            syncDayFromDate();
            if (addDataModal.classList.contains('show')) renderDynamicStatFields();
        });
        inputHari.addEventListener('change', updateDatePreview);

        function getYearIndexOrFallback() {
            const yr = String(inputTahun.value);
            const idx = statsState.years.indexOf(yr);
            return idx >= 0 ? idx : statsState.years.length - 1;
        }

        function renderDynamicStatFields() {
            const cat = statCategorySelect.value;
            const targetYear = String(inputTahun.value);
            const idx = getYearIndexOrFallback();
            const yearNote = `<div class="form-field"><label>Tahun Target Grafik</label><input type="text" class="form-input" value="Tahun ${targetYear}" readonly style="background:#eef2ff; font-weight:600; color:#1d4ed8;"></div>`;

            if (cat === 'lpe_inflasi') {
                dynamicStatFields.innerHTML = `
                    ${yearNote}
                    <div class="dynamic-grid-2">
                        <div class="form-field" style="margin-bottom:0;">
                            <label for="valLpe" style="color:#2563eb;">LPE (%)</label>
                            <input type="number" id="valLpe" class="form-input" value="${statsState.lpe_inflasi.lpe[idx]}" step="0.1" required>
                        </div>
                        <div class="form-field" style="margin-bottom:0;">
                            <label for="valInflasi" style="color:#ea580c;">Inflasi (%)</label>
                            <input type="number" id="valInflasi" class="form-input" value="${statsState.lpe_inflasi.inflasi[idx]}" step="0.1" required>
                        </div>
                    </div>
                `;
            } else if (cat === 'pdrb_sektor') {
                dynamicStatFields.innerHTML = `
                    ${yearNote}
                    <div class="dynamic-grid-3">
                        <div class="form-field" style="margin-bottom:0;">
                            <label for="valPertanian" style="color:#7c3aed;">Pertanian (%)</label>
                            <input type="number" id="valPertanian" class="form-input" value="${statsState.pdrb_sektor.pertanian[idx]}" step="0.1" required>
                        </div>
                        <div class="form-field" style="margin-bottom:0;">
                            <label for="valIndustri" style="color:#10b981;">Industri (%)</label>
                            <input type="number" id="valIndustri" class="form-input" value="${statsState.pdrb_sektor.industri[idx]}" step="0.1" required>
                        </div>
                        <div class="form-field" style="margin-bottom:0;">
                            <label for="valPerdagangan" style="color:#f97316;">Perdagangan (%)</label>
                            <input type="number" id="valPerdagangan" class="form-input" value="${statsState.pdrb_sektor.perdagangan[idx]}" step="0.1" required>
                        </div>
                    </div>
                `;
            } else if (cat === 'realisasi_pad') {
                dynamicStatFields.innerHTML = `
                    ${yearNote}
                    <div class="form-field" style="margin-bottom:0;">
                        <label for="valSingleStat">Realisasi PAD (Rp miliar)</label>
                        <input type="number" id="valSingleStat" class="form-input" value="${statsState.realisasi_pad[idx]}" step="0.1" required>
                    </div>
                `;
            } else if (cat === 'pdrb_kapita') {
                dynamicStatFields.innerHTML = `
                    ${yearNote}
                    <div class="form-field" style="margin-bottom:0;">
                        <label for="valSingleStat">PDRB per Kapita (Rp juta)</label>
                        <input type="number" id="valSingleStat" class="form-input" value="${statsState.pdrb_kapita[idx]}" step="0.1" required>
                    </div>
                `;
            } else if (cat === 'ipm') {
                dynamicStatFields.innerHTML = `
                    ${yearNote}
                    <div class="form-field" style="margin-bottom:0;">
                        <label for="valSingleStat">Indeks Pembangunan Manusia (IPM)</label>
                        <input type="number" id="valSingleStat" class="form-input" value="${statsState.ipm[idx]}" step="0.01" required>
                    </div>
                `;
            } else if (cat === 'kemiskinan') {
                dynamicStatFields.innerHTML = `
                    ${yearNote}
                    <div class="form-field" style="margin-bottom:0;">
                        <label for="valSingleStat">Penduduk Miskin (%)</label>
                        <input type="number" id="valSingleStat" class="form-input" value="${statsState.kemiskinan[idx]}" step="0.1" required>
                    </div>
                `;
            } else if (cat === 'penduduk') {
                dynamicStatFields.innerHTML = `
                    ${yearNote}
                    <div class="dynamic-grid-2">
                        <div class="form-field" style="margin-bottom:0;">
                            <label for="valLaki" style="color:#2563eb;">Laki-laki (ribu jiwa)</label>
                            <input type="number" id="valLaki" class="form-input" value="${statsState.penduduk.laki[idx]}" step="0.1" required>
                        </div>
                        <div class="form-field" style="margin-bottom:0;">
                            <label for="valPerempuan" style="color:#7c3aed;">Perempuan (ribu jiwa)</label>
                            <input type="number" id="valPerempuan" class="form-input" value="${statsState.penduduk.perempuan[idx]}" step="0.1" required>
                        </div>
                    </div>
                `;
            } else if (cat === 'rls') {
                dynamicStatFields.innerHTML = `
                    ${yearNote}
                    <div class="form-field" style="margin-bottom:0;">
                        <label for="valSingleStat">Rata-rata Lama Sekolah (tahun)</label>
                        <input type="number" id="valSingleStat" class="form-input" value="${statsState.rls[idx]}" step="0.1" required>
                    </div>
                `;
            }
        }

        statCategorySelect.addEventListener('change', renderDynamicStatFields);

        openAddModalBtn.addEventListener('click', () => {
            const now = new Date();
            inputTanggal.value = now.getDate();
            inputBulan.value = now.getMonth();
            inputTahun.value = now.getFullYear();
            syncDayFromDate();
            renderDynamicStatFields();
            addDataModal.classList.add('show');
        });

        [closeAddModalBtn, cancelAddModalBtn].forEach(btn => {
            btn.addEventListener('click', () => addDataModal.classList.remove('show'));
        });

        addDataModal.addEventListener('click', (e) => {
            if (e.target === addDataModal) addDataModal.classList.remove('show');
        });

        document.getElementById('addDataForm').addEventListener('submit', (e) => {
            e.preventDefault();
            const cat = statCategorySelect.value;
            const yr = String(inputTahun.value);
            let idx = statsState.years.indexOf(yr);

            if (idx === -1) {
                statsState.years.push(yr);
                idx = statsState.years.length - 1;
                statsState.lpe_inflasi.lpe.push(statsState.lpe_inflasi.lpe[idx - 1]);
                statsState.lpe_inflasi.inflasi.push(statsState.lpe_inflasi.inflasi[idx - 1]);
                statsState.pdrb_sektor.pertanian.push(statsState.pdrb_sektor.pertanian[idx - 1]);
                statsState.pdrb_sektor.industri.push(statsState.pdrb_sektor.industri[idx - 1]);
                statsState.pdrb_sektor.perdagangan.push(statsState.pdrb_sektor.perdagangan[idx - 1]);
                statsState.realisasi_pad.push(statsState.realisasi_pad[idx - 1]);
                statsState.pdrb_kapita.push(statsState.pdrb_kapita[idx - 1]);
                statsState.ipm.push(statsState.ipm[idx - 1]);
                statsState.kemiskinan.push(statsState.kemiskinan[idx - 1]);
                statsState.penduduk.laki.push(statsState.penduduk.laki[idx - 1]);
                statsState.penduduk.perempuan.push(statsState.penduduk.perempuan[idx - 1]);
                statsState.rls.push(statsState.rls[idx - 1]);
            }

            if (cat === 'lpe_inflasi') {
                statsState.lpe_inflasi.lpe[idx] = parseFloat(document.getElementById('valLpe').value) || 0;
                statsState.lpe_inflasi.inflasi[idx] = parseFloat(document.getElementById('valInflasi').value) || 0;
            } else if (cat === 'pdrb_sektor') {
                statsState.pdrb_sektor.pertanian[idx] = parseFloat(document.getElementById('valPertanian').value) || 0;
                statsState.pdrb_sektor.industri[idx] = parseFloat(document.getElementById('valIndustri').value) || 0;
                statsState.pdrb_sektor.perdagangan[idx] = parseFloat(document.getElementById('valPerdagangan').value) || 0;
            } else if (cat === 'realisasi_pad') {
                statsState.realisasi_pad[idx] = parseFloat(document.getElementById('valSingleStat').value) || 0;
            } else if (cat === 'pdrb_kapita') {
                statsState.pdrb_kapita[idx] = parseFloat(document.getElementById('valSingleStat').value) || 0;
            } else if (cat === 'ipm') {
                statsState.ipm[idx] = parseFloat(document.getElementById('valSingleStat').value) || 0;
            } else if (cat === 'kemiskinan') {
                statsState.kemiskinan[idx] = parseFloat(document.getElementById('valSingleStat').value) || 0;
            } else if (cat === 'penduduk') {
                statsState.penduduk.laki[idx] = parseFloat(document.getElementById('valLaki').value) || 0;
                statsState.penduduk.perempuan[idx] = parseFloat(document.getElementById('valPerempuan').value) || 0;
            } else if (cat === 'rls') {
                statsState.rls[idx] = parseFloat(document.getElementById('valSingleStat').value) || 0;
            }

            saveStatsState();
            renderAllStatCharts();
            addDataModal.classList.remove('show');
            showToast(`Data statistik (${fullDatePreview.textContent}) berhasil diperbarui!`);
        });

        document.getElementById('resetDefaultBtn').addEventListener('click', () => {
            localStorage.removeItem(STORAGE_KEY);
            statsState = JSON.parse(JSON.stringify(defaultStatsState));
            renderAllStatCharts();
            renderDynamicStatFields();
            showToast('Grafik statistik dikembalikan ke data awal.');
        });
    </script>
    <script src="{{ asset('js/dashboard-sidebar-hover.js') }}"></script>
<script src="{{ asset('js/dashboard-add-data-btn.js') }}"></script>
</body>
</html>




