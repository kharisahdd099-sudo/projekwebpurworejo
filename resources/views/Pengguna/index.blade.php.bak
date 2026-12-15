@extends('layouts.app')

@section('title', 'Pengguna')

@section('content')

@php
    $role = strtolower(trim((string) (auth()->user()->role ?? session('role', 'pegawai'))));
    $isAdmin = $role === 'admin';

    $perPage = request('per_page', 10);
    
    if ($perPage !== 'all') {
        $perPage = in_array((int) $perPage, [10, 20, 50, 100])
            ? (int) $perPage
            : 10;
    }
@endphp

<div class="pengguna-page">

    {{-- HEADER HALAMAN --}}
    <div class="content-header">
        <div>
            <h1>Pengguna</h1>
            <div class="breadcrumb">Halo &nbsp; / &nbsp; Pengguna</div>
        </div>

        <div class="user-name">
            <strong>{{ auth()->user()->username ?? 'Pengguna' }}</strong>
        </div>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="pengguna-alert pengguna-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="pengguna-alert pengguna-error">
            <ul style="margin:0; padding-left:18px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="pengguna-card">

        {{-- HEADER CARD --}}
        <div class="card-header">
            <div class="card-title">
                <i class="fa-solid fa-users"></i>
                <span>Pengguna</span>
            </div>

            @if($isAdmin)
                <button
                    type="button"
                    class="btn-tambah-pengguna tooltip-custom"
                    data-tooltip="Tambah Pengguna"
                    onclick="bukaModalTambah()">
                    <i class="fa-solid fa-plus"></i>&nbsp; Tambah
                </button>
            @endif
        </div>

        {{-- TOOLBAR --}}
        <div class="pengguna-controls">

            <div class="toolbar-left">

                <button
                    type="button"
                    class="btn-tool btn-copy tooltip-custom"
                    data-tooltip="Salin Data Tabel"
                    onclick="copyTable()">
                    <i class="fa-solid fa-copy"></i> Copy
                </button>

                <button
                    type="button"
                    class="btn-tool btn-csv tooltip-custom"
                    data-tooltip="Unduh Format CSV"
                    onclick="downloadCSV()">
                    <i class="fa-solid fa-file-csv"></i> CSV
                </button>

                <button
                    type="button"
                    class="btn-tool btn-preview tooltip-custom"
                    data-tooltip="Cetak / Pratinjau Document"
                    onclick="window.print()">
                    <i class="fa-solid fa-eye"></i> Preview
                </button>

            </div>

            <div class="toolbar-right">

                <input
                    type="text"
                    id="searchPengguna"
                    placeholder="Cari pengguna..."
                    aria-label="Cari pengguna"
                    oninput="searchTable()">

                <select
                    id="showSelect"
                    aria-label="Jumlah data per halaman"
                    onchange="changePageSize()">

                    <option value="10" {{ (string)$perPage === '10' ? 'selected' : '' }}>10</option>
                    <option value="20" {{ (string)$perPage === '20' ? 'selected' : '' }}>20</option>
                    <option value="50" {{ (string)$perPage === '50' ? 'selected' : '' }}>50</option>
                    <option value="100" {{ (string)$perPage === '100' ? 'selected' : '' }}>100</option>
                    <option value="all" {{ $perPage === 'all' ? 'selected' : '' }}>Semua</option>

                </select>

            </div>
        </div>

        {{-- TABEL PENGGUNA --}}
        <div class="table-wrapper">

            <table class="pengguna-table" id="penggunaTable">

                <thead>
                    <tr>
                        <th class="kolom-no">No</th>
                        <th class="kolom-aksi">Aksi</th>
                        <th>Aplikasi</th>
                        <th>Pengguna</th>
                        <th>Username</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($penggunas as $index => $pengguna)

                        <tr>

                            <td class="kolom-no">
                                {{ method_exists($penggunas, 'firstItem') && $penggunas->firstItem() ? $penggunas->firstItem() + $index : $index + 1 }}
                            </td>

                            <td class="kolom-aksi">

                                <div class="pengguna-actions">

                                    {{-- DETAIL / KATEGORI --}}
                                    <a
                                        href="{{ route('kategori.show', $pengguna->id) }}"
                                        class="pengguna-btn btn-detail tooltip-custom"
                                        data-tooltip="Kategori"
                                        aria-label="Kategori">
                                        <i class="fa-solid fa-list-ul"></i>
                                    </a>

                                    @if($isAdmin)

                                        {{-- EDIT --}}
                                        @if(\Illuminate\Support\Facades\Route::has('pengguna.edit'))

                                            <a
                                                href="{{ route('pengguna.edit', $pengguna->id) }}"
                                                class="pengguna-btn btn-edit tooltip-custom"
                                                data-tooltip="Edit"
                                                aria-label="Edit Pengguna">
                                                <i class="fa-solid fa-pen"></i>
                                            </a>

                                        @endif

                                        {{-- HAPUS --}}
                                        @if(\Illuminate\Support\Facades\Route::has('pengguna.destroy'))

                                            <form
                                                action="{{ route('pengguna.destroy', $pengguna->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus pengguna ini?')">

                                                @csrf
                                                @method('DELETE')

                                                <button
                                                    type="submit"
                                                    class="pengguna-btn btn-hapus tooltip-custom"
                                                    data-tooltip="Hapus"
                                                    aria-label="Hapus Pengguna">
                                                    <i class="fa-solid fa-trash"></i>
                                                </button>

                                            </form>

                                        @endif

                                    @endif

                                </div>

                            </td>

                            <td>{{ $pengguna->aplikasi ?? '-' }}</td>

                            <td>{{ $pengguna->pengguna ?: $pengguna->username }}</td>

                            <td>{{ $pengguna->username }}</td>

                            <td>
                                @if(
                                    strtolower($pengguna->status ?? '') === 'active' ||
                                    strtolower($pengguna->status ?? '') === 'aktif'
                                )
                                    <span class="status-badge status-active">
                                        {{ $pengguna->status ?? 'Active' }}
                                    </span>
                                @else
                                    <span class="status-badge status-inactive">
                                        {{ $pengguna->status ?? 'Inactive' }}
                                    </span>
                                @endif
                            </td>

                        </tr>

                    @empty

                        <tr id="barisPenggunaKosong">
                            <td colspan="6" class="pesan-kosong">
                                Belum ada data pengguna.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- FOOTER TABEL --}}
        <div class="pengguna-footer">

            <div>
                @if(method_exists($penggunas, 'firstItem') && $penggunas->total() > 0)
                    Menampilkan {{ $penggunas->firstItem() }}
                    sampai {{ $penggunas->lastItem() }}
                    dari {{ $penggunas->total() }} data
                @else
                    Menampilkan 0 data
                @endif
            </div>

            <div class="pengguna-pagination">
                @if(method_exists($penggunas, 'links'))
                    {{ $penggunas->appends(['per_page' => $perPage])->links() }}
                @endif
            </div>

        </div>

    </div>

</div>


{{-- =========================================
     MODAL TAMBAH PENGGUNA (SESUAI REFERENSI)
========================================= --}}

@if($isAdmin)

<div id="modalTambahPengguna" class="modal-pengguna-overlay" aria-hidden="true">

    <div
        class="modal-pengguna-box"
        role="dialog"
        aria-modal="true"
        aria-labelledby="judulModalPengguna">

        {{-- HEADER MODAL --}}
        <div class="modal-pengguna-header">
            <h3 id="judulModalPengguna">Tambah Pengguna</h3>

            <button
                type="button"
                class="modal-pengguna-close"
                onclick="tutupModalTambah()"
                aria-label="Tutup">
                &times;
            </button>
        </div>

        {{-- FORM TAMBAH --}}
        <form action="{{ route('pengguna.store') }}" method="POST">
            @csrf

            <div class="modal-pengguna-body">

                {{-- USERNAME --}}
                <div class="modal-pengguna-row anim-field" style="--delay: 0.06s;">
                    <label for="tambah_username">Username</label>
                    <div class="modal-input-wrap">
                        <input
                            type="text"
                            id="tambah_username"
                            name="username"
                            value="{{ old('username') }}"
                            required>
                    </div>
                </div>

                {{-- PASSWORD --}}
                <div class="modal-pengguna-row anim-field" style="--delay: 0.11s;">
                    <label for="tambah_password">Password</label>
                    <div class="modal-input-wrap">
                        <input
                            type="password"
                            id="tambah_password"
                            name="password"
                            required>
                    </div>
                </div>

                {{-- PENGGUNA --}}
                <div class="modal-pengguna-row anim-field" style="--delay: 0.16s;">
                    <label for="tambah_pengguna">Pengguna</label>
                    <div class="modal-input-wrap">
                        <input
                            type="text"
                            id="tambah_pengguna"
                            name="pengguna"
                            value="{{ old('pengguna') }}"
                            required>
                    </div>
                </div>

                {{-- APLIKASI --}}
                <div class="modal-pengguna-row anim-field" style="--delay: 0.21s;">
                    <label for="tambah_aplikasi">Aplikasi</label>
                    <div class="modal-input-wrap">
                        <select id="tambah_aplikasi" name="aplikasi" required>
                            <option value="">Silahkan Pilih</option>
                            <option value="Dashboard" {{ old('aplikasi') === 'Dashboard' ? 'selected' : '' }}>
                                Dashboard
                            </option>
                            <option value="Promotor" {{ old('aplikasi') === 'Promotor' ? 'selected' : '' }}>
                                Promotor
                            </option>
                            <option value="Setwan" {{ old('aplikasi') === 'Setwan' ? 'selected' : '' }}>
                                Setwan
                            </option>
                            <option value="User Promotor" {{ old('aplikasi') === 'User Promotor' ? 'selected' : '' }}>
                                User Promotor
                            </option>
                        </select>
                    </div>
                </div>

                {{-- STATUS --}}
                <div class="modal-pengguna-row anim-field" style="--delay: 0.26s;">
                    <label for="tambah_status">Status</label>
                    <div class="modal-input-wrap">
                        <select id="tambah_status" name="status" required>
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
            <div class="modal-pengguna-footer anim-field" style="--delay: 0.30s;">
                <button
                    type="button"
                    class="modal-btn-kembali"
                    onclick="tutupModalTambah()">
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
   BASE FONT
========================================= */

body,
table,
input,
select,
button,
div,
span,
h1,
h3 {
    font-family: Inter, -apple-system, BlinkMacSystemFont,
    "Segoe UI", Roboto, Helvetica, Arial, sans-serif !important;

    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
}

.pengguna-page {
    width: 100%;
    color: #1e293b;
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
   CARD CONTAINER
========================================= */

.pengguna-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 6px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.04);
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

.btn-tambah-pengguna {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;

    padding: 7px 14px;

    background: linear-gradient(145deg,#16a6d4,#0083b5) !important;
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

.btn-tambah-pengguna:hover {
    transform: translateY(-1px);
}

.btn-tambah-pengguna:active {
    transform: translateY(2px);
    box-shadow: 0 1px 0 #00658c;
}

/* =========================================
   TOOLBAR
========================================= */

.pengguna-controls {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;

    padding: 12px 18px;
    background: #ffffff;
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

.btn-copy {
    background: linear-gradient(145deg,#a78bfa,#7c3aed) !important;
    box-shadow: 0 3px 0 #5b21b6;
}

.btn-csv {
    background: linear-gradient(145deg,#34d399,#059669) !important;
    box-shadow: 0 3px 0 #047857;
}

.btn-preview {
    background: linear-gradient(145deg,#60a5fa,#2563eb) !important;
    box-shadow: 0 3px 0 #1d4ed8;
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
    box-shadow: 0 0 0 2px rgba(2,132,199,0.15);
}

.toolbar-right select {
    height: 34px;
    min-width: 60px;

    border: 1px solid #d1d5db;
    border-radius: 5px;

    padding: 0 8px;

    font-size: 12px !important;
    color: #1e293b !important;
    background: #ffffff;
}

/* =========================================
   TABEL PENGGUNA
========================================= */

.table-wrapper {
    width: 100%;
    overflow-x: auto;
}

.pengguna-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 12px !important;
}

.pengguna-table th {
    font-size: 12px !important;
    font-weight: 700 !important;
    color: #1e293b !important;

    padding: 11px 12px !important;

    background: #f8fafc !important;
    border: 1px solid #e2e8f0 !important;

    text-align: left;
    white-space: nowrap;
}

.pengguna-table td {
    font-size: 12px !important;
    font-weight: 400 !important;
    color: #334155 !important;

    padding: 10px 12px !important;
    line-height: 1.4 !important;

    border: 1px solid #e2e8f0 !important;
    vertical-align: middle;
}

.pengguna-table tbody tr:hover {
    background: #f8fafc !important;
}

.pengguna-table td.kolom-no {
    width: 45px;
    text-align: center;
    color: #1e293b !important;
    font-weight: 500 !important;
}

.pengguna-table td.kolom-aksi {
    width: 110px;
    text-align: center;
    white-space: nowrap;
}

.pesan-kosong {
    text-align: center !important;
    padding: 20px !important;
    color: #64748b !important;
    font-size: 13px !important;
}

/* =========================================
   TOMBOL AKSI 3D
========================================= */

.pengguna-actions {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 4px;
}

.pengguna-actions form {
    margin: 0;
    padding: 0;
    display: inline-flex;
}

.pengguna-btn {
    position: relative;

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

.pengguna-btn i {
    font-size: 11px !important;
    line-height: 1;
}

.btn-detail {
    background: linear-gradient(145deg,#ad55c9,#8736a7) !important;
    color: #ffffff !important;
    box-shadow: 0 3px 0 #6e2788;
}

.btn-edit {
    background: linear-gradient(145deg,#18b7ec,#008ac0) !important;
    color: #ffffff !important;
    box-shadow: 0 3px 0 #006b98;
}

.btn-hapus {
    background: linear-gradient(145deg,#ffffff,#dce2e9) !important;
    color: #59636d !important;
    box-shadow: 0 3px 0 #8a959f;
}

.btn-hapus i {
    color: #59636d !important;
}

.pengguna-btn:hover {
    transform: translateY(-1px);
}

.pengguna-btn:active {
    transform: translateY(2px);
    box-shadow: 0 1px 0 rgba(0,0,0,0.2) !important;
}

/* =========================================
   TOOLTIP UNIVERSAL SEMUA TOMBOL
========================================= */

.tooltip-custom {
    position: relative !important;
    overflow: visible !important;
}

.tooltip-custom::after {
    content: attr(data-tooltip);

    position: absolute;
    left: 50%;
    bottom: calc(100% + 9px);

    transform: translateX(-50%) translateY(4px);

    background: #222222 !important;
    color: #ffffff !important;

    padding: 4px 9px;
    border-radius: 4px;

    font-family: Arial, sans-serif !important;
    font-size: 11px !important;
    font-weight: 600 !important;

    line-height: 1.4;
    white-space: nowrap;

    opacity: 0;
    visibility: hidden;
    pointer-events: none;

    z-index: 999999;

    transition:
        opacity 0.15s ease,
        transform 0.15s ease;
}

.tooltip-custom::before {
    content: "";

    position: absolute;
    left: 50%;
    bottom: calc(100% + 3px);

    transform: translateX(-50%);

    border-left: 5px solid transparent;
    border-right: 5px solid transparent;
    border-top: 6px solid #222222;

    opacity: 0;
    visibility: hidden;
    pointer-events: none;

    z-index: 999999;
}

.tooltip-custom:hover::after,
.tooltip-custom:hover::before,
.tooltip-custom:focus-visible::after,
.tooltip-custom:focus-visible::before {
    opacity: 1;
    visibility: visible;
}

.tooltip-custom:hover::after {
    transform: translateX(-50%) translateY(0);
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
    background: #dcfce7 !important;
    color: #166534 !important;
}

.status-inactive {
    background: #fee2e2 !important;
    color: #991b1b !important;
}

/* =========================================
   ALERT
========================================= */

.pengguna-alert {
    padding: 10px 16px;
    margin-bottom: 14px;
    border-radius: 5px;
    font-size: 12px !important;
}

.pengguna-success {
    color: #166534;
    background: #dcfce7;
    border: 1px solid #bbf7d0;
}

.pengguna-error {
    color: #991b1b;
    background: #fee2e2;
    border: 1px solid #fca5a5;
}

/* =========================================
   FOOTER & PAGINATION
========================================= */

.pengguna-footer {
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

.pengguna-pagination {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 12px !important;
}

.pengguna-pagination .pagination {
    margin: 0;
}

/* =========================================
   MODAL TAMBAH PENGGUNA (SESUAI REFERENSI + ANIMASI)
========================================= */

.modal-pengguna-overlay {
    position: fixed;
    inset: 0;
    z-index: 99999;

    display: flex;
    align-items: center;
    justify-content: center;

    padding: 20px;

    background: rgba(51, 65, 85, 0);
    backdrop-filter: blur(0px);
    pointer-events: none;
    transition: background 0.3s ease, backdrop-filter 0.3s ease;
}

.modal-pengguna-overlay.modal-aktif {
    background: rgba(51, 65, 85, 0.72);
    backdrop-filter: blur(2px);
    pointer-events: auto;
}

.modal-pengguna-box {
    width: 100%;
    max-width: 780px;
    max-height: 92vh;

    background: #ffffff;
    border-radius: 4px;

    box-shadow: 0 20px 30px -5px rgba(0, 0, 0, 0.2),
                0 8px 12px -4px rgba(0, 0, 0, 0.08);

    overflow-y: auto;

    transform: translateY(-28px) scale(0.95);
    opacity: 0;
    transition:
        transform 0.35s cubic-bezier(0.22, 1, 0.36, 1),
        opacity 0.28s ease;
}

.modal-pengguna-overlay.modal-aktif .modal-pengguna-box {
    transform: translateY(0) scale(1);
    opacity: 1;
}

.modal-pengguna-overlay .anim-field {
    opacity: 0;
    transform: translateY(10px);
    transition:
        opacity 0.32s ease var(--delay, 0s),
        transform 0.32s cubic-bezier(0.22, 1, 0.36, 1) var(--delay, 0s);
}

.modal-pengguna-overlay.modal-aktif .anim-field {
    opacity: 1;
    transform: translateY(0);
}

.modal-pengguna-header {
    display: flex;
    justify-content: space-between;
    align-items: center;

    padding: 18px 26px;
    border-bottom: 2px solid #00aeef;
}

.modal-pengguna-header h3 {
    margin: 0;
    font-size: 18px !important;
    font-weight: 500 !important;
    color: #1e293b !important;
    letter-spacing: -0.01em;
}

.modal-pengguna-close {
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

.modal-pengguna-close:hover {
    color: #ef4444;
    transform: rotate(90deg);
}

.modal-pengguna-body {
    padding: 26px 32px 10px 32px;
}

.modal-pengguna-row {
    display: flex;
    align-items: center;
    margin-bottom: 16px;
}

.modal-pengguna-row label {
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

.modal-input-wrap input:focus,
.modal-input-wrap select:focus {
    border-color: #a85584;
    box-shadow: 0 0 0 2px rgba(168, 85, 132, 0.14);
}

.modal-pengguna-footer {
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
   RESPONSIVE
========================================= */

@media (max-width: 640px) {

    .pengguna-controls {
        align-items: stretch;
    }

    .toolbar-right {
        width: 100%;
    }

    .toolbar-right input {
        flex: 1;
        min-width: 0;
    }

    .pengguna-footer {
        flex-direction: column;
        align-items: flex-start;
    }

    .card-header {
        gap: 10px;
    }

    .modal-pengguna-header {
        padding: 14px 18px;
    }

    .modal-pengguna-body {
        padding: 18px 18px 6px 18px;
    }

    .modal-pengguna-row {
        flex-direction: column;
        align-items: flex-start;
        gap: 6px;
    }

    .modal-pengguna-row label {
        width: 100%;
    }

    .modal-input-wrap {
        width: 100%;
    }

    .modal-pengguna-footer {
        padding: 12px 18px 20px 18px;
    }
}

/* =========================================
   PRINT
========================================= */

@media print {

    .pengguna-controls,
    .btn-tambah-pengguna,
    .pengguna-pagination,
    .pengguna-table th.kolom-aksi,
    .pengguna-table td.kolom-aksi,
    .modal-pengguna-overlay,
    .content-header .user-name {
        display: none !important;
    }

    .pengguna-card {
        box-shadow: none !important;
        border: none !important;
    }
}

</style>


<script>

/* =========================================
   MODAL TAMBAH PENGGUNA (ANIMASI & STATE)
========================================= */

(function () {

    const modal = document.getElementById('modalTambahPengguna');

    if (modal) {

        if (modal.parentElement !== document.body) {
            document.body.appendChild(modal);
        }

        window.bukaModalTambah = function () {
            modal.classList.add('modal-aktif');
            modal.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';

            const usernameInput = document.getElementById('tambah_username');
            setTimeout(function () {
                if (usernameInput) {
                    usernameInput.focus();
                }
            }, 180);
        };

        window.tutupModalTambah = function () {
            modal.classList.remove('modal-aktif');
            modal.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = '';
        };

        modal.addEventListener('click', function (event) {
            if (event.target === modal) {
                window.tutupModalTambah();
            }
        });

        document.addEventListener('keydown', function (event) {
            if (
                event.key === 'Escape' &&
                modal.classList.contains('modal-aktif')
            ) {
                window.tutupModalTambah();
            }
        });

    }

})();


/* =========================================
   PENCARIAN TABEL
========================================= */

function searchTable() {

    const input = document.getElementById('searchPengguna');
    const filter = input.value.toLowerCase().trim();
    const rows = document.querySelectorAll('#penggunaTable tbody tr');

    rows.forEach(function (row) {
        if (row.id === 'barisPenggunaKosong') return;

        row.style.display =
            row.innerText.toLowerCase().includes(filter) ? '' : 'none';
    });

}


/* =========================================
   COPY DATA TABEL
========================================= */

async function copyTable() {

    const rows = Array.from(
        document.querySelectorAll('#penggunaTable tr')
    ).filter(function (row) {
        return row.style.display !== 'none';
    });

    if (rows.length <= 1) {
        alert('Tidak ada data untuk disalin.');
        return;
    }

    const text = rows.map(function (row) {
        const cells = Array.from(row.querySelectorAll('th, td'));

        return cells
            .filter((_, idx) => idx !== 1)
            .map(cell => cell.innerText.trim())
            .join('\t');
    }).join('\n');

    try {
        await navigator.clipboard.writeText(text);
        alert('Data pengguna berhasil disalin.');
    } catch (error) {
        const area = document.createElement('textarea');
        area.value = text;
        area.style.position = 'fixed';
        area.style.left = '-9999px';

        document.body.appendChild(area);
        area.select();

        const berhasil = document.execCommand('copy');
        area.remove();

        alert(
            berhasil
                ? 'Data pengguna berhasil disalin.'
                : 'Gagal menyalin data.'
        );
    }

}


/* =========================================
   EKSPOR DATA KE CSV
========================================= */

function downloadCSV() {

    const rows = Array.from(
        document.querySelectorAll('#penggunaTable tr')
    ).filter(function (row) {
        return row.style.display !== 'none';
    });

    if (rows.length <= 1) {
        alert('Tidak ada data untuk diunduh.');
        return;
    }

    const csv = rows.map(function (row) {
        const cells = Array.from(row.querySelectorAll('th, td'));

        return cells
            .filter((_, idx) => idx !== 1)
            .map(cell =>
                '"' + cell.innerText.trim().replace(/"/g, '""') + '"'
            )
            .join(',');
    }).join('\r\n');

    const blob = new Blob(
        ['\uFEFF' + csv],
        { type: 'text/csv;charset=utf-8;' }
    );

    const url = URL.createObjectURL(blob);
    const link = document.createElement('a');

    link.href = url;
    link.download = 'data-pengguna.csv';

    document.body.appendChild(link);
    link.click();
    link.remove();
}

function changePageSize() {
    const select = document.getElementById('showSelect');
    const perPage = select.value;
    const url = new URL(window.location.href);
    url.searchParams.set('per_page', perPage);
    url.searchParams.delete('page');
    window.location.href = url.toString();
}

</script>

@endsection