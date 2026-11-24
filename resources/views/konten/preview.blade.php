<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Preview Konten - {{ $konten->nama_konten ?? $konten->konten ?? 'Purworejo Smart City' }}</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            background-color: #ffffff;
            color: #333333;
            font-size: 13px;
        }

        /* Header Utama */
        .top-header {
            background: linear-gradient(to bottom, #3b82b6 0%, #296b9c 100%);
            height: 55px;
            padding: 0 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: #ffffff;
        }

        .brand-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }

        .brand-logo img {
            height: 40px;
            width: auto;
        }

        .logout-link {
            color: #e2eef7;
            text-decoration: none;
            font-size: 13px;
            background: none;
            border: none;
            cursor: pointer;
            font-family: inherit;
        }

        .logout-link:hover {
            text-decoration: underline;
            color: #ffffff;
        }

        /* Bar Navigasi Tab */
        .nav-bar {
            background-color: #204d74;
            padding: 6px 10px 0 10px;
            display: flex;
            align-items: flex-end;
            border-bottom: 2px solid #286090;
        }

        .nav-tab {
            background-color: #337ab7;
            color: #ffffff;
            padding: 7px 14px;
            border-radius: 4px 4px 0 0;
            text-decoration: none;
            font-weight: bold;
            font-size: 12px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            border: 1px solid #2e6da4;
            border-bottom: none;
            text-transform: uppercase;
        }

        .nav-tab:hover {
            background-color: #286090;
        }

        /* Area Konten Utama */
        .main-wrapper {
            display: flex;
            align-items: stretch;
            min-height: calc(100vh - 88px);
        }

        /* Tombol Buka Sidebar saat Tertutup (») */
        .sidebar-toggle {
            background-color: #f5f5f5;
            border: 1px solid #dddddd;
            border-left: none;
            color: #666666;
            padding: 4px 7px;
            height: 26px;
            margin-top: 8px;
            cursor: pointer;
            font-size: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .sidebar-toggle:hover {
            background-color: #e9e9e9;
            color: #333333;
        }

        .sidebar-toggle.hidden {
            display: none;
        }

        /* ================= SIDEBAR NAVIGASI TREE-VIEW ================= */
        .sidebar-panel {
            width: 245px;
            background-color: #ffffff;
            border-right: 1px solid #cccccc;
            display: none;
            flex-direction: column;
            flex-shrink: 0;
        }

        .sidebar-panel.open {
            display: flex;
        }

        .sidebar-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #f9f9f9;
            border-bottom: 1px solid #dddddd;
            height: 28px;
            padding-left: 10px;
        }

        .sidebar-title {
            font-size: 11px;
            font-weight: bold;
            color: #888888;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .sidebar-close-btn {
            background-color: #efefef;
            border: none;
            border-left: 1px solid #dddddd;
            width: 26px;
            height: 27px;
            color: #777777;
            cursor: pointer;
            font-size: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .sidebar-close-btn:hover {
            background-color: #e2e2e2;
            color: #333333;
        }

        .sidebar-body {
            display: flex;
            flex: 1;
        }

        .sidebar-tree-scroll {
            flex: 1;
            padding: 10px 8px 20px 10px;
            overflow-y: auto;
        }

        .sidebar-fake-scrollbar {
            width: 15px;
            background-color: #f1f1f1;
            border-left: 1px solid #e0e0e0;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            align-items: center;
            padding: 4px 0;
            color: #666666;
            font-size: 9px;
        }

        /* Struktur Tree Menu */
        .tree-list, .tree-sublist {
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .tree-item {
            margin-bottom: 6px;
        }

        .tree-parent-row {
            display: flex;
            align-items: center;
            gap: 6px;
            cursor: pointer;
            user-select: none;
            padding: 2px 0;
        }

        .tree-toggle-box {
            width: 11px;
            height: 11px;
            border: 1px solid #888888;
            background-color: #ffffff;
            color: #444444;
            font-size: 10px;
            line-height: 9px;
            text-align: center;
            display: inline-block;
            flex-shrink: 0;
            font-family: monospace;
        }

        .tree-parent-label {
            font-size: 13.5px;
            color: #333333;
        }

        .tree-parent-row:hover .tree-parent-label {
            color: #204d74;
        }

        .tree-sublist {
            margin-left: 5px;
            padding-left: 14px;
            border-left: 1px dotted #999999;
            margin-top: 2px;
        }

        .tree-sublist.collapsed {
            display: none;
        }

        .tree-child-item {
            position: relative;
            padding: 4px 0 4px 4px;
        }

        .tree-child-item::before {
            content: "";
            position: absolute;
            left: -14px;
            top: 12px;
            width: 13px;
            border-top: 1px dotted #999999;
        }

        .tree-child-link {
            font-size: 13px;
            color: #551a8b;
            text-decoration: none;
            display: inline-block;
        }

        .tree-child-link:hover {
            text-decoration: underline;
            color: #204d74;
        }

        .tree-child-link.active {
            font-weight: bold;
            color: #204d74;
            background-color: #eef5fc;
            padding: 1px 4px;
            border-radius: 2px;
        }

        /* ================= KONTEN KANAN ================= */
        .content-container {
            flex: 1;
            padding: 12px 15px 25px 12px;
            min-width: 0;
        }

        .top-action-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin-bottom: 12px;
            flex-wrap: wrap;
        }

        .breadcrumb {
            font-size: 12px;
            color: #8a6d3b;
            word-wrap: break-word;
        }

        .breadcrumb span {
            color: #999999;
            margin: 0 4px;
        }

        .btn-edit-konten {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background-color: #f5f5f5;
            border: 1px solid #cccccc;
            color: #333333;
            padding: 4px 10px;
            border-radius: 3px;
            font-size: 11.5px;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .btn-edit-konten:hover {
            background-color: #e6f0fa;
            border-color: #2b88c9;
            color: #204d74;
        }

        .btn-edit-konten i {
            font-size: 11px;
            color: #2b88c9;
        }

        .alert-box {
            padding: 8px 12px;
            margin-bottom: 12px;
            border-radius: 3px;
            font-size: 12px;
        }

        .alert-success {
            background-color: #dff0d8;
            border: 1px solid #d6e9c6;
            color: #3c763d;
        }

        .alert-error {
            background-color: #f2dede;
            border: 1px solid #ebccd1;
            color: #a94442;
        }

        /* Bar Judul Biru */
        .content-title-bar {
            background-color: #2b88c9;
            color: #ffffff;
            padding: 9px 12px;
            font-size: 15px;
            font-weight: normal;
            margin-bottom: 15px;
        }

        /* Kotak Isi Preview & Edit Konten */
        .content-preview-box {
            border: 1px solid #888888;
            min-height: 460px;
            padding: 15px;
            background-color: #ffffff;
            font-size: 13px;
            line-height: 1.6;
            color: #111111;
            overflow-wrap: break-word;
        }

        .preview-inner-heading {
            font-size: 13.5px;
            font-weight: bold;
            color: #222222;
            margin-bottom: 14px;
        }

        .preview-iframe {
            width: 100%;
            height: 580px;
            border: 1px solid #dddddd;
            display: block;
            background-color: #ffffff;
        }

        .content-preview-box p {
            margin-bottom: 10px;
        }

        /* Form Edit */
        .inline-edit-form {
            display: none;
        }

        .inline-edit-form.active {
            display: block;
        }

        .preview-display.hidden {
            display: none;
        }

        .form-group {
            margin-bottom: 12px;
        }

        .form-group label {
            display: block;
            font-size: 12px;
            font-weight: bold;
            color: #444444;
            margin-bottom: 5px;
        }

        .form-control {
            width: 100%;
            padding: 7px 10px;
            border: 1px solid #cccccc;
            border-radius: 3px;
            font-size: 13px;
            color: #222222;
            font-family: inherit;
        }

        .form-control:focus {
            outline: none;
            border-color: #2b88c9;
            box-shadow: 0 0 0 2px rgba(43, 136, 201, 0.15);
        }

        textarea.form-control {
            min-height: 170px;
            resize: vertical;
            line-height: 1.5;
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 8px;
            margin-top: 10px;
        }

        .btn-cancel {
            background-color: #f5f5f5;
            border: 1px solid #cccccc;
            color: #555555;
            padding: 6px 14px;
            border-radius: 3px;
            font-size: 12px;
            cursor: pointer;
        }

        .btn-cancel:hover {
            background-color: #e9e9e9;
        }

        .btn-save {
            background-color: #2b88c9;
            border: 1px solid #2473aa;
            color: #ffffff;
            padding: 6px 14px;
            border-radius: 3px;
            font-size: 12px;
            font-weight: bold;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .btn-save:hover {
            background-color: #2372a8;
        }
    </style>
</head>
<body>

    @php
        $namaKategori    = optional($konten->kategori)->nama_kategori ?? 'DATA KABUPATEN';
        $namaSubkategori = optional($konten->subkategori)->nama_subkategori ?? 'DATA KOMINFO';
        $judulKonten     = $konten->nama_konten ?? $konten->konten ?? '-';
        $isiDeskripsi    = trim($konten->deskripsi ?? '');
        $isiKontenTeks   = trim($konten->konten ?? '');

        // Helper normalisasi URL (mendukung http://, https://, maupun domain tanpa protokol)
        $formatUrl = function ($raw) {
            $raw = trim((string) $raw);
            if ($raw === '' || $raw === '-') {
                return null;
            }
            if (preg_match('/^https?:\/\//i', $raw)) {
                return $raw;
            }
            if (preg_match('/^(www\.|[a-z0-9\-]+\.(go\.id|or\.id|ac\.id|sch\.id|co\.id|id|com|org|net))/i', $raw)) {
                return 'https://' . $raw;
            }
            return null;
        };

        $urlDariDeskripsi = $formatUrl($isiDeskripsi);
        $urlDariKonten    = $formatUrl($isiKontenTeks);

        // Fallback URL khusus jika bagian Website Sekretariat Dewan dibuka dan URL belum diisi
        $defaultWebsiteUrl = null;
        if (
            stripos($judulKonten, 'Website Sekretariat Dewan') !== false ||
            stripos($namaSubkategori, 'Website') !== false
        ) {
            $defaultWebsiteUrl = 'https://setwan.purworejokab.go.id';
        }
    @endphp

    <!-- Header -->
    <header class="top-header">
        <a href="{{ route('konten.index') }}" class="brand-logo">
            <img src="{{ asset('images/logo.png') }}"
                 alt="Logo Purworejo"
                 onerror="if(!this.dataset.tried){this.dataset.tried='1';this.src='{{ asset('img/logo.png') }}';}else{this.style.display='none';}">
        </a>

        @if (Route::has('logout'))
            <form action="{{ route('logout') }}" method="POST" style="margin:0;">
                @csrf
                <button type="submit" class="logout-link">Logout</button>
            </form>
        @else
            <a href="{{ url('/logout') }}" class="logout-link">Logout</a>
        @endif
    </header>

    <!-- Tab Navigasi Kategori Aktif -->
    <nav class="nav-bar">
        <a href="{{ route('konten.index') }}" class="nav-tab">
            <i class="fa-solid fa-landmark"></i> {{ $namaKategori }}
        </a>
    </nav>

    <!-- Konten Utama -->
    <div class="main-wrapper">
        <!-- Tombol Buka Sidebar (») -->
        <button type="button" id="btnOpenSidebar" class="sidebar-toggle hidden" title="Buka Navigasi">&raquo;</button>

        <!-- Panel Sidebar Navigasi Dinamis Sesuai Kategori Konten -->
        <aside id="sidebarPanel" class="sidebar-panel open">
            <div class="sidebar-header">
                <span class="sidebar-title">NAVIGASI</span>
                <button type="button" id="btnCloseSidebar" class="sidebar-close-btn" title="Tutup Navigasi">&laquo;</button>
            </div>

            <div class="sidebar-body">
                <div class="sidebar-tree-scroll">
                    <ul class="tree-list">
                        @forelse ($sidebarSubkategoris ?? [] as $sub)
                            @php
                                $isCurrentSub = ($sub->id == $konten->subkategori_id);
                            @endphp
                            <li class="tree-item">
                                <div class="tree-parent-row" onclick="toggleTreeBranch(this)">
                                    <span class="tree-toggle-box">{{ $isCurrentSub ? '-' : '+' }}</span>
                                    <span class="tree-parent-label">{{ $sub->nama_subkategori }}</span>
                                </div>

                                @if ($sub->daftar_konten->count() > 0)
                                    <ul class="tree-sublist">
                                        @foreach ($sub->daftar_konten as $item)
                                            <li class="tree-child-item">
                                                <a href="{{ route('konten.preview', $item->id) }}"
                                                   class="tree-child-link {{ $item->id == $konten->id ? 'active' : '' }}">
                                                    {{ $item->nama_konten }}
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif
                            </li>
                        @empty
                            <li style="color:#888888; font-size:12px;">Belum ada subkategori pada kategori ini.</li>
                        @endforelse
                    </ul>
                </div>

                <!-- Strip Scrollbar Klasik Kanan -->
                <div class="sidebar-fake-scrollbar">
                    <span>&#9650;</span>
                    <span>&#9660;</span>
                </div>
            </div>
        </aside>

        <main class="content-container">
            <!-- Baris Breadcrumb & Tombol Edit Konten -->
            <div class="top-action-bar">
                <div class="breadcrumb">
                    {{ $namaKategori }} <span>&gt;</span> {{ $namaSubkategori }} <span>&gt;</span> {{ $judulKonten }}
                </div>

                <button type="button" id="btnToggleEdit" class="btn-edit-konten" title="Edit Konten">
                    <i class="fa-solid fa-pen"></i>
                    <span id="btnToggleLabel">Edit Konten</span>
                </button>
            </div>

            <!-- Notifikasi Berhasil / Error Validasi -->
            @if (session('success'))
                <div class="alert-box alert-success">
                    <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert-box alert-error">
                    <ul style="margin-left: 16px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Bar Judul Biru -->
            <div class="content-title-bar">
                {{ $judulKonten }}
            </div>

            <!-- Kotak Preview & Form Edit Konten -->
            <div class="content-preview-box">
                
                <!-- 1. Tampilan Preview Sesuai Konten yang Dipilih -->
                <div id="previewDisplay" class="preview-display {{ $errors->any() ? 'hidden' : '' }}">
                    @if (isset($kontendatas) && $kontendatas->count() > 0)
                        @foreach ($kontendatas as $data)
                            @php
                                $embedUrl = $formatUrl($data->url ?? '') ?? $defaultWebsiteUrl;
                                $frameHeight = !empty($data->height) ? $data->height . 'px' : '580px';
                            @endphp
                            <div style="margin-bottom: 20px;">
                                <div class="preview-inner-heading">{{ $data->nama }}</div>

                                @if (!empty($data->deskripsi))
                                    <div style="margin-bottom: 8px;">{!! $data->deskripsi !!}</div>
                                @endif

                                @if ($embedUrl)
                                    <iframe src="{{ $embedUrl }}"
                                            class="preview-iframe"
                                            style="height: {{ $frameHeight }};"
                                            title="{{ $data->nama }}"
                                            loading="lazy"
                                            referrerpolicy="no-referrer-when-downgrade"></iframe>
                                @endif
                            </div>
                        @endforeach

                    @elseif ($urlDariDeskripsi)
                        <div class="preview-inner-heading">{{ $judulKonten }}</div>
                        <iframe src="{{ $urlDariDeskripsi }}"
                                class="preview-iframe"
                                title="{{ $judulKonten }}"
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"></iframe>

                    @elseif ($urlDariKonten)
                        <div class="preview-inner-heading">{{ $judulKonten }}</div>
                        <iframe src="{{ $urlDariKonten }}"
                                class="preview-iframe"
                                title="{{ $judulKonten }}"
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"></iframe>

                    @elseif ($isiDeskripsi !== '' && $isiDeskripsi !== '-')
                        @if ($isiDeskripsi !== strip_tags($isiDeskripsi))
                            {!! $isiDeskripsi !!}
                        @else
                            {!! nl2br(e($isiDeskripsi)) !!}
                        @endif

                    @elseif ($isiKontenTeks !== '' && $isiKontenTeks !== '-')
                        {!! nl2br(e($isiKontenTeks)) !!}

                    @elseif ($defaultWebsiteUrl)
                        <div class="preview-inner-heading">{{ $judulKonten }}</div>
                        <iframe src="{{ $defaultWebsiteUrl }}"
                                class="preview-iframe"
                                title="{{ $judulKonten }}"
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"></iframe>

                    @else
                        <span>-</span>
                    @endif
                </div>

                <!-- 2. Form Edit di Dalam Kotak -->
                <form id="inlineEditForm"
                      class="inline-edit-form {{ $errors->any() ? 'active' : '' }}"
                      action="{{ route('konten.update', $konten->id) }}"
                      method="POST">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="from_preview" value="1">

                    <div class="form-group">
                        <label for="nama_konten">Judul Konten</label>
                        <input type="text"
                               id="nama_konten"
                               name="nama_konten"
                               class="form-control"
                               value="{{ old('nama_konten', $konten->nama_konten) }}"
                               required>
                    </div>

                    <div class="form-group">
                        <label for="deskripsi">Isi Konten / URL Website</label>
                        <textarea id="deskripsi"
                                  name="deskripsi"
                                  class="form-control"
                                  placeholder="Tulis isi konten atau URL website (misal: https://setwan.purworejokab.go.id)...">{{ old('deskripsi', $konten->deskripsi) }}</textarea>
                    </div>

                    <div class="form-actions">
                        <button type="button" id="btnCancelEdit" class="btn-cancel">Batal</button>
                        <button type="submit" class="btn-save">
                            <i class="fa-solid fa-floppy-disk"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>

            </div>
        </main>
    </div>

    <script>
        // Toggle Buka/Tutup Sidebar
        const btnOpenSidebar = document.getElementById('btnOpenSidebar');
        const btnCloseSidebar = document.getElementById('btnCloseSidebar');
        const sidebarPanel = document.getElementById('sidebarPanel');

        if (localStorage.getItem('sidebarState') === 'closed') {
            sidebarPanel.classList.remove('open');
            btnOpenSidebar.classList.remove('hidden');
        }

        btnOpenSidebar.addEventListener('click', function () {
            sidebarPanel.classList.add('open');
            btnOpenSidebar.classList.add('hidden');
            localStorage.setItem('sidebarState', 'open');
        });

        btnCloseSidebar.addEventListener('click', function () {
            sidebarPanel.classList.remove('open');
            btnOpenSidebar.classList.remove('hidden');
            localStorage.setItem('sidebarState', 'closed');
        });

        // Toggle Expand/Collapse Sub-menu pada Tree Sidebar
        function toggleTreeBranch(rowElement) {
            const sublist = rowElement.nextElementSibling;
            const box = rowElement.querySelector('.tree-toggle-box');
            if (!sublist) return;

            sublist.classList.toggle('collapsed');
            box.textContent = sublist.classList.contains('collapsed') ? '+' : '-';
        }

        // Toggle Edit Mode
        const btnToggleEdit = document.getElementById('btnToggleEdit');
        const btnToggleLabel = document.getElementById('btnToggleLabel');
        const btnCancelEdit = document.getElementById('btnCancelEdit');
        const previewDisplay = document.getElementById('previewDisplay');
        const inlineEditForm = document.getElementById('inlineEditForm');

        function openEditMode() {
            previewDisplay.classList.add('hidden');
            inlineEditForm.classList.add('active');
            btnToggleLabel.textContent = 'Lihat Preview';
            btnToggleEdit.querySelector('i').className = 'fa-solid fa-eye';
        }

        function closeEditMode() {
            inlineEditForm.classList.remove('active');
            previewDisplay.classList.remove('hidden');
            btnToggleLabel.textContent = 'Edit Konten';
            btnToggleEdit.querySelector('i').className = 'fa-solid fa-pen';
        }

        btnToggleEdit.addEventListener('click', function () {
            if (inlineEditForm.classList.contains('active')) {
                closeEditMode();
            } else {
                openEditMode();
            }
        });

        btnCancelEdit.addEventListener('click', closeEditMode);
    </script>

</body>
</html>