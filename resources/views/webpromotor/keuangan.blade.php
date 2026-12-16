<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Keuangan Daerah - Dashboard E-Government</title>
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

        /* ================= AREA DASHBOARD GRAFIK ================= */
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
            padding: 6px;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.04);
        }

        .page-icon img {
            width: 100%;
            height: 100%;
            object-fit: contain;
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
        .header-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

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

        /* ================= MODAL TAMBAH DATA (HARI, TANGGAL, BULAN, TAHUN) ================= */
        .modal-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.5);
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
            max-width: 500px;
            background: #ffffff;
            border-radius: 14px;
            box-shadow: 0 20px 45px rgba(15, 23, 42, 0.2);
            overflow: hidden;
        }

        .modal-header {
            padding: 18px 22px;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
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
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
            margin-bottom: 16px;
        }

        .form-field label {
            display: block;
            font-size: 11.5px;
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

        .spj-inputs-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
            margin-top: 12px;
        }

        .modal-footer {
            padding: 14px 22px;
            background: #f8fafc;
            border-top: 1px solid #e2e8f0;
            display: flex;
            justify-content: flex-end;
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

        /* KARTU GRAFIK */
        .chart-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            margin-bottom: 22px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
            overflow: hidden;
        }

        .chart-card-header {
            padding: 16px 22px 8px;
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
        }

        .chart-title {
            font-size: 12px;
            font-weight: 700;
            color: #334155;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }

        .chart-legend {
            display: flex;
            flex-wrap: wrap;
            gap: 16px;
            margin-top: 8px;
            font-size: 12px;
            color: #475569;
        }

        .legend-item {
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .legend-dot {
            width: 10px;
            height: 10px;
            border-radius: 2px;
            display: inline-block;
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
            flex-shrink: 0;
        }

        .btn-reload:hover {
            background: #f1f5f9;
            border-color: #94a3b8;
        }

        .chart-body {
            padding: 8px 22px 18px;
            position: relative;
            height: 290px;
        }

        .chart-body.tall {
            height: 340px;
        }

        .chart-footer-note {
            background: #e2e8f0;
            text-align: center;
            padding: 9px 16px;
            font-size: 12px;
            font-weight: 600;
            color: #334155;
            border-top: 1px solid #cbd5e1;
        }

        /* FOOTER HALAMAN */
        .page-footer {
            padding: 16px 28px 24px;
            font-size: 12px;
            color: #64748b;
        }

        .page-footer a {
            color: #2563eb;
            text-decoration: none;
            font-weight: 600;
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
                <a href="{{ route('webpromotor.keuangan.index') }}" class="active">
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
                <a href="{{ route('webpromotor.surat-elektronik.index') }}">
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
                        <div class="user-name">{{ Auth::user()->name ?? Auth::user()->nama ?? Auth::user()->username ?? 'Administrator' }}</div>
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

        <!-- AREA GRAFIK -->
        <main class="content-area">
            <div class="page-header-row">
                <div class="page-header">
                    <div class="page-icon">
                        <img src="{{ asset('images/Datakeuangandaerah.jpg') }}" alt="Ikon Data Keuangan Daerah">
                    </div>
                    <div class="page-title-box">
                        <h1>DATA KEUANGAN DAERAH</h1>
                        <p>Dashboard E-Government</p>
                    </div>
                </div>

                <!-- TOMBOL TAMBAH DATA -->
                <div class="header-actions">
                    <button type="button" class="btn-add-data" id="openAddModalBtn">
                        <i class="fa-solid fa-plus"></i>
                        <span>Tambah Data</span>
                    </button>
                </div>
            </div>

            <!-- CONTAINER SEMUA GRAFIK -->
            <div id="chartsContainer"></div>
        </main>

        <footer class="page-footer">
            Copyright &copy; Diskominfo Kabupaten Purworejo &middot; <a href="https://purworejokab.go.id" target="_blank">Purworejokab.go.id</a>
        </footer>
    </div>

    <!-- MODAL TAMBAH DATA (MUNCUL HARI, TANGGAL, BULAN, TAHUN) -->
    <div class="modal-backdrop" id="addDataModal">
        <div class="modal-box">
            <div class="modal-header">
                <h3><i class="fa-solid fa-calendar-plus"></i> Tambah Data Keuangan Daerah</h3>
                <button type="button" class="btn-close-modal" id="closeAddModalBtn">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <form id="addDataForm">
                <div class="modal-body">
                    <div class="date-preview-banner">
                        <i class="fa-regular fa-calendar-check"></i>
                        <span id="fullDatePreview">Selasa, 1 Desember 2026</span>
                    </div>

                    <div class="date-grid-4">
                        <div class="form-field">
                            <label for="inputHari">Hari</label>
                            <select id="inputHari" class="form-select" required>
                                <option value="Senin">Senin</option>
                                <option value="Selasa" selected>Selasa</option>
                                <option value="Rabu">Rabu</option>
                                <option value="Kamis">Kamis</option>
                                <option value="Jumat">Jumat</option>
                                <option value="Sabtu">Sabtu</option>
                                <option value="Minggu">Minggu</option>
                            </select>
                        </div>

                        <div class="form-field">
                            <label for="inputTanggal">Tanggal</label>
                            <select id="inputTanggal" class="form-select" required></select>
                        </div>

                        <div class="form-field">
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

                        <div class="form-field">
                            <label for="inputTahun">Tahun</label>
                            <select id="inputTahun" class="form-select" required></select>
                        </div>
                    </div>

                    <div class="form-field">
                        <label>Input Data SPJ (Surat Pertanggung Jawaban)</label>
                        <div class="spj-inputs-grid">
                            <div>
                                <label for="valVerified" style="font-size: 10.5px; color: #1d4ed8;">Sudah Verifikasi</label>
                                <input type="number" id="valVerified" class="form-input" value="36" min="0" required>
                            </div>
                            <div>
                                <label for="valPending" style="font-size: 10.5px; color: #d97706;">Menunggu</label>
                                <input type="number" id="valPending" class="form-input" value="9" min="0" required>
                            </div>
                            <div>
                                <label for="valRevision" style="font-size: 10.5px; color: #16a34a;">Perbaikan</label>
                                <input type="number" id="valRevision" class="form-input" value="2" min="0" required>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn-cancel" id="cancelAddModalBtn">Batal</button>
                    <button type="submit" class="btn-save">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // ================= SIDEBAR TOGGLE =================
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

        // ================= DROPDOWN PROFIL -> LOGOUT =================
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

        // ================= MODAL TAMBAH DATA (HARI, TANGGAL, BULAN, TAHUN) =================
        const bulanShort = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        const bulanFull = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        const hariNames = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

        const addDataModal = document.getElementById('addDataModal');
        const openAddModalBtn = document.getElementById('openAddModalBtn');
        const closeAddModalBtn = document.getElementById('closeAddModalBtn');
        const cancelAddModalBtn = document.getElementById('cancelAddModalBtn');
        const inputHari = document.getElementById('inputHari');
        const inputTanggal = document.getElementById('inputTanggal');
        const inputBulan = document.getElementById('inputBulan');
        const inputTahun = document.getElementById('inputTahun');
        const fullDatePreview = document.getElementById('fullDatePreview');

        // Isi opsi tanggal 1 - 31 & tahun 2019 - 2030
        for (let d = 1; d <= 31; d++) {
            const opt = document.createElement('option');
            opt.value = d;
            opt.textContent = d;
            inputTanggal.appendChild(opt);
        }
        for (let y = 2019; y <= 2030; y++) {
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
            const hari = inputHari.value;
            const tgl = inputTanggal.value;
            const bln = bulanFull[parseInt(inputBulan.value, 10)];
            const thn = inputTahun.value;
            fullDatePreview.textContent = `${hari}, ${tgl} ${bln} ${thn}`;
        }

        inputTanggal.addEventListener('change', syncDayFromDate);
        inputBulan.addEventListener('change', syncDayFromDate);
        inputTahun.addEventListener('change', syncDayFromDate);
        inputHari.addEventListener('change', updateDatePreview);

        openAddModalBtn.addEventListener('click', () => {
            const now = new Date();
            inputTanggal.value = now.getDate();
            inputBulan.value = now.getMonth();
            inputTahun.value = now.getFullYear();
            syncDayFromDate();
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
            const mIdx = parseInt(inputBulan.value, 10);
            const verified = parseInt(document.getElementById('valVerified').value, 10) || 0;
            const pending = parseInt(document.getElementById('valPending').value, 10) || 0;
            const revision = parseInt(document.getElementById('valRevision').value, 10) || 0;

            const spjChart = chartInstances['chart-spj'];
            if (spjChart) {
                spjChart.data.datasets[0].data[mIdx] = verified;
                spjChart.data.datasets[1].data[mIdx] = pending;
                spjChart.data.datasets[2].data[mIdx] = revision;
                spjChart.update();
            }

            addDataModal.classList.remove('show');
        });

        // ================= KONFIGURASI GRAFIK =================
        const barValuePlugin = {
            id: 'barValuePlugin',
            afterDatasetsDraw(chart) {
                const { ctx, config } = chart;
                const isHorizontal = config.options.indexAxis === 'y';
                ctx.save();
                ctx.font = '600 10.5px "Plus Jakarta Sans", sans-serif';
                ctx.fillStyle = '#334155';

                chart.data.datasets.forEach((dataset, datasetIndex) => {
                    const meta = chart.getDatasetMeta(datasetIndex);
                    if (meta.hidden) return;
                    meta.data.forEach((bar, index) => {
                        const val = dataset.data[index];
                        if (val === null || val === undefined) return;
                        const label = String(val).replace('.', ',');
                        if (isHorizontal) {
                            ctx.textAlign = 'left';
                            ctx.textBaseline = 'middle';
                            ctx.fillText(label, bar.x + 6, bar.y);
                        } else {
                            ctx.textAlign = 'center';
                            ctx.textBaseline = 'bottom';
                            ctx.fillText(label, bar.x, bar.y - 4);
                        }
                    });
                });
                ctx.restore();
            }
        };

        Chart.register(barValuePlugin);

        const kecamatanLabels = [
            'Purwodadi', 'Ngombol', 'Bagelen', 'Kaligesing', 'Banyuurip',
            'Bayan', 'Kutoarjo', 'Butuh', 'Pituruh', 'Kemiri',
            'Bruno', 'Gebang', 'Loano', 'Bener'
        ];
        const desaLabels = ['Desa 1', 'Desa 2', 'Desa 3', 'Desa 4', 'Desa 5', 'Desa 6', 'Desa 7', 'Desa 8'];
        const opdLabels = [
            'Dinas Pendidikan', 'Dinas Kesehatan', 'Dinas PUPR', 'Setda', 'Dinkominfo',
            'Dinas Sosial', 'Dinas Pertanian', 'Satpol PP', 'BPBD', 'Dinas Perhubungan'
        ];

        const chartsConfig = [
            {
                id: 'chart-spj',
                title: 'TOTAL SURAT PERTANGGUNG JAWABAN (SPJ)',
                footer: 'Deskripsi Total Surat Pertanggung Jawaban (SPJ) berdasarkan data dari aplikasi satudata',
                labels: bulanShort,
                maxY: 40,
                stepY: 10,
                showValues: false,
                datasets: [
                    { label: 'Sudah diverifikasi', data: [27, 36, 33, 25, 29, 23, 30, 31, 32, 31, 29, 36], backgroundColor: '#1d4ed8' },
                    { label: 'Menunggu verifikasi', data: [14, 10, 12, 11, 14, 12, 9, 10, 7, 13, 14, 9], backgroundColor: '#f59e0b' },
                    { label: 'Perlu perbaikan', data: [2, 3, 2, 4, 3, 2, 3, 2, 3, 2, 1, 2], backgroundColor: '#22c55e' }
                ]
            },
            {
                id: 'chart-pad',
                title: 'PENDAPATAN ASLI DESA TAHUN 2021',
                footer: 'Pendapatan asli desa per kecamatan (Rp miliar)',
                labels: kecamatanLabels,
                maxY: 10,
                stepY: 3,
                showValues: true,
                datasets: [
                    { label: 'Pendapatan Asli Desa', data: [1.5, 4.0, 2.5, 1.2, 2.7, 2.7, 2.0, 1.9, 1.8, 2.2, 2.9, 1.1, 2.9, 3.8], backgroundColor: '#2563eb' }
                ]
            },
            {
                id: 'chart-transfer',
                title: 'PENDAPATAN TRANSFER DESA TAHUN 2021',
                footer: 'Pendapatan transfer desa per kecamatan (Rp miliar)',
                labels: kecamatanLabels,
                maxY: 50,
                stepY: 13,
                showValues: true,
                datasets: [
                    { label: 'Pendapatan Transfer Desa', data: [25.5, 32.0, 38.1, 26.9, 26.1, 25.0, 41.3, 37.4, 19.4, 45.4, 42.6, 33.6, 23.5, 26.0], backgroundColor: '#2563eb' }
                ]
            },
            {
                id: 'chart-akumulasi-pendapatan',
                title: 'AKUMULASI PENDAPATAN DESA TAHUN 2021',
                footer: 'Akumulasi pendapatan desa per bulan (Rp miliar)',
                labels: bulanShort,
                maxY: 190,
                stepY: 48,
                showValues: true,
                datasets: [
                    { label: 'Akumulasi Pendapatan', data: [6.3, 17.5, 32.3, 42.6, 64.2, 81.3, 99.0, 117.8, 133.2, 147.8, 172.5, 182.6], backgroundColor: '#2563eb' }
                ]
            },
            {
                id: 'chart-akumulasi-belanja',
                title: 'AKUMULASI BELANJA DESA TAHUN 2021',
                footer: 'Akumulasi belanja desa per bulan (Rp miliar)',
                labels: bulanShort,
                maxY: 150,
                stepY: 38,
                showValues: true,
                datasets: [
                    { label: 'Akumulasi Belanja', data: [11.2, 21.9, 31.5, 47.9, 54.1, 61.1, 74.4, 94.9, 102.5, 112.5, 122.8, 140.8], backgroundColor: '#f59e0b' }
                ]
            },
            // 14 Kecamatan
            {
                id: 'chart-kec-purwodadi',
                title: 'ANGGARAN DESA DI KECAMATAN PURWODADI TAHUN 2021',
                footer: 'Anggaran Desa di Kecamatan Purwodadi Tahun 2021 berdasarkan data dari aplikasi siskuedes',
                labels: desaLabels, maxY: 10, stepY: 3, showValues: true,
                datasets: [
                    { label: 'Pendapatan', data: [3.8, 4.1, 3.7, 3.8, 2.3, 4.2, 5.1, 3.4], backgroundColor: '#2563eb' },
                    { label: 'Belanja', data: [3.6, 4.4, 4.5, 4.6, 4.5, 4.4, 4.4, 2.6], backgroundColor: '#f59e0b' }
                ]
            },
            {
                id: 'chart-kec-ngombol',
                title: 'ANGGARAN DESA DI KECAMATAN NGOMBOL TAHUN 2021',
                footer: 'Anggaran Desa di Kecamatan Ngombol Tahun 2021 berdasarkan data dari aplikasi siskuedes',
                labels: desaLabels, maxY: 10, stepY: 3, showValues: true,
                datasets: [
                    { label: 'Pendapatan', data: [4.8, 5.1, 4.9, 5.8, 3.4, 3.9, 2.4, 5.5], backgroundColor: '#2563eb' },
                    { label: 'Belanja', data: [1.5, 3.3, 4.5, 4.9, 3.2, 3.1, 5.3, 3.3], backgroundColor: '#f59e0b' }
                ]
            },
            {
                id: 'chart-kec-bagelen',
                title: 'ANGGARAN DESA DI KECAMATAN BAGELEN TAHUN 2021',
                footer: 'Anggaran Desa di Kecamatan Bagelen Tahun 2021 berdasarkan data dari aplikasi siskuedes',
                labels: desaLabels, maxY: 10, stepY: 3, showValues: true,
                datasets: [
                    { label: 'Pendapatan', data: [3.0, 2.9, 5.8, 4.8, 5.6, 3.4, 2.8, 3.6], backgroundColor: '#2563eb' },
                    { label: 'Belanja', data: [1.7, 2.0, 2.1, 3.3, 5.1, 3.8, 1.5, 5.3], backgroundColor: '#f59e0b' }
                ]
            },
            {
                id: 'chart-kec-kaligesing',
                title: 'ANGGARAN DESA DI KECAMATAN KALIGESING TAHUN 2021',
                footer: 'Anggaran Desa di Kecamatan Kaligesing Tahun 2021 berdasarkan data dari aplikasi siskuedes',
                labels: desaLabels, maxY: 10, stepY: 3, showValues: true,
                datasets: [
                    { label: 'Pendapatan', data: [2.3, 2.4, 4.8, 2.3, 2.7, 4.2, 6.0, 4.5], backgroundColor: '#2563eb' },
                    { label: 'Belanja', data: [5.3, 2.4, 5.1, 2.6, 2.4, 3.0, 5.1, 3.0], backgroundColor: '#f59e0b' }
                ]
            },
            {
                id: 'chart-kec-banyuurip',
                title: 'ANGGARAN DESA DI KECAMATAN BANYUURIP TAHUN 2021',
                footer: 'Anggaran Desa di Kecamatan Banyuurip Tahun 2021 berdasarkan data dari aplikasi siskuedes',
                labels: desaLabels, maxY: 10, stepY: 3, showValues: true,
                datasets: [
                    { label: 'Pendapatan', data: [4.0, 3.7, 2.5, 4.7, 2.3, 5.4, 3.2, 3.3], backgroundColor: '#2563eb' },
                    { label: 'Belanja', data: [1.5, 4.9, 4.0, 5.4, 4.2, 2.9, 2.4, 2.4], backgroundColor: '#f59e0b' }
                ]
            },
            {
                id: 'chart-kec-bayan',
                title: 'ANGGARAN DESA DI KECAMATAN BAYAN TAHUN 2021',
                footer: 'Anggaran Desa di Kecamatan Bayan Tahun 2021 berdasarkan data dari aplikasi siskuedes',
                labels: desaLabels, maxY: 10, stepY: 3, showValues: true,
                datasets: [
                    { label: 'Pendapatan', data: [5.7, 2.4, 5.8, 5.2, 2.3, 2.7, 3.4, 4.2], backgroundColor: '#2563eb' },
                    { label: 'Belanja', data: [2.9, 1.6, 5.3, 5.3, 2.3, 4.1, 2.9, 2.8], backgroundColor: '#f59e0b' }
                ]
            },
            {
                id: 'chart-kec-kutoarjo',
                title: 'ANGGARAN DESA DI KECAMATAN KUTOARJO TAHUN 2021',
                footer: 'Anggaran Desa di Kecamatan Kutoarjo Tahun 2021 berdasarkan data dari aplikasi siskuedes',
                labels: desaLabels, maxY: 10, stepY: 3, showValues: true,
                datasets: [
                    { label: 'Pendapatan', data: [2.5, 5.9, 5.3, 5.0, 3.0, 2.4, 5.8, 4.2], backgroundColor: '#2563eb' },
                    { label: 'Belanja', data: [3.7, 2.2, 2.8, 4.0, 4.6, 5.5, 4.3, 2.5], backgroundColor: '#f59e0b' }
                ]
            },
            {
                id: 'chart-kec-butuh',
                title: 'ANGGARAN DESA DI KECAMATAN BUTUH TAHUN 2021',
                footer: 'Anggaran Desa di Kecamatan Butuh Tahun 2021 berdasarkan data dari aplikasi siskuedes',
                labels: desaLabels, maxY: 10, stepY: 3, showValues: true,
                datasets: [
                    { label: 'Pendapatan', data: [5.6, 3.0, 5.8, 4.6, 4.6, 3.2, 3.9, 3.2], backgroundColor: '#2563eb' },
                    { label: 'Belanja', data: [4.5, 5.0, 4.2, 4.3, 2.4, 2.0, 3.7, 5.3], backgroundColor: '#f59e0b' }
                ]
            },
            {
                id: 'chart-kec-pituruh',
                title: 'ANGGARAN DESA DI KECAMATAN PITURUH TAHUN 2021',
                footer: 'Anggaran Desa di Kecamatan Pituruh Tahun 2021 berdasarkan data dari aplikasi siskuedes',
                labels: desaLabels, maxY: 10, stepY: 3, showValues: true,
                datasets: [
                    { label: 'Pendapatan', data: [2.5, 5.0, 4.0, 2.3, 4.7, 3.0, 3.5, 5.1], backgroundColor: '#2563eb' },
                    { label: 'Belanja', data: [4.1, 3.2, 3.3, 1.9, 4.3, 2.1, 1.6, 3.8], backgroundColor: '#f59e0b' }
                ]
            },
            {
                id: 'chart-kec-kemiri',
                title: 'ANGGARAN DESA DI KECAMATAN KEMIRI TAHUN 2021',
                footer: 'Anggaran Desa di Kecamatan Kemiri Tahun 2021 berdasarkan data dari aplikasi siskuedes',
                labels: desaLabels, maxY: 10, stepY: 3, showValues: true,
                datasets: [
                    { label: 'Pendapatan', data: [2.9, 5.3, 3.9, 2.5, 5.7, 5.2, 3.3, 5.0], backgroundColor: '#2563eb' },
                    { label: 'Belanja', data: [1.5, 2.2, 4.4, 3.4, 1.8, 2.5, 4.1, 3.5], backgroundColor: '#f59e0b' }
                ]
            },
            {
                id: 'chart-kec-bruno',
                title: 'ANGGARAN DESA DI KECAMATAN BRUNO TAHUN 2021',
                footer: 'Anggaran Desa di Kecamatan Bruno Tahun 2021 berdasarkan data dari aplikasi siskuedes',
                labels: desaLabels, maxY: 10, stepY: 3, showValues: true,
                datasets: [
                    { label: 'Pendapatan', data: [4.9, 5.7, 5.3, 4.6, 4.9, 4.0, 3.2, 3.9], backgroundColor: '#2563eb' },
                    { label: 'Belanja', data: [5.1, 2.2, 3.8, 3.4, 4.4, 3.3, 4.0, 2.7], backgroundColor: '#f59e0b' }
                ]
            },
            {
                id: 'chart-kec-gebang',
                title: 'ANGGARAN DESA DI KECAMATAN GEBANG TAHUN 2021',
                footer: 'Anggaran Desa di Kecamatan Gebang Tahun 2021 berdasarkan data dari aplikasi siskuedes',
                labels: desaLabels, maxY: 10, stepY: 3, showValues: true,
                datasets: [
                    { label: 'Pendapatan', data: [4.1, 5.3, 3.5, 2.8, 3.4, 3.3, 5.6, 5.0], backgroundColor: '#2563eb' },
                    { label: 'Belanja', data: [3.2, 1.7, 3.0, 3.6, 1.7, 4.3, 4.0, 2.9], backgroundColor: '#f59e0b' }
                ]
            },
            {
                id: 'chart-kec-loano',
                title: 'ANGGARAN DESA DI KECAMATAN LOANO TAHUN 2021',
                footer: 'Anggaran Desa di Kecamatan Loano Tahun 2021 berdasarkan data dari aplikasi siskuedes',
                labels: desaLabels, maxY: 10, stepY: 3, showValues: true,
                datasets: [
                    { label: 'Pendapatan', data: [2.3, 3.2, 3.2, 5.9, 5.3, 3.5, 5.1, 5.5], backgroundColor: '#2563eb' },
                    { label: 'Belanja', data: [5.4, 5.1, 4.5, 3.6, 4.7, 4.7, 3.3, 4.8], backgroundColor: '#f59e0b' }
                ]
            },
            {
                id: 'chart-kec-bener',
                title: 'ANGGARAN DESA DI KECAMATAN BENER TAHUN 2021',
                footer: 'Anggaran Desa di Kecamatan Bener Tahun 2021 berdasarkan data dari aplikasi siskuedes',
                labels: desaLabels, maxY: 10, stepY: 3, showValues: true,
                datasets: [
                    { label: 'Pendapatan', data: [3.9, 2.5, 3.6, 2.6, 6.0, 2.3, 3.6, 3.9], backgroundColor: '#2563eb' },
                    { label: 'Belanja', data: [2.0, 3.4, 5.5, 5.5, 4.9, 5.3, 1.9, 5.4], backgroundColor: '#f59e0b' }
                ]
            },
            // 4 Grafik Horizontal OPD (2019 - 2022)
            {
                id: 'chart-opd-2019',
                title: 'ANGGARAN OPD TAHUN 2019',
                footer: 'Anggaran tiap OPD Tahun 2019 berdasarkan data dari aplikasi SIMDA',
                labels: opdLabels, horizontal: true, maxX: 165, showValues: true,
                datasets: [
                    { label: 'Anggaran (Rp Miliar)', data: [144.6, 137.3, 126.2, 125.5, 125.3, 106.1, 90.2, 49.4, 35.8, 20.9], backgroundColor: '#1d4ed8' }
                ]
            },
            {
                id: 'chart-opd-2020',
                title: 'ANGGARAN OPD TAHUN 2020',
                footer: 'Anggaran tiap OPD Tahun 2020 berdasarkan data dari aplikasi SIMDA',
                labels: opdLabels, horizontal: true, maxX: 180, showValues: true,
                datasets: [
                    { label: 'Anggaran (Rp Miliar)', data: [158.9, 157.2, 149.7, 147.8, 143.6, 143.0, 74.2, 60.4, 57.4, 28.3], backgroundColor: '#1d4ed8' }
                ]
            },
            {
                id: 'chart-opd-2021',
                title: 'ANGGARAN OPD TAHUN 2021',
                footer: 'Anggaran tiap OPD Tahun 2021 berdasarkan data dari aplikasi SIMDA',
                labels: opdLabels, horizontal: true, maxX: 175, showValues: true,
                datasets: [
                    { label: 'Anggaran (Rp Miliar)', data: [154.6, 142.1, 123.4, 99.5, 85.5, 81.2, 61.8, 40.7, 30.4, 26.1], backgroundColor: '#1d4ed8' }
                ]
            },
            {
                id: 'chart-opd-2022',
                title: 'ANGGARAN OPD TAHUN 2022',
                footer: 'Anggaran tiap OPD Tahun 2022 berdasarkan data dari aplikasi SIMDA',
                labels: opdLabels, horizontal: true, maxX: 170, showValues: true,
                datasets: [
                    { label: 'Anggaran (Rp Miliar)', data: [147.3, 135.3, 125.3, 125.2, 91.2, 89.8, 83.2, 37.5, 29.7, 22.1], backgroundColor: '#1d4ed8' }
                ]
            }
        ];

        const chartInstances = {};
        const container = document.getElementById('chartsContainer');

        chartsConfig.forEach(cfg => {
            const card = document.createElement('section');
            card.className = 'chart-card';

            const showLegend = cfg.datasets.length > 1;
            const legendHTML = showLegend
                ? `<div class="chart-legend">
                    ${cfg.datasets.map(ds => `
                        <span class="legend-item">
                            <span class="legend-dot" style="background:${ds.backgroundColor}"></span>
                            ${ds.label}
                        </span>
                    `).join('')}
                   </div>`
                : '';

            card.innerHTML = `
                <div class="chart-card-header">
                    <div>
                        <div class="chart-title">${cfg.title}</div>
                        ${legendHTML}
                    </div>
                    <button type="button" class="btn-reload" onclick="reloadChart('${cfg.id}')">Muat Ulang</button>
                </div>
                <div class="chart-body ${cfg.horizontal ? 'tall' : ''}">
                    <canvas id="${cfg.id}"></canvas>
                </div>
                <div class="chart-footer-note">${cfg.footer}</div>
            `;

            container.appendChild(card);

            const ctx = document.getElementById(cfg.id).getContext('2d');
            chartInstances[cfg.id] = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: cfg.labels,
                    datasets: cfg.datasets.map(ds => ({
                        ...ds,
                        borderRadius: 3,
                        barPercentage: cfg.horizontal ? 0.72 : 0.65,
                        categoryPercentage: cfg.horizontal ? 0.85 : 0.72
                    }))
                },
                options: {
                    indexAxis: cfg.horizontal ? 'y' : 'x',
                    responsive: true,
                    maintainAspectRatio: false,
                    animation: {
                        duration: 750,
                        easing: 'easeOutQuart'
                    },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#0f172a',
                            padding: 10,
                            cornerRadius: 6
                        },
                        barValuePlugin: cfg.showValues
                    },
                    scales: cfg.horizontal ? {
                        x: {
                            beginAtZero: true,
                            max: cfg.maxX,
                            grid: { color: '#f1f5f9' },
                            ticks: { display: false },
                            border: { display: false }
                        },
                        y: {
                            grid: { display: false },
                            ticks: { color: '#334155', font: { size: 11.5, weight: '600' } }
                        }
                    } : {
                        x: {
                            grid: { display: false },
                            ticks: {
                                color: '#334155',
                                font: { size: 11, weight: '500' },
                                maxRotation: cfg.labels.length > 10 ? 35 : 0,
                                minRotation: cfg.labels.length > 10 ? 35 : 0
                            }
                        },
                        y: {
                            beginAtZero: true,
                            max: cfg.maxY,
                            ticks: {
                                stepSize: cfg.stepY,
                                color: '#64748b',
                                font: { size: 11 }
                            },
                            grid: { color: '#e2e8f0' },
                            border: { display: false }
                        }
                    }
                },
                plugins: cfg.showValues ? [barValuePlugin] : []
            });
        });

        function reloadChart(id) {
            const chart = chartInstances[id];
            if (!chart) return;
            chart.reset();
            chart.update();
        }
    </script>
    <script src="{{ asset('js/dashboard-sidebar-hover.js') }}"></script>
<script src="{{ asset('js/dashboard-add-data-btn.js') }}"></script>
</body>
</html>


