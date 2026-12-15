@extends('layouts.app')

@section('title', 'Promotor')

@section('content')

@php
    // Menentukan role pengguna yang sedang login
    $role = strtolower(trim((string) (auth()->user()->role ?? session('role', 'pegawai'))));
    $isAdmin = $role === 'admin';
@endphp

<div class="promotor-page">

    {{-- Header Halaman --}}
    <div class="content-header">
        <div>
            <h1>Promotor</h1>
            <div class="breadcrumb">Halo &nbsp; / &nbsp; Promotor</div>
        </div>

        <div class="user-name">
            <strong>{{ auth()->user()->username ?? 'Pengguna' }}</strong>
        </div>
    </div>

    {{-- Notifikasi berhasil --}}
    @if (session('success'))
        <div class="promotor-alert promotor-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Pesan validasi --}}
    @if ($errors->any())
        <div class="promotor-alert promotor-error">
            <ul style="margin:0; padding-left:18px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="promotor-card">

        {{-- Header Card & Tombol Tambah --}}
        <div class="card-header">
            <div class="card-title">
                <i class="fa-solid fa-bullhorn"></i>
                <span>Promotor</span>
            </div>

            @if ($isAdmin)
                <div class="custom-tooltip-wrapper" data-tooltip="Tambah Promotor">
                    <button
                        type="button"
                        class="btn-tambah-promotor"
                        onclick="bukaModalPromotor()">
                        <i class="fa-solid fa-plus"></i>&nbsp; Tambah
                    </button>
                </div>
            @endif
        </div>

        {{-- Toolbar Copy, CSV, Preview & Filter Search --}}
        <div class="promotor-controls">
            <div class="toolbar-left">
                <div class="custom-tooltip-wrapper" data-tooltip="Salin Data Tabel">
                    <button type="button" class="btn-tool btn-copy" onclick="salinPromotor()">
                        <i class="fa-solid fa-copy"></i> Copy
                    </button>
                </div>

                <div class="custom-tooltip-wrapper" data-tooltip="Unduh Format CSV">
                    <button type="button" class="btn-tool btn-csv" onclick="unduhPromotorCSV()">
                        <i class="fa-solid fa-file-csv"></i> CSV
                    </button>
                </div>

                <div class="custom-tooltip-wrapper" data-tooltip="Cetak / Pratinjau Document">
                    <button type="button" class="btn-tool btn-preview" onclick="window.print()">
                        <i class="fa-solid fa-eye"></i> Preview
                    </button>
                </div>
            </div>

            <div class="toolbar-right">
                <input
                    type="text"
                    id="cariPromotor"
                    placeholder="Cari promotor..."
                    aria-label="Cari promotor">

                {{-- DROPDOWN JUMLAH DATA (10, 20, 50, 100, Semua) --}}
                <select id="jumlahPromotor" aria-label="Jumlah data per halaman">
                    <option value="10" selected>10</option>
                    <option value="20">20</option>
                    <option value="50">50</option>
                    <option value="100">100</option>
                    <option value="all">Semua</option>
                </select>
            </div>
        </div>

        {{-- Tabel Promotor --}}
        <div class="table-wrapper">
            <table class="promotor-table" id="tabelPromotor">
                <thead>
                    <tr>
                        <th class="kolom-no">No</th>
                        <th class="kolom-aksi">Aksi</th>
                        <th class="kolom-order">Order</th>
                        <th>Menu</th>
                        <th class="kolom-deskripsi">Deskripsi</th>
                        <th class="kolom-hit">Hit</th>
                        <th class="kolom-icon">Icon</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($promotors as $item)
                        <tr>
                            <td class="kolom-no">{{ $loop->iteration }}</td>

                            <td class="kolom-aksi">
                                <div class="promotor-actions">

                                    {{-- 1. View --}}
                                    <div class="custom-tooltip-wrapper" data-tooltip="View">
                                        <a href="{{ route('promotor.preview', $item->id) }}"
                                            class="promotor-btn btn-view"
                                            title="Lihat Preview"
                                            aria-label="View">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </div>

                                    {{-- 2. Promotor Data --}}
                                    <div class="custom-tooltip-wrapper" data-tooltip="Promotor Data">
                                        <a
                                            href="{{ route('promotor.show', $item->id) }}"
                                            class="promotor-btn btn-detail"
                                            aria-label="Promotor Data">
                                            <i class="fa-solid fa-list-ul"></i>
                                        </a>
                                    </div>

                                    {{-- Edit & Hapus khusus Admin --}}
                                    @if ($isAdmin)
                                        {{-- 3. Edit --}}
                                        <div class="custom-tooltip-wrapper" data-tooltip="Edit">
                                            <a
                                                href="{{ route('promotor.edit', $item->id) }}"
                                                class="promotor-btn btn-edit"
                                                aria-label="Edit">
                                                <i class="fa-solid fa-pen"></i>
                                            </a>
                                        </div>

                                        {{-- 4. Hapus --}}
                                        <div class="custom-tooltip-wrapper" data-tooltip="Hapus">
                                            <form
                                                action="{{ route('promotor.destroy', $item->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                                @csrf
                                                @method('DELETE')

                                                <button
                                                    type="submit"
                                                    class="promotor-btn btn-hapus"
                                                    aria-label="Hapus">
                                                    <i class="fa-solid fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    @endif

                                </div>
                            </td>

                            <td class="kolom-order">{{ $item->urutan ?? 0 }}</td>
                            <td>{{ $item->menu ?? '-' }}</td>
                            <td class="kolom-deskripsi">{{ $item->deskripsi ?? '-' }}</td>
                            <td class="kolom-hit">{{ $item->hit ?? 0 }}</td>

                            {{-- Kolom Icon Gambar --}}
                            <td class="kolom-icon" data-icon="{{ $item->icon ? asset('storage/' . $item->icon) : '-' }}">
                                @if ($item->icon)
                                    <img src="{{ asset('storage/' . $item->icon) }}"
                                         alt="Icon {{ $item->menu }}"
                                         class="promotor-icon-img"
                                         onerror="this.onerror=null; this.outerHTML='<span class=\'icon-kosong\'>Gambar tidak ditemukan</span>';">
                                @else
                                    <span class="icon-kosong">-</span>
                                @endif
                            </td>

                            <td>
                                <span class="status-badge {{ strtolower($item->status ?? '') === 'inactive' ? 'status-inactive' : 'status-active' }}">
                                    {{ $item->status ?? 'Active' }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr id="promotorKosong">
                            <td colspan="8" class="pesan-kosong">
                                Belum ada data promotor.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Footer dan Pagination --}}
        <div class="promotor-footer">
            <span id="infoPromotor">Memuat data...</span>

            <div class="promotor-pagination" id="promotorPaginationWrapper">
                <button type="button" id="promotorPrev">Prev</button>
                <button type="button" id="promotorHalaman" disabled>1</button>
                <button type="button" id="promotorNext">Next</button>
            </div>
        </div>

    </div>
</div>


{{-- =========================================
     MODAL TAMBAH PROMOTOR (SESUAI PENGGUNA)
========================================= --}}
@if ($isAdmin)
<div id="modalTambahPromotor" class="modal-promotor-overlay" aria-hidden="true">

    <div class="modal-promotor-box"
         role="dialog"
         aria-modal="true"
         aria-labelledby="judulModalPromotor">

        {{-- HEADER MODAL --}}
        <div class="modal-promotor-header">
            <h3 id="judulModalPromotor">Tambah Promotor</h3>

            <button
                type="button"
                class="modal-promotor-close"
                onclick="tutupModalPromotor()"
                aria-label="Tutup">
                &times;
            </button>
        </div>

        {{-- FORM TAMBAH --}}
        <form action="{{ route('promotor.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="modal-promotor-body">

                {{-- ORDER --}}
                <div class="modal-promotor-row anim-field" style="--delay: 0.06s;">
                    <label for="promotor_urutan">Order</label>
                    <div class="modal-input-wrap">
                        <input
                            type="number"
                            id="promotor_urutan"
                            name="urutan"
                            value="{{ old('urutan', 1) }}"
                            min="1"
                            required>
                    </div>
                </div>

                {{-- MENU --}}
                <div class="modal-promotor-row anim-field" style="--delay: 0.11s;">
                    <label for="promotor_menu">Menu</label>
                    <div class="modal-input-wrap">
                        <input
                            type="text"
                            id="promotor_menu"
                            name="menu"
                            value="{{ old('menu') }}"
                            required>
                    </div>
                </div>

                {{-- DESKRIPSI --}}
                <div class="modal-promotor-row modal-row-top anim-field" style="--delay: 0.16s;">
                    <label for="promotor_deskripsi">Deskripsi</label>
                    <div class="modal-input-wrap">
                        <textarea
                            id="promotor_deskripsi"
                            name="deskripsi"
                            rows="3">{{ old('deskripsi') }}</textarea>
                    </div>
                </div>

                {{-- ICON --}}
                <div class="modal-promotor-row anim-field" style="--delay: 0.21s;">
                    <label for="promotor_icon">Icon</label>
                    <div class="modal-input-wrap">
                        <input
                            type="file"
                            id="promotor_icon"
                            name="icon"
                            accept="image/*">
                    </div>
                </div>

                {{-- STATUS --}}
                <div class="modal-promotor-row anim-field" style="--delay: 0.26s;">
                    <label for="promotor_status">Status</label>
                    <div class="modal-input-wrap">
                        <select id="promotor_status" name="status" required>
                            <option value="Active" {{ old('status', 'Active') === 'Active' ? 'selected' : '' }}>
                                Active
                            </option>
                            <option value="Inactive" {{ old('status') === 'Inactive' ? 'selected' : '' }}>
                                Inactive
                            </option>
                        </select>
                    </div>
                </div>

            </div>

            {{-- FOOTER MODAL --}}
            <div class="modal-promotor-footer anim-field" style="--delay: 0.30s;">
                <button
                    type="button"
                    class="modal-btn-kembali"
                    onclick="tutupModalPromotor()">
                    Kembali
                </button>

                <button
                    type="submit"
                    class="modal-btn-simpan">
                    Simpan
                </button>
            </div>
        </form>

    </div>

</div>
@endif

<style>
/* =========================================
   BASE FONT & CONTRAST
========================================= */
body, table, input, select, textarea, button, div, span, h1, h3 {
    font-family: Inter, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif !important;
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
}

.promotor-page {
    width: 100%;
    color: #1e293b;
}

/* =========================================
   CUSTOM TOOLTIP ATAS
========================================= */
.custom-tooltip-wrapper {
    position: relative;
    display: inline-flex;
}

.custom-tooltip-wrapper::before {
    content: attr(data-tooltip);
    position: absolute;
    bottom: 100%;
    left: 50%;
    transform: translateX(-50%) translateY(-6px);
    background-color: #1e293b;
    color: #ffffff;
    padding: 4px 8px;
    border-radius: 4px;
    font-size: 11px !important;
    font-weight: 600 !important;
    white-space: nowrap;
    opacity: 0;
    visibility: hidden;
    pointer-events: none;
    transition: opacity 0.15s ease, transform 0.15s ease;
    z-index: 1000;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.15);
}

.custom-tooltip-wrapper::after {
    content: '';
    position: absolute;
    bottom: 100%;
    left: 50%;
    transform: translateX(-50%) translateY(2px);
    border-width: 5px 5px 0 5px;
    border-style: solid;
    border-color: #1e293b transparent transparent transparent;
    opacity: 0;
    visibility: hidden;
    pointer-events: none;
    transition: opacity 0.15s ease, transform 0.15s ease;
    z-index: 1000;
}

.custom-tooltip-wrapper:hover::before {
    opacity: 1;
    visibility: visible;
    transform: translateX(-50%) translateY(-8px);
}

.custom-tooltip-wrapper:hover::after {
    opacity: 1;
    visibility: visible;
    transform: translateX(-50%) translateY(-3px);
}

/* =========================================
   HEADER HALAMAN
========================================= */
.content-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 16px;
}

.content-header h1 {
    font-size: 18px !important;
    font-weight: 700 !important;
    color: #1e293b !important;
    margin: 0 0 4px 0;
}

.breadcrumb {
    font-size: 12px !important;
    color: #64748b !important;
    font-weight: 500 !important;
}

.user-name {
    font-size: 13px !important;
    color: #334155 !important;
}

/* =========================================
   CARD CONTAINER & HEADER CARD
========================================= */
.promotor-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 6px;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
}

.card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 14px 18px;
    border-bottom: 1px solid #f1f5f9;
}

.card-title {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 14px !important;
    font-weight: 700 !important;
    color: #1e293b !important;
}

.card-title i {
    color: #0284c7;
    font-size: 16px;
}

/* =========================================
   TOMBOL TAMBAH 3D
========================================= */
.btn-tambah-promotor {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    padding: 7px 14px;
    background: linear-gradient(145deg, #16a6d4, #0083b5) !important;
    color: #ffffff !important;
    border: none;
    border-radius: 5px;
    font-size: 12px !important;
    font-weight: 600 !important;
    text-decoration: none !important;
    cursor: pointer;
    box-shadow: 0 3px 0 #00658c;
    transition: transform 0.15s ease;
}

.btn-tambah-promotor i {
    font-size: 11px;
}

.btn-tambah-promotor:hover {
    transform: translateY(-1px);
}

.btn-tambah-promotor:active {
    transform: translateY(2px);
    box-shadow: 0 1px 0 #00658c;
}

/* =========================================
   TOOLBAR COPY, CSV, PREVIEW & SEARCH
========================================= */
.promotor-controls {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
    padding: 12px 18px;
    background-color: #ffffff;
}

.toolbar-left,
.toolbar-right {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}

.toolbar-left .btn-tool {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    padding: 6px 14px;
    border: none;
    border-radius: 5px;
    color: #ffffff !important;
    font-size: 12px !important;
    font-weight: 600 !important;
    line-height: 1;
    cursor: pointer;
    transition: transform 0.15s ease;
}

.toolbar-left .btn-copy {
    background: linear-gradient(145deg, #a78bfa, #7c3aed) !important;
    box-shadow: 0 3px 0 #5b21b6;
}

.toolbar-left .btn-csv {
    background: linear-gradient(145deg, #34d399, #059669) !important;
    box-shadow: 0 3px 0 #047857;
}

.toolbar-left .btn-preview {
    background: linear-gradient(145deg, #60a5fa, #2563eb) !important;
    box-shadow: 0 3px 0 #1d4ed8;
}

.toolbar-left .btn-tool i {
    font-size: 12px;
}

.toolbar-left .btn-tool:hover {
    transform: translateY(-1px);
}

.toolbar-left .btn-tool:active {
    transform: translateY(2px);
}

.toolbar-right input {
    width: 200px;
    height: 34px;
    padding: 0 12px;
    border: 1px solid #d1d5db;
    border-radius: 5px;
    outline: none;
    font-size: 12px !important;
    color: #1e293b !important;
    background: #ffffff;
}

.toolbar-right input:focus {
    border-color: #0284c7;
    box-shadow: 0 0 0 2px rgba(2, 132, 199, 0.15);
}

.toolbar-right select {
    height: 34px;
    min-width: 75px;
    border: 1px solid #d1d5db;
    border-radius: 5px;
    padding: 0 8px;
    font-size: 12px !important;
    color: #1e293b !important;
    background: #ffffff;
    cursor: pointer;
}

.toolbar-right select:focus {
    border-color: #0284c7;
    outline: none;
}

/* =========================================
   TABEL PROMOTOR
========================================= */
.table-wrapper {
    width: 100%;
    overflow-x: auto;
}

.promotor-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 12px !important;
}

.promotor-table th {
    font-size: 12px !important;
    font-weight: 700 !important;
    color: #1e293b !important;
    padding: 11px 12px !important;
    background-color: #f8fafc !important;
    border: 1px solid #e2e8f0 !important;
    text-align: left;
    white-space: nowrap;
}

.promotor-table td {
    font-size: 12px !important;
    font-weight: 400 !important;
    color: #334155 !important;
    padding: 10px 12px !important;
    line-height: 1.4 !important;
    border: 1px solid #e2e8f0 !important;
    vertical-align: middle;
}

.promotor-table tbody tr:hover {
    background-color: #f8fafc !important;
}

/* LEBAR KOLOM KHUSUS */
.promotor-table td.kolom-no {
    font-size: 12px !important;
    color: #1e293b !important;
    font-weight: 500 !important;
    width: 45px;
    text-align: center;
}

.promotor-table td.kolom-aksi {
    white-space: nowrap;
    width: 140px;
    text-align: center;
    overflow: visible !important;
}

.kolom-order {
    width: 60px;
    text-align: center;
}

.kolom-deskripsi {
    max-width: 220px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.kolom-hit {
    text-align: center;
    width: 60px;
}

/* STYLING KOLOM & GAMBAR ICON */
.kolom-icon {
    width: 120px !important;
    min-width: 120px !important;
    text-align: center !important;
}

.promotor-table td.kolom-icon img.promotor-icon-img {
    width: auto !important;
    max-width: 105px !important;
    height: auto !important;
    max-height: 38px !important;
    object-fit: contain !important;
    display: inline-block !important;
    vertical-align: middle !important;
    border: none !important;
    box-shadow: none !important;
    background: transparent !important;
    clip-path: none !important;
    transform: none !important;
    filter: brightness(1.07) contrast(1.08) !important;
    mix-blend-mode: multiply !important;
}

.icon-kosong {
    color: #94a3b8;
    font-size: 11px;
}

.pesan-kosong {
    text-align: center !important;
    padding: 20px !important;
    color: #64748b !important;
    font-size: 13px !important;
    font-weight: 500 !important;
}

/* =========================================
   TOMBOL AKSI 3D & IKON
========================================= */
.promotor-actions {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 4px;
}

.promotor-actions form {
    margin: 0;
    padding: 0;
    display: inline-flex;
}

.promotor-btn {
    width: 26px !important;
    height: 26px !important;
    padding: 0;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border: none;
    border-radius: 4px !important;
    text-decoration: none !important;
    font-size: 11px !important;
    cursor: pointer;
    transition: transform 0.15s ease, box-shadow 0.15s ease;
}

.promotor-btn i {
    font-size: 11px !important;
    line-height: 1;
}

.btn-view {
    background: linear-gradient(145deg, #84cc16, #65a30d) !important;
    color: #ffffff !important;
    box-shadow: 0 3px 0 #4d7c0f;
}

.btn-detail {
    background: linear-gradient(145deg, #ad55c9, #8736a7) !important;
    color: #ffffff !important;
    box-shadow: 0 3px 0 #6e2788;
}

.btn-edit {
    background: linear-gradient(145deg, #18b7ec, #008ac0) !important;
    color: #ffffff !important;
    box-shadow: 0 3px 0 #006b98;
}

.btn-hapus {
    background: linear-gradient(145deg, #ffffff, #dce2e9) !important;
    color: #59636d !important;
    box-shadow: 0 3px 0 #8a959f;
}

.btn-hapus i {
    color: #59636d !important;
}

.promotor-btn:hover {
    transform: translateY(-1px);
}

.promotor-btn:active {
    transform: translateY(2px);
    box-shadow: 0 1px 0 rgba(0, 0, 0, 0.2) !important;
}

/* =========================================
   STATUS BADGE
========================================= */
.status-badge {
    display: inline-block;
    padding: 3px 10px !important;
    border-radius: 4px !important;
    font-size: 12px !important;
    font-weight: 600 !important;
    line-height: 1.2;
}

.status-active {
    background-color: #dcfce7 !important;
    color: #166534 !important;
}

.status-inactive {
    background-color: #fee2e2 !important;
    color: #991b1b !important;
}

/* =========================================
   NOTIFIKASI ALERT
========================================= */
.promotor-alert {
    padding: 10px 16px;
    margin-bottom: 14px;
    border-radius: 5px;
    font-size: 12px !important;
}

.promotor-success {
    color: #166534;
    background: #dcfce7;
    border: 1px solid #bbf7d0;
}

.promotor-error {
    color: #991b1b;
    background: #fee2e2;
    border: 1px solid #fca5a5;
}

/* =========================================
   FOOTER TABEL & PAGINATION
========================================= */
.promotor-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
    padding: 12px 18px;
    color: #475467 !important;
    font-size: 12px !important;
    font-weight: 500 !important;
    border-top: 1px solid #e2e8f0;
}

.promotor-pagination {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 12px !important;
}

.promotor-pagination button {
    padding: 5px 12px;
    border: 1px solid #d1d5db;
    border-radius: 4px;
    background: #ffffff;
    color: #374151;
    font-size: 12px !important;
    cursor: pointer;
}

.promotor-pagination button:hover:not(:disabled) {
    background: #f3f4f6;
    border-color: #9ca3af;
}

.promotor-pagination button:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}

#promotorHalaman {
    background: #7c3aed !important;
    color: #ffffff !important;
    border-color: #7c3aed !important;
    font-weight: 600;
}

/* =========================================
   MODAL TAMBAH PROMOTOR (SESUAI PENGGUNA)
========================================= */
.modal-promotor-overlay {
    position: fixed !important;
    inset: 0 !important;
    z-index: 999999 !important;

    display: flex !important;
    align-items: center !important;
    justify-content: center !important;

    padding: 20px !important;

    background: rgba(51, 65, 85, 0) !important;
    backdrop-filter: blur(0px);
    pointer-events: none;
    transition: background 0.3s ease, backdrop-filter 0.3s ease;
}

.modal-promotor-overlay.modal-aktif {
    background: rgba(51, 65, 85, 0.72) !important;
    backdrop-filter: blur(2px);
    pointer-events: auto;
}

.modal-promotor-box {
    width: 100%;
    max-width: 780px;
    max-height: 92vh;

    background: #ffffff;
    border-radius: 4px;

    box-shadow: 0 20px 30px -5px rgba(0, 0, 0, 0.2),
                0 8px 12px -4px rgba(0, 0, 0, 0.08);

    overflow-y: auto;

    /* Animasi masuk halus dengan efek spring ringan */
    transform: translateY(-28px) scale(0.95);
    opacity: 0;
    transition:
        transform 0.35s cubic-bezier(0.22, 1, 0.36, 1),
        opacity 0.28s ease;
}

.modal-promotor-overlay.modal-aktif .modal-promotor-box {
    transform: translateY(0) scale(1);
    opacity: 1;
}

/* Animasi stagger untuk baris input saat modal dibuka */
.modal-promotor-overlay .anim-field {
    opacity: 0;
    transform: translateY(10px);
    transition:
        opacity 0.32s ease var(--delay, 0s),
        transform 0.32s cubic-bezier(0.22, 1, 0.36, 1) var(--delay, 0s);
}

.modal-promotor-overlay.modal-aktif .anim-field {
    opacity: 1;
    transform: translateY(0);
}

/* Header dengan garis bawah biru cyan cerah */
.modal-promotor-header {
    display: flex;
    justify-content: space-between;
    align-items: center;

    padding: 18px 26px;
    border-bottom: 2px solid #00aeef;
}

.modal-promotor-header h3 {
    margin: 0;
    font-size: 18px !important;
    font-weight: 500 !important;
    color: #1e293b !important;
    letter-spacing: -0.01em;
}

.modal-promotor-close {
    border: none;
    background: transparent;

    font-size: 20px;
    color: #94a3b8;

    cursor: pointer;
    line-height: 1;
    padding: 2px 6px;
    border-radius: 4px;
    transition: color 0.2s ease, transform 0.2s ease;
}

.modal-promotor-close:hover {
    color: #ef4444;
    transform: rotate(90deg);
}

/* Body Horizontal Form */
.modal-promotor-body {
    padding: 26px 32px 10px 32px;
}

.modal-promotor-row {
    display: flex;
    align-items: center;
    margin-bottom: 16px;
}

.modal-promotor-row.modal-row-top {
    align-items: flex-start;
}

.modal-promotor-row.modal-row-top label {
    padding-top: 8px;
}

.modal-promotor-row label {
    width: 175px;
    flex-shrink: 0;
    margin: 0;

    font-size: 13px !important;
    font-weight: 700 !important;
    color: #1e293b !important;
}

.modal-input-wrap {
    flex: 1;
}

.modal-input-wrap input,
.modal-input-wrap select {
    width: 100%;
    height: 36px;

    padding: 0 12px;

    border: 1px solid #e2e8f0;
    border-radius: 4px;
    outline: none;

    font-size: 13px !important;
    color: #334155 !important;
    background: #ffffff;

    box-sizing: border-box;
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
}

.modal-input-wrap input[type="file"] {
    padding: 5px 10px;
    line-height: 1.5;
}

.modal-input-wrap textarea {
    width: 100%;
    min-height: 76px;
    padding: 8px 12px;

    border: 1px solid #e2e8f0;
    border-radius: 4px;
    outline: none;

    font-size: 13px !important;
    color: #334155 !important;
    background: #ffffff;
    resize: vertical;

    box-sizing: border-box;
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
}

/* Focus state ungu kemerahan / magenta lembut */
.modal-input-wrap input:focus,
.modal-input-wrap select:focus,
.modal-input-wrap textarea:focus {
    border-color: #a85584;
    box-shadow: 0 0 0 2px rgba(168, 85, 132, 0.14);
}

/* Footer Modal */
.modal-promotor-footer {
    display: flex;
    justify-content: flex-end;
    align-items: center;
    gap: 10px;

    padding: 14px 32px 26px 32px;
}

.modal-btn-kembali {
    height: 36px;
    padding: 0 18px;

    border: 1px solid #d1d5db;
    border-radius: 4px;

    background: #ffffff;
    color: #374151;

    font-size: 13px !important;
    font-weight: 500 !important;

    cursor: pointer;
    transition: background 0.2s ease, border-color 0.2s ease, transform 0.12s ease;
}

.modal-btn-kembali:hover {
    background: #f9fafb;
    border-color: #9ca3af;
}

.modal-btn-kembali:active {
    transform: scale(0.97);
}

.modal-btn-simpan {
    height: 36px;
    padding: 0 20px;

    border: none;
    border-radius: 4px;

    background: #6da32f;
    color: #ffffff;

    font-size: 13px !important;
    font-weight: 500 !important;

    cursor: pointer;
    transition: background 0.2s ease, transform 0.12s ease, box-shadow 0.2s ease;
}

.modal-btn-simpan:hover {
    background: #5e8f26;
    box-shadow: 0 3px 8px rgba(109, 163, 47, 0.3);
}

.modal-btn-simpan:active {
    transform: scale(0.97);
}

/* =========================================
   RESPONSIVE & PRINT
========================================= */
@media (max-width: 640px) {
    .promotor-controls {
        align-items: stretch;
    }

    .toolbar-right {
        width: 100%;
    }

    .toolbar-right input {
        flex: 1;
        min-width: 0;
    }

    .promotor-footer {
        flex-direction: column;
        align-items: flex-start;
    }

    /* Responsif Modal di layar kecil */
    .modal-promotor-header {
        padding: 14px 18px;
    }

    .modal-promotor-body {
        padding: 18px 18px 6px 18px;
    }

    .modal-promotor-row {
        flex-direction: column;
        align-items: flex-start;
        gap: 6px;
    }

    .modal-promotor-row.modal-row-top label {
        padding-top: 0;
    }

    .modal-promotor-row label {
        width: 100%;
    }

    .modal-input-wrap {
        width: 100%;
    }

    .modal-promotor-footer {
        padding: 12px 18px 20px 18px;
    }
}

@media print {
    .promotor-controls,
    .btn-tambah-promotor,
    .promotor-pagination,
    .promotor-table th.kolom-aksi,
    .promotor-table td.kolom-aksi,
    .modal-promotor-overlay,
    .content-header .user-name {
        display: none !important;
    }

    .promotor-card {
        box-shadow: none !important;
        border: none !important;
    }
}
</style>

<script>
/* =========================================
   MODAL TAMBAH PROMOTOR (ANIMASI & STATE)
========================================= */
(function () {
    const modal = document.getElementById('modalTambahPromotor');

    if (modal) {
        if (modal.parentElement !== document.body) {
            document.body.appendChild(modal);
        }

        window.bukaModalPromotor = function () {
            modal.classList.add('modal-aktif');
            modal.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';

            const urutanInput = document.getElementById('promotor_urutan');
            setTimeout(function () {
                if (urutanInput) {
                    urutanInput.focus();
                }
            }, 180);
        };

        window.tutupModalPromotor = function () {
            modal.classList.remove('modal-aktif');
            modal.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = '';
        };

        modal.addEventListener('click', function (event) {
            if (event.target === modal) {
                window.tutupModalPromotor();
            }
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && modal.classList.contains('modal-aktif')) {
                window.tutupModalPromotor();
            }
        });
    }
})();

document.addEventListener('DOMContentLoaded', function () {
    const tabel = document.getElementById('tabelPromotor');
    const cari = document.getElementById('cariPromotor');
    const jumlah = document.getElementById('jumlahPromotor');
    const info = document.getElementById('infoPromotor');
    const paginationWrapper = document.getElementById('promotorPaginationWrapper');
    const prev = document.getElementById('promotorPrev');
    const next = document.getElementById('promotorNext');
    const nomor = document.getElementById('promotorHalaman');

    if (!tabel || !cari || !jumlah || !info || !prev || !next || !nomor) {
        return;
    }

    const semuaBaris = Array.from(tabel.querySelectorAll('tbody tr'));
    const data = semuaBaris.filter(tr =>
        tr.querySelectorAll('td').length === 8 &&
        tr.id !== 'promotorKosong'
    );

    let halaman = 1;
    let hasilSaatIni = [];

    function getPerHalaman() {
        if (jumlah.value === 'all') {
            return Math.max(1, hasilSaatIni.length);
        }
        return Math.max(1, Number(jumlah.value) || 10);
    }

    function tampilkanData() {
        const kata = cari.value.toLowerCase().trim();

        hasilSaatIni = data.filter(tr =>
            tr.innerText.toLowerCase().includes(kata)
        );

        const isAll = jumlah.value === 'all';
        const perHalaman = getPerHalaman();
        const totalHalaman = isAll
            ? 1
            : Math.max(1, Math.ceil(hasilSaatIni.length / perHalaman));

        halaman = Math.min(halaman, totalHalaman);

        semuaBaris.forEach(tr => {
            tr.style.display = 'none';
        });

        let kosong = tabel.querySelector('#promotorKosong');

        if (hasilSaatIni.length === 0) {
            if (!kosong) {
                kosong = document.createElement('tr');
                kosong.id = 'promotorKosong';
                kosong.innerHTML = '<td colspan="8" class="pesan-kosong"></td>';
                tabel.querySelector('tbody').appendChild(kosong);
            }

            kosong.style.display = '';
            kosong.querySelector('td').textContent = data.length === 0
                ? 'Belum ada data promotor.'
                : 'Tidak ada data ditemukan.';

            info.textContent = 'Menampilkan 0 data';
            if (paginationWrapper) paginationWrapper.style.display = 'none';
        } else {
            if (kosong) {
                kosong.style.display = 'none';
            }

            if (paginationWrapper) {
                paginationWrapper.style.display = isAll ? 'none' : 'flex';
            }

            const mulai = isAll ? 0 : (halaman - 1) * perHalaman;
            const akhir = isAll ? hasilSaatIni.length : Math.min(mulai + perHalaman, hasilSaatIni.length);

            hasilSaatIni.forEach((tr, index) => {
                if (index >= mulai && index < akhir) {
                    tr.style.display = '';
                    tr.cells[0].textContent = index + 1;
                }
            });

            info.textContent = `Menampilkan ${mulai + 1} sampai ${akhir} dari ${hasilSaatIni.length} data`;
        }

        nomor.textContent = halaman;
        prev.disabled = halaman <= 1;
        next.disabled = halaman >= totalHalaman;
    }

    cari.addEventListener('input', function () {
        halaman = 1;
        tampilkanData();
    });

    jumlah.addEventListener('change', function () {
        halaman = 1;
        tampilkanData();
    });

    prev.addEventListener('click', function () {
        if (halaman > 1) {
            halaman--;
            tampilkanData();
        }
    });

    next.addEventListener('click', function () {
        const perHalaman = getPerHalaman();
        const totalHalaman = Math.max(1, Math.ceil(hasilSaatIni.length / perHalaman));

        if (halaman < totalHalaman) {
            halaman++;
            tampilkanData();
        }
    });

    /* Salin Data Promotor ke Clipboard */
    window.salinPromotor = async function () {
        const barisTampil = hasilSaatIni.filter(tr => tr.style.display !== 'none');

        if (barisTampil.length === 0) {
            alert('Tidak ada data untuk disalin.');
            return;
        }

        const rows = [
            ['No', 'Order', 'Menu', 'Deskripsi', 'Hit', 'Icon', 'Status'],
            ...barisTampil.map(tr => {
                const td = tr.querySelectorAll('td');
                return [
                    td[0].innerText.trim(),
                    td[2].innerText.trim(),
                    td[3].innerText.trim(),
                    td[4].innerText.trim(),
                    td[5].innerText.trim(),
                    td[6].dataset.icon || td[6].innerText.trim(),
                    td[7].innerText.trim()
                ];
            })
        ];

        const teks = rows.map(row => row.join('\t')).join('\n');

        try {
            await navigator.clipboard.writeText(teks);
            alert('Data berhasil disalin.');
        } catch (error) {
            const area = document.createElement('textarea');
            area.value = teks;
            area.style.position = 'fixed';
            area.style.left = '-9999px';
            document.body.appendChild(area);
            area.select();

            const berhasil = document.execCommand('copy');
            area.remove();

            alert(berhasil ? 'Data berhasil disalin.' : 'Gagal menyalin data.');
        }
    };

    /* Unduh Data Promotor sebagai CSV */
    window.unduhPromotorCSV = function () {
        const barisTampil = hasilSaatIni.filter(tr => tr.style.display !== 'none');

        if (barisTampil.length === 0) {
            alert('Tidak ada data untuk diunduh.');
            return;
        }

        const rows = [
            ['No', 'Order', 'Menu', 'Deskripsi', 'Hit', 'Icon', 'Status'],
            ...barisTampil.map(tr => {
                const td = tr.querySelectorAll('td');
                return [
                    td[0].innerText.trim(),
                    td[2].innerText.trim(),
                    td[3].innerText.trim(),
                    td[4].innerText.trim(),
                    td[5].innerText.trim(),
                    td[6].dataset.icon || td[6].innerText.trim(),
                    td[7].innerText.trim()
                ];
            })
        ];

        const csv = rows.map(row =>
            row.map(value => '"' + String(value).replace(/"/g, '""') + '"').join(',')
        ).join('\r\n');

        const blob = new Blob(['\uFEFF' + csv], { type: 'text/csv;charset=utf-8;' });
        const url = URL.createObjectURL(blob);
        const link = document.createElement('a');

        link.href = url;
        link.download = 'data-promotor.csv';
        document.body.appendChild(link);
        link.click();
        link.remove();

        setTimeout(() => URL.revokeObjectURL(url), 1000);
    };

    tampilkanData();
});
</script>


<script src="/js/exceljs.min.js"></script>
<script>
(function () {
    async function runXlsxExport(e) {
        if (e) {
            e.preventDefault();
            e.stopImmediatePropagation();
        }

        if (typeof ExcelJS === "undefined") {
            alert("ExcelJS belum termuat. Tekan Ctrl+F5 dan pastikan /js/exceljs.min.js ada.");
            return;
        }

        const tableEl = document.querySelector("table");
        if (!tableEl) {
            alert("Tabel tidak ditemukan.");
            return;
        }

        const ths = Array.from(tableEl.querySelectorAll("thead tr th"));
        const skipIdx = new Set();
        ths.forEach((th, i) => {
            const txt = (th.innerText || "").replace(/\s+/g, " ").trim().toLowerCase();
            if (!txt || txt === "aksi" || txt === "action" || txt === "opsi") {
                skipIdx.add(i);
            }
        });

        const rawHeaders = ths
            .map((th, i) => ({ i, txt: (th.innerText || "").replace(/\s+/g, " ").trim() }))
            .filter(item => !skipIdx.has(item.i))
            .map((item, idx) => item.txt || ("Kolom " + (idx + 1)));

        const seen = new Map();
        const headers = rawHeaders.map((h, idx) => {
            const base = h || ("Kolom " + (idx + 1));
            const count = seen.get(base) || 0;
            seen.set(base, count + 1);
            return count === 0 ? base : base + " (" + (count + 1) + ")";
        });

        const rows = Array.from(tableEl.querySelectorAll("tbody tr"))
            .filter(tr => {
                const st = window.getComputedStyle(tr);
                if (st.display === "none" || st.visibility === "hidden" || tr.style.display === "none") return false;
                const tds = tr.querySelectorAll("td");
                if (tds.length === 1 && tds[0].hasAttribute("colspan")) return false;
                return tds.length > 0;
            })
            .map(tr => {
                const tds = Array.from(tr.querySelectorAll("td")).filter((_, i) => !skipIdx.has(i));
                return headers.map((_, colIdx) => {
                    const td = tds[colIdx];
                    if (!td) return "";
                    const val = (td.innerText || "").replace(/\s+/g, " ").trim();
                    return /^\d+$/.test(val) ? Number(val) : val;
                });
            });

        if (rows.length === 0) {
            alert("Tidak ada data untuk diunduh.");
            return;
        }

        try {
            const wb = new ExcelJS.Workbook();
            const ws = wb.addWorksheet("Data Promotor");

            ws.addTable({
                name: "TabelPromotor",
                ref: "A1",
                headerRow: true,
                totalsRow: false,
                style: {
                    theme: "TableStyleMedium2",
                    showFirstColumn: false,
                    showLastColumn: false,
                    showRowStripes: true,
                    showColumnStripes: false
                },
                columns: headers.map(name => ({ name: name, filterButton: true })),
                rows: rows
            });

            ws.columns.forEach(col => {
                let maxW = 12;
                col.eachCell({ includeEmpty: true }, cell => {
                    const len = String(cell.value ?? "").length + 5;
                    if (len > maxW) maxW = len;
                });
                col.width = Math.min(maxW, 45);
            });

            const buf = await wb.xlsx.writeBuffer();
            const blob = new Blob([buf], {
                type: "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet"
            });
            const url = URL.createObjectURL(blob);
            const a = document.createElement("a");
            a.href = url;
            a.download = "data-promotor.xlsx";
            document.body.appendChild(a);
            a.click();
            a.remove();
            setTimeout(() => URL.revokeObjectURL(url), 1500);
        } catch (err) {
            console.error("Gagal membuat file XLSX:", err);
            alert("Gagal membuat file XLSX: " + err.message);
        }
    }

    function hookButtons() {
        window.downloadCSV = runXlsxExport;
        window.unduhAdminCSV = runXlsxExport;
        window.unduhPromotorCSV = runXlsxExport;
        document.querySelectorAll(".btn-csv").forEach(btn => {
            btn.removeAttribute("onclick");
            btn.addEventListener("click", runXlsxExport, true);
        });
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", hookButtons);
    } else {
        hookButtons();
    }
    window.addEventListener("load", hookButtons);
})();
</script>
@endsection
