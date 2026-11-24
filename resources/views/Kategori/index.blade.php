@extends('layouts.app')

@section('title', 'Kategori - Purworejo Smart City')

@section('content')

@php
    $role = strtolower(auth()->user()->role ?? session('role', 'pegawai'));
    $isAdmin = $role === 'admin';
    $isAll = (string) ($perPage ?? '10') === 'all';
@endphp

<div class="content-header">
    <div>
        @if(isset($selectedPengguna))
            <h1>{{ $selectedPengguna->pengguna }}</h1>
            <div class="breadcrumb" style="font-size: 14px; font-weight: 600; color: #334155;">
                — Kategori
            </div>
        @else
            <h1>Kategori</h1>
            <div class="breadcrumb">Halo &nbsp; / &nbsp; Kategori</div>
        @endif
    </div>

    <div class="user-name">
        <strong>{{ auth()->user()->username ?? 'Pengguna' }}</strong>
    </div>
</div>

<div class="card">

    {{-- HEADER --}}
    <div class="card-header">
        <div class="card-title">
            <i class="fa-solid fa-layer-group"></i>
            <span>Kategori</span>
        </div>

        @if($isAdmin)
            <div class="custom-tooltip-wrapper" data-tooltip="Tambah Kategori">
                <button type="button"
                        class="btn-add"
                        onclick="bukaModalKategori()">
                    <i class="fa-solid fa-plus"></i>
                    Tambah
                </button>
            </div>
        @endif
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="notification success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="notification error">
            {{ $errors->first() }}
        </div>
    @endif

    {{-- TOOLBAR --}}
    <div class="toolbar">
        <div class="toolbar-left">
            <div class="custom-tooltip-wrapper" data-tooltip="Salin Data Tabel">
                <button type="button"
                        class="btn-tool btn-copy"
                        onclick="copyTable()">
                    <i class="fa-solid fa-copy"></i> Copy
                </button>
            </div>

            <div class="custom-tooltip-wrapper" data-tooltip="Unduh Format CSV">
                <button type="button"
                        class="btn-tool btn-csv"
                        onclick="downloadCSV()">
                    <i class="fa-solid fa-file-csv"></i> CSV
                </button>
            </div>

            <div class="custom-tooltip-wrapper" data-tooltip="Cetak / Pratinjau Document">
                <button type="button"
                        class="btn-tool btn-preview"
                        onclick="window.print()">
                    <i class="fa-solid fa-eye"></i> Preview
                </button>
            </div>
        </div>

        <div class="toolbar-right">
            <input type="text"
                   id="searchKategori"
                   class="search"
                   placeholder="Cari kategori..."
                   aria-label="Cari kategori">

            {{-- DROPDOWN JUMLAH DATA PER HALAMAN --}}
            <form method="GET" action="{{ url()->current() }}" style="margin: 0;">
                <select name="per_page"
                        id="showSelect"
                        class="show-select"
                        aria-label="Jumlah data per halaman"
                        onchange="this.form.submit()">
                    <option value="10" {{ (string) $perPage === '10' ? 'selected' : '' }}>10</option>
                    <option value="20" {{ (string) $perPage === '20' ? 'selected' : '' }}>20</option>
                    <option value="50" {{ (string) $perPage === '50' ? 'selected' : '' }}>50</option>
                    <option value="100" {{ (string) $perPage === '100' ? 'selected' : '' }}>100</option>
                    <option value="all" {{ (string) $perPage === 'all' ? 'selected' : '' }}>Semua</option>
                </select>
            </form>
        </div>
    </div>

    {{-- TABEL KATEGORI --}}
    <div class="table-wrapper">
        <table id="kategoriTable">
            <thead>
                <tr>
                    <th class="kolom-no">No</th>
                    <th class="kolom-aksi">Aksi</th>
                    <th>Pengguna</th>
                    <th>Order</th>
                    <th>Kategori</th>
                    <th>Icon</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($kategoris as $index => $kategori)
                    @php
                        $nomorUrut = $isAll ? ($index + 1) : ($kategoris->firstItem() + $index);
                    @endphp
                    <tr>
                        {{-- NOMOR --}}
                        <td class="kolom-no">
                            {{ $nomorUrut }}
                        </td>

                        {{-- AKSI --}}
                        <td class="kolom-aksi">
                            <div class="aksi-kategori">

                                {{-- SUBKATEGORI --}}
                                <div class="custom-tooltip-wrapper" data-tooltip="Subkategori">
                                    <a href="{{ route('subkategori.show', $kategori->id) }}"
                                       class="btn-aksi-kategori btn-detail-kategori"
                                       aria-label="Subkategori">
                                        <i class="fa-solid fa-list"></i>
                                    </a>
                                </div>

                                {{-- EDIT DAN HAPUS --}}
                                @if($isAdmin)
                                    <div class="custom-tooltip-wrapper" data-tooltip="Edit">
                                        <a href="{{ route('kategori.edit', $kategori->id) }}"
                                           class="btn-aksi-kategori btn-edit-kategori"
                                           aria-label="Edit kategori">
                                            <i class="fa-solid fa-pen"></i>
                                        </a>
                                    </div>

                                    <div class="custom-tooltip-wrapper" data-tooltip="Hapus">
                                        <form action="{{ route('kategori.destroy', $kategori->id) }}"
                                              method="POST"
                                              class="form-aksi-kategori"
                                              onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn-aksi-kategori btn-hapus-kategori"
                                                    aria-label="Hapus kategori">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                @endif

                            </div>
                        </td>

                        {{-- PENGGUNA --}}
                        <td>{{ $kategori->aplikasi ?? '-' }}</td>

                        {{-- ORDER --}}
                        <td>
                            {{ $kategori->order ?? $nomorUrut }}
                        </td>

                        {{-- NAMA KATEGORI --}}
                        <td>{{ $kategori->nama_kategori }}</td>

                        {{-- ICON KATEGORI --}}
                        <td>
                            @if(!empty($kategori->icon) && file_exists(public_path('storage/' . $kategori->icon)))
                                <img
                                    src="{{ asset('storage/' . $kategori->icon) }}"
                                    alt="Icon {{ $kategori->nama_kategori }}"
                                    class="gambar-icon-kategori"
                                >
                            @else
                                <i class="fa-solid fa-image category-icon"></i>
                            @endif
                        </td>

                        {{-- STATUS --}}
                        <td>
                            @if($kategori->status === 'Active')
                                <span class="status-active">Active</span>
                            @else
                                <span class="status-inactive">Inactive</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="baris-kosong">
                            Belum ada data kategori.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- FOOTER --}}
    <div class="table-footer">
        <div id="infoKategori"
             data-default-info="@if($isAll) Menampilkan {{ $kategoris->count() > 0 ? 1 : 0 }} sampai {{ $kategoris->count() }} dari {{ $kategoris->count() }} data @else Menampilkan {{ $kategoris->firstItem() ?? 0 }} sampai {{ $kategoris->lastItem() ?? 0 }} dari {{ $kategoris->total() }} data @endif">
            @if($isAll)
                Menampilkan {{ $kategoris->count() > 0 ? 1 : 0 }}
                sampai {{ $kategoris->count() }}
                dari {{ $kategoris->count() }} data
            @else
                Menampilkan {{ $kategoris->firstItem() ?? 0 }}
                sampai {{ $kategoris->lastItem() ?? 0 }}
                dari {{ $kategoris->total() }} data
            @endif
        </div>

        @if(!$isAll)
            <div class="pagination" id="paginationKategori">
                {{ $kategoris->appends(['per_page' => $perPage])->links() }}
            </div>
        @endif
    </div>

</div>

{{-- =========================================
     MODAL TAMBAH KATEGORI (SESUAI PENGGUNA)
========================================= --}}
@if($isAdmin)
<div id="modalTambahKategori"
     class="modal-kategori-overlay"
     aria-hidden="true">

    <div class="modal-kategori-box"
         role="dialog"
         aria-modal="true"
         aria-labelledby="judulModalKategori">

        {{-- HEADER MODAL --}}
        <div class="modal-kategori-header">
            <h3 id="judulModalKategori">Tambah Kategori</h3>

            <button type="button"
                    class="modal-kategori-close"
                    onclick="tutupModalKategori()"
                    aria-label="Tutup">
                &times;
            </button>
        </div>

        {{-- FORM TAMBAH --}}
        <form action="{{ route('kategori.store') }}"
              method="POST"
              enctype="multipart/form-data">
            @csrf

            <div class="modal-kategori-body">

                {{-- PENGGUNA --}}
                <div class="modal-kategori-row anim-field" style="--delay: 0.06s;">
                    <label for="kategori_pengguna">Pengguna</label>
                    <div class="modal-input-wrap">
                        @php
                            $defaultAplikasi = old('aplikasi', isset($selectedPengguna) ? $selectedPengguna->pengguna : '');
                        @endphp
                        <select id="kategori_pengguna"
                                name="aplikasi"
                                required>
                            <option value="">Silahkan Pilih</option>

                            <option value="Kepala Daerah"
                                {{ $defaultAplikasi === 'Kepala Daerah' ? 'selected' : '' }}>
                                Kepala Daerah
                            </option>

                            <option value="Setwan Dashboard"
                                {{ $defaultAplikasi === 'Setwan Dashboard' ? 'selected' : '' }}>
                                Setwan Dashboard
                            </option>

                            <option value="Promotor"
                                {{ $defaultAplikasi === 'Promotor' ? 'selected' : '' }}>
                                Promotor
                            </option>
                        </select>
                    </div>
                </div>

                {{-- ORDER --}}
                <div class="modal-kategori-row anim-field" style="--delay: 0.11s;">
                    <label for="kategori_order">Order</label>
                    <div class="modal-input-wrap">
                        <input type="number"
                               id="kategori_order"
                               name="order"
                               min="1"
                               value="{{ old('order') }}"
                               required>
                    </div>
                </div>

                {{-- KATEGORI --}}
                <div class="modal-kategori-row anim-field" style="--delay: 0.16s;">
                    <label for="kategori_nama">Kategori</label>
                    <div class="modal-input-wrap">
                        <input type="text"
                               id="kategori_nama"
                               name="nama_kategori"
                               value="{{ old('nama_kategori') }}"
                               required>
                    </div>
                </div>

                {{-- ICON --}}
                <div class="modal-kategori-row anim-field" style="--delay: 0.21s;">
                    <label for="kategori_icon">Icon</label>
                    <div class="modal-input-wrap">
                        <input type="file"
                               id="kategori_icon"
                               name="icon"
                               accept="image/*">
                    </div>
                </div>

                {{-- STATUS --}}
                <div class="modal-kategori-row anim-field" style="--delay: 0.26s;">
                    <label for="kategori_status">Status</label>
                    <div class="modal-input-wrap">
                        <select id="kategori_status"
                                name="status"
                                required>
                            <option value="Active"
                                {{ old('status', 'Active') === 'Active' ? 'selected' : '' }}>
                                Active
                            </option>

                            <option value="Inactive"
                                {{ old('status') === 'Inactive' ? 'selected' : '' }}>
                                Inactive
                            </option>
                        </select>
                    </div>
                </div>

            </div>

            {{-- FOOTER MODAL --}}
            <div class="modal-kategori-footer anim-field" style="--delay: 0.30s;">
                <button type="button"
                        class="modal-kategori-btn-kembali"
                        onclick="tutupModalKategori()">
                    Kembali
                </button>

                <button type="submit"
                        class="modal-kategori-btn-simpan">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>
@endif

<style>
/* =========================================
   RESET & BASE FONT STYLES
========================================= */
body, table, input, select, button, div, span, h1, h3 {
    font-family: Inter, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif !important;
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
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

/* GAMBAR ICON KATEGORI */
.gambar-icon-kategori {
    width: 28px;
    height: 28px;
    object-fit: contain;
    display: inline-block;
    vertical-align: middle;
    border-radius: 4px;
}

.category-icon {
    font-size: 20px;
    color: #8b5cf6;
}

/* HEADER */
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

/* CARD CONTAINER */
.card {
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

/* TOOLBAR */
.toolbar {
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

/* COPY, CSV, PREVIEW BUTTONS */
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
    background: linear-gradient(145deg, #a78bfa, #7c3aed) !important;
    box-shadow: 0 3px 0 #5b21b6;
}

.btn-csv {
    background: linear-gradient(145deg, #34d399, #059669) !important;
    box-shadow: 0 3px 0 #047857;
}

.btn-preview {
    background: linear-gradient(145deg, #60a5fa, #2563eb) !important;
    box-shadow: 0 3px 0 #1d4ed8;
}

.toolbar-left .btn-tool:hover {
    transform: translateY(-1px);
}

.toolbar-left .btn-tool:active {
    transform: translateY(2px);
}

/* TOMBOL TAMBAH */
.btn-add {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    padding: 7px 14px;
    border: none;
    border-radius: 5px;
    background: linear-gradient(145deg, #16a6d4, #0083b5) !important;
    color: #ffffff !important;
    font-size: 12px !important;
    font-weight: 600 !important;
    cursor: pointer;
    box-shadow: 0 3px 0 #00658c;
    transition: transform 0.15s ease;
}

.btn-add:hover {
    transform: translateY(-1px);
}

.btn-add:active {
    transform: translateY(2px);
    box-shadow: 0 1px 0 #00658c;
}

/* PENCARIAN & SELECT */
.search {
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

.search:focus {
    border-color: #0284c7;
    box-shadow: 0 0 0 2px rgba(2, 132, 199, 0.15);
}

.show-select {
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

.show-select:focus {
    border-color: #0284c7;
    outline: none;
}

/* =========================================
   TABEL
========================================= */
.table-wrapper {
    width: 100%;
    overflow-x: auto;
}

#kategoriTable {
    width: 100%;
    border-collapse: collapse;
    font-size: 12px !important;
}

#kategoriTable th {
    font-size: 12px !important;
    font-weight: 700 !important;
    color: #1e293b !important;
    padding: 11px 12px !important;
    background-color: #f8fafc !important;
    border: 1px solid #e2e8f0 !important;
    text-align: left;
    white-space: nowrap;
}

#kategoriTable td {
    font-size: 12px !important;
    font-weight: 400 !important;
    color: #334155 !important;
    padding: 10px 12px !important;
    line-height: 1.4 !important;
    border: 1px solid #e2e8f0 !important;
    vertical-align: middle;
}

#kategoriTable tbody tr:hover {
    background-color: #f8fafc !important;
}

#kategoriTable td.kolom-no {
    font-size: 12px !important;
    color: #1e293b !important;
    font-weight: 500 !important;
    width: 45px;
}

#kategoriTable td.kolom-aksi {
    white-space: nowrap;
    width: 110px;
    text-align: center;
    overflow: visible !important;
}

#kategoriTable .baris-kosong {
    text-align: center;
    padding: 20px !important;
    color: #64748b !important;
    font-size: 13px !important;
    font-weight: 500 !important;
}

#kategoriTable .aksi-kategori {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 4px;
}

#kategoriTable .form-aksi-kategori {
    display: inline-flex;
    margin: 0;
    padding: 0;
}

#kategoriTable .btn-aksi-kategori {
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

.btn-detail-kategori {
    background: linear-gradient(145deg, #ad55c9, #8736a7) !important;
    color: #ffffff !important;
    box-shadow: 0 3px 0 #6e2788;
}

.btn-edit-kategori {
    background: linear-gradient(145deg, #18b7ec, #008ac0) !important;
    color: #ffffff !important;
    box-shadow: 0 3px 0 #006b98;
}

.btn-hapus-kategori {
    background: linear-gradient(145deg, #ffffff, #dce2e9) !important;
    color: #59636d !important;
    box-shadow: 0 3px 0 #8a959f;
}

.btn-aksi-kategori:hover {
    transform: translateY(-1px);
}

.btn-aksi-kategori:active {
    transform: translateY(2px);
    box-shadow: 0 1px 0 rgba(0, 0, 0, 0.2) !important;
}

/* STATUS BADGE */
.status-active,
.status-inactive {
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

/* NOTIFIKASI */
.notification {
    padding: 10px 16px;
    margin: 10px 18px;
    border-radius: 5px;
    font-size: 12px !important;
}

.notification.success {
    color: #166534;
    background: #dcfce7;
    border: 1px solid #bbf7d0;
}

.notification.error {
    color: #991b1b;
    background: #fee2e2;
    border: 1px solid #fca5a5;
}

/* FOOTER TABEL & LARAVEL PAGINATION */
.table-footer {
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

.pagination {
    display: flex;
    align-items: center;
    gap: 4px;
    font-size: 12px !important;
}

.pagination nav {
    display: flex;
    align-items: center;
}

.pagination nav > div:first-child {
    display: none;
}

.pagination nav span,
.pagination nav a {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 5px 10px;
    border: 1px solid #d1d5db;
    border-radius: 4px;
    background: #ffffff;
    color: #374151;
    text-decoration: none;
    font-size: 12px !important;
    margin-left: 3px;
}

.pagination nav span[aria-current="page"] span {
    background: #7c3aed;
    color: #ffffff;
    border-color: #7c3aed;
    font-weight: 600;
}

.pagination nav a:hover {
    background: #f3f4f6;
}

.pagination nav svg {
    width: 14px;
    height: 14px;
}

/* =========================================
   MODAL TAMBAH KATEGORI (SESUAI PENGGUNA)
========================================= */
#modalTambahKategori.modal-kategori-overlay {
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

#modalTambahKategori.modal-kategori-overlay.modal-aktif {
    background: rgba(51, 65, 85, 0.72) !important;
    backdrop-filter: blur(2px);
    pointer-events: auto;
}

#modalTambahKategori .modal-kategori-box {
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

#modalTambahKategori.modal-kategori-overlay.modal-aktif .modal-kategori-box {
    transform: translateY(0) scale(1);
    opacity: 1;
}

#modalTambahKategori .anim-field {
    opacity: 0;
    transform: translateY(10px);
    transition:
        opacity 0.32s ease var(--delay, 0s),
        transform 0.32s cubic-bezier(0.22, 1, 0.36, 1) var(--delay, 0s);
}

#modalTambahKategori.modal-kategori-overlay.modal-aktif .anim-field {
    opacity: 1;
    transform: translateY(0);
}

#modalTambahKategori .modal-kategori-header {
    display: flex;
    justify-content: space-between;
    align-items: center;

    padding: 18px 26px;
    border-bottom: 2px solid #00aeef;
}

#modalTambahKategori .modal-kategori-header h3 {
    margin: 0;
    font-size: 18px !important;
    font-weight: 500 !important;
    color: #1e293b !important;
    letter-spacing: -0.01em;
}

#modalTambahKategori .modal-kategori-close {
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

#modalTambahKategori .modal-kategori-close:hover {
    color: #ef4444;
    transform: rotate(90deg);
}

#modalTambahKategori .modal-kategori-body {
    padding: 26px 32px 10px 32px;
}

#modalTambahKategori .modal-kategori-row {
    display: flex;
    align-items: center;
    margin-bottom: 16px;
}

#modalTambahKategori .modal-kategori-row label {
    width: 175px;
    flex-shrink: 0;
    margin: 0;

    font-size: 13px !important;
    font-weight: 700 !important;
    color: #1e293b !important;
}

#modalTambahKategori .modal-input-wrap {
    flex: 1;
}

#modalTambahKategori .modal-input-wrap input,
#modalTambahKategori .modal-input-wrap select {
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

#modalTambahKategori .modal-input-wrap input[type="file"] {
    padding: 5px 10px;
    line-height: 1.5;
}

#modalTambahKategori .modal-input-wrap input:focus,
#modalTambahKategori .modal-input-wrap select:focus {
    border-color: #a85584;
    box-shadow: 0 0 0 2px rgba(168, 85, 132, 0.14);
}

#modalTambahKategori .modal-kategori-footer {
    display: flex;
    justify-content: flex-end;
    align-items: center;
    gap: 10px;

    padding: 14px 32px 26px 32px;
}

#modalTambahKategori .modal-kategori-btn-kembali {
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

#modalTambahKategori .modal-kategori-btn-kembali:hover {
    background: #f9fafb;
    border-color: #9ca3af;
}

#modalTambahKategori .modal-kategori-btn-kembali:active {
    transform: scale(0.97);
}

#modalTambahKategori .modal-kategori-btn-simpan {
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

#modalTambahKategori .modal-kategori-btn-simpan:hover {
    background: #5e8f26;
    box-shadow: 0 3px 8px rgba(109, 163, 47, 0.3);
}

#modalTambahKategori .modal-kategori-btn-simpan:active {
    transform: scale(0.97);
}

@media (max-width: 640px) {
    .toolbar {
        align-items: stretch;
    }

    .toolbar-right {
        width: 100%;
    }

    .search {
        flex: 1;
        min-width: 0;
    }

    .table-footer {
        align-items: flex-start;
        flex-direction: column;
    }

    #modalTambahKategori .modal-kategori-header {
        padding: 14px 18px;
    }

    #modalTambahKategori .modal-kategori-body {
        padding: 18px 18px 6px 18px;
    }

    #modalTambahKategori .modal-kategori-row {
        flex-direction: column;
        align-items: flex-start;
        gap: 6px;
    }

    #modalTambahKategori .modal-kategori-row label {
        width: 100%;
    }

    #modalTambahKategori .modal-input-wrap {
        width: 100%;
    }

    #modalTambahKategori .modal-kategori-footer {
        padding: 12px 18px 20px 18px;
    }
}

@media print {
    .toolbar,
    .btn-add,
    .pagination,
    #kategoriTable .kolom-aksi,
    #modalTambahKategori,
    .content-header .user-name {
        display: none !important;
    }

    .card {
        box-shadow: none !important;
        border: none !important;
    }
}
</style>

<script>
/* MODAL TAMBAH KATEGORI (DENGAN ANIMASI) */
(function () {
    const modal = document.getElementById('modalTambahKategori');

    if (!modal) return;

    if (modal.parentElement !== document.body) {
        document.body.appendChild(modal);
    }

    window.bukaModalKategori = function () {
        modal.classList.add('modal-aktif');
        modal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';

        setTimeout(function () {
            const input = document.getElementById('kategori_pengguna');
            if (input) input.focus();
        }, 180);
    };

    window.tutupModalKategori = function () {
        modal.classList.remove('modal-aktif');
        modal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
    };

    modal.addEventListener('click', function (event) {
        if (event.target === modal) {
            window.tutupModalKategori();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' &&
            modal.classList.contains('modal-aktif')) {
            window.tutupModalKategori();
        }
    });
})();

/* PENCARIAN LOKAL, COPY, DAN CSV */
document.addEventListener('DOMContentLoaded', function () {
    const tabel = document.getElementById('kategoriTable');
    const inputCari = document.getElementById('searchKategori');
    const info = document.getElementById('infoKategori');
    const pagination = document.getElementById('paginationKategori');

    if (!tabel || !inputCari || !info) return;

    const tbody = tabel.querySelector('tbody');
    const semuaBaris = Array.from(tbody.querySelectorAll('tr'));
    const dataBaris = semuaBaris.filter(row => row.cells.length === 7);
    const defaultInfoText = info.getAttribute('data-default-info') || info.textContent.trim();

    inputCari.addEventListener('input', function () {
        const kata = inputCari.value.toLowerCase().trim();

        const kosong = tbody.querySelector('.baris-pencarian-kosong');
        if (kosong) kosong.remove();

        if (kata === '') {
            dataBaris.forEach(row => row.style.display = '');
            info.textContent = defaultInfoText;
            if (pagination) pagination.style.display = 'flex';
            return;
        }

        let cocok = 0;
        dataBaris.forEach(row => {
            const sesuai = row.innerText.toLowerCase().includes(kata);
            row.style.display = sesuai ? '' : 'none';
            if (sesuai) cocok++;
        });

        if (pagination) pagination.style.display = 'none';

        if (cocok === 0) {
            const row = document.createElement('tr');
            row.className = 'baris-pencarian-kosong';

            const cell = document.createElement('td');
            cell.colSpan = 7;
            cell.className = 'baris-kosong';
            cell.textContent = 'Tidak ada data ditemukan.';

            row.appendChild(cell);
            tbody.appendChild(row);
            info.textContent = 'Menampilkan 0 data';
        } else {
            info.textContent = `Menampilkan ${cocok} hasil pencarian`;
        }
    });

    /* COPY DATA TABEL */
    window.copyTable = async function () {
        const rows = Array.from(tabel.querySelectorAll('tr')).filter(row =>
            row.style.display !== 'none' && !row.classList.contains('baris-pencarian-kosong')
        );

        const text = rows.map(row =>
            Array.from(row.querySelectorAll('th, td'))
                .filter(cell => cell.cellIndex !== 1)
                .map(cell => cell.innerText.trim())
                .join('\t')
        ).join('\n');

        try {
            await navigator.clipboard.writeText(text);
            alert('Data kategori berhasil disalin.');
        } catch (error) {
            alert('Gagal menyalin data.');
        }
    };

    /* EKSPOR CSV */
    window.downloadCSV = function () {
        const rows = Array.from(tabel.querySelectorAll('tr')).filter(row =>
            row.style.display !== 'none' && !row.classList.contains('baris-pencarian-kosong')
        );

        if (!rows.length) {
            alert('Tidak ada data untuk diunduh.');
            return;
        }

        const csv = rows.map(row =>
            Array.from(row.querySelectorAll('th, td'))
                .filter(cell => cell.cellIndex !== 1)
                .map(cell => '"' + cell.innerText.trim().replace(/"/g, '""') + '"')
                .join(',')
        ).join('\r\n');

        const blob = new Blob(['\uFEFF' + csv], { type: 'text/csv;charset=utf-8;' });
        const url = URL.createObjectURL(blob);
        const link = document.createElement('a');

        link.href = url;
        link.download = 'data-kategori.csv';

        document.body.appendChild(link);
        link.click();
        link.remove();
    };
});
</script>

@endsection