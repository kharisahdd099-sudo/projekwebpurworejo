<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Barang dan Jasa - Dashboard E-Government</title>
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

        /* ================= AREA DASHBOARD BARANG DAN JASA ================= */
        .content-area {
            padding: 24px 28px 28px;
            flex: 1;
        }

        .page-header {
            display: flex;
            align-items: center;
            gap: 16px;
            margin-bottom: 22px;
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
            padding: 0;
            overflow: hidden;
            box-shadow: none;
            color: #2563eb;
            font-size: 18px;
            flex-shrink: 0;
        }

        .page-icon img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            background: #ffffff;
            mix-blend-mode: multiply;
            filter: contrast(1.06) brightness(1.03);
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
            align-items: center;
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
            padding: 10px 26px 22px;
            position: relative;
            height: 360px;
        }

        .chart-footer-note {
            background: #e5e7eb;
            text-align: center;
            padding: 10px 16px;
            font-size: 12px;
            font-weight: 600;
            color: #334155;
            border-top: 1px solid #d1d5db;
        }

        /* FOOTER HALAMAN */
        .page-footer {
            padding: 8px 28px 24px;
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
                <a href="{{ route('webpromotor.barang-jasa.index') }}" class="active">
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

        <!-- AREA GRAFIK -->
        <main class="content-area">
            <div class="page-header">
                <div class="page-icon">
                    <img src="{{ asset('images/LPSE.jpg') }}" onerror="this.style.display='none'; this.parentElement.innerHTML='<i class=\'fa-solid fa-boxes-stacked\'></i>';" alt="Ikon Data Barang dan Jasa">
                </div>
                <div class="page-title-box">
                    <h1>DATA BARANG DAN JASA</h1>
                    <p>Dashboard E-Government</p>
                </div>
            </div>

            <!-- GRAFIK 1: RENCANA UMUM PENGADAAN KAB. PURWOREJO -->
            <section class="chart-card">
                <div class="chart-card-header">
                    <div class="chart-title">RENCANA UMUM PENGADAAN KAB. PURWOREJO</div>
                    <button type="button" class="btn-reload" onclick="reloadChart('chart-rup')">Muat Ulang</button>
                </div>
                <div class="chart-body">
                    <canvas id="chart-rup"></canvas>
                </div>
                <div class="chart-footer-note">Rencana Umum Pengadaan (SIRUP) Kabupaten Purworejo</div>
            </section>

            <!-- GRAFIK 2: PENGADAAN TENDER & NON-TENDER -->
            <section class="chart-card">
                <div class="chart-card-header">
                    <div class="chart-title">PENGADAAN TENDER &amp; NON-TENDER</div>
                    <button type="button" class="btn-reload" onclick="reloadChart('chart-lpse')">Muat Ulang</button>
                </div>
                <div class="chart-body">
                    <canvas id="chart-lpse"></canvas>
                </div>
                <div class="chart-footer-note">Pengadaan tender &amp; non-tender di situs Lpse Kabupaten Purworejo</div>
            </section>
        </main>

        <footer class="page-footer">
            <a href="#">Copyright &copy; Diskominfo Kabupaten Purworejo</a>
            <a href="https://purworejokab.go.id" target="_blank">Purworejokab.go.id</a>
        </footer>
    </div>

    <script>
        // Toggle Sidebar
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

        // Plugin Label Angka di Atas Batang (Format Ribuan Titik ala Indonesia)
        const barTopLabelPlugin = {
            id: 'barTopLabelPlugin',
            afterDatasetsDraw(chart) {
                const { ctx } = chart;
                ctx.save();
                ctx.font = '500 11px "Plus Jakarta Sans", sans-serif';
                ctx.fillStyle = '#475569';
                ctx.textAlign = 'center';
                ctx.textBaseline = 'bottom';

                chart.data.datasets.forEach((dataset, datasetIndex) => {
                    const meta = chart.getDatasetMeta(datasetIndex);
                    if (meta.hidden) return;
                    meta.data.forEach((bar, index) => {
                        const val = dataset.data[index];
                        if (val === null || val === undefined) return;
                        const formatted = Number(val).toLocaleString('id-ID');
                        ctx.fillText(formatted, bar.x, bar.y - 4);
                    });
                });
                ctx.restore();
            }
        };

        Chart.register(barTopLabelPlugin);

        const chartInstances = {};

        function buildGroupedBarChart(canvasId, labels, data2025, data2026, yAxisTitle, maxY, stepY) {
            const ctx = document.getElementById(canvasId).getContext('2d');
            chartInstances[canvasId] = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels,
                    datasets: [
                        {
                            label: '2025',
                            data: data2025,
                            backgroundColor: '#4c84e8',
                            borderRadius: 2,
                            barPercentage: 0.78,
                            categoryPercentage: 0.44
                        },
                        {
                            label: '2026',
                            data: data2026,
                            backgroundColor: '#f59e35',
                            borderRadius: 2,
                            barPercentage: 0.78,
                            categoryPercentage: 0.44
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    layout: {
                        padding: { top: 14, right: 8, left: 4, bottom: 0 }
                    },
                    animation: {
                        duration: 700,
                        easing: 'easeOutQuart'
                    },
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top',
                            align: 'end',
                            labels: {
                                boxWidth: 18,
                                boxHeight: 11,
                                borderRadius: 2,
                                useBorderRadius: true,
                                padding: 14,
                                color: '#475569',
                                font: {
                                    family: '"Plus Jakarta Sans", sans-serif',
                                    size: 11.5,
                                    weight: '500'
                                }
                            }
                        },
                        tooltip: {
                            backgroundColor: '#0f172a',
                            padding: 10,
                            cornerRadius: 6,
                            callbacks: {
                                label: ctx => `${ctx.dataset.label}: ${Number(ctx.raw).toLocaleString('id-ID')}`
                            }
                        }
                    },
                    scales: {
                        x: {
                            grid: { display: false },
                            border: { color: '#94a3b8' },
                            ticks: {
                                color: '#334155',
                                font: {
                                    family: '"Plus Jakarta Sans", sans-serif',
                                    size: 11.5,
                                    weight: '500'
                                },
                                padding: 6
                            }
                        },
                        y: {
                            beginAtZero: true,
                            min: 0,
                            max: maxY,
                            border: { color: '#94a3b8' },
                            grid: {
                                color: '#f1f5f9',
                                tickLength: 5
                            },
                            title: {
                                display: true,
                                text: yAxisTitle,
                                color: '#1e293b',
                                font: {
                                    family: '"Plus Jakarta Sans", sans-serif',
                                    size: 12,
                                    weight: '600'
                                },
                                padding: { bottom: 6 }
                            },
                            ticks: {
                                stepSize: stepY,
                                color: '#475569',
                                font: {
                                    family: '"Plus Jakarta Sans", sans-serif',
                                    size: 11.5
                                },
                                callback: val => Number(val).toLocaleString('id-ID')
                            }
                        }
                    }
                }
            });
        }

        // Render Grafik 1: SIRUP
        buildGroupedBarChart(
            'chart-rup',
            ['Penyedia', 'Swakelola', 'Penyedia dalam Swakelola'],
            [1850, 620, 210],
            [1960, 690, 245],
            'Jumlah paket RUP',
            2250,
            500
        );

        // Render Grafik 2: LPSE Tender & Non-Tender
        buildGroupedBarChart(
            'chart-lpse',
            ['Tender', 'Seleksi', 'Pengadaan Langsung', 'E-Purchasing', 'Penunjukan Langsung'],
            [145, 12, 980, 420, 38],
            [158, 15, 1050, 510, 41],
            'Jumlah paket',
            1200,
            200
        );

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


