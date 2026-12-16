@extends('layouts.app')

@section('title', 'Konten')

@section('content')

@php
    $role = strtolower(trim((string) (auth()->user()->role ?? session('role', 'pegawai'))));
    $isAdmin = $role === 'admin';
@endphp

<div class="konten-page">

    <div class="content-header">
        <div>
            @if(isset($selectedSubkategori))
                <h1>
                    {{ $selectedSubkategori->pengguna ? $selectedSubkategori->pengguna . ' — ' : '' }}{{ $selectedSubkategori->kategori ? $selectedSubkategori->kategori->nama_kategori . ' — ' : '' }}{{ $selectedSubkategori->nama_subkategori }}
                </h1>
                <div class="breadcrumb" style="font-size: 14px; font-weight: 600; color: #334155;">
                    — Konten
                </div>
            @else
                <h1>Konten</h1>
                <div class="breadcrumb">Halo &nbsp; / &nbsp; Konten</div>
            @endif
        </div>

        <div class="user-name">
            <strong>{{ auth()->user()->username ?? 'Pengguna' }}</strong>
        </div>
    </div>

    @if (session('success'))
        <div class="konten-alert konten-success">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="konten-alert konten-error">
            <ul style="margin:0; padding-left:18px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="konten-card">

        <div class="card-header">
            <div class="card-title">
                <i class="fa-solid fa-file-lines"></i>
                <span>Konten</span>
            </div>

            @if ($isAdmin)
                <div class="custom-tooltip-wrapper" data-tooltip="Tambah Konten">
                    <button
                        type="button"
                        class="btn-tambah-konten"
                        onclick="bukaModalTambahKonten()">
                        <i class="fa-solid fa-plus"></i>&nbsp; Tambah
                    </button>
                </div>
            @endif
        </div>

        <div class="konten-controls">

            <div class="toolbar-left">
                <div class="custom-tooltip-wrapper" data-tooltip="Salin Data Tabel">
                    <button type="button" class="btn-tool btn-copy" onclick="salinKonten()">
                        <i class="fa-solid fa-copy"></i> Copy
                    </button>
                </div>

                <div class="custom-tooltip-wrapper" data-tooltip="Unduh Format CSV">
                    <button type="button" class="btn-tool btn-csv" onclick="unduhKontenCSV()">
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
                    id="cariKonten"
                    placeholder="Cari konten..."
                    aria-label="Cari konten">

                {{-- DROPDOWN JUMLAH DATA (10, 20, 50, 100, Semua) --}}
                <select id="jumlahKonten" aria-label="Jumlah data per halaman">
                    <option value="10" selected>10</option>
                    <option value="20">20</option>
                    <option value="50">50</option>
                    <option value="100">100</option>
                    <option value="all">Semua</option>
                </select>
            </div>

        </div>

        <div class="table-wrapper">

            <table class="konten-table" id="tabelKonten">

                <thead>
                    <tr>
                        <th class="kolom-no">No</th>
                        <th class="kolom-aksi">Aksi</th>
                        <th>Pengguna</th>
                        <th>Kategori</th>
                        <th>Subkategori</th>
                        <th>Order</th>
                        <th>Konten</th>
                        <th class="kolom-deskripsi">Deskripsi</th>
                        <th class="kolom-hit">Hit</th>
                        <th class="kolom-status">Status</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($kontens as $item)

                        @php
                            $namaPengguna = optional($item->datapengguna)->pengguna
                                ?: (optional($item->pengguna)->username
                                ?: 'Tidak diketahui');

                            $namaKategori = optional($item->kategori)->nama_kategori ?? '-';
                            $namaSubkategori = optional($item->subkategori)->nama_subkategori ?? '-';
                            $namaKonten = $item->nama_konten ?? $item->konten ?? '-';
                            $deskripsiKonten = trim((string) ($item->deskripsi ?? ''));
                            $statusKonten = $item->status ?? 'Aktif';
                            $urlPromotor = filter_var($deskripsiKonten, FILTER_VALIDATE_URL)
                                || str_starts_with($deskripsiKonten, '/')
                                ? $deskripsiKonten
                                : route('webpromotor.dashboard');
                        @endphp

                        <tr>

                            <td class="kolom-no">
                                <span class="dot-status">●</span>
                                <span class="nomor-urut">{{ $loop->iteration }}</span>
                            </td>

                            <td class="kolom-aksi">
                                <div class="konten-actions">

                                    {{-- VIEW --}}
                                    <div class="custom-tooltip-wrapper" data-tooltip="View">
                                        <a
                                            href="{{ $urlPromotor }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="konten-btn btn-view"
                                            aria-label="View">
                                            <i class="fa-solid fa-eye"></i>
                                        </a>
                                    </div>

                                    {{-- KONTEN DATA --}}
                                    <div class="custom-tooltip-wrapper" data-tooltip="Konten Data">
                                        <a
                                            href="{{ route('konten.data', $item->id) }}"
                                            class="konten-btn btn-detail"
                                            aria-label="Konten Data">
                                            <i class="fa-solid fa-list-ul"></i>
                                        </a>
                                    </div>

                                    @if ($isAdmin)

                                        {{-- EDIT --}}
                                        <div class="custom-tooltip-wrapper" data-tooltip="Edit">
                                            <a
                                                href="{{ route('konten.edit', $item->id) }}"
                                                class="konten-btn btn-edit"
                                                aria-label="Edit">
                                                <i class="fa-solid fa-pen"></i>
                                            </a>
                                        </div>

                                        {{-- HAPUS --}}
                                        <div class="custom-tooltip-wrapper" data-tooltip="Hapus">
                                            <form
                                                action="{{ route('konten.destroy', $item->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus konten ini?')">

                                                @csrf
                                                @method('DELETE')

                                                <button
                                                    type="submit"
                                                    class="konten-btn btn-hapus"
                                                    aria-label="Hapus">
                                                    <i class="fa-solid fa-trash"></i>
                                                </button>

                                            </form>
                                        </div>

                                    @endif

                                </div>
                            </td>

                            <td>{{ $namaPengguna }}</td>
                            <td>{{ $namaKategori }}</td>
                            <td>{{ $namaSubkategori }}</td>
                            <td>{{ $item->order ?? 1 }}</td>
                            <td>{{ $namaKonten }}</td>

                            <td class="kolom-deskripsi" title="{{ $deskripsiKonten }}">
                                {{ $deskripsiKonten }}
                            </td>

                            <td class="kolom-hit">{{ $item->hit ?? 0 }}</td>
                            
                            <td class="kolom-status">
                                <span class="badge-status {{ strtolower($statusKonten) === 'nonaktif' || strtolower($statusKonten) === 'inactive' ? 'badge-nonaktif' : 'badge-aktif' }}">
                                    {{ $statusKonten }}
                                </span>
                            </td>

                        </tr>

                    @empty

                        <tr class="baris-konten-kosong">
                            <td colspan="10" class="konten-kosong">
                                Belum ada data konten.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="konten-footer">
            <span id="infoKonten">Memuat data...</span>

            <div class="konten-pagination" id="kontenPaginationWrapper">
                <button type="button" id="kontenPrev">Prev</button>
                <button type="button" id="kontenHalaman" disabled>1</button>
                <button type="button" id="kontenNext">Next</button>
            </div>
        </div>

    </div>
</div>


{{-- =========================================
     MODAL TAMBAH KONTEN (SESUAI PENGGUNA)
========================================= --}}
@if ($isAdmin)
@php
    $allPenggunas = \App\Models\Pengguna::orderBy('id', 'asc')->get();
    $defaultPenggunaId = old('pengguna_id');
    if (!$defaultPenggunaId && isset($selectedSubkategori) && $selectedSubkategori->pengguna) {
        $matchedPengguna = $allPenggunas->first(function ($p) use ($selectedSubkategori) {
            return strcasecmp(trim($p->pengguna ?? ''), trim($selectedSubkategori->pengguna)) === 0
                || strcasecmp(trim($p->username ?? ''), trim($selectedSubkategori->pengguna)) === 0;
        });
        if ($matchedPengguna) {
            $defaultPenggunaId = $matchedPengguna->id;
        }
    }
    $defaultKategoriId = old('kategori_id', isset($selectedSubkategori) ? $selectedSubkategori->kategori_id : '');
    $defaultSubkategoriId = old('subkategori_id', isset($selectedSubkategori) ? $selectedSubkategori->id : '');
@endphp

<div id="modalTambahKonten" class="modal-konten-overlay" aria-hidden="true">
    <div class="modal-konten-box" role="dialog" aria-modal="true" aria-labelledby="judulModalTambahKonten">

        {{-- HEADER MODAL --}}
        <div class="modal-konten-header">
            <h3 id="judulModalTambahKonten">Tambah Konten</h3>

            <button
                type="button"
                class="modal-konten-close"
                onclick="tutupModalTambahKonten()"
                aria-label="Tutup">
                &times;
            </button>
        </div>

        {{-- FORM TAMBAH --}}
        <form action="{{ route('konten.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="modal-konten-body">

                {{-- PENGGUNA --}}
                <div class="modal-konten-row anim-field" style="--delay: 0.05s;">
                    <label for="tambah_pengguna_konten">Pengguna</label>
                    <div class="modal-input-wrap">
                        <select id="tambah_pengguna_konten" name="pengguna_id" required>
                            <option value="">Silakan Pilih</option>

                            @foreach ($allPenggunas as $pengguna)
                                <option value="{{ $pengguna->id }}"
                                    {{ $defaultPenggunaId == $pengguna->id ? 'selected' : '' }}>
                                    {{ $pengguna->pengguna ?? $pengguna->username }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- KATEGORI --}}
                <div class="modal-konten-row anim-field" style="--delay: 0.10s;">
                    <label for="tambah_kategori_konten">Kategori</label>
                    <div class="modal-input-wrap">
                        <select id="tambah_kategori_konten" name="kategori_id" required>
                            <option value="">Silakan Pilih</option>
                            @foreach (\App\Models\Kategori::orderBy('nama_kategori')->get() as $kategori)
                                <option value="{{ $kategori->id }}" {{ $defaultKategoriId == $kategori->id ? 'selected' : '' }}>
                                    {{ $kategori->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- SUBKATEGORI --}}
                <div class="modal-konten-row anim-field" style="--delay: 0.15s;">
                    <label for="tambah_subkategori_konten">Subkategori</label>
                    <div class="modal-input-wrap">
                        <select id="tambah_subkategori_konten" name="subkategori_id" required>
                            <option value="">Silakan Pilih</option>
                            @foreach (\App\Models\Subkategori::orderBy('nama_subkategori')->get() as $subkategori)
                                <option value="{{ $subkategori->id }}" {{ $defaultSubkategoriId == $subkategori->id ? 'selected' : '' }}>
                                    {{ $subkategori->nama_subkategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- ORDER --}}
                <div class="modal-konten-row anim-field" style="--delay: 0.20s;">
                    <label for="tambah_order_konten">Order</label>
                    <div class="modal-input-wrap">
                        <input
                            type="number"
                            id="tambah_order_konten"
                            name="order"
                            value="{{ old('order', 1) }}"
                            min="1"
                            required>
                    </div>
                </div>

                {{-- KONTEN --}}
                <div class="modal-konten-row anim-field" style="--delay: 0.25s;">
                    <label for="tambah_nama_konten">Konten</label>
                    <div class="modal-input-wrap">
                        <input
                            type="text"
                            id="tambah_nama_konten"
                            name="nama_konten"
                            value="{{ old('nama_konten') }}"
                            required>
                    </div>
                </div>

                {{-- DESKRIPSI --}}
                <div class="modal-konten-row modal-row-top anim-field" style="--delay: 0.30s;">
                    <label for="tambah_deskripsi_konten">Deskripsi</label>
                    <div class="modal-input-wrap">
                        <textarea
                            id="tambah_deskripsi_konten"
                            name="deskripsi"
                            rows="3">{{ old('deskripsi') }}</textarea>
                    </div>
                </div>

                {{-- STATUS --}}
                <div class="modal-konten-row anim-field" style="--delay: 0.35s;">
                    <label for="tambah_status_konten">Status</label>
                    <div class="modal-input-wrap">
                        <select id="tambah_status_konten" name="status" required>
                            <option value="Active" {{ old('status', 'Active') == 'Active' ? 'selected' : '' }}>Active</option>
                            <option value="Inactive" {{ old('status') == 'Inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>
                </div>

            </div>

            {{-- FOOTER MODAL --}}
            <div class="modal-konten-footer anim-field" style="--delay: 0.40s;">
                <button
                    type="button"
                    class="modal-btn-kembali"
                    onclick="tutupModalTambahKonten()">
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
body, table, input, select, textarea, button, div, span, h1, h3 {
    font-family: Inter, -apple-system, BlinkMacSystemFont, "Segoe UI",
        Roboto, Helvetica, Arial, sans-serif !important;
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
}

.konten-page {
    width: 100%;
    min-width: 0;
    color: #1e293b;
}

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
    margin: 0 0 4px;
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

.konten-card {
    width: 100%;
    min-width: 0;
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 6px;
    box-shadow: 0 1px 3px rgba(0,0,0,.04);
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

.btn-tambah-konten {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    padding: 7px 14px;
    background: linear-gradient(145deg,#16a6d4,#0083b5) !important;
    color: #fff !important;
    border: none;
    border-radius: 5px;
    font-size: 12px !important;
    font-weight: 600 !important;
    text-decoration: none !important;
    cursor: pointer;
    box-shadow: 0 3px 0 #00658c;
    transition: transform .15s ease;
}

.btn-tambah-konten:hover {
    transform: translateY(-1px);
}

.btn-tambah-konten:active {
    transform: translateY(2px);
    box-shadow: 0 1px 0 #00658c;
}

.konten-controls {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
    padding: 12px 18px;
    background: #fff;
}

.toolbar-left, .toolbar-right {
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
    color: #fff !important;
    font-size: 12px !important;
    font-weight: 600 !important;
    line-height: 1;
    cursor: pointer;
    transition: transform .15s ease;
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
    background: #fff;
}

.toolbar-right input:focus {
    border-color: #0284c7;
    box-shadow: 0 0 0 2px rgba(2,132,199,.15);
}

.toolbar-right select {
    height: 34px;
    min-width: 75px;
    border: 1px solid #d1d5db;
    border-radius: 5px;
    padding: 0 8px;
    font-size: 12px !important;
    color: #1e293b !important;
    background: #fff;
    cursor: pointer;
}

.toolbar-right select:focus {
    border-color: #0284c7;
    outline: none;
}

.table-wrapper {
    width: 100%;
    min-width: 0;
    overflow-x: auto;
}

.konten-table {
    width: 100%;
    min-width: 920px;
    border-collapse: collapse;
    font-size: 12px !important;
}

.konten-table th {
    font-size: 12px !important;
    font-weight: 700 !important;
    color: #1e293b !important;
    padding: 11px 12px !important;
    background: #f8fafc !important;
    border: 1px solid #e2e8f0 !important;
    text-align: left;
    white-space: nowrap;
}

.konten-table td {
    font-size: 12px !important;
    font-weight: 400 !important;
    color: #334155 !important;
    padding: 10px 12px !important;
    line-height: 1.4 !important;
    border: 1px solid #e2e8f0 !important;
    vertical-align: middle;
}

.konten-table tbody tr:hover {
    background: #f8fafc !important;
}

.konten-table td.kolom-no {
    width: 55px;
    text-align: center;
    color: #1e293b !important;
}

.konten-table td.kolom-aksi {
    white-space: nowrap;
    width: 140px;
    text-align: center;
    overflow: visible !important;
}

.kolom-deskripsi {
    max-width: 200px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.kolom-hit {
    text-align: center;
    width: 60px;
}

.kolom-status {
    text-align: center;
    width: 90px;
}

.badge-status {
    display: inline-block;
    padding: 3px 8px;
    border-radius: 12px;
    font-size: 11px !important;
    font-weight: 600;
    text-align: center;
}

.badge-aktif {
    background-color: #dcfce7;
    color: #166534;
}

.badge-nonaktif {
    background-color: #fee2e2;
    color: #991b1b;
}

.dot-status {
    color: #0284c7;
    font-size: 10px;
    margin-right: 4px;
}

.konten-kosong {
    text-align: center !important;
    padding: 20px !important;
    color: #64748b !important;
    font-size: 13px !important;
    font-weight: 500 !important;
}

.konten-actions {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 4px;
}

.konten-actions form {
    margin: 0;
    padding: 0;
    display: inline-flex;
}

.konten-btn {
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
    transition: transform .15s ease,box-shadow .15s ease;
}

.konten-btn i {
    font-size: 11px !important;
    line-height: 1;
}

.btn-view {
    background: linear-gradient(145deg,#84cc16,#65a30d) !important;
    color: #fff !important;
    box-shadow: 0 3px 0 #4d7c0f;
}

.btn-detail {
    background: linear-gradient(145deg,#ad55c9,#8736a7) !important;
    color: #fff !important;
    box-shadow: 0 3px 0 #6e2788;
}

.btn-edit {
    background: linear-gradient(145deg,#18b7ec,#008ac0) !important;
    color: #fff !important;
    box-shadow: 0 3px 0 #006b98;
}

.btn-hapus {
    background: linear-gradient(145deg,#fff,#dce2e9) !important;
    color: #59636d !important;
    box-shadow: 0 3px 0 #8a959f;
}

.btn-hapus i {
    color: #59636d !important;
}

.konten-btn:hover {
    transform: translateY(-1px);
}

.konten-btn:active {
    transform: translateY(2px);
    box-shadow: 0 1px 0 rgba(0,0,0,.2) !important;
}

.konten-alert {
    padding: 10px 16px;
    margin-bottom: 14px;
    border-radius: 5px;
    font-size: 12px !important;
}

.konten-success {
    color: #166534;
    background: #dcfce7;
    border: 1px solid #bbf7d0;
}

.konten-error {
    color: #991b1b;
    background: #fee2e2;
    border: 1px solid #fca5a5;
}

.konten-footer {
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

.konten-pagination {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 12px !important;
}

.konten-pagination button {
    padding: 5px 12px;
    border: 1px solid #d1d5db;
    border-radius: 4px;
    background: #fff;
    color: #374151;
    font-size: 12px !important;
    cursor: pointer;
}

.konten-pagination button:hover:not(:disabled) {
    background: #f3f4f6;
    border-color: #9ca3af;
}

.konten-pagination button:disabled {
    opacity: .5;
    cursor: not-allowed;
}

#kontenHalaman {
    background: #7c3aed !important;
    color: #fff !important;
    border-color: #7c3aed !important;
    font-weight: 600;
}

.modal-konten-overlay {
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

.modal-konten-overlay.aktif {
    background: rgba(51, 65, 85, 0.72) !important;
    backdrop-filter: blur(2px);
    pointer-events: auto;
}

.modal-konten-box {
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

.modal-konten-overlay.aktif .modal-konten-box {
    transform: translateY(0) scale(1);
    opacity: 1;
}

.modal-konten-overlay .anim-field {
    opacity: 0;
    transform: translateY(10px);
    transition:
        opacity 0.32s ease var(--delay, 0s),
        transform 0.32s cubic-bezier(0.22, 1, 0.36, 1) var(--delay, 0s);
}

.modal-konten-overlay.aktif .anim-field {
    opacity: 1;
    transform: translateY(0);
}

.modal-konten-header {
    display: flex;
    justify-content: space-between;
    align-items: center;

    padding: 18px 26px;
    border-bottom: 2px solid #00aeef;
}

.modal-konten-header h3 {
    margin: 0;
    font-size: 18px !important;
    font-weight: 500 !important;
    color: #1e293b !important;
    letter-spacing: -0.01em;
}

.modal-konten-close {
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

.modal-konten-close:hover {
    color: #ef4444;
    transform: rotate(90deg);
}

.modal-konten-body {
    padding: 26px 32px 10px 32px;
}

.modal-konten-row {
    display: flex;
    align-items: center;
    margin-bottom: 16px;
}

.modal-konten-row.modal-row-top {
    align-items: flex-start;
}

.modal-konten-row.modal-row-top label {
    padding-top: 8px;
}

.modal-konten-row label {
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

.modal-input-wrap input:focus,
.modal-input-wrap select:focus,
.modal-input-wrap textarea:focus {
    border-color: #a85584;
    box-shadow: 0 0 0 2px rgba(168, 85, 132, 0.14);
}

.modal-konten-footer {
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

@media (max-width: 640px) {
    .konten-controls {
        align-items: stretch;
    }

    .toolbar-right {
        width: 100%;
    }

    .toolbar-right input {
        flex: 1;
        min-width: 0;
    }

    .konten-footer {
        flex-direction: column;
        align-items: flex-start;
    }

    .content-header {
        flex-wrap: wrap;
        gap: 10px;
    }

    .modal-konten-header {
        padding: 14px 18px;
    }

    .modal-konten-body {
        padding: 18px 18px 6px 18px;
    }

    .modal-konten-row {
        flex-direction: column;
        align-items: flex-start;
        gap: 6px;
    }

    .modal-konten-row.modal-row-top label {
        padding-top: 0;
    }

    .modal-konten-row label {
        width: 100%;
    }

    .modal-input-wrap {
        width: 100%;
    }

    .modal-konten-footer {
        padding: 12px 18px 20px 18px;
    }
}

@media print {
    .konten-controls,
    .btn-tambah-konten,
    .konten-pagination,
    .konten-table th.kolom-aksi,
    .konten-table td.kolom-aksi,
    .modal-konten-overlay,
    .content-header .user-name {
        display: none !important;
    }

    .konten-card {
        box-shadow: none !important;
        border: none !important;
    }
}
</style>

<script>
(function () {
    'use strict';

    const modalTambah = document.getElementById('modalTambahKonten');

    if (modalTambah && modalTambah.parentElement !== document.body) {
        document.body.appendChild(modalTambah);
    }

    window.bukaModalTambahKonten = function () {
        if (!modalTambah) return;
        modalTambah.classList.add('aktif');
        modalTambah.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';

        const inputPertama = document.getElementById('tambah_pengguna_konten');
        setTimeout(function () {
            if (inputPertama) inputPertama.focus();
        }, 180);
    };

    window.tutupModalTambahKonten = function () {
        if (!modalTambah) return;
        modalTambah.classList.remove('aktif');
        modalTambah.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
    };

    document.addEventListener('click', function (event) {
        if (modalTambah && event.target === modalTambah) {
            window.tutupModalTambahKonten();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            if (modalTambah && modalTambah.classList.contains('aktif')) {
                window.tutupModalTambahKonten();
            }
        }
    });

    const tabel = document.getElementById('tabelKonten');
    if (!tabel) return;

    const cari = document.getElementById('cariKonten');
    const jumlah = document.getElementById('jumlahKonten');
    const info = document.getElementById('infoKonten');
    const paginationWrapper = document.getElementById('kontenPaginationWrapper');

    const tombolPrev = document.getElementById('kontenPrev');
    const tombolNext = document.getElementById('kontenNext');
    const nomorHalaman = document.getElementById('kontenHalaman');

    const tbody = tabel.querySelector('tbody');

    const barisData = Array.from(tbody.querySelectorAll('tr')).filter(function (tr) {
        return tr.querySelectorAll('td').length === 10
            && !tr.classList.contains('baris-konten-kosong');
    });

    const barisKosong = tbody.querySelector('.baris-konten-kosong');

    let halaman = 1;
    let hasilSaatIni = [];

    function getPerHalaman() {
        if (jumlah.value === 'all') {
            return Math.max(1, hasilSaatIni.length);
        }
        return Math.max(1, Number(jumlah.value) || 10);
    }

    function tampilkanKonten() {
        const kata = cari.value.trim().toLowerCase();

        hasilSaatIni = barisData.filter(function (tr) {
            return tr.innerText.toLowerCase().includes(kata);
        });

        const isAll = jumlah.value === 'all';
        const perHalaman = getPerHalaman();

        const totalHalaman = isAll
            ? 1
            : Math.max(1, Math.ceil(hasilSaatIni.length / perHalaman));

        halaman = Math.min(halaman, totalHalaman);

        barisData.forEach(function (tr) {
            tr.style.display = 'none';
        });

        if (barisKosong) {
            barisKosong.style.display = 'none';
        }

        if (hasilSaatIni.length === 0) {
            if (barisKosong) {
                barisKosong.style.display = '';

                const sel = barisKosong.querySelector('td');

                if (sel) {
                    sel.textContent = barisData.length === 0
                        ? 'Belum ada data konten.'
                        : 'Tidak ada data ditemukan.';
                }
            }

            info.textContent = 'Menampilkan 0 data';
            if (paginationWrapper) paginationWrapper.style.display = 'none';

        } else {
            if (paginationWrapper) {
                paginationWrapper.style.display = isAll ? 'none' : 'flex';
            }

            const mulai = isAll ? 0 : (halaman - 1) * perHalaman;
            const akhir = isAll ? hasilSaatIni.length : Math.min(mulai + perHalaman, hasilSaatIni.length);

            hasilSaatIni.forEach(function (tr, index) {
                if (index >= mulai && index < akhir) {
                    tr.style.display = '';

                    const nomor = tr.querySelector('.nomor-urut');

                    if (nomor) {
                        nomor.textContent = index + 1;
                    }
                }
            });

            info.textContent = 'Menampilkan ' + (mulai + 1)
                + ' sampai ' + akhir
                + ' dari ' + hasilSaatIni.length + ' data';
        }

        nomorHalaman.textContent = halaman;
        tombolPrev.disabled = halaman <= 1;
        tombolNext.disabled = halaman >= totalHalaman;
    }

    cari.addEventListener('input', function () {
        halaman = 1;
        tampilkanKonten();
    });

    jumlah.addEventListener('change', function () {
        halaman = 1;
        tampilkanKonten();
    });

    tombolPrev.addEventListener('click', function () {
        if (halaman > 1) {
            halaman--;
            tampilkanKonten();
        }
    });

    tombolNext.addEventListener('click', function () {
        const perHalaman = getPerHalaman();
        const totalHalaman = Math.max(
            1,
            Math.ceil(hasilSaatIni.length / perHalaman)
        );

        if (halaman < totalHalaman) {
            halaman++;
            tampilkanKonten();
        }
    });

    function ambilDataTerlihat() {
        return hasilSaatIni.filter(function (tr) {
            return tr.style.display !== 'none';
        });
    }

    window.salinKonten = async function () {
        const terlihat = ambilDataTerlihat();

        if (!terlihat.length) {
            alert('Tidak ada data untuk disalin.');
            return;
        }

        const judul = [
            'No', 'Pengguna', 'Kategori', 'Subkategori',
            'Order', 'Konten', 'Deskripsi', 'Hit', 'Status'
        ];

        const isi = terlihat.map(function (tr) {
            const td = tr.querySelectorAll('td');

            return [
                td[0].innerText.trim(),
                td[2].innerText.trim(),
                td[3].innerText.trim(),
                td[4].innerText.trim(),
                td[5].innerText.trim(),
                td[6].innerText.trim(),
                td[7].innerText.trim(),
                td[8].innerText.trim(),
                td[9].innerText.trim()
            ].join('\t');
        });

        const teks = [judul.join('\t'), ...isi].join('\n');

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

            alert(berhasil
                ? 'Data berhasil disalin.'
                : 'Gagal menyalin data.');
        }
    };

    window.unduhKontenCSV = function () {
        const terlihat = ambilDataTerlihat();

        if (!terlihat.length) {
            alert('Tidak ada data untuk diekspor.');
            return;
        }

        const judul = [
            'No', 'Pengguna', 'Kategori', 'Subkategori',
            'Order', 'Konten', 'Deskripsi', 'Hit', 'Status'
        ];

        function escapeCSV(nilai) {
            return '"' + String(nilai).replace(/"/g, '""') + '"';
        }

        const isi = terlihat.map(function (tr) {
            const td = tr.querySelectorAll('td');

            return [
                td[0].innerText.trim(),
                td[2].innerText.trim(),
                td[3].innerText.trim(),
                td[4].innerText.trim(),
                td[5].innerText.trim(),
                td[6].innerText.trim(),
                td[7].innerText.trim(),
                td[8].innerText.trim(),
                td[9].innerText.trim()
            ].map(escapeCSV).join(',');
        });

        const csv = '\uFEFF' + [
            judul.map(escapeCSV).join(','),
            ...isi
        ].join('\r\n');

        const blob = new Blob(
            [csv],
            { type: 'text/csv;charset=utf-8;' }
        );

        const url = URL.createObjectURL(blob);
        const link = document.createElement('a');

        link.href = url;
        link.download = 'data-konten.csv';

        document.body.appendChild(link);
        link.click();
        link.remove();
    };

    @if ($errors->any())
        window.bukaModalTambahKonten();
    @endif

    tampilkanKonten();
})();
</script>

@endsection