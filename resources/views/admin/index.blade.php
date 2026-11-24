@extends('layouts.app')

@section('title', 'Admin')

@section('content')

@php
    $role = strtolower(trim((string) (auth()->user()->role ?? session('role', 'pegawai'))));
    $isAdmin = $role === 'admin';
@endphp

<div class="admin-page">

    {{-- Header Halaman --}}
    <div class="content-header">
        <div>
            <h1>Admin</h1>
            <div class="breadcrumb">Halo &nbsp; / &nbsp; Admin</div>
        </div>

        <div class="user-name">
            <strong>{{ auth()->user()->username ?? 'Pengguna' }}</strong>
        </div>
    </div>

    {{-- Notifikasi berhasil --}}
    @if (session('success'))
        <div class="admin-alert admin-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Pesan validasi --}}
    @if ($errors->any())
        <div class="admin-alert admin-error">
            <ul style="margin:0; padding-left:18px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="admin-card">

        {{-- Header Card & Tombol Tambah --}}
        <div class="card-header">
            <div class="card-title">
                <i class="fa-solid fa-user-shield"></i>
                <span>Admin</span>
            </div>

            @if ($isAdmin)
                <div class="custom-tooltip-wrapper" data-tooltip="Tambah Admin">
                    <button
                        type="button"
                        class="btn-tambah-admin"
                        onclick="bukaModalAdmin()">
                        <i class="fa-solid fa-plus"></i>&nbsp; Tambah
                    </button>
                </div>
            @endif
        </div>

        {{-- Toolbar Copy, CSV, Preview & Filter Search --}}
        <div class="admin-controls">
            <div class="toolbar-left">
                <div class="custom-tooltip-wrapper" data-tooltip="Salin Data Tabel">
                    <button type="button" class="btn-tool btn-copy" onclick="salinAdmin()">
                        <i class="fa-solid fa-copy"></i> Copy
                    </button>
                </div>

                <div class="custom-tooltip-wrapper" data-tooltip="Unduh Format CSV">
                    <button type="button" class="btn-tool btn-csv" onclick="unduhAdminCSV()">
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
                    id="cariAdmin"
                    placeholder="Cari admin..."
                    aria-label="Cari admin">

                {{-- DROPDOWN JUMLAH DATA (10, 20, 50, 100, Semua) --}}
                <select id="jumlahAdmin" aria-label="Jumlah data per halaman">
                    <option value="10" selected>10</option>
                    <option value="20">20</option>
                    <option value="50">50</option>
                    <option value="100">100</option>
                    <option value="all">Semua</option>
                </select>
            </div>
        </div>

        {{-- Tabel Admin --}}
        <div class="table-wrapper">
            <table class="admin-table" id="tabelAdmin">
                <thead>
                    <tr>
                        <th class="kolom-no">No</th>
                        <th class="kolom-aksi">Aksi</th>
                        <th>Username</th>
                        <th>Nama</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($admins as $admin)
                        <tr>
                            <td class="kolom-no">{{ $loop->iteration }}</td>

                            <td class="kolom-aksi">
                                <div class="admin-actions">
                                    @if ($isAdmin)
                                        {{-- Edit - Biru 3D --}}
                                        <div class="custom-tooltip-wrapper" data-tooltip="Edit">
                                            <a
                                                href="{{ route('admin.edit', $admin->id) }}"
                                                class="admin-btn btn-edit"
                                                aria-label="Edit admin">
                                                <i class="fa-solid fa-pen"></i>
                                            </a>
                                        </div>

                                        {{-- Hapus - Abu/Putih 3D --}}
                                        <div class="custom-tooltip-wrapper" data-tooltip="Hapus">
                                            <form
                                                action="{{ route('admin.destroy', $admin->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus admin ini?')">
                                                @csrf
                                                @method('DELETE')

                                                <button
                                                    type="submit"
                                                    class="admin-btn btn-hapus"
                                                    aria-label="Hapus admin">
                                                    <i class="fa-solid fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    @else
                                        <span>-</span>
                                    @endif
                                </div>
                            </td>

                            <td>{{ $admin->username }}</td>
                            <td>{{ $admin->nama ?? $admin->pengguna ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr id="barisAdminKosong">
                            <td colspan="4" class="pesan-kosong">
                                Belum ada data admin.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Footer dan Pagination --}}
        <div class="admin-footer">
            <span id="infoAdmin">Memuat data...</span>

            <div class="admin-pagination" id="adminPaginationWrapper">
                <button type="button" id="adminPrev">Prev</button>
                <button type="button" id="adminNomor" disabled>1</button>
                <button type="button" id="adminNext">Next</button>
            </div>
        </div>

    </div>
</div>


{{-- =========================================
     MODAL TAMBAH ADMIN (SESUAI PENGGUNA)
========================================= --}}
@if ($isAdmin)
<div id="modalTambahAdmin" class="modal-admin-overlay" aria-hidden="true">

    <div class="modal-admin-box"
         role="dialog"
         aria-modal="true"
         aria-labelledby="judulModalAdmin">

        {{-- HEADER MODAL --}}
        <div class="modal-admin-header">
            <h3 id="judulModalAdmin">Tambah Admin</h3>

            <button
                type="button"
                class="modal-admin-close"
                onclick="tutupModalAdmin()"
                aria-label="Tutup">
                &times;
            </button>
        </div>

        {{-- FORM TAMBAH --}}
        <form action="{{ route('admin.store') }}" method="POST">
            @csrf

            <div class="modal-admin-body">

                {{-- USERNAME --}}
                <div class="modal-admin-row anim-field" style="--delay: 0.06s;">
                    <label for="admin_username">Username</label>
                    <div class="modal-input-wrap">
                        <input
                            type="text"
                            id="admin_username"
                            name="username"
                            value="{{ old('username') }}"
                            required>
                    </div>
                </div>

                {{-- PASSWORD --}}
                <div class="modal-admin-row anim-field" style="--delay: 0.11s;">
                    <label for="admin_password">Password</label>
                    <div class="modal-input-wrap">
                        <input
                            type="password"
                            id="admin_password"
                            name="password"
                            required>
                    </div>
                </div>

                {{-- NAMA --}}
                <div class="modal-admin-row anim-field" style="--delay: 0.16s;">
                    <label for="admin_nama">Nama</label>
                    <div class="modal-input-wrap">
                        <input
                            type="text"
                            id="admin_nama"
                            name="nama"
                            value="{{ old('nama') }}"
                            required>
                    </div>
                </div>

            </div>

            {{-- FOOTER MODAL --}}
            <div class="modal-admin-footer anim-field" style="--delay: 0.22s;">
                <button
                    type="button"
                    class="modal-btn-kembali"
                    onclick="tutupModalAdmin()">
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
body, table, input, select, button, div, span, h1, h3 {
    font-family: Inter, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif !important;
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
}

.admin-page {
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
.admin-card {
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
.btn-tambah-admin {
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

.btn-tambah-admin i {
    font-size: 11px;
}

.btn-tambah-admin:hover {
    transform: translateY(-1px);
}

.btn-tambah-admin:active {
    transform: translateY(2px);
    box-shadow: 0 1px 0 #00658c;
}

/* =========================================
   TOOLBAR COPY, CSV, PREVIEW & SEARCH
========================================= */
.admin-controls {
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
   TABEL ADMIN
========================================= */
.table-wrapper {
    width: 100%;
    overflow-x: auto;
}

.admin-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 12px !important;
}

.admin-table th {
    font-size: 12px !important;
    font-weight: 700 !important;
    color: #1e293b !important;
    padding: 11px 12px !important;
    background-color: #f8fafc !important;
    border: 1px solid #e2e8f0 !important;
    text-align: left;
    white-space: nowrap;
}

.admin-table td {
    font-size: 12px !important;
    font-weight: 400 !important;
    color: #334155 !important;
    padding: 10px 12px !important;
    line-height: 1.4 !important;
    border: 1px solid #e2e8f0 !important;
    vertical-align: middle;
}

.admin-table tbody tr:hover {
    background-color: #f8fafc !important;
}

.admin-table td.kolom-no {
    font-size: 12px !important;
    color: #1e293b !important;
    font-weight: 500 !important;
    width: 45px;
    text-align: center;
}

.admin-table td.kolom-aksi {
    white-space: nowrap;
    width: 90px;
    text-align: center;
    overflow: visible !important;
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
.admin-actions {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 4px;
}

.admin-actions form {
    margin: 0;
    padding: 0;
    display: inline-flex;
}

.admin-btn {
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

.admin-btn i {
    font-size: 11px !important;
    line-height: 1;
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

.admin-btn:hover {
    transform: translateY(-1px);
}

.admin-btn:active {
    transform: translateY(2px);
    box-shadow: 0 1px 0 rgba(0, 0, 0, 0.2) !important;
}

/* =========================================
   NOTIFIKASI ALERT
========================================= */
.admin-alert {
    padding: 10px 16px;
    margin-bottom: 14px;
    border-radius: 5px;
    font-size: 12px !important;
}

.admin-success {
    color: #166534;
    background: #dcfce7;
    border: 1px solid #bbf7d0;
}

.admin-error {
    color: #991b1b;
    background: #fee2e2;
    border: 1px solid #fca5a5;
}

/* =========================================
   FOOTER TABEL & PAGINATION
========================================= */
.admin-footer {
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

.admin-pagination {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 12px !important;
}

.admin-pagination button {
    padding: 5px 12px;
    border: 1px solid #d1d5db;
    border-radius: 4px;
    background: #ffffff;
    color: #374151;
    font-size: 12px !important;
    cursor: pointer;
}

.admin-pagination button:hover:not(:disabled) {
    background: #f3f4f6;
    border-color: #9ca3af;
}

.admin-pagination button:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}

#adminNomor {
    background: #7c3aed !important;
    color: #ffffff !important;
    border-color: #7c3aed !important;
    font-weight: 600;
}

/* =========================================
   MODAL TAMBAH ADMIN (SESUAI PENGGUNA)
========================================= */
.modal-admin-overlay {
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

.modal-admin-overlay.modal-aktif {
    background: rgba(51, 65, 85, 0.72) !important;
    backdrop-filter: blur(2px);
    pointer-events: auto;
}

.modal-admin-box {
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

.modal-admin-overlay.modal-aktif .modal-admin-box {
    transform: translateY(0) scale(1);
    opacity: 1;
}

/* Animasi stagger untuk baris input saat modal dibuka */
.modal-admin-overlay .anim-field {
    opacity: 0;
    transform: translateY(10px);
    transition:
        opacity 0.32s ease var(--delay, 0s),
        transform 0.32s cubic-bezier(0.22, 1, 0.36, 1) var(--delay, 0s);
}

.modal-admin-overlay.modal-aktif .anim-field {
    opacity: 1;
    transform: translateY(0);
}

/* Header dengan garis bawah biru cyan cerah */
.modal-admin-header {
    display: flex;
    justify-content: space-between;
    align-items: center;

    padding: 18px 26px;
    border-bottom: 2px solid #00aeef;
}

.modal-admin-header h3 {
    margin: 0;
    font-size: 18px !important;
    font-weight: 500 !important;
    color: #1e293b !important;
    letter-spacing: -0.01em;
}

.modal-admin-close {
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

.modal-admin-close:hover {
    color: #ef4444;
    transform: rotate(90deg);
}

/* Body Horizontal Form */
.modal-admin-body {
    padding: 26px 32px 10px 32px;
}

.modal-admin-row {
    display: flex;
    align-items: center;
    margin-bottom: 16px;
}

.modal-admin-row label {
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

/* Focus state ungu kemerahan / magenta lembut */
.modal-input-wrap input:focus,
.modal-input-wrap select:focus {
    border-color: #a85584;
    box-shadow: 0 0 0 2px rgba(168, 85, 132, 0.14);
}

/* Footer Modal */
.modal-admin-footer {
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
    .admin-controls {
        align-items: stretch;
    }

    .toolbar-right {
        width: 100%;
    }

    .toolbar-right input {
        flex: 1;
        min-width: 0;
    }

    .admin-footer {
        flex-direction: column;
        align-items: flex-start;
    }

    /* Responsif Modal di layar kecil */
    .modal-admin-header {
        padding: 14px 18px;
    }

    .modal-admin-body {
        padding: 18px 18px 6px 18px;
    }

    .modal-admin-row {
        flex-direction: column;
        align-items: flex-start;
        gap: 6px;
    }

    .modal-admin-row label {
        width: 100%;
    }

    .modal-input-wrap {
        width: 100%;
    }

    .modal-admin-footer {
        padding: 12px 18px 20px 18px;
    }
}

@media print {
    .admin-controls,
    .btn-tambah-admin,
    .admin-pagination,
    .admin-table th.kolom-aksi,
    .admin-table td.kolom-aksi,
    .modal-admin-overlay,
    .content-header .user-name {
        display: none !important;
    }

    .admin-card {
        box-shadow: none !important;
        border: none !important;
    }
}
</style>

<script>
/* =========================================
   MODAL TAMBAH ADMIN (ANIMASI & STATE)
========================================= */
(function () {
    const modal = document.getElementById('modalTambahAdmin');

    if (modal) {
        if (modal.parentElement !== document.body) {
            document.body.appendChild(modal);
        }

        window.bukaModalAdmin = function () {
            modal.classList.add('modal-aktif');
            modal.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';

            const usernameInput = document.getElementById('admin_username');
            setTimeout(function () {
                if (usernameInput) {
                    usernameInput.focus();
                }
            }, 180);
        };

        window.tutupModalAdmin = function () {
            modal.classList.remove('modal-aktif');
            modal.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = '';
        };

        modal.addEventListener('click', function (event) {
            if (event.target === modal) {
                window.tutupModalAdmin();
            }
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && modal.classList.contains('modal-aktif')) {
                window.tutupModalAdmin();
            }
        });
    }
})();

document.addEventListener('DOMContentLoaded', function () {
    const tabel = document.getElementById('tabelAdmin');
    const cari = document.getElementById('cariAdmin');
    const jumlah = document.getElementById('jumlahAdmin');
    const info = document.getElementById('infoAdmin');
    const paginationWrapper = document.getElementById('adminPaginationWrapper');
    const prev = document.getElementById('adminPrev');
    const next = document.getElementById('adminNext');
    const nomor = document.getElementById('adminNomor');

    if (!tabel || !cari || !jumlah || !info || !prev || !next || !nomor) {
        return;
    }

    const tbody = tabel.querySelector('tbody');
    const dataBaris = Array.from(tbody.querySelectorAll('tr'))
        .filter(tr => tr.cells.length === 4 && tr.id !== 'barisAdminKosong');

    let halaman = 1;
    let hasilSaatIni = [];

    function getPerHalaman() {
        if (jumlah.value === 'all') {
            return Math.max(1, hasilSaatIni.length);
        }
        return Math.max(1, Number(jumlah.value) || 10);
    }

    function tampilkanAdmin() {
        const kata = cari.value.toLowerCase().trim();

        hasilSaatIni = dataBaris.filter(tr =>
            tr.innerText.toLowerCase().includes(kata)
        );

        const isAll = jumlah.value === 'all';
        const perHalaman = getPerHalaman();
        const totalHalaman = isAll
            ? 1
            : Math.max(1, Math.ceil(hasilSaatIni.length / perHalaman));

        halaman = Math.min(halaman, totalHalaman);

        dataBaris.forEach(tr => {
            tr.style.display = 'none';
        });

        let barisKosong = document.getElementById('barisAdminKosong');

        if (hasilSaatIni.length === 0) {
            if (!barisKosong) {
                barisKosong = document.createElement('tr');
                barisKosong.id = 'barisAdminKosong';
                barisKosong.innerHTML = '<td colspan="4" class="pesan-kosong"></td>';
                tbody.appendChild(barisKosong);
            }

            barisKosong.style.display = '';
            barisKosong.querySelector('td').textContent =
                dataBaris.length === 0
                    ? 'Belum ada data admin.'
                    : 'Tidak ada data ditemukan.';

            info.textContent = 'Menampilkan 0 data';
            if (paginationWrapper) paginationWrapper.style.display = 'none';
        } else {
            if (barisKosong) {
                barisKosong.style.display = 'none';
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
        tampilkanAdmin();
    });

    jumlah.addEventListener('change', function () {
        halaman = 1;
        tampilkanAdmin();
    });

    prev.addEventListener('click', function () {
        if (halaman > 1) {
            halaman--;
            tampilkanAdmin();
        }
    });

    next.addEventListener('click', function () {
        const perHalaman = getPerHalaman();
        const totalHalaman = Math.max(1, Math.ceil(hasilSaatIni.length / perHalaman));

        if (halaman < totalHalaman) {
            halaman++;
            tampilkanAdmin();
        }
    });

    /* Salin Data Admin ke Clipboard */
    window.salinAdmin = async function () {
        const baris = hasilSaatIni.filter(tr => tr.style.display !== 'none');

        if (baris.length === 0) {
            alert('Tidak ada data untuk disalin.');
            return;
        }

        const rows = [
            ['No', 'Username', 'Nama'],
            ...baris.map(tr => [
                tr.cells[0].innerText.trim(),
                tr.cells[2].innerText.trim(),
                tr.cells[3].innerText.trim()
            ])
        ];

        const teks = rows.map(row => row.join('\t')).join('\n');

        try {
            await navigator.clipboard.writeText(teks);
            alert('Data admin berhasil disalin.');
        } catch (error) {
            const area = document.createElement('textarea');
            area.value = teks;
            area.style.position = 'fixed';
            area.style.left = '-9999px';
            document.body.appendChild(area);
            area.select();

            const berhasil = document.execCommand('copy');
            area.remove();

            alert(berhasil ? 'Data admin berhasil disalin.' : 'Gagal menyalin data.');
        }
    };

    /* Unduh Data Admin sebagai CSV */
    window.unduhAdminCSV = function () {
        const baris = hasilSaatIni.filter(tr => tr.style.display !== 'none');

        if (baris.length === 0) {
            alert('Tidak ada data untuk diunduh.');
            return;
        }

        const rows = [
            ['No', 'Username', 'Nama'],
            ...baris.map(tr => [
                tr.cells[0].innerText.trim(),
                tr.cells[2].innerText.trim(),
                tr.cells[3].innerText.trim()
            ])
        ];

        const csv = rows.map(row =>
            row.map(value => '"' + String(value).replace(/"/g, '""') + '"').join(',')
        ).join('\r\n');

        const blob = new Blob(['\uFEFF' + csv], { type: 'text/csv;charset=utf-8;' });
        const url = URL.createObjectURL(blob);
        const link = document.createElement('a');

        link.href = url;
        link.download = 'data-admin.csv';
        document.body.appendChild(link);
        link.click();
        link.remove();

        setTimeout(() => URL.revokeObjectURL(url), 1000);
    };

    tampilkanAdmin();
});
</script>

@endsection