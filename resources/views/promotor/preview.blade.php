<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Purworejo Smart City - {{ $activePromotor->menu ?? 'Preview Promotor' }}</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome untuk Ikon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* Reset & Tipografi Dasar sesuai tampilan sistem portal pemerintah */
        body {
            font-family: 'Inter', Arial, Helvetica, sans-serif;
            background-color: #ffffff;
            color: #333333;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }

        /* Header Utama Gradien Biru Khas Portal Pemerintahan */
        .top-header {
            background: linear-gradient(180deg, #337ab7 0%, #265a88 100%);
            border-bottom: 1px solid #1e4b6d;
        }

        /* Logo Purworejo Smart City di Header */
        .brand-logo-img {
            height: 46px;
            width: auto;
            object-fit: contain;
            display: block;
            filter: drop-shadow(0 0 2px rgba(255, 255, 255, 0.9));
        }

        /* Sub-Navbar / Horizontal Scrollable Menu Tab */
        .sub-navbar-wrapper {
            background-color: #1e4b6d;
            border-bottom: 1px solid #163750;
            position: relative;
        }

        /* Custom Scrollbar agar terlihat menyerupai scrollbar klasik di gambar referensi */
        .horizontal-scroll-menu {
            display: flex;
            overflow-x: auto;
            white-space: nowrap;
            scrollbar-width: thin;
            scrollbar-color: #8c8c8c #f1f1f1;
        }

        .horizontal-scroll-menu::-webkit-scrollbar {
            height: 11px;
            background-color: #f1f1f1;
            border-top: 1px solid #d4d4d4;
            border-bottom: 1px solid #d4d4d4;
        }

        .horizontal-scroll-menu::-webkit-scrollbar-thumb {
            background-color: #888888;
            border-radius: 5px;
            border: 2px solid #f1f1f1;
        }

        .horizontal-scroll-menu::-webkit-scrollbar-thumb:hover {
            background-color: #666666;
        }

        .horizontal-scroll-menu::-webkit-scrollbar-button:single-button {
            background-color: #f1f1f1;
            display: block;
            border-style: solid;
            height: 11px;
            width: 14px;
        }

        /* Tombol panah kiri scrollbar */
        .horizontal-scroll-menu::-webkit-scrollbar-button:single-button:horizontal:decrement {
            border-width: 4px 6px 4px 0;
            border-color: transparent #555555 transparent transparent;
        }

        /* Tombol panah kanan scrollbar */
        .horizontal-scroll-menu::-webkit-scrollbar-button:single-button:horizontal:increment {
            border-width: 4px 0 4px 6px;
            border-color: transparent transparent transparent #555555;
        }

        /* Item Tab Navigasi */
        .nav-tab-item {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 8px 14px;
            color: #ffffff;
            font-size: 12px;
            font-weight: 500;
            letter-spacing: 0.2px;
            cursor: pointer;
            transition: background-color 0.15s ease;
            border-right: 1px solid rgba(255, 255, 255, 0.08);
            user-select: none;
        }

        .nav-tab-item:hover {
            background-color: #286090;
        }

        .nav-tab-item.active {
            background-color: #2e6da4;
            font-weight: 600;
            box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.15);
        }

        /* Banner Judul Bagian (Section Header Bar) */
        .section-banner {
            background-color: #2b8cbe;
            color: #ffffff;
            padding: 9px 14px;
            font-size: 15px;
            font-weight: 400;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            border-radius: 2px;
        }

        /* Kartu Indikator / Data Widget persis seperti gambar */
        .indicator-card {
            background-color: #ffffff;
            border: 1px solid #999999;
            border-radius: 1px;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
            cursor: pointer;
            position: relative;
        }

        .indicator-card:hover {
            border-color: #2b8cbe;
            box-shadow: 0 2px 6px rgba(43, 140, 190, 0.12);
        }

        .indicator-title {
            font-size: 13px;
            font-weight: 700;
            color: #222222;
        }

        .indicator-desc {
            font-size: 12px;
            color: #333333;
            text-align: center;
        }

        /* Animasi halus saat membuka detail kartu */
        .card-detail-panel {
            animation: fadeIn 0.25s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-4px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body class="min-h-screen flex flex-col">

    <!-- 1. HEADER UTAMA (TOP BAR) -->
    <header class="top-header w-full px-3 sm:px-4 py-1.5 flex items-center justify-between">
        <!-- Kiri: Logo Purworejo Smart City -->
        <a href="{{ route('promotor.index') }}" class="flex items-center select-none cursor-pointer" title="Kembali ke Daftar Promotor">
            <img
                src="{{ asset('images/Logo.png') }}"
                alt="Purworejo Smart City"
                class="brand-logo-img"
            >
        </a>

        <!-- Kanan: Tombol Logout -->
        <div class="flex items-center gap-4">
            <form action="{{ route('logout') }}" method="POST" class="m-0">
                @csrf
                <button type="submit"
                        class="text-white hover:text-gray-200 text-xs sm:text-[13px] font-normal tracking-wide transition cursor-pointer bg-transparent border-0 p-1">
                    Logout
                </button>
            </form>
        </div>
    </header>

    <!-- 2. SUB-NAVBAR / HORIZONTAL SCROLLABLE MENU TAB -->
    <nav class="sub-navbar-wrapper w-full" aria-label="Menu Kategori Smart City">
        <div id="menuScrollContainer" class="horizontal-scroll-menu">
            <!-- Tab items akan di-render melalui JavaScript -->
        </div>
    </nav>

    <!-- 3 & 4. KONTEN UTAMA -->
    <main class="w-full px-2.5 sm:px-3 pt-2.5 pb-10 flex-1">
        
        <!-- 3. Banner Judul Bagian (Section Header Bar) -->
        <div id="sectionBanner" class="section-banner mb-3.5 shadow-xs">
            {{ $activePromotor->menu ?? 'DATA KEUANGAN DAERAH' }}
        </div>

        <!-- 4. Daftar Kartu Indikator / Data Widgets -->
        <div id="cardsContainer" class="flex flex-col gap-[15px]">
            <!-- Kartu akan di-render dinamis sesuai tab yang aktif -->
        </div>

    </main>

    <!-- Modal Preview Detail Indikator SatuData -->
    <div id="detailModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4" onclick="if(event.target === this) closeDetailModal()">
        <div class="bg-white rounded-md shadow-xl border border-gray-300 w-full max-w-lg overflow-hidden card-detail-panel">
            <!-- Modal Header -->
            <div class="bg-[#2b8cbe] text-white px-4 py-3 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span id="modalCategoryBadge" class="text-[11px] font-semibold uppercase tracking-wider bg-white/20 px-2 py-0.5 rounded">
                        KATEGORI
                    </span>
                </div>
                <button onclick="closeDetailModal()" class="text-white hover:text-gray-200 text-lg leading-none font-bold px-1 cursor-pointer" aria-label="Tutup Modal">
                    &times;
                </button>
            </div>

            <!-- Modal Body -->
            <div class="p-5 space-y-4">
                <div>
                    <h3 id="modalTitle" class="text-base font-bold text-gray-900 leading-snug">
                        Judul Indikator
                    </h3>
                    <p id="modalDescription" class="text-xs text-gray-600 mt-1">
                        Deskripsi indikator dari aplikasi satudata.
                    </p>
                </div>

                <!-- Grid Metrik SatuData -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 bg-slate-50 p-3.5 rounded border border-slate-200 text-xs">
                    <div>
                        <span class="block text-[10px] uppercase tracking-wider text-slate-400 font-semibold">Sumber Data</span>
                        <span id="modalSumber" class="font-medium text-slate-800 mt-0.5 block">-</span>
                    </div>
                    <div>
                        <span class="block text-[10px] uppercase tracking-wider text-slate-400 font-semibold">Cakupan / Volume</span>
                        <span id="modalVolume" class="font-medium text-slate-800 mt-0.5 block">-</span>
                    </div>
                    <div>
                        <span class="block text-[10px] uppercase tracking-wider text-slate-400 font-semibold">Capaian / Nilai Utama</span>
                        <span id="modalNilai" class="font-bold text-[#2b8cbe] mt-0.5 block text-sm">-</span>
                    </div>
                    <div>
                        <span class="block text-[10px] uppercase tracking-wider text-slate-400 font-semibold">Status Sinkronisasi</span>
                        <span class="inline-flex items-center gap-1.5 font-medium text-emerald-700 mt-0.5">
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                            <span id="modalStatus">-</span>
                        </span>
                    </div>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="bg-gray-50 px-4 py-2.5 border-t border-gray-200 flex items-center justify-between text-xs text-gray-500">
                <span>Terintegrasi Portal SatuData Purworejo</span>
                <button onclick="closeDetailModal()" class="bg-[#265a88] hover:bg-[#1e4b6d] text-white font-medium px-4 py-1.5 rounded transition cursor-pointer">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    <script>
        // Data lengkap 12 kategori menu
        const dashboardData = [
            {
                id: 'keuangan',
                label: 'DATA KEUANGAN DAERAH',
                svgIcon: `<svg width="15" height="15" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" fill="#1976d2"/><path d="M12 6v12M9 9.5C9 8.1 10.3 7 12 7s3 1.1 3 2.5S13.7 12 12 12s-3 1.1-3 2.5S10.3 17 12 17s3-1.1 3-2.5" stroke="#ffd54f" stroke-width="2" stroke-linecap="round"/></svg>`,
                cards: [
                    {
                        title: 'Total Surat Pertanggung Jawaban (SPJ)',
                        description: 'Deskripsi Total Surat Pertanggung Jawaban (SPJ) berdasarkan data dari aplikasi satudata',
                        minHeight: '220px',
                        hasBottomDesc: true,
                        detailStats: {
                            sumber: 'Aplikasi SatuData Keuangan Kab. Purworejo',
                            totalDokumen: '1.428 Dokumen SPJ',
                            realisasiAnggaran: 'Rp 1.842.560.000.000 (94,2%)',
                            status: 'Terverifikasi BPPKAD'
                        }
                    },
                    {
                        title: 'Pendapatan Asli Desa Tahun 2021',
                        description: 'Deskripsi Pendapatan Asli Desa Tahun 2021 berdasarkan data dari aplikasi satudata',
                        minHeight: '72px',
                        hasBottomDesc: false,
                        detailStats: {
                            sumber: 'Siskeudes / SatuData Purworejo',
                            totalDokumen: '469 Desa',
                            realisasiAnggaran: 'Rp 68.450.120.000',
                            status: 'Finalisasi Laporan Tahunan'
                        }
                    },
                    {
                        title: 'Pendapatan Transfer Desa Tahun 2021',
                        description: 'Deskripsi Pendapatan Transfer Desa Tahun 2021 berdasarkan data dari aplikasi satudata',
                        minHeight: '72px',
                        hasBottomDesc: false,
                        detailStats: {
                            sumber: 'Dana Desa, ADD, Bagi Hasil Pajak & Retribusi',
                            totalDokumen: '469 Desa',
                            realisasiAnggaran: 'Rp 492.180.750.000',
                            status: 'Tersalur 100%'
                        }
                    },
                    {
                        title: 'Akumulasi Pendapatan Desa Tahun 2021',
                        description: 'Deskripsi Akumulasi Pendapatan Desa Tahun 2021 berdasarkan data dari aplikasi satudata',
                        minHeight: '72px',
                        hasBottomDesc: false,
                        detailStats: {
                            sumber: 'Rekapitulasi APBDes Kabupaten Purworejo',
                            totalDokumen: '469 Desa / 16 Kecamatan',
                            realisasiAnggaran: 'Rp 560.630.870.000',
                            status: 'Terkonsolidasi'
                        }
                    },
                    {
                        title: 'Akumulasi Belanja Desa Tahun 2021',
                        description: 'Deskripsi Akumulasi Belanja Desa Tahun 2021 berdasarkan data dari aplikasi siskeudes',
                        minHeight: '72px',
                        hasBottomDesc: false,
                        detailStats: {
                            sumber: 'Aplikasi Siskeudes Kabupaten Purworejo',
                            totalDokumen: '469 Desa / 16 Kecamatan',
                            realisasiAnggaran: 'Rp 548.912.450.000 (97,9%)',
                            status: 'Terkonsolidasi Siskeudes'
                        }
                    },
                    {
                        title: 'Anggaran Desa di Kecamatan Purwodadi Tahun 2021',
                        description: 'Anggaran Desa di Kecamatan Ngombol Tahun 2021 berdasarkan data dari aplikasi siskeudes',
                        minHeight: '220px',
                        hasBottomDesc: true,
                        detailStats: {
                            sumber: 'Aplikasi Siskeudes - Kecamatan Purwodadi',
                            totalDokumen: '40 Desa di Kecamatan Purwodadi',
                            realisasiAnggaran: 'Rp 46.825.300.000',
                            status: 'Terverifikasi Kecamatan'
                        }
                    },
                    {
                        title: 'Anggaran Desa di Kecamatan Bagelen Tahun 2021',
                        description: 'Anggaran Desa di Kecamatan Bagelen Tahun 2021 berdasarkan data dari aplikasi siskeudes',
                        minHeight: '220px',
                        hasBottomDesc: true,
                        detailStats: {
                            sumber: 'Aplikasi Siskeudes - Kecamatan Bagelen',
                            totalDokumen: '17 Desa di Kecamatan Bagelen',
                            realisasiAnggaran: 'Rp 21.340.650.000',
                            status: 'Terverifikasi Kecamatan'
                        }
                    },
                    {
                        title: 'Anggaran Desa di Kecamatan Kaligesing Tahun 2021',
                        description: 'Anggaran Desa di Kecamatan Kaligesing Tahun 2021 berdasarkan data dari aplikasi siskeudes',
                        minHeight: '220px',
                        hasBottomDesc: true,
                        detailStats: {
                            sumber: 'Aplikasi Siskeudes - Kecamatan Kaligesing',
                            totalDokumen: '21 Desa di Kecamatan Kaligesing',
                            realisasiAnggaran: 'Rp 25.480.900.000',
                            status: 'Terverifikasi Kecamatan'
                        }
                    },
                    {
                        title: 'Anggaran Desa di Kecamatan Banyuurip Tahun 2021',
                        description: 'Anggaran Desa di Kecamatan Banyuurip Tahun 2021 berdasarkan data dari aplikasi siskeudes',
                        minHeight: '220px',
                        hasBottomDesc: true,
                        detailStats: {
                            sumber: 'Aplikasi Siskeudes - Kecamatan Banyuurip',
                            totalDokumen: '24 Desa & 3 Kelurahan di Kecamatan Banyuurip',
                            realisasiAnggaran: 'Rp 28.915.400.000',
                            status: 'Terverifikasi Kecamatan'
                        }
                    },
                    {
                        title: 'Anggaran Desa di Kecamatan Bayan Tahun 2021',
                        description: 'Anggaran Desa di Kecamatan Bayan Tahun 2021 berdasarkan data dari aplikasi siskeudes',
                        minHeight: '220px',
                        hasBottomDesc: true,
                        detailStats: {
                            sumber: 'Aplikasi Siskeudes - Kecamatan Bayan',
                            totalDokumen: '25 Desa & 1 Kelurahan di Kecamatan Bayan',
                            realisasiAnggaran: 'Rp 30.420.850.000',
                            status: 'Terverifikasi Kecamatan'
                        }
                    },
                    {
                        title: 'Anggaran Desa di Kecamatan Kutoarjo Tahun 2021',
                        description: 'Anggaran Desa di Kecamatan Kutoarjo Tahun 2021 berdasarkan data dari aplikasi siskeudes',
                        minHeight: '220px',
                        hasBottomDesc: true,
                        detailStats: {
                            sumber: 'Aplikasi Siskeudes - Kecamatan Kutoarjo',
                            totalDokumen: '21 Desa & 6 Kelurahan di Kecamatan Kutoarjo',
                            realisasiAnggaran: 'Rp 26.745.200.000',
                            status: 'Terverifikasi Kecamatan'
                        }
                    },
                    {
                        title: 'Anggaran Desa di Kecamatan Butuh Tahun 2021',
                        description: 'Anggaran Desa di Kecamatan Butuh Tahun 2021 berdasarkan data dari aplikasi siskeudes',
                        minHeight: '220px',
                        hasBottomDesc: true,
                        detailStats: {
                            sumber: 'Aplikasi Siskeudes - Kecamatan Butuh',
                            totalDokumen: '41 Desa di Kecamatan Butuh',
                            realisasiAnggaran: 'Rp 47.920.600.000',
                            status: 'Terverifikasi Kecamatan'
                        }
                    },
                    {
                        title: 'Anggaran Desa di Kecamatan Pituruh Tahun 2021',
                        description: 'Anggaran Desa di Kecamatan Pituruh Tahun 2021 berdasarkan data dari aplikasi siskeudes',
                        minHeight: '220px',
                        hasBottomDesc: true,
                        detailStats: {
                            sumber: 'Aplikasi Siskeudes - Kecamatan Pituruh',
                            totalDokumen: '49 Desa di Kecamatan Pituruh',
                            realisasiAnggaran: 'Rp 57.310.450.000',
                            status: 'Terverifikasi Kecamatan'
                        }
                    },
                    {
                        title: 'Anggaran Desa di Kecamatan Kemiri Tahun 2021',
                        description: 'Anggaran Desa di Kecamatan Kemiri Tahun 2021 berdasarkan data dari aplikasi siskeudes',
                        minHeight: '220px',
                        hasBottomDesc: true,
                        detailStats: {
                            sumber: 'Aplikasi Siskeudes - Kecamatan Kemiri',
                            totalDokumen: '40 Desa di Kecamatan Kemiri',
                            realisasiAnggaran: 'Rp 48.150.300.000',
                            status: 'Terverifikasi Kecamatan'
                        }
                    },
                    {
                        title: 'Anggaran Desa di Kecamatan Bruno Tahun 2021',
                        description: 'Anggaran Desa di Kecamatan Bruno Tahun 2021 berdasarkan data dari aplikasi siskeudes',
                        minHeight: '220px',
                        hasBottomDesc: true,
                        detailStats: {
                            sumber: 'Aplikasi Siskeudes - Kecamatan Bruno',
                            totalDokumen: '18 Desa di Kecamatan Bruno',
                            realisasiAnggaran: 'Rp 24.680.900.000',
                            status: 'Terverifikasi Kecamatan'
                        }
                    },
                    {
                        title: 'Anggaran Desa di Kecamatan Gebang Tahun 2021',
                        description: 'Anggaran Desa di Kecamatan Gebang Tahun 2021 berdasarkan data dari aplikasi siskeudes',
                        minHeight: '220px',
                        hasBottomDesc: true,
                        detailStats: {
                            sumber: 'Aplikasi Siskeudes - Kecamatan Gebang',
                            totalDokumen: '25 Desa di Kecamatan Gebang',
                            realisasiAnggaran: 'Rp 31.450.750.000',
                            status: 'Terverifikasi Kecamatan'
                        }
                    },
                    {
                        title: 'Anggaran Desa di Kecamatan Loano Tahun 2021',
                        description: 'Anggaran Desa di Kecamatan Loano Tahun 2021 berdasarkan data dari aplikasi siskeudes',
                        minHeight: '220px',
                        hasBottomDesc: true,
                        detailStats: {
                            sumber: 'Aplikasi Siskeudes - Kecamatan Loano',
                            totalDokumen: '21 Desa di Kecamatan Loano',
                            realisasiAnggaran: 'Rp 26.890.400.000',
                            status: 'Terverifikasi Kecamatan'
                        }
                    },
                    {
                        title: 'Anggaran Desa di Kecamatan Bener Tahun 2021',
                        description: 'Anggaran Desa di Kecamatan Bener Tahun 2021 berdasarkan data dari aplikasi siskeudes',
                        minHeight: '220px',
                        hasBottomDesc: true,
                        detailStats: {
                            sumber: 'Aplikasi Siskeudes - Kecamatan Bener',
                            totalDokumen: '28 Desa di Kecamatan Bener',
                            realisasiAnggaran: 'Rp 34.720.150.000',
                            status: 'Terverifikasi Kecamatan'
                        }
                    },
                    {
                        title: 'Anggaran OPD Tahun 2019',
                        description: 'Anggaran tiap OPD pada Tahun 2019 berdasarkan data dari aplikasi SIMDA',
                        minHeight: '220px',
                        hasBottomDesc: true,
                        detailStats: {
                            sumber: 'Aplikasi SIMDA Keuangan - BPPKAD Purworejo',
                            totalDokumen: 'Seluruh OPD Kabupaten Purworejo (TA 2019)',
                            realisasiAnggaran: 'Rp 2.145.890.000.000',
                            status: 'Terkonsolidasi SIMDA'
                        }
                    },
                    {
                        title: 'Anggaran OPD Tahun 2020',
                        description: 'Anggaran tiap OPD pada Tahun 2020 berdasarkan data dari aplikasi SIMDA',
                        minHeight: '220px',
                        hasBottomDesc: true,
                        detailStats: {
                            sumber: 'Aplikasi SIMDA Keuangan - BPPKAD Purworejo',
                            totalDokumen: 'Rincian APBD Seluruh OPD Kab. Purworejo (TA 2020)',
                            realisasiAnggaran: 'Rp 2.084.320.000.000',
                            status: 'Terkonsolidasi SIMDA'
                        }
                    },
                    {
                        title: 'Anggaran OPD Tahun 2021',
                        description: 'Anggaran tiap OPD pada Tahun 2021 berdasarkan data dari aplikasi SIMDA',
                        minHeight: '220px',
                        hasBottomDesc: true,
                        detailStats: {
                            sumber: 'Aplikasi SIMDA Keuangan - BPPKAD Purworejo',
                            totalDokumen: 'Rincian APBD Seluruh OPD Kab. Purworejo (TA 2021)',
                            realisasiAnggaran: 'Rp 2.218.640.000.000',
                            status: 'Terkonsolidasi SIMDA'
                        }
                    },
                    {
                        title: 'Anggaran OPD Tahun 2022',
                        description: 'Anggaran tiap OPD pada Tahun 2021 berdasarkan data dari aplikasi SIMDA',
                        minHeight: '220px',
                        hasBottomDesc: true,
                        detailStats: {
                            sumber: 'Aplikasi SIMDA Keuangan - BPPKAD Purworejo',
                            totalDokumen: 'Rincian APBD Seluruh OPD Kab. Purworejo (TA 2022)',
                            realisasiAnggaran: 'Rp 2.294.780.000.000',
                            status: 'Terkonsolidasi SIMDA'
                        }
                    }
                ]
            },
            {
                id: 'statistik',
                label: 'STATISTIK',
                svgIcon: `<svg width="15" height="15" viewBox="0 0 24 24" fill="none"><rect x="2" y="2" width="20" height="20" rx="4" fill="#00897b"/><rect x="6" y="12" width="2.5" height="6" fill="#fff"/><rect x="10.75" y="8" width="2.5" height="10" fill="#ffd54f"/><rect x="15.5" y="5" width="2.5" height="13" fill="#fff"/></svg>`,
                cards: [
                    {
                        title: 'Statistik Sektoral Kabupaten Purworejo (SatuData)',
                        description: 'Deskripsi Statistik Sektoral Kabupaten Purworejo berdasarkan data dari aplikasi satudata',
                        minHeight: '220px',
                        hasBottomDesc: true,
                        detailStats: {
                            sumber: 'Dinas Kominfostasandi & BPS Purworejo',
                            totalDokumen: '342 Dataset Sektoral',
                            realisasiAnggaran: '788.240 Jiwa Total Penduduk',
                            status: 'Terverifikasi Wali Data'
                        }
                    },
                    {
                        title: 'Indeks Pembangunan Manusia (IPM) Kabupaten Purworejo',
                        description: 'Deskripsi Indeks Pembangunan Manusia Kabupaten Purworejo berdasarkan data BPS & SatuData',
                        minHeight: '72px',
                        hasBottomDesc: false,
                        detailStats: {
                            sumber: 'BPS Kabupaten Purworejo',
                            totalDokumen: 'Indikator Makro Daerah',
                            realisasiAnggaran: '73,65 (Kategori Tinggi)',
                            status: 'Rilis Resmi'
                        }
                    },
                    {
                        title: 'Pertumbuhan Ekonomi dan PDRB Atas Dasar Harga Berlaku',
                        description: 'Deskripsi Pertumbuhan Ekonomi Kabupaten Purworejo berdasarkan data dari aplikasi satudata',
                        minHeight: '72px',
                        hasBottomDesc: false,
                        detailStats: {
                            sumber: 'BPS & Bappedalitbang Purworejo',
                            totalDokumen: '17 Lapangan Usaha',
                            realisasiAnggaran: '5,18% (YoY)',
                            status: 'Terkonsolidasi'
                        }
                    }
                ]
            },
            {
                id: 'barang_jasa',
                label: 'DATA BARANG DAN JASA',
                svgIcon: `<svg width="15" height="15" viewBox="0 0 24 24" fill="none"><rect x="2" y="2" width="20" height="20" rx="4" fill="#f57c00"/><path d="M12 5L19 9v6l-7 4-7-4V9l7-4z" stroke="#fff" stroke-width="1.8" stroke-linejoin="round"/><path d="M12 13v6M12 13l7-4M12 13L5 9" stroke="#fff" stroke-width="1.5"/></svg>`,
                cards: [
                    {
                        title: 'Rekapitulasi Paket Pengadaan Barang dan Jasa (SIRUP)',
                        description: 'Deskripsi Rekapitulasi Paket Pengadaan Barang dan Jasa berdasarkan data dari aplikasi satudata',
                        minHeight: '220px',
                        hasBottomDesc: true,
                        detailStats: {
                            sumber: 'Bagian Pengadaan Barang dan Jasa Setda',
                            totalDokumen: '3.214 Paket RUP',
                            realisasiAnggaran: 'Rp 612.400.000.000',
                            status: 'Aktif Berjalan'
                        }
                    },
                    {
                        title: 'Realisasi Transaksi E-Katalog Lokal Purworejo',
                        description: 'Deskripsi Realisasi Transaksi E-Katalog Lokal berdasarkan data LPSE Purworejo',
                        minHeight: '72px',
                        hasBottomDesc: false,
                        detailStats: {
                            sumber: 'Etalase E-Katalog Lokal Purworejo',
                            totalDokumen: '842 Penyedia Lokal',
                            realisasiAnggaran: 'Rp 94.120.500.000',
                            status: 'Tersinkronisasi'
                        }
                    },
                    {
                        title: 'Progres Paket Tender dan Non-Tender Selesai',
                        description: 'Deskripsi Progres Paket Tender dan Non-Tender Kabupaten Purworejo',
                        minHeight: '72px',
                        hasBottomDesc: false,
                        detailStats: {
                            sumber: 'SPSE Kabupaten Purworejo',
                            totalDokumen: '1.190 Paket Kontrak',
                            realisasiAnggaran: 'Efisiensi Anggaran 8,4%',
                            status: 'Terverifikasi'
                        }
                    }
                ]
            },
            {
                id: 'pengaduan',
                label: 'PENGADUAN',
                svgIcon: `<svg width="15" height="15" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" fill="#0288d1"/><path d="M7 9h10M7 13h6" stroke="#fff" stroke-width="2" stroke-linecap="round"/><path d="M8 17l-2 2v-3" stroke="#fff" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>`,
                cards: [
                    {
                        title: 'Total Laporan Pengaduan Masyarakat Masuk (PORJO / SP4N LAPOR!)',
                        description: 'Deskripsi Total Laporan Pengaduan Masyarakat berdasarkan data dari aplikasi satudata',
                        minHeight: '220px',
                        hasBottomDesc: true,
                        detailStats: {
                            sumber: 'Dinas Kominfostasandi Kab. Purworejo',
                            totalDokumen: '1.156 Aduan Masuk',
                            realisasiAnggaran: '1.112 Selesai Ditindaklanjuti (96,2%)',
                            status: 'Respon Rata-rata < 24 Jam'
                        }
                    },
                    {
                        title: 'Distribusi Pengaduan Berdasarkan Perangkat Daerah Tujuan',
                        description: 'Deskripsi Distribusi Pengaduan Berdasarkan Perangkat Daerah',
                        minHeight: '72px',
                        hasBottomDesc: false,
                        detailStats: {
                            sumber: 'Portal Pengaduan Purworejo',
                            totalDokumen: '38 Perangkat Daerah',
                            realisasiAnggaran: 'Infrastruktur & Layanan Dasar Tertinggi',
                            status: 'Realtime'
                        }
                    }
                ]
            },
            {
                id: 'perijinan',
                label: 'DATA LAYANAN PERIJINAN',
                svgIcon: `<svg width="15" height="15" viewBox="0 0 24 24" fill="none"><rect x="2" y="2" width="20" height="20" rx="4" fill="#d32f2f"/><path d="M8 6h6l4 4v8a1 1 0 01-1 1H8a1 1 0 01-1-1V7a1 1 0 011-1z" stroke="#fff" stroke-width="1.8"/><path d="M10 14l2 2 4-4" stroke="#ffd54f" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>`,
                cards: [
                    {
                        title: 'Total Penerbitan Perizinan Berusaha dan Non-Berusaha',
                        description: 'Deskripsi Total Penerbitan Perizinan berdasarkan data dari aplikasi satudata',
                        minHeight: '220px',
                        hasBottomDesc: true,
                        detailStats: {
                            sumber: 'DPMPTSP Kab. Purworejo (OSS-RBA & SiCantik)',
                            totalDokumen: '9.845 Izin Terbit',
                            realisasiAnggaran: 'Indeks Kepuasan Masyarakat: 91,80',
                            status: 'Terintegrasi OSS'
                        }
                    },
                    {
                        title: 'Nomor Induk Berusaha (NIB) Terbit per Sektor Usaha',
                        description: 'Deskripsi Penerbitan NIB UMKM dan Non-UMKM',
                        minHeight: '72px',
                        hasBottomDesc: false,
                        detailStats: {
                            sumber: 'Sistem OSS Nasional',
                            totalDokumen: '7.430 Pelaku Usaha',
                            realisasiAnggaran: 'Dominasi Sektor Perdagangan & Kuliner',
                            status: 'Terverifikasi'
                        }
                    }
                ]
            },
            {
                id: 'surat_elektronik',
                label: 'SURAT ELEKTRONIK',
                svgIcon: `<svg width="15" height="15" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" fill="#0097a7"/><rect x="6" y="8" width="12" height="8" rx="1.5" stroke="#fff" stroke-width="1.8"/><path d="M6.5 8.5L12 12.5l5.5-4" stroke="#fff" stroke-width="1.8" stroke-linecap="round"/></svg>`,
                cards: [
                    {
                        title: 'Statistik Penggunaan Tata Naskah Dinas Elektronik (SRIKANDI)',
                        description: 'Deskripsi Statistik Penggunaan Surat Elektronik berdasarkan data dari aplikasi satudata',
                        minHeight: '220px',
                        hasBottomDesc: true,
                        detailStats: {
                            sumber: 'Dinas Perpustakaan dan Kearsipan / Dinkominfostasandi',
                            totalDokumen: '48.920 Naskah Keluar & Masuk',
                            realisasiAnggaran: '100% OPD & Kecamatan Terhubung',
                            status: 'Tanda Tangan Elektronik (BSrE)'
                        }
                    },
                    {
                        title: 'Jumlah Naskah Dinas Ditandatangani Secara Elektronik (TTE)',
                        description: 'Deskripsi Naskah Dinas TTE BSrE Kabupaten Purworejo',
                        minHeight: '72px',
                        hasBottomDesc: false,
                        detailStats: {
                            sumber: 'Integrasi BSrE BSSN',
                            totalDokumen: '31.410 Dokumen Sah',
                            realisasiAnggaran: 'Efisiensi Kertas 88%',
                            status: 'Aktif'
                        }
                    }
                ]
            },
            {
                id: 'jdih',
                label: 'JDIH',
                svgIcon: `<svg width="15" height="15" viewBox="0 0 24 24" fill="none"><rect x="2" y="2" width="20" height="20" rx="4" fill="#5e35b1"/><path d="M12 6v12M8 18h8M7 9h10M7 9l-2 4h4l-2-4zm10 0l-2 4h4l-2-4z" stroke="#fff" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>`,
                cards: [
                    {
                        title: 'Koleksi Produk Hukum Daerah (Perda, Perbup, Keputusan Bupati)',
                        description: 'Deskripsi Koleksi Produk Hukum Daerah berdasarkan data dari aplikasi satudata',
                        minHeight: '220px',
                        hasBottomDesc: true,
                        detailStats: {
                            sumber: 'Bagian Hukum Setda Kab. Purworejo',
                            totalDokumen: '2.640 Produk Hukum Terdigitalisasi',
                            realisasiAnggaran: 'Terintegrasi JDIHN BPHN',
                            status: 'Publikasi Terbuka'
                        }
                    },
                    {
                        title: 'Peraturan Daerah dan Peraturan Bupati Tahun Berjalan',
                        description: 'Deskripsi Peraturan Daerah Kabupaten Purworejo',
                        minHeight: '72px',
                        hasBottomDesc: false,
                        detailStats: {
                            sumber: 'JDIH Purworejokab.go.id',
                            totalDokumen: '18 Perda & 64 Perbup',
                            realisasiAnggaran: '100% Naskah Lengkap & Abstrak',
                            status: 'Tersedia'
                        }
                    }
                ]
            },
            {
                id: 'kepegawaian',
                label: 'KEPEGAWAIAN',
                svgIcon: `<svg width="15" height="15" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" fill="#1e88e5"/><circle cx="12" cy="9" r="3" fill="#fff"/><path d="M7 17.5c0-2.5 2.2-4 5-4s5 1.5 5 4" stroke="#fff" stroke-width="1.8" stroke-linecap="round"/></svg>`,
                cards: [
                    {
                        title: 'Rekapitulasi Jumlah Aparatur Sipil Negara (PNS dan PPPK)',
                        description: 'Deskripsi Rekapitulasi Jumlah ASN berdasarkan data dari aplikasi satudata',
                        minHeight: '220px',
                        hasBottomDesc: true,
                        detailStats: {
                            sumber: 'BKPSDM Kabupaten Purworejo',
                            totalDokumen: '8.912 Pegawai (PNS & PPPK)',
                            realisasiAnggaran: 'Tenaga Pendidikan & Kesehatan Dominan',
                            status: 'Sinkronisasi SIASN BKN'
                        }
                    },
                    {
                        title: 'Komposisi ASN Berdasarkan Tingkat Pendidikan dan Golongan',
                        description: 'Deskripsi Komposisi ASN Berdasarkan Pendidikan',
                        minHeight: '72px',
                        hasBottomDesc: false,
                        detailStats: {
                            sumber: 'SIMPEG Purworejo',
                            totalDokumen: 'S1/D4: 68,4% | S2/S3: 6,2%',
                            realisasiAnggaran: 'Data Terkini',
                            status: 'Terverifikasi'
                        }
                    }
                ]
            },
            {
                id: 'layanan_kependudukan',
                label: 'Layanan Kependudukan',
                svgIcon: `<svg width="15" height="15" viewBox="0 0 24 24" fill="none"><rect x="2" y="2" width="20" height="20" rx="4" fill="#00838f"/><rect x="5" y="7" width="14" height="10" rx="1.5" stroke="#fff" stroke-width="1.7"/><circle cx="9.5" cy="11.5" r="1.5" fill="#ffd54f"/><path d="M13 10.5h4M13 13h3" stroke="#fff" stroke-width="1.6" stroke-linecap="round"/></svg>`,
                cards: [
                    {
                        title: 'Cakupan Kepemilikan KTP Elektronik, Kartu Keluarga, dan KIA',
                        description: 'Deskripsi Layanan Administrasi Kependudukan berdasarkan data dari aplikasi satudata',
                        minHeight: '220px',
                        hasBottomDesc: true,
                        detailStats: {
                            sumber: 'Dinas Kependudukan dan Pencatatan Sipil Kab. Purworejo',
                            totalDokumen: '594.820 Wajib KTP-el',
                            realisasiAnggaran: '99,42% Perekaman KTP-el & 74.120 Aktivasi IKD',
                            status: 'Sinkron SIAK Terpusat'
                        }
                    },
                    {
                        title: 'Penerbitan Akta Kelahiran dan Akta Kematian Terintegrasi',
                        description: 'Deskripsi Penerbitan Akta Pencatatan Sipil Kabupaten Purworejo',
                        minHeight: '72px',
                        hasBottomDesc: false,
                        detailStats: {
                            sumber: 'Layanan Online Dukcapil Purworejo',
                            totalDokumen: '14.280 Dokumen Terbit',
                            realisasiAnggaran: 'Kepemilikan Akta Anak 0-18 Th: 98,6%',
                            status: 'Terverifikasi'
                        }
                    },
                    {
                        title: 'Aktivasi Identitas Kependudukan Digital (IKD) per Kecamatan',
                        description: 'Deskripsi Capaian Aktivasi Identitas Kependudukan Digital (IKD)',
                        minHeight: '72px',
                        hasBottomDesc: false,
                        detailStats: {
                            sumber: 'Dindukcapil Kab. Purworejo',
                            totalDokumen: '16 Kecamatan / 494 Desa & Kelurahan',
                            realisasiAnggaran: '74.120 Pengguna Aktif IKD',
                            status: 'Update Harian'
                        }
                    }
                ]
            },
            {
                id: 'ppdb_online',
                label: 'PPDB Online',
                svgIcon: `<svg width="15" height="15" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" fill="#2e7d32"/><path d="M12 6L4 10l8 4 8-4-8-4z" fill="#fff"/><path d="M7 12v4c0 1.5 2.2 2.5 5 2.5s5-1 5-2.5v-4" stroke="#ffd54f" stroke-width="1.7" stroke-linecap="round"/></svg>`,
                cards: [
                    {
                        title: 'Rekapitulasi Pendaftaran dan Daya Tampung PPDB Online Jenjang SMP',
                        description: 'Deskripsi Rekapitulasi Pendaftaran PPDB Online berdasarkan data dari aplikasi satudata',
                        minHeight: '220px',
                        hasBottomDesc: true,
                        detailStats: {
                            sumber: 'Dinas Pendidikan dan Kebudayaan Kab. Purworejo',
                            totalDokumen: '43 SMP Negeri & 11.420 Pendaftar',
                            realisasiAnggaran: 'Zonasi 55% | Afirmasi 15% | Prestasi 25% | Pindah Tugas 5%',
                            status: 'Seleksi Otomatis & Transparan'
                        }
                    },
                    {
                        title: 'Statistik Pendaftar PPDB Online Jenjang SD Negeri',
                        description: 'Deskripsi Statistik Pendaftar PPDB Online Jenjang SD Negeri se-Kabupaten Purworejo',
                        minHeight: '72px',
                        hasBottomDesc: false,
                        detailStats: {
                            sumber: 'Portal PPDB Purworejokab.go.id',
                            totalDokumen: '428 SD Negeri',
                            realisasiAnggaran: '9.865 Peserta Didik Baru Diterima',
                            status: 'Finalisasi Daftar Ulang'
                        }
                    },
                    {
                        title: 'Sebaran Kuota Jalur Afirmasi dan Prestasi PPDB',
                        description: 'Deskripsi Sebaran Kuota Jalur Afirmasi dan Prestasi',
                        minHeight: '72px',
                        hasBottomDesc: false,
                        detailStats: {
                            sumber: 'Dindikbud Kab. Purworejo',
                            totalDokumen: '16 Kecamatan',
                            realisasiAnggaran: '100% Terverifikasi Sistem',
                            status: 'Terkonsolidasi'
                        }
                    }
                ]
            },
            {
                id: 'harga_komoditas',
                label: 'Harga Komoditas',
                svgIcon: `<svg width="15" height="15" viewBox="0 0 24 24" fill="none"><rect x="2" y="2" width="20" height="20" rx="4" fill="#ef6c00"/><path d="M6 15l4-4 3 3 5-6" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><circle cx="18" cy="8" r="1.5" fill="#ffd54f"/></svg>`,
                cards: [
                    {
                        title: 'Pemantauan Harga Rata-Rata Bahan Pokok Strategis di Pasar Rakyat',
                        description: 'Deskripsi Pemantauan Harga Komoditas Pangan berdasarkan data dari aplikasi satudata',
                        minHeight: '220px',
                        hasBottomDesc: true,
                        detailStats: {
                            sumber: 'Dinas KUKMP Kab. Purworejo (Pasar Baledono, Kutoarjo, Kongsi)',
                            totalDokumen: '24 Komoditas Pangan Utama',
                            realisasiAnggaran: 'Beras Medium Rp 13.200/kg | Cabai Rawit Rp 38.000/kg',
                            status: 'Update Harga Harian'
                        }
                    },
                    {
                        title: 'Ketersediaan Stok dan Stabilitas Harga Beras & Minyak Goreng',
                        description: 'Deskripsi Ketersediaan Stok dan Stabilitas Harga Komoditas Pokok',
                        minHeight: '72px',
                        hasBottomDesc: false,
                        detailStats: {
                            sumber: 'Tim Pengendali Inflasi Daerah (TPID) Purworejo',
                            totalDokumen: '8 Pasar Pantauan Utama',
                            realisasiAnggaran: 'Stok Aman (Surplus Produksi Daerah)',
                            status: 'Terkendali'
                        }
                    },
                    {
                        title: 'Indeks Perkembangan Harga (IPH) Komoditas Pangan Mingguan',
                        description: 'Deskripsi Indeks Perkembangan Harga Komoditas Kabupaten Purworejo',
                        minHeight: '72px',
                        hasBottomDesc: false,
                        detailStats: {
                            sumber: 'Dinas KUKMP & DKPP Purworejo',
                            totalDokumen: 'Monitoring Mingguan',
                            realisasiAnggaran: 'Fluktuasi -0,42% (Stabil)',
                            status: 'Terverifikasi'
                        }
                    }
                ]
            },
            {
                id: 'realisasi_anggaran',
                label: 'Realisasi Anggaran',
                svgIcon: `<svg width="15" height="15" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" fill="#1565c0"/><path d="M12 6v6l4 2" stroke="#ffd54f" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><circle cx="12" cy="12" r="6" stroke="#fff" stroke-width="1.5" stroke-dasharray="2 2"/></svg>`,
                cards: [
                    {
                        title: 'Realisasi Pendapatan dan Belanja Daerah (APBD) Kabupaten Purworejo',
                        description: 'Deskripsi Realisasi Anggaran Pendapatan dan Belanja Daerah berdasarkan data dari aplikasi satudata',
                        minHeight: '220px',
                        hasBottomDesc: true,
                        detailStats: {
                            sumber: 'BPKPAD Kabupaten Purworejo (SIPD-RI)',
                            totalDokumen: '38 Perangkat Daerah',
                            realisasiAnggaran: 'Pendapatan 96,4% | Belanja Daerah 91,8%',
                            status: 'Sinkronisasi SIPD Realtime'
                        }
                    },
                    {
                        title: 'Realisasi Pendapatan Asli Daerah (PAD) per Sektor Pajak & Retribusi',
                        description: 'Deskripsi Realisasi Pendapatan Asli Daerah (PAD) Kabupaten Purworejo',
                        minHeight: '72px',
                        hasBottomDesc: false,
                        detailStats: {
                            sumber: 'BPKPAD Kab. Purworejo',
                            totalDokumen: 'Pajak Daerah, Retribusi, Hasil Kekayaan Daerah',
                            realisasiAnggaran: 'Rp 348.920.400.000 (97,1%)',
                            status: 'Terverifikasi'
                        }
                    },
                    {
                        title: 'Serapan Belanja Modal dan Belanja Operasi Perangkat Daerah',
                        description: 'Deskripsi Serapan Belanja Modal dan Belanja Operasi',
                        minHeight: '72px',
                        hasBottomDesc: false,
                        detailStats: {
                            sumber: 'Dashboard Pengendalian Pembangunan Setda',
                            totalDokumen: 'Seluruh OPD & Kecamatan',
                            realisasiAnggaran: 'Realisasi Fisik 94,5% | Keuangan 91,8%',
                            status: 'Terkonsolidasi'
                        }
                    }
                ]
            }
        ];

        // Cocokkan menu promotor yang diklik dari tabel dengan tab kategori di atas
        const initialMenuName = @json($activePromotor->menu ?? 'DATA KEUANGAN DAERAH');
        const matchedCategory = dashboardData.find(
            c => c.label.toLowerCase().trim() === String(initialMenuName).toLowerCase().trim()
        );
        let activeCategoryId = matchedCategory ? matchedCategory.id : 'keuangan';

        // Render Menu Tab Horizontal (12 Menu Sesuai Urutan)
        function renderMenuTabs() {
            const container = document.getElementById('menuScrollContainer');
            container.innerHTML = '';

            dashboardData.forEach(item => {
                const isActive = item.id === activeCategoryId;
                const tabEl = document.createElement('div');
                tabEl.className = `nav-tab-item ${isActive ? 'active' : ''}`;
                tabEl.setAttribute('role', 'button');
                tabEl.setAttribute('tabindex', '0');
                tabEl.onclick = () => selectCategory(item.id);
                tabEl.onkeydown = (e) => {
                    if (e.key === 'Enter' || e.key === ' ') {
                        e.preventDefault();
                        selectCategory(item.id);
                    }
                };

                tabEl.innerHTML = `
                    <span class="inline-flex items-center justify-center w-4 h-4 shrink-0">
                        ${item.svgIcon}
                    </span>
                    <span>${item.label}</span>
                `;

                container.appendChild(tabEl);
            });
        }

        // Render Banner dan Kartu Indikator sesuai kategori aktif
        function renderContent() {
            const category = dashboardData.find(c => c.id === activeCategoryId) || dashboardData[0];
            
            // Update teks Banner Biru
            const bannerEl = document.getElementById('sectionBanner');
            bannerEl.textContent = category.label;

            // Update Daftar Kartu
            const cardsContainer = document.getElementById('cardsContainer');
            cardsContainer.innerHTML = '';

            category.cards.forEach(card => {
                const cardEl = document.createElement('div');
                cardEl.className = 'indicator-card w-full px-3.5 py-2.5 flex flex-col justify-between';
                cardEl.style.minHeight = card.minHeight;
                cardEl.onclick = () => openDetailModal(category.label, card);
                cardEl.title = 'Klik untuk membuka pratinjau ringkasan SatuData';

                // Bagian Atas: Judul Indikator (Kiri Atas Tebal)
                let cardHTML = `
                    <div class="flex items-start justify-between gap-2">
                        <h2 class="indicator-title">${card.title}</h2>
                        <span class="text-[11px] text-gray-400 opacity-0 hover:opacity-100 transition-opacity select-none hidden sm:inline">
                            Lihat detail &rarr;
                        </span>
                    </div>
                `;

                // Bagian Bawah: Deskripsi di tengah bawah
                if (card.hasBottomDesc) {
                    cardHTML += `
                        <div class="indicator-desc mt-auto pt-2 pb-1">
                            ${card.description}
                        </div>
                    `;
                }

                cardEl.innerHTML = cardHTML;
                cardsContainer.appendChild(cardEl);
            });
        }

        // Ganti kategori tab aktif
        function selectCategory(categoryId) {
            activeCategoryId = categoryId;
            renderMenuTabs();
            renderContent();
        }

        // Buka Modal Preview Detail SatuData saat kartu diklik
        function openDetailModal(categoryLabel, card) {
            document.getElementById('modalCategoryBadge').textContent = categoryLabel;
            document.getElementById('modalTitle').textContent = card.title;
            document.getElementById('modalDescription').textContent = card.description;

            if (card.detailStats) {
                document.getElementById('modalSumber').textContent = card.detailStats.sumber;
                document.getElementById('modalVolume').textContent = card.detailStats.totalDokumen;
                document.getElementById('modalNilai').textContent = card.detailStats.realisasiAnggaran;
                document.getElementById('modalStatus').textContent = card.detailStats.status;
            }

            const modal = document.getElementById('detailModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeDetailModal() {
            const modal = document.getElementById('detailModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        // Tutup modal dengan tombol Escape
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                closeDetailModal();
            }
        });

        // Inisialisasi tampilan saat halaman selesai dimuat
        document.addEventListener('DOMContentLoaded', () => {
            renderMenuTabs();
            renderContent();
        });
    </script>
</body>
</html>