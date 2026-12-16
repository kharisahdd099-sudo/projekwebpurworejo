<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaduan - Dashboard E-Government</title>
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

        /* ================= AREA DASHBOARD PENGADUAN ================= */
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
            padding: 4px;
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

        .grid-3-cols {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }

        .grid-2-cols {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }

        .grid-1-col {
            display: grid;
            grid-template-columns: minmax(0, 1fr);
            gap: 20px;
            margin-bottom: 20px;
        }

        .chart-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        .chart-card-header {
            padding: 16px 20px 6px;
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
            letter-spacing: 0.35px;
            line-height: 1.4;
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
            padding: 8px 18px 18px;
            position: relative;
            height: 285px;
            flex: 1;
        }

        .chart-body.tall {
            height: 315px;
        }

        .chart-footer-note {
            background: #e5e7eb;
            text-align: center;
            padding: 11px 16px;
            font-size: 12px;
            font-weight: 600;
            color: #334155;
            border-top: 1px solid #d1d5db;
            line-height: 1.45;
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

        @media (max-width: 1200px) {
            .grid-3-cols {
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
            .grid-3-cols,
            .grid-2-cols {
                grid-template-columns: 1fr;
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
                <a href="{{ route('webpromotor.pengaduan.index') }}" class="sidebar-link {{ request()->routeIs('pengaduan.*') ? 'active' : '' }}">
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

        <!-- AREA GRAFIK PENGADUAN -->
        <main class="content-area">
            <div class="page-header">
                <div class="page-icon">
                    <img src="{{ asset('images/Pengaduan.jpg') }}" onerror="this.style.display='none'; this.parentElement.innerHTML='<i class=\'fa-solid fa-headset\'></i>';" alt="Ikon Aplikasi Porjo">
                </div>
                <div class="page-title-box">
                    <h1>PENGADUAN</h1>
                    <p>Dashboard E-Government</p>
                </div>
            </div>

            <!-- BARIS 1: 3 KARTU GRAFIK AREA -->
            <div class="grid-3-cols">
                <section class="chart-card">
                    <div class="chart-card-header">
                        <div class="chart-title">JUMLAH PENGGUNA APLIKASI PORJO</div>
                        <button type="button" class="btn-reload" onclick="reloadChart('chart-pengguna-porjo')">Muat Ulang</button>
                    </div>
                    <div class="chart-body">
                        <canvas id="chart-pengguna-porjo"></canvas>
                    </div>
                    <div class="chart-footer-note">Jumlah pengguna aplikasi porjo berdasarkan tahun pembuatan akun</div>
                </section>

                <section class="chart-card">
                    <div class="chart-card-header">
                        <div class="chart-title">JUMLAH PENGADUAN PORJO DISERTAI DATA DUKUNG</div>
                        <button type="button" class="btn-reload" onclick="reloadChart('chart-aduan-dukung')">Muat Ulang</button>
                    </div>
                    <div class="chart-body">
                        <canvas id="chart-aduan-dukung"></canvas>
                    </div>
                    <div class="chart-footer-note">Total pengaduan yang disertai data dukung dan dikelompokkan berdasarkan tahun pengaduan tersebut dibuat</div>
                </section>

                <section class="chart-card">
                    <div class="chart-card-header">
                        <div class="chart-title">JUMLAH ADUAN DIALIHKAN KE OPD YANG SESUAI</div>
                        <button type="button" class="btn-reload" onclick="reloadChart('chart-aduan-opd')">Muat Ulang</button>
                    </div>
                    <div class="chart-body">
                        <canvas id="chart-aduan-opd"></canvas>
                    </div>
                    <div class="chart-footer-note">Total pengaduan yang dialihkan ke OPD yang sesuai dengan hashtag atau isi pengaduan</div>
                </section>
            </div>

            <!-- BARIS 2: 2 KARTU GRAFIK GENDER -->
            <div class="grid-2-cols">
                <section class="chart-card">
                    <div class="chart-card-header">
                        <div class="chart-title">JUMLAH PEREMPUAN PENGGUNA APLIKASI PORJO</div>
                        <button type="button" class="btn-reload" onclick="reloadChart('chart-perempuan-porjo')">Muat Ulang</button>
                    </div>
                    <div class="chart-body">
                        <canvas id="chart-perempuan-porjo"></canvas>
                    </div>
                    <div class="chart-footer-note">Jumlah pengguna perempuan berdasarkan tahun pembuatan akun</div>
                </section>

                <section class="chart-card">
                    <div class="chart-card-header">
                        <div class="chart-title">JUMLAH LAKI-LAKI PENGGUNA APLIKASI PORJO</div>
                        <button type="button" class="btn-reload" onclick="reloadChart('chart-lakilaki-porjo')">Muat Ulang</button>
                    </div>
                    <div class="chart-body">
                        <canvas id="chart-lakilaki-porjo"></canvas>
                    </div>
                    <div class="chart-footer-note">Jumlah pengguna laki-laki berdasarkan tahun pembuatan akun</div>
                </section>
            </div>

            <!-- BARIS 3: GRAFIK HASTAG -->
            <div class="grid-1-col">
                <section class="chart-card">
                    <div class="chart-card-header">
                        <div class="chart-title">JUMLAH ADUAN BERDASARKAN HASTAG</div>
                        <button type="button" class="btn-reload" onclick="reloadChart('chart-aduan-hastag')">Muat Ulang</button>
                    </div>
                    <div class="chart-body tall">
                        <canvas id="chart-aduan-hastag"></canvas>
                    </div>
                    <div class="chart-footer-note">Jumlah aduan yang masuk berdasarkan hastag atau kategori dari pengaduan</div>
                </section>
            </div>

            <!-- BARIS 4: GRAFIK PER DINAS -->
            <div class="grid-1-col">
                <section class="chart-card">
                    <div class="chart-card-header">
                        <div class="chart-title">JUMLAH ADUAN MASUK PER DINAS</div>
                        <button type="button" class="btn-reload" onclick="reloadChart('chart-aduan-dinas')">Muat Ulang</button>
                    </div>
                    <div class="chart-body tall">
                        <canvas id="chart-aduan-dinas"></canvas>
                    </div>
                    <div class="chart-footer-note">Jumlah aduan yang masuk ke tiap-tiap OPD yang melalui 2 jalur pengaduan yaitu melalui media sosial dan melalui aplikasi porjo</div>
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

        // Plugin label angka di atas titik
        const pointTopLabelPlugin = {
            id: 'pointTopLabelPlugin',
            afterDatasetsDraw(chart) {
                const showLabels = chart.options.plugins.pointTopLabelPlugin?.enabled !== false;
                if (!showLabels) return;

                const { ctx } = chart;
                ctx.save();
                ctx.font = '600 10.5px "Plus Jakarta Sans", sans-serif';
                ctx.textAlign = 'center';
                ctx.textBaseline = 'bottom';

                chart.data.datasets.forEach((ds, dsIdx) => {
                    const meta = chart.getDatasetMeta(dsIdx);
                    if (meta.hidden) return;
                    meta.data.forEach((pt, idx) => {
                        const val = ds.data[idx];
                        if (val === null || val === undefined) return;
                        ctx.fillStyle = ds.borderColor || '#334155';
                        ctx.fillText(Number(val).toLocaleString('id-ID'), pt.x, pt.y - 7);
                    });
                });
                ctx.restore();
            }
        };

        Chart.register(pointTopLabelPlugin);

        const chartInstances = {};

        function createAreaYearChart(canvasId, val2025, val2026, maxY, stepY, color = '#1d4ed8', fillBg = 'rgba(59, 130, 246, 0.12)') {
            const ctx = document.getElementById(canvasId).getContext('2d');
            chartInstances[canvasId] = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: ['2025', '2026'],
                    datasets: [{
                        label: 'Jumlah',
                        data: [val2025, val2026],
                        borderColor: color,
                        backgroundColor: fillBg,
                        pointBackgroundColor: color,
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 1.5,
                        pointRadius: 4,
                        pointHoverRadius: 5.5,
                        borderWidth: 2.2,
                        tension: 0,
                        fill: true
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    layout: {
                        padding: { top: 18, right: 24, left: 6, bottom: 2 }
                    },
                    animation: {
                        duration: 650,
                        easing: 'easeOutQuart'
                    },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#0f172a',
                            padding: 9,
                            cornerRadius: 6,
                            callbacks: {
                                label: ctx => `${Number(ctx.raw).toLocaleString('id-ID')}`
                            }
                        }
                    },
                    scales: {
                        x: {
                            offset: true,
                            grid: { display: false },
                            border: { color: '#cbd5e1' },
                            ticks: {
                                color: '#64748b',
                                font: { size: 11, weight: '500' },
                                padding: 6
                            }
                        },
                        y: {
                            min: 0,
                            max: maxY,
                            border: { color: '#cbd5e1' },
                            grid: { color: '#f1f5f9', tickLength: 4 },
                            ticks: {
                                stepSize: stepY,
                                color: '#64748b',
                                font: { size: 10.5 },
                                callback: val => Number(val).toLocaleString('id-ID')
                            }
                        }
                    }
                }
            });
        }

        // Baris 1
        createAreaYearChart('chart-pengguna-porjo', 4200, 6800, 7500, 1000, '#1d4ed8', 'rgba(59, 130, 246, 0.13)');
        createAreaYearChart('chart-aduan-dukung', 620, 1050, 1150, 200, '#1d4ed8', 'rgba(59, 130, 246, 0.13)');
        createAreaYearChart('chart-aduan-opd', 980, 1500, 1650, 200, '#1d4ed8', 'rgba(59, 130, 246, 0.13)');

        // Baris 2
        createAreaYearChart('chart-perempuan-porjo', 1900, 3100, 3400, 500, '#1d4ed8', 'rgba(59, 130, 246, 0.13)');
        createAreaYearChart('chart-lakilaki-porjo', 2300, 3700, 4000, 500, '#1d4ed8', 'rgba(59, 130, 246, 0.13)');

        // Baris 3: Jumlah Aduan Berdasarkan Hastag
        (function () {
            const ctx = document.getElementById('chart-aduan-hastag').getContext('2d');
            chartInstances['chart-aduan-hastag'] = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: ['2025', '2026'],
                    datasets: [
                        {
                            label: '#jalan',
                            data: [520, 780],
                            borderColor: '#1d4ed8',
                            backgroundColor: '#1d4ed8',
                            pointBackgroundColor: '#1d4ed8',
                            pointRadius: 4,
                            borderWidth: 2.2,
                            tension: 0,
                            fill: false
                        },
                        {
                            label: '#sampah',
                            data: [310, 460],
                            borderColor: '#ea580c',
                            backgroundColor: '#ea580c',
                            pointBackgroundColor: '#ea580c',
                            pointRadius: 4,
                            borderWidth: 2.2,
                            tension: 0,
                            fill: false
                        },
                        {
                            label: '#air',
                            data: [200, 290],
                            borderColor: '#16a34a',
                            backgroundColor: '#16a34a',
                            pointBackgroundColor: '#16a34a',
                            pointRadius: 4,
                            borderWidth: 2.2,
                            tension: 0,
                            fill: false
                        },
                        {
                            label: '#listrik',
                            data: [120, 180],
                            borderColor: '#9333ea',
                            backgroundColor: '#9333ea',
                            pointBackgroundColor: '#9333ea',
                            pointRadius: 4,
                            borderWidth: 2.2,
                            tension: 0,
                            fill: false
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    layout: {
                        padding: { top: 14, right: 32, left: 6, bottom: 2 }
                    },
                    animation: {
                        duration: 650,
                        easing: 'easeOutQuart'
                    },
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top',
                            align: 'start',
                            labels: {
                                usePointStyle: true,
                                pointStyle: 'circle',
                                boxWidth: 8,
                                padding: 18,
                                color: '#475569',
                                font: { size: 11, weight: '500' }
                            }
                        },
                        pointTopLabelPlugin: { enabled: false },
                        tooltip: {
                            backgroundColor: '#0f172a',
                            padding: 9,
                            cornerRadius: 6
                        }
                    },
                    scales: {
                        x: {
                            offset: true,
                            grid: { display: false },
                            border: { color: '#cbd5e1' },
                            ticks: {
                                color: '#64748b',
                                font: { size: 11, weight: '500' },
                                padding: 6
                            }
                        },
                        y: {
                            min: 0,
                            max: 850,
                            border: { color: '#cbd5e1' },
                            grid: { color: '#f1f5f9', tickLength: 4 },
                            ticks: {
                                stepSize: 200,
                                color: '#64748b',
                                font: { size: 10.5 },
                                callback: val => val > 800 ? '' : val
                            }
                        }
                    }
                }
            });
        })();

        // Baris 4: Jumlah Aduan Masuk Per Dinas
        (function () {
            const ctx = document.getElementById('chart-aduan-dinas').getContext('2d');
            chartInstances['chart-aduan-dinas'] = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: ['Dinkes', 'Dindik', 'DPUPR', 'DLH', 'Dishub', 'Disdukcapil', 'Dinsos', 'Satpol PP', 'Diskominfo', 'DPMPTSP'],
                    datasets: [
                        {
                            label: 'Media sosial',
                            data: [120, 95, 260, 210, 140, 180, 95, 65, 80, 90],
                            borderColor: '#1d4ed8',
                            backgroundColor: '#1d4ed8',
                            pointBackgroundColor: '#1d4ed8',
                            pointRadius: 3.8,
                            borderWidth: 2,
                            tension: 0,
                            fill: false
                        },
                        {
                            label: 'Aplikasi Porjo',
                            data: [210, 150, 420, 345, 230, 305, 160, 115, 135, 150],
                            borderColor: '#ea580c',
                            backgroundColor: '#ea580c',
                            pointBackgroundColor: '#ea580c',
                            pointRadius: 3.8,
                            borderWidth: 2,
                            tension: 0,
                            fill: false
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    layout: {
                        padding: { top: 14, right: 16, left: 6, bottom: 2 }
                    },
                    animation: {
                        duration: 650,
                        easing: 'easeOutQuart'
                    },
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top',
                            align: 'start',
                            labels: {
                                usePointStyle: true,
                                pointStyle: 'circle',
                                boxWidth: 8,
                                padding: 18,
                                color: '#475569',
                                font: { size: 11, weight: '500' }
                            }
                        },
                        pointTopLabelPlugin: { enabled: false },
                        tooltip: {
                            backgroundColor: '#0f172a',
                            padding: 9,
                            cornerRadius: 6
                        }
                    },
                    scales: {
                        x: {
                            offset: true,
                            grid: { display: false },
                            border: { color: '#cbd5e1' },
                            ticks: {
                                color: '#64748b',
                                font: { size: 10.5, weight: '500' },
                                padding: 6
                            }
                        },
                        y: {
                            min: 0,
                            max: 440,
                            border: { color: '#cbd5e1' },
                            grid: { color: '#f1f5f9', tickLength: 4 },
                            ticks: {
                                stepSize: 50,
                                color: '#64748b',
                                font: { size: 10.5 },
                                callback: val => val > 400 ? '' : val
                            }
                        }
                    }
                }
            });
        })();

        function reloadChart(id) {
            const chart = chartInstances[id];
            if (!chart) return;
            chart.reset();
            chart.update();
        }
    </script>

<script src="{{ asset('js/dashboard-add-data-btn.js') }}"></script>
</body>
</html>









