<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JDIHN - Dashboard E-Government</title>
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

        /* ================= AREA JDIHN ================= */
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
            color: #2563eb;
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

        .grid-2-cols {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
            align-items: stretch;
        }

        .jdihn-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 18px 20px 18px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .jdihn-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 12px;
        }

        .jdihn-card-title {
            font-size: 12px;
            font-weight: 700;
            color: #334155;
            text-transform: uppercase;
            letter-spacing: 0.3px;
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

        .jdihn-pie-body {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 28px;
            min-height: 225px;
            padding: 8px 0 14px;
        }

        .jdihn-canvas-box {
            position: relative;
            width: 185px;
            height: 185px;
            flex-shrink: 0;
        }

        .jdihn-legend {
            display: flex;
            flex-direction: column;
            gap: 9px;
            font-size: 11.5px;
            font-weight: 500;
            color: #475569;
        }

        .jdihn-legend-item {
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .jdihn-swatch {
            width: 10px;
            height: 10px;
            border-radius: 2px;
            flex-shrink: 0;
        }

        .jdihn-caption-bar {
            background: #e5e7eb;
            border-radius: 6px;
            padding: 12px 16px;
            text-align: center;
            font-size: 11.5px;
            font-weight: 600;
            color: #334155;
        }

        .jdihn-sample-note {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 280px;
            font-size: 12px;
            font-style: italic;
            color: #94a3b8;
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

        @media (max-width: 1100px) {
            .grid-2-cols {
                grid-template-columns: 1fr;
            }
            .jdihn-sample-note {
                min-height: 60px;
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
                <a href="{{ route('webpromotor.jdihn.index') }}" class="active">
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

        <!-- AREA JDIHN -->
        <main class="content-area">
            <div class="page-header">
                <div class="page-icon">
                    <img src="{{ asset('images/JDIHN.jpg') }}" onerror="this.style.display='none'; this.parentElement.innerHTML='<i class=\'fa-solid fa-scale-balanced\'></i>';" alt="JDIHN">
                </div>
                <div class="page-title-box">
                    <h1>JDIHN</h1>
                    <p>Dashboard E-Goverment</p>
                </div>
            </div>

            <div class="grid-2-cols">
                <!-- KARTU 1: TOTAL PRODUK HUKUM -->
                <section class="jdihn-card">
                    <div class="jdihn-card-header">
                        <div class="jdihn-card-title">TOTAL PRODUK HUKUM</div>
                        <button type="button" class="btn-reload" onclick="reloadJdihnChart('chart-produk-hukum')">Muat Ulang</button>
                    </div>
                    <div class="jdihn-pie-body">
                        <div class="jdihn-canvas-box">
                            <canvas id="chart-produk-hukum"></canvas>
                        </div>
                        <div class="jdihn-legend">
                            <span class="jdihn-legend-item">
                                <span class="jdihn-swatch" style="background:#295582;"></span>
                                <span>2025 (254)</span>
                            </span>
                            <span class="jdihn-legend-item">
                                <span class="jdihn-swatch" style="background:#46a996;"></span>
                                <span>2026 (301)</span>
                            </span>
                        </div>
                    </div>
                    <div class="jdihn-caption-bar">Total produk hukum setiap tahun</div>
                </section>

                <!-- KARTU 2: JUMLAH PERDA -->
                <section class="jdihn-card">
                    <div class="jdihn-card-header">
                        <div class="jdihn-card-title">JUMLAH PERDA</div>
                        <button type="button" class="btn-reload" onclick="reloadJdihnChart('chart-perda')">Muat Ulang</button>
                    </div>
                    <div class="jdihn-pie-body">
                        <div class="jdihn-canvas-box">
                            <canvas id="chart-perda"></canvas>
                        </div>
                        <div class="jdihn-legend">
                            <span class="jdihn-legend-item">
                                <span class="jdihn-swatch" style="background:#295582;"></span>
                                <span>2025 (9)</span>
                            </span>
                            <span class="jdihn-legend-item">
                                <span class="jdihn-swatch" style="background:#46a996;"></span>
                                <span>2026 (12)</span>
                            </span>
                        </div>
                    </div>
                    <div class="jdihn-caption-bar">Jumlah Peraturan Daerah Setiap Tahun Berdasarkan Tanggal Penetapan</div>
                </section>

                <!-- KARTU 3: JUMLAH PERBUP -->
                <section class="jdihn-card">
                    <div class="jdihn-card-header">
                        <div class="jdihn-card-title">JUMLAH PERBUP</div>
                        <button type="button" class="btn-reload" onclick="reloadJdihnChart('chart-perbup')">Muat Ulang</button>
                    </div>
                    <div class="jdihn-pie-body">
                        <div class="jdihn-canvas-box">
                            <canvas id="chart-perbup"></canvas>
                        </div>
                        <div class="jdihn-legend">
                            <span class="jdihn-legend-item">
                                <span class="jdihn-swatch" style="background:#295582;"></span>
                                <span>2025 (79)</span>
                            </span>
                            <span class="jdihn-legend-item">
                                <span class="jdihn-swatch" style="background:#46a996;"></span>
                                <span>2026 (93)</span>
                            </span>
                        </div>
                    </div>
                    <div class="jdihn-caption-bar">Jumlah Peraturan Bupati Setiap Tahun Berdasarkan Tanggal Penetapan</div>
                </section>

                <!-- SLOT KANAN BAWAH -->
                <div class="jdihn-sample-note">*Data contoh (ilustrasi)</div>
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

        // Plugin persentase di tengah tiap potongan pie chart
        const piePercentLabelPlugin = {
            id: 'piePercentLabelPlugin',
            afterDatasetsDraw(chart) {
                const { ctx } = chart;
                const ds = chart.data.datasets[0];
                const meta = chart.getDatasetMeta(0);
                if (!ds || !meta || !meta.data) return;

                const total = ds.data.reduce((acc, v) => acc + (Number(v) || 0), 0);
                if (!total) return;

                ctx.save();
                ctx.font = '700 10.5px "Plus Jakarta Sans", sans-serif';
                ctx.fillStyle = '#ffffff';
                ctx.textAlign = 'center';
                ctx.textBaseline = 'middle';

                meta.data.forEach((arc, idx) => {
                    const val = Number(ds.data[idx] || 0);
                    const pct = Math.round((val / total) * 100) + '%';
                    const pos = arc.tooltipPosition();
                    ctx.fillText(pct, pos.x, pos.y);
                });

                ctx.restore();
            }
        };

        Chart.register(piePercentLabelPlugin);

        const jdihnCharts = {};

        function createJdihnPieChart(canvasId, val2025, val2026) {
            const ctx = document.getElementById(canvasId).getContext('2d');
            jdihnCharts[canvasId] = new Chart(ctx, {
                type: 'pie',
                data: {
                    labels: ['2025', '2026'],
                    datasets: [
                        {
                            data: [val2025, val2026],
                            backgroundColor: ['#295582', '#46a996'],
                            borderColor: '#ffffff',
                            borderWidth: 2
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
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
                    }
                }
            });
        }

        // 1. Total Produk Hukum (2025: 254 -> 46%, 2026: 301 -> 54%)
        createJdihnPieChart('chart-produk-hukum', 254, 301);

        // 2. Jumlah Perda (2025: 9 -> 43%, 2026: 12 -> 57%)
        createJdihnPieChart('chart-perda', 9, 12);

        // 3. Jumlah Perbup (2025: 79 -> 46%, 2026: 93 -> 54%)
        createJdihnPieChart('chart-perbup', 79, 93);

        function reloadJdihnChart(id) {
            const chart = jdihnCharts[id];
            if (!chart) return;
            chart.reset();
            chart.update();
        }
    </script>

<script src="{{ asset('js/dashboard-add-data-btn.js') }}"></script>
</body>
</html>


