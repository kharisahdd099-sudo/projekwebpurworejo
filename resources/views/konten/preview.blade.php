<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Purworejo Smart City - {{ $konten->nama_konten }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body {
            font-family: 'Inter', Arial, Helvetica, sans-serif;
            background-color: #ffffff;
            color: #333333;
            margin: 0;
            padding: 0;
        }
        .top-header {
            background: linear-gradient(180deg, #337ab7 0%, #265a88 100%);
            border-bottom: 1px solid #1e4b6d;
        }
        .brand-logo-img {
            height: 46px;
            width: auto;
            object-fit: contain;
            display: block;
            filter: drop-shadow(0 0 2px rgba(255, 255, 255, 0.9));
        }
        .sub-navbar-wrapper {
            background-color: #1e4b6d;
            border-bottom: 1px solid #163750;
        }
        .nav-tab-item {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 7px 14px;
            color: #ffffff;
            font-size: 12px;
            font-weight: 500;
            border-right: 1px solid rgba(255, 255, 255, 0.1);
            white-space: nowrap;
        }
        .nav-tab-item.active {
            background-color: #2e6da4;
            font-weight: 600;
        }
        .nav-sidebar {
            width: 245px;
            min-width: 245px;
            border-right: 1px solid #d4d4d4;
            background-color: #ffffff;
        }
        .nav-sidebar.collapsed {
            width: 36px;
            min-width: 36px;
        }
        .nav-sidebar.collapsed .nav-tree-body,
        .nav-sidebar.collapsed .nav-title-text {
            display: none;
        }
        .nav-sidebar-header {
            background-color: #eeeeee;
            border-bottom: 1px solid #cccccc;
            color: #555555;
            font-size: 11px;
            font-weight: 600;
            padding: 5px 8px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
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
        .indicator-card {
            background-color: #ffffff;
            border: 1px solid #999999;
            border-radius: 1px;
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
        .chart-container {
            position: relative;
            height: 240px;
            width: 100%;
        }
    </style>
</head>
<body class="min-h-screen flex flex-col">

    @php
        $penggunaNama = $konten->datapengguna->pengguna
            ?? $konten->datapengguna->nama_pengguna
            ?? $konten->datapengguna->nama
            ?? 'DATA KABUPATEN';
        $kategoriNama = $konten->kategori->kategori
            ?? $konten->kategori->nama_kategori
            ?? $konten->kategori->nama
            ?? '-';
    @endphp

    <!-- 1. HEADER UTAMA -->
    <header class="top-header w-full px-3 sm:px-4 py-1.5 flex items-center justify-between">
        <a href="{{ route('konten.index') }}" class="flex items-center select-none" title="Kembali ke Daftar Konten">
            <img src="{{ asset('images/Logo.png') }}" alt="Purworejo Smart City" class="brand-logo-img">
        </a>

        <div class="flex items-center gap-4">
            @auth
                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="text-white hover:text-gray-200 text-xs sm:text-[13px] bg-transparent border-0 p-1 cursor-pointer">
                        Logout
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="text-white hover:text-gray-200 text-xs sm:text-[13px] p-1">Login</a>
            @endauth
        </div>
    </header>

    <!-- 2. SUB-NAVBAR PENGGUNA -->
    <nav class="sub-navbar-wrapper w-full overflow-x-auto flex">
        @foreach($penggunas as $p)
            @php
                $pName = $p->pengguna ?? $p->nama_pengguna ?? $p->nama ?? 'PENGGUNA';
                $isActivePengguna = (int) $p->id === (int) $konten->pengguna_id;
            @endphp
            <div class="nav-tab-item {{ $isActivePengguna ? 'active' : '' }}">
                <img src="{{ asset('images/logopwj.png') }}"
                     onerror="this.style.display='none'"
                     alt="" class="h-5 w-auto object-contain">
                <span>{{ strtoupper($pName) }}</span>
            </div>
        @endforeach
    </nav>

    <!-- 3. BODY (SIDEBAR NAVIGASI + KONTEN KANAN) -->
    <div class="flex flex-1 min-h-0">
        <!-- SIDEBAR KIRI: NAVIGASI -->
        <aside id="navSidebar" class="nav-sidebar flex flex-col">
            <div class="nav-sidebar-header">
                <span class="nav-title-text">NAVIGASI</span>
                <button type="button" onclick="toggleNavSidebar()" class="text-gray-500 hover:text-gray-800 px-1 cursor-pointer" title="Ciutkan/Perlebar">
                    <i class="fa-solid fa-angles-left" id="navToggleIcon"></i>
                </button>
            </div>

            <div class="nav-tree-body p-2 text-[12px] overflow-y-auto flex-1">
                @foreach($navTree as $group)
                    @php
                        $isGroupActive = (int) $group['kategori_id'] === (int) $konten->kategori_id;
                    @endphp
                    <div class="mb-2">
                        <div class="flex items-center gap-1.5 font-semibold text-gray-800 cursor-pointer py-0.5"
                             onclick="toggleKatGroup('kat-{{ $group['kategori_id'] }}', this)">
                            <span class="inline-flex items-center justify-center w-3.5 h-3.5 border border-gray-400 text-[10px] leading-none bg-white text-gray-700">
                                {{ $isGroupActive ? '-' : '+' }}
                            </span>
                            <span>{{ strtoupper($group['kategori_nama']) }}</span>
                        </div>

                        <ul id="kat-{{ $group['kategori_id'] }}"
                            class="ml-5 mt-1 space-y-1 border-l border-dotted border-gray-400 pl-2 {{ $isGroupActive ? '' : 'hidden' }}">
                            @foreach($group['kontens'] as $navItem)
                                @php
                                    $isCurrent = (int) $navItem->id === (int) $konten->id;
                                @endphp
                                <li>
                                    <a href="{{ route('konten.preview', $navItem->id) }}"
                                       class="block py-0.5 hover:underline {{ $isCurrent ? 'text-[#6b21a8] font-bold' : 'text-gray-700' }}">
                                        {{ $navItem->nama_konten }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
        </aside>

        <!-- KONTEN KANAN -->
        <main class="flex-1 p-3 sm:p-4 bg-white min-w-0">
            <!-- Breadcrumb -->
            <div class="text-[11px] text-gray-600 mb-2 uppercase tracking-wide">
                {{ strtoupper($penggunaNama) }} &gt; {{ strtoupper($kategoriNama) }} &gt; {{ strtoupper($konten->nama_konten) }}
            </div>

            <!-- Banner Judul Konten -->
            <div class="section-banner mb-3.5">
                {{ $konten->nama_konten }}
            </div>

            <!-- Daftar Card Konten Data -->
            <div id="kontenCardsContainer" class="grid grid-cols-1 md:grid-cols-12 gap-[15px]">
                @forelse($kontendatas as $item)
                    @php
                        $col = (int) ($item->col ?? 1);
                        $colClass = $col === 2 ? 'md:col-span-6' : ($col === 3 ? 'md:col-span-4' : 'md:col-span-12');
                    @endphp
                    <div class="indicator-card {{ $colClass }} px-3.5 py-3 flex flex-col justify-between min-h-[220px]"
                         data-item-id="{{ $item->id }}"
                         data-tipe="{{ $item->tipe }}"
                         data-url="{{ $item->url }}"
                         data-height="{{ $item->height ?? 450 }}">
                        <div class="flex items-start justify-between gap-2 mb-2">
                            <h2 class="indicator-title">{{ $item->nama }}</h2>
                        </div>

                        <div id="konten-api-body-{{ $item->id }}" class="my-2 flex-1 flex items-center justify-center w-full">
                            <span class="text-xs text-gray-400">
                                <i class="fas fa-spinner fa-spin mr-1"></i> Memuat data...
                            </span>
                        </div>

                        @if(!empty($item->deskripsi))
                            <div class="indicator-desc mt-auto pt-2">{{ $item->deskripsi }}</div>
                        @endif
                    </div>
                @empty
                    <div class="md:col-span-12 indicator-card p-6 text-center text-sm text-gray-500">
                        Belum ada data endpoint berstatus <strong>Active</strong> pada konten <strong>{{ $konten->nama_konten }}</strong>.
                    </div>
                @endforelse
            </div>
        </main>
    </div>

    <script>
        const fetchKontenApiBaseUrl = "{{ url('/kontendata/fetch-api') }}";

        function toggleNavSidebar() {
            const sidebar = document.getElementById('navSidebar');
            const icon = document.getElementById('navToggleIcon');
            sidebar.classList.toggle('collapsed');
            icon.className = sidebar.classList.contains('collapsed')
                ? 'fa-solid fa-angles-right'
                : 'fa-solid fa-angles-left';
        }

        function toggleKatGroup(id, triggerEl) {
            const ul = document.getElementById(id);
            const sign = triggerEl.querySelector('span');
            if (!ul) return;
            ul.classList.toggle('hidden');
            if (sign) sign.textContent = ul.classList.contains('hidden') ? '+' : '-';
        }

        function extractRows(payload) {
            if (Array.isArray(payload)) return payload;
            if (payload && typeof payload === 'object') {
                if (Array.isArray(payload.data)) return payload.data;
                if (Array.isArray(payload.result)) return payload.result;
                if (Array.isArray(payload.results)) return payload.results;
                if (Array.isArray(payload.rows)) return payload.rows;
                const entries = Object.entries(payload).filter(([, v]) => typeof v !== 'object');
                if (entries.length > 0) {
                    return entries.map(([k, v]) => ({ Label: k, Jumlah: v }));
                }
            }
            return [];
        }

        function renderChart(container, itemId, chartType, rows) {
            container.innerHTML = `<div class="chart-container"><canvas id="konten-chart-${itemId}"></canvas></div>`;
            const keys = Object.keys(rows[0]);
            const labelKey = keys[0];
            const valueKey = keys.slice(1).find(k => !isNaN(Number(rows[0][k]))) || keys[1] || keys[0];

            const labels = rows.map(r => r[labelKey]);
            const values = rows.map(r => Number(r[valueKey]) || 0);
            const colors = ['#2b8cbe', '#f59e0b', '#10b981', '#ef4444', '#8b5cf6', '#ec4899', '#06b6d4', '#84cc16'];

            new Chart(document.getElementById(`konten-chart-${itemId}`), {
                type: chartType,
                data: {
                    labels: labels,
                    datasets: [{
                        label: valueKey,
                        data: values,
                        backgroundColor: chartType === 'line' ? 'rgba(43, 140, 190, 0.15)' : colors,
                        borderColor: chartType === 'line' ? '#2b8cbe' : '#ffffff',
                        borderWidth: 2,
                        fill: chartType === 'line',
                        tension: 0.3
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: chartType === 'pie' } }
                }
            });
        }

        function renderTable(container, rows) {
            const keys = Object.keys(rows[0]);
            const thead = keys.map(k => `<th class="border border-gray-300 px-2 py-1.5 bg-slate-100 text-left font-semibold">${k}</th>`).join('');
            const tbody = rows.slice(0, 50).map(row => {
                const tds = keys.map(k => `<td class="border border-gray-300 px-2 py-1">${row[k] ?? '-'}</td>`).join('');
                return `<tr class="hover:bg-slate-50">${tds}</tr>`;
            }).join('');

            container.innerHTML = `
                <div class="w-full overflow-x-auto max-h-[260px]">
                    <table class="w-full border-collapse text-xs">
                        <thead class="sticky top-0"><tr>${thead}</tr></thead>
                        <tbody>${tbody}</tbody>
                    </table>
                </div>
            `;
        }

        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('.indicator-card[data-item-id]').forEach(card => {
                const itemId = card.dataset.itemId;
                const tipe = (card.dataset.tipe || '').toLowerCase();
                const url = card.dataset.url || '';
                const height = card.dataset.height || 450;
                const bodyEl = document.getElementById(`konten-api-body-${itemId}`);
                if (!bodyEl) return;

                if (tipe === 'frame') {
                    bodyEl.innerHTML = `<iframe src="${url}" style="width:100%; height:${height}px; border:1px solid #e5e7eb;" loading="lazy"></iframe>`;
                    return;
                }

                fetch(`${fetchKontenApiBaseUrl}/${itemId}`)
                    .then(res => res.json())
                    .then(res => {
                        if (!res.success || !res.data) {
                            bodyEl.innerHTML = `<span class="text-xs text-red-500">${res.message || 'Data API kosong'}</span>`;
                            return;
                        }
                        const rows = extractRows(res.data);
                        if (!rows.length) {
                            bodyEl.innerHTML = `<span class="text-xs text-gray-400">Data tidak tersedia</span>`;
                            return;
                        }
                        if (tipe.includes('datatable') || tipe.includes('table')) {
                            renderTable(bodyEl, rows);
                        } else {
                            const chartType = tipe.includes('pie') ? 'pie' : (tipe.includes('bar') ? 'bar' : 'line');
                            renderChart(bodyEl, itemId, chartType, rows);
                        }
                    })
                    .catch(() => {
                        bodyEl.innerHTML = `<span class="text-xs text-red-500">Gagal memuat data dari server</span>`;
                    });
            });
        });
    </script>
</body>
</html>