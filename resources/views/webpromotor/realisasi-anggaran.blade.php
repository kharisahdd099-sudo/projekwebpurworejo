<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Realisasi Anggaran - Dashboard E-Government</title>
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

        /* ================= AREA REALISASI ANGGARAN ================= */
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
            color: #d97706;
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

        .anggaran-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 18px 20px 18px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
            width: 100%;
        }

        .anggaran-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 14px;
        }

        .anggaran-card-title {
            font-size: 11px;
            font-weight: 700;
            color: #334155;
            text-transform: uppercase;
            letter-spacing: 0.35px;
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

        .anggaran-sub-heading {
            font-size: 12px;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 8px;
            padding-left: 44px;
        }

        .anggaran-chart-wrap {
            position: relative;
            height: 365px;
            margin-bottom: 12px;
        }

        .anggaran-legend {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 16px;
            font-size: 10.5px;
            font-weight: 500;
            color: #334155;
        }

        .legend-item {
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .legend-swatch {
            width: 11px;
            height: 7px;
            border-radius: 1.5px;
            display: inline-block;
        }

        .anggaran-caption-bar {
            background: #e5e7eb;
            border-radius: 6px;
            padding: 12px 16px;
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
            .anggaran-sub-heading {
                padding-left: 0;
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
                <a href="{{ route('webpromotor.realisasi-anggaran.index') }}" class="active">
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

        <!-- AREA REALISASI ANGGARAN -->
        <main class="content-area">
            <div class="page-header">
                <div class="page-icon">
                    <img src="{{ asset('images/realisasi-anggaran.jpg') }}" onerror="this.style.display='none'; this.parentElement.innerHTML='<i class=\'fa-solid fa-chart-pie\'></i>';" alt="Realisasi Anggaran">
                </div>
                <div class="page-title-box">
                    <h1>Realisasi Anggaran</h1>
                    <p>Dashboard E-Goverment</p>
                </div>
            </div>

            <section class="anggaran-card">
                <div class="anggaran-card-header">
                    <div class="anggaran-card-title">STRUKTUR ANGGARAN</div>
                    <button type="button" class="btn-reload" onclick="reloadAnggaranChart()">Muat Ulang</button>
                </div>

                <div class="anggaran-sub-heading">Realisasi Belanja Daerah per Bulan Tahun 2026 (Miliar Rupiah)</div>

                <div class="anggaran-chart-wrap">
                    <canvas id="chart-realisasi-anggaran"></canvas>
                </div>

                <div class="anggaran-legend">
                    <span class="legend-item">
                        <span class="legend-swatch" style="background:#2563eb;"></span>
                        <span>Belanja Pegawai</span>
                    </span>
                    <span class="legend-item">
                        <span class="legend-swatch" style="background:#16a34a;"></span>
                        <span>Belanja Barang dan Jasa</span>
                    </span>
                    <span class="legend-item">
                        <span class="legend-swatch" style="background:#eab308;"></span>
                        <span>Belanja Modal</span>
                    </span>
                    <span class="legend-item">
                        <span class="legend-swatch" style="background:#7c3aed;"></span>
                        <span>Belanja Hibah dan Bansos</span>
                    </span>
                    <span class="legend-item">
                        <span class="legend-swatch" style="background:#ef4444;"></span>
                        <span>Belanja Transfer</span>
                    </span>
                </div>

                <div class="anggaran-caption-bar">Tim Evaluasi &amp; Pengawasan Realisasi Anggaran untuk Kabupaten Purworejo</div>
            </section>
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

        // Plugin label angka total di atas setiap kolom bertumpuk
        const stackedTotalPlugin = {
            id: 'stackedTotalPlugin',
            afterDatasetsDraw(chart) {
                const { ctx, scales } = chart;
                const datasets = chart.data.datasets || [];
                if (!datasets.length || !scales.y) return;

                const count = chart.data.labels.length;
                ctx.save();
                ctx.font = '700 9.5px "Plus Jakarta Sans", sans-serif';
                ctx.fillStyle = '#334155';
                ctx.textAlign = 'center';
                ctx.textBaseline = 'bottom';

                for (let i = 0; i < count; i++) {
                    let total = 0;
                    let topY = null;

                    datasets.forEach((ds, dsIdx) => {
                        const meta = chart.getDatasetMeta(dsIdx);
                        if (meta.hidden) return;
                        const val = Number(ds.data[i] || 0);
                        total += val;
                        const barEl = meta.data[i];
                        if (barEl && (topY === null || barEl.y < topY)) {
                            topY = barEl.y;
                        }
                    });

                    if (topY !== null) {
                        const xPos = chart.getDatasetMeta(0).data[i].x;
                        ctx.fillText(Math.round(total).toLocaleString('id-ID'), xPos, topY - 4);
                    }
                }

                ctx.restore();
            }
        };

        Chart.register(stackedTotalPlugin);

        const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

        const belanjaPegawai   = [100, 99, 102, 100, 101, 103, 102, 101, 103, 103, 103, 112];
        const belanjaBarangJasa = [21,  32,  41,  45,  48,  50,  53,  57,  64,  70,  78,  92];
        const belanjaModal      = [5,   7,   11,  15,  22,  32,  44,  62,  82,  104, 128, 168];
        const belanjaHibahBansos = [4,   5,   7,   9,   11,  13,  14,  15,  15,  16,  16,  21];
        const belanjaTransfer   = [17,  24,  29,  32,  37,  43,  47,  50,  50,  56,  61,  78];

        const anggaranCtx = document.getElementById('chart-realisasi-anggaran').getContext('2d');
        const chartAnggaran = new Chart(anggaranCtx, {
            type: 'bar',
            data: {
                labels: months,
                datasets: [
                    {
                        label: 'Belanja Pegawai',
                        data: belanjaPegawai,
                        backgroundColor: '#2563eb',
                        stack: 'anggaran2026',
                        barThickness: 36
                    },
                    {
                        label: 'Belanja Barang dan Jasa',
                        data: belanjaBarangJasa,
                        backgroundColor: '#16a34a',
                        stack: 'anggaran2026',
                        barThickness: 36
                    },
                    {
                        label: 'Belanja Modal',
                        data: belanjaModal,
                        backgroundColor: '#eab308',
                        stack: 'anggaran2026',
                        barThickness: 36
                    },
                    {
                        label: 'Belanja Hibah dan Bansos',
                        data: belanjaHibahBansos,
                        backgroundColor: '#7c3aed',
                        stack: 'anggaran2026',
                        barThickness: 36
                    },
                    {
                        label: 'Belanja Transfer',
                        data: belanjaTransfer,
                        backgroundColor: '#ef4444',
                        stack: 'anggaran2026',
                        barThickness: 36
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                layout: {
                    padding: { top: 22, right: 12, left: 0, bottom: 0 }
                },
                animation: {
                    duration: 600,
                    easing: 'easeOutQuart'
                },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#0f172a',
                        padding: 9,
                        cornerRadius: 6,
                        callbacks: {
                            label: function (context) {
                                const val = Number(context.raw || 0).toLocaleString('id-ID');
                                return context.dataset.label + ': Rp ' + val + ' M';
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        stacked: true,
                        grid: { display: false },
                        border: {
                            display: true,
                            color: '#cbd5e1'
                        },
                        ticks: {
                            color: '#475569',
                            font: { size: 10, weight: '500' }
                        }
                    },
                    y: {
                        stacked: true,
                        beginAtZero: true,
                        max: 495,
                        title: {
                            display: true,
                            text: 'Realisasi (Miliar Rp)',
                            color: '#334155',
                            font: { size: 10.5, weight: '500' }
                        },
                        border: {
                            display: false
                        },
                        grid: {
                            color: '#f1f5f9'
                        },
                        ticks: {
                            stepSize: 100,
                            color: '#64748b',
                            font: { size: 9.5 },
                            callback: function (value) {
                                if (value > 400) return '';
                                return Number(value).toLocaleString('id-ID');
                            }
                        }
                    }
                }
            }
        });

        function reloadAnggaranChart() {
            if (!chartAnggaran) return;
            chartAnggaran.reset();
            chartAnggaran.update();
        }
    </script>

<script src="{{ asset('js/dashboard-add-data-btn.js') }}"></script>
</body>
</html>


