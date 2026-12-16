<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Layanan Kependudukan - Dashboard E-Government</title>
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

        /* ================= AREA LAYANAN KEPENDUDUKAN ================= */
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
            color: #dc2626;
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
            letter-spacing: 0.2px;
        }

        .page-title-box p {
            font-size: 12.5px;
            color: #64748b;
            margin-top: 2px;
        }

        .kependudukan-stack {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .kependudukan-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 18px 20px 18px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
        }

        .kependudukan-card-title {
            font-size: 11.5px;
            font-weight: 700;
            color: #334155;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            margin-bottom: 6px;
        }

        .kependudukan-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 8px;
        }

        .kependudukan-legend {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 18px;
            flex-wrap: wrap;
            font-size: 11px;
            font-weight: 600;
            color: #475569;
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
            flex-shrink: 0;
        }

        .btn-reload:hover {
            background: #f8fafc;
            border-color: #94a3b8;
        }

        .kependudukan-chart-wrap {
            position: relative;
            height: 265px;
            margin-bottom: 12px;
        }

        .kependudukan-caption-bar {
            background: #e5e7eb;
            border-radius: 6px;
            padding: 11px 16px;
            text-align: center;
            font-size: 11.5px;
            font-weight: 700;
            color: #1e293b;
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
                <a href="{{ route('webpromotor.kependudukan.index') }}" class="active">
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

        <!-- AREA LAYANAN KEPENDUDUKAN -->
        <main class="content-area">
            <div class="page-header">
                <div class="page-icon">
                    <img src="{{ asset('images/DISDUKCAPIL.jpg') }}" onerror="this.style.display='none'; this.parentElement.innerHTML='<i class=\'fa-solid fa-id-card\'></i>';" alt="Layanan Kependudukan">
                </div>
                <div class="page-title-box">
                    <h1>Layanan Kependudukan</h1>
                    <p>Dashboard E-Government</p>
                </div>
            </div>

            <div class="kependudukan-stack">
                <!-- 1. DASHBOARD PELAYANAN ONLINE -->
                <section class="kependudukan-card">
                    <div class="kependudukan-card-title">DASHBOARD PELAYANAN ONLINE</div>
                    <div class="kependudukan-toolbar">
                        <div class="kependudukan-legend">
                            <span class="legend-item">
                                <span class="legend-line" style="background:#2563eb;"></span>
                                <span class="legend-dot" style="background:#2563eb;"></span>
                                <span>Pengajuan</span>
                            </span>
                            <span class="legend-item">
                                <span class="legend-line" style="background:#f97316;"></span>
                                <span class="legend-dot" style="background:#f97316;"></span>
                                <span>Diproses</span>
                            </span>
                            <span class="legend-item">
                                <span class="legend-line" style="background:#16a34a;"></span>
                                <span class="legend-dot" style="background:#16a34a;"></span>
                                <span>Selesai</span>
                            </span>
                        </div>
                        <button type="button" class="btn-reload" onclick="reloadKependudukanChart('chart-pelayanan-online')">Muat Ulang</button>
                    </div>

                    <div class="kependudukan-chart-wrap">
                        <canvas id="chart-pelayanan-online"></canvas>
                    </div>

                    <div class="kependudukan-caption-bar">Statistik Pelayanan Online Kependudukan Tahun 2025 – 2026</div>
                </section>

                <!-- 2. PENERBITAN DOKUMEN KEPENDUDUKAN -->
                <section class="kependudukan-card">
                    <div class="kependudukan-card-title">PENERBITAN DOKUMEN KEPENDUDUKAN</div>
                    <div class="kependudukan-toolbar">
                        <div class="kependudukan-legend">
                            <span class="legend-item">
                                <span class="legend-line" style="background:#2563eb;"></span>
                                <span class="legend-dot" style="background:#2563eb;"></span>
                                <span>KTP-el</span>
                            </span>
                            <span class="legend-item">
                                <span class="legend-line" style="background:#dc2626;"></span>
                                <span class="legend-dot" style="background:#dc2626;"></span>
                                <span>Kartu Keluarga</span>
                            </span>
                            <span class="legend-item">
                                <span class="legend-line" style="background:#16a34a;"></span>
                                <span class="legend-dot" style="background:#16a34a;"></span>
                                <span>Akta Kelahiran</span>
                            </span>
                            <span class="legend-item">
                                <span class="legend-line" style="background:#7c3aed;"></span>
                                <span class="legend-dot" style="background:#7c3aed;"></span>
                                <span>KIA</span>
                            </span>
                        </div>
                        <button type="button" class="btn-reload" onclick="reloadKependudukanChart('chart-penerbitan-dokumen')">Muat Ulang</button>
                    </div>

                    <div class="kependudukan-chart-wrap">
                        <canvas id="chart-penerbitan-dokumen"></canvas>
                    </div>

                    <div class="kependudukan-caption-bar">Statistik Penerbitan Dokumen Kependudukan Bulanan Tahun 2025 – 2026</div>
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

        // Garis pemisah vertikal putus-putus di antara Des 25 (index 11) dan Jan 26 (index 12)
        const yearDividerPlugin = {
            id: 'yearDividerPlugin',
            beforeDatasetsDraw(chart) {
                const { ctx, chartArea, scales } = chart;
                if (!chartArea || !scales.x) return;

                const xDec25 = scales.x.getPixelForValue(11);
                const xJan26 = scales.x.getPixelForValue(12);
                const splitX = (xDec25 + xJan26) / 2;

                ctx.save();
                ctx.beginPath();
                ctx.setLineDash([4, 4]);
                ctx.lineWidth = 1.2;
                ctx.strokeStyle = '#cbd5e1';
                ctx.moveTo(splitX, chartArea.top);
                ctx.lineTo(splitX, chartArea.bottom);
                ctx.stroke();
                ctx.restore();
            }
        };

        Chart.register(yearDividerPlugin);

        const periods = [
            'Jan 25', 'Feb 25', 'Mar 25', 'Apr 25', 'Mei 25', 'Jun 25',
            'Jul 25', 'Agu 25', 'Sep 25', 'Okt 25', 'Nov 25', 'Des 25',
            'Jan 26', 'Feb 26', 'Mar 26', 'Apr 26', 'Mei 26', 'Jun 26',
            'Jul 26', 'Agu 26', 'Sep 26', 'Okt 26', 'Nov 26', 'Des 26'
        ];

        const kependudukanCharts = {};

        function createKependudukanChart(canvasId, datasets, yTitle, minVal, maxVal, stepSize) {
            const ctx = document.getElementById(canvasId).getContext('2d');
            kependudukanCharts[canvasId] = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: periods,
                    datasets: datasets.map((ds) => ({
                        label: ds.label,
                        data: ds.data,
                        borderColor: ds.color,
                        backgroundColor: ds.color,
                        borderWidth: 2,
                        pointRadius: 3,
                        pointHoverRadius: 5,
                        tension: 0.08,
                        fill: false
                    }))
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
                            border: {
                                display: true,
                                color: '#cbd5e1'
                            },
                            ticks: {
                                maxRotation: 65,
                                minRotation: 65,
                                autoSkip: false,
                                color: '#64748b',
                                font: { size: 9 }
                            }
                        },
                        y: {
                            min: minVal,
                            max: maxVal,
                            title: {
                                display: true,
                                text: yTitle,
                                color: '#64748b',
                                font: { size: 10.5, weight: '500' }
                            },
                            border: {
                                display: false
                            },
                            grid: {
                                color: '#f1f5f9'
                            },
                            ticks: {
                                stepSize: stepSize,
                                color: '#64748b',
                                font: { size: 9.5 }
                            }
                        }
                    }
                }
            });
        }

        // 1. Dashboard Pelayanan Online
        createKependudukanChart(
            'chart-pelayanan-online',
            [
                {
                    label: 'Pengajuan',
                    color: '#2563eb',
                    data: [515, 562, 595, 566, 549, 588, 545, 535, 484, 536, 529, 536, 563, 602, 621, 630, 611, 640, 594, 571, 558, 512, 574, 584]
                },
                {
                    label: 'Diproses',
                    color: '#f97316',
                    data: [428, 456, 459, 497, 472, 455, 439, 436, 434, 411, 405, 462, 453, 516, 517, 516, 515, 519, 504, 471, 475, 491, 465, 470]
                },
                {
                    label: 'Selesai',
                    color: '#16a34a',
                    data: [383, 404, 432, 439, 430, 442, 381, 382, 419, 403, 404, 424, 464, 469, 481, 471, 485, 465, 448, 432, 430, 424, 448, 435]
                }
            ],
            'Jumlah permohonan',
            370,
            660,
            50
        );

        // 2. Penerbitan Dokumen Kependudukan
        createKependudukanChart(
            'chart-penerbitan-dokumen',
            [
                {
                    label: 'KTP-el',
                    color: '#2563eb',
                    data: [898, 1008, 998, 1044, 1040, 1022, 971, 868, 875, 868, 851, 926, 949, 989, 1088, 1096, 1068, 1036, 1014, 980, 956, 962, 970, 1028]
                },
                {
                    label: 'Kartu Keluarga',
                    color: '#dc2626',
                    data: [715, 756, 762, 775, 796, 762, 738, 646, 622, 692, 706, 765, 788, 818, 842, 825, 874, 818, 816, 778, 762, 772, 756, 790]
                },
                {
                    label: 'Akta Kelahiran',
                    color: '#16a34a',
                    data: [438, 475, 526, 504, 526, 510, 486, 468, 426, 448, 476, 458, 496, 514, 550, 536, 576, 530, 492, 526, 502, 492, 502, 510]
                },
                {
                    label: 'KIA',
                    color: '#7c3aed',
                    data: [252, 274, 286, 290, 284, 270, 264, 265, 260, 244, 250, 272, 282, 298, 290, 304, 302, 300, 274, 288, 274, 274, 266, 284]
                }
            ],
            'Jumlah dokumen',
            200,
            1140,
            200
        );

        function reloadKependudukanChart(id) {
            const chart = kependudukanCharts[id];
            if (!chart) return;
            chart.reset();
            chart.update();
        }
    </script>

<script src="{{ asset('js/dashboard-add-data-btn.js') }}"></script>
</body>
</html>


