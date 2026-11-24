@extends('layouts.app')

@section('title', 'Detail Konten - ' . ($konten->nama_konten ?? $konten->konten ?? 'Konten'))

@section('content')

@php
    $role = strtolower(trim((string) (auth()->user()->role ?? session('role', 'pegawai'))));
    $isAdmin = $role === 'admin';

    $namaPengguna = optional($konten->datapengguna)->pengguna
        ?: (optional($konten->pengguna)->username
        ?: 'Kepala daerah');
    $namaKategori = optional($konten->kategori)->nama_kategori ?? '-';
    $namaSubkategori = optional($konten->subkategori)->nama_subkategori ?? '-';
    $namaKonten = $konten->nama_konten ?? $konten->konten ?? '-';
    $deskripsiKonten = $konten->deskripsi ?? '';
    $statusKonten = $konten->status ?? 'Active';
@endphp

<div class="kontendata-page">

    {{-- HEADER HIERARKI & NAVIGASI --}}
    <div class="kd-header">
        <div class="kd-hierarchy">
            <div class="kd-pengguna">{{ $namaPengguna }}</div>
            <div class="kd-tree">
                <div class="kd-tree-item">
                    <span class="kd-line">—</span>
                    <a href="{{ route('kategori.index') }}" class="kd-link">Kategori</a>
                    <span class="kd-val">{{ $namaKategori }}</span>
                </div>
                <div class="kd-tree-item">
                    <span class="kd-line">——</span>
                    <a href="{{ route('subkategori.index') }}" class="kd-link">Subkategori</a>
                    <span class="kd-val">{{ $namaSubkategori }}</span>
                </div>
                <div class="kd-tree-item">
                    <span class="kd-line">———</span>
                    <a href="{{ route('konten.index') }}" class="kd-link">Konten</a>
                    <span class="kd-val kd-val-active">{{ $namaKonten }}</span>
                </div>
            </div>
        </div>

        <div class="kd-header-right">
            <a href="{{ route('konten.index') }}" class="btn-kembali-header" title="Kembali">
                <i class="fa-solid fa-arrow-left"></i>
            </a>
        </div>
    </div>

    {{-- ALERT NOTIFIKASI --}}
    @if (session('success'))
        <div class="kd-alert kd-success">
            <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="kd-alert kd-error">
            <ul style="margin:0; padding-left:18px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- CARD 1: INFORMASI UTAMA KONTEN TERPILIH --}}
    <div class="kd-card kd-info-card">
        <div class="kd-card-header">
            <div class="kd-card-title">
                <i class="fa-solid fa-circle-info"></i>
                <span>Informasi Konten</span>
            </div>
            @if ($isAdmin)
                <a href="{{ route('konten.edit', $konten->id) }}" class="btn-edit-info">
                    <i class="fa-solid fa-pen-to-square"></i> Edit Info Konten
                </a>
            @endif
        </div>

        <div class="kd-info-body">
            <div class="kd-info-row">
                <label>Konten</label>
                <div class="kd-info-box kd-bold">{{ $namaKonten }}</div>
            </div>

            <div class="kd-info-row kd-row-top">
                <label>Deskripsi</label>
                <div class="kd-info-box kd-textarea-box {{ empty($deskripsiKonten) ? 'kd-empty-text' : '' }}">
                    {{ !empty($deskripsiKonten) ? $deskripsiKonten : 'Belum ada deskripsi untuk konten ini.' }}
                </div>
            </div>

            <div class="kd-info-row">
                <label>Status</label>
                <div class="kd-info-box">
                    <span class="badge-status {{ strtolower($statusKonten) === 'inactive' || strtolower($statusKonten) === 'nonaktif' ? 'badge-nonaktif' : 'badge-aktif' }}">
                        ● {{ $statusKonten }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    {{-- CARD 2: TABEL DATA ENDPOINT & CHART --}}
    <div class="kd-card">
        <div class="kd-card-header">
            <div class="kd-top-actions">
                @if ($isAdmin)
                    <button type="button" class="btn-kd-tambah" onclick="bukaModalTambahData()">
                        <i class="fa-solid fa-circle-plus"></i> Tambah
                    </button>
                @endif

                <a href="{{ route('konten.preview', $konten->id) }}" target="_blank" class="btn-kd-preview-main">
                    <i class="fa-solid fa-list"></i> Preview
                </a>
            </div>
        </div>

        <div class="kd-controls">
            <div class="toolbar-left">
                <button type="button" class="btn-tool btn-copy" onclick="salinTabelData()">
                    <i class="fa-solid fa-copy"></i> Copy
                </button>
                <button type="button" class="btn-tool btn-csv" onclick="unduhTabelCSV()">
                    <i class="fa-solid fa-file-csv"></i> CSV
                </button>
                <button type="button" class="btn-tool btn-preview" onclick="window.print()">
                    <i class="fa-solid fa-print"></i> Print
                </button>
            </div>

            <div class="toolbar-right">
                <label for="cariKontenData" class="label-cari">Cari</label>
                <input type="text" id="cariKontenData" placeholder="Cari tipe, URL, nama...">
                <select id="jumlahKontenData">
                    <option value="10">10</option>
                    <option value="20" selected>20</option>
                    <option value="50">50</option>
                    <option value="all">Semua</option>
                </select>
            </div>
        </div>

        <div class="table-wrapper">
            <table class="kd-table" id="tabelKontenData">
                <thead>
                    <tr>
                        <th class="kolom-no">No</th>
                        <th class="kolom-aksi">Aksi</th>
                        <th class="kolom-order">Order</th>
                        <th>Tipe</th>
                        <th>URL</th>
                        <th class="kolom-col">Col</th>
                        <th>Nama</th>
                        <th>Deskripsi</th>
                        <th class="kolom-status">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($kontendatas as $row)
                        <tr>
                            <td class="kolom-no">
                                <span class="nomor-urut">{{ $loop->iteration }}</span>
                            </td>
                            <td class="kolom-aksi">
                                <div class="kd-actions">
                                    @if ($isAdmin)
                                        <button
                                            type="button"
                                            class="kd-btn btn-edit"
                                            title="Edit Data"
                                            data-id="{{ $row->id }}"
                                            data-order="{{ $row->order }}"
                                            data-tipe="{{ $row->tipe }}"
                                            data-height="{{ $row->height ?? '' }}"
                                            data-url="{{ $row->url }}"
                                            data-col="{{ $row->col }}"
                                            data-nama="{{ $row->nama }}"
                                            data-deskripsi="{{ $row->deskripsi }}"
                                            data-status="{{ $row->status }}"
                                            onclick="bukaModalEditData(this)">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </button>

                                        <form action="{{ route('kontendata.destroy', $row->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data endpoint ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="kd-btn btn-hapus" title="Hapus Data">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                            <td class="kolom-order">{{ $row->order }}</td>
                            <td class="kolom-tipe">
                                <div>{{ $row->tipe }}</div>
                                @if (strtolower($row->tipe) === 'frame' && !empty($row->height))
                                    <div>{{ $row->height }}px</div>
                                @endif
                            </td>
                            <td class="kolom-url">
                                <div class="url-cell-wrap">
                                    <span class="url-text" title="{{ $row->url }}">{{ $row->url }}</span>
                                    <button type="button" class="btn-copy-url" onclick="salinUrl('{{ $row->url }}')" title="Salin URL">
                                        <i class="fa-regular fa-copy"></i>
                                    </button>
                                </div>
                            </td>
                            <td class="kolom-col">{{ $row->col }}</td>
                            <td class="fw-semibold">{{ $row->nama }}</td>
                            <td class="kolom-deskripsi" title="{{ $row->deskripsi }}">{{ $row->deskripsi ?: '-' }}</td>
                            <td class="kolom-status">
                                <span class="badge-status {{ strtolower($row->status) === 'inactive' ? 'badge-nonaktif' : 'badge-aktif' }}">
                                    {{ $row->status }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr class="baris-kosong">
                            <td colspan="9" class="kd-kosong">
                                Belum ada data endpoint untuk konten <strong>{{ $namaKonten }}</strong>. Klik <strong>+ Tambah</strong> untuk menambahkan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="kd-footer">
            <span id="infoKontenData">Memuat data...</span>
            <div class="kd-pagination" id="kdPaginationWrapper">
                <button type="button" id="kdPrev">Prev</button>
                <button type="button" id="kdHalaman" disabled>1</button>
                <button type="button" id="kdNext">Next</button>
            </div>
        </div>
    </div>

</div>

{{-- =========================================
     MODAL TAMBAH & EDIT KONTEN DATA
========================================= --}}
@if ($isAdmin)
<div id="modalKontenData" class="modal-kd-overlay" aria-hidden="true">
    <div id="modalKontenBox" class="modal-kd-box">
        <div class="modal-kd-header">
            <h3 id="judulModalKD">Tambah Konten Data</h3>
            <button type="button" class="modal-kd-close" onclick="tutupModalKD()" title="Tutup">&times;</button>
        </div>

        <form id="formKontenData" action="{{ route('kontendata.store', $konten->id) }}" method="POST">
            @csrf
            <input type="hidden" name="_method" id="methodKontenData" value="POST">

            <div class="modal-kd-body">
                <div class="modal-kd-row">
                    <label for="kd_order">Order</label>
                    <input type="number" id="kd_order" name="order" value="" min="1" required>
                </div>

                <div class="modal-kd-row">
                    <label for="kd_tipe">Tipe</label>
                    <select id="kd_tipe" name="tipe" required>
                        <option value="" disabled selected>Silahkan Pilih</option>
                        <option value="Chart Line">Chart Line</option>
                        <option value="Chart Bar">Chart Bar</option>
                        <option value="Chart Pie">Chart Pie</option>
                        <option value="Datatable">Datatable</option>
                        <option value="Frame">Frame</option>
                    </select>
                </div>

                {{-- FIELD KHUSUS SAAT TIPE == FRAME --}}
                <div id="rowHeightPx" class="modal-kd-row frame-only-row">
                    <label for="kd_height">Height (px)</label>
                    <input type="number" id="kd_height" name="height" min="100" placeholder="">
                </div>

                <div class="modal-kd-row modal-row-top">
                    <label for="kd_url">URL</label>
                    <textarea id="kd_url" name="url" rows="2" required></textarea>
                </div>

                {{-- COL INPUT (Default saat bukan Frame) --}}
                <div id="rowColInput" class="modal-kd-row">
                    <label for="kd_col_input">Col</label>
                    <input type="number" id="kd_col_input" name="col" value="" min="1" max="12" required>
                </div>

                {{-- COL DROPDOWN 1-12 (Muncul saat Tipe == Frame) --}}
                <div id="rowColSelect" class="modal-kd-row" style="display:none;">
                    <label for="kd_col_select">Col</label>
                    <select id="kd_col_select" disabled>
                        @for ($i = 1; $i <= 12; $i++)
                            <option value="{{ $i }}">{{ $i }}</option>
                        @endfor
                    </select>
                </div>

                <div class="modal-kd-row">
                    <label for="kd_nama">Nama</label>
                    <input type="text" id="kd_nama" name="nama" required>
                </div>

                <div class="modal-kd-row modal-row-top">
                    <label for="kd_deskripsi">Deskripsi</label>
                    <textarea id="kd_deskripsi" name="deskripsi" rows="2"></textarea>
                </div>

                <div class="modal-kd-row">
                    <label for="kd_status">Status</label>
                    <select id="kd_status" name="status" required>
                        <option value="Active" selected>Active</option>
                        <option value="Inactive">Inactive</option>
                    </select>
                </div>
            </div>

            <div class="modal-kd-footer">
                <button type="button" class="btn-modal-batal" onclick="tutupModalKD()">Kembali</button>
                <button type="submit" id="btnSimpanKD" class="btn-modal-simpan">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endif

<style>
.kontendata-page {
    width: 100%;
    color: #1e293b;
    font-family: Inter, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
}

.kd-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 18px;
    gap: 12px;
}

.kd-pengguna {
    font-size: 17px;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 4px;
}

.kd-tree {
    display: flex;
    flex-direction: column;
    gap: 3px;
    font-size: 14px;
}

.kd-tree-item {
    display: flex;
    align-items: center;
    gap: 6px;
}

.kd-line { color: #94a3b8; font-weight: 600; }
.kd-link { color: #0284c7; text-decoration: none; font-weight: 500; }
.kd-link:hover { text-decoration: underline; }
.kd-val { color: #334155; font-weight: 600; }
.kd-val-active { color: #0f172a; font-weight: 700; }

.kd-header-right {
    display: flex;
    align-items: center;
}

.btn-kembali-header {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 34px;
    height: 32px;
    background: #fff;
    border: 1px solid #cbd5e1;
    border-radius: 5px;
    color: #334155;
    font-size: 13px;
    text-decoration: none;
    transition: all 0.18s ease;
}

.btn-kembali-header:hover {
    background: #f1f5f9;
    transform: translateX(-2px);
}

.kd-alert {
    padding: 10px 16px;
    margin-bottom: 14px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 500;
    animation: fadeSlideDown 0.3s ease;
}
.kd-success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
.kd-error { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }

@keyframes fadeSlideDown {
    from { opacity: 0; transform: translateY(-6px); }
    to { opacity: 1; transform: translateY(0); }
}

.kd-card {
    background: #ffffff;
    border: 1px solid #38bdf8;
    border-radius: 6px;
    box-shadow: 0 2px 6px rgba(2, 132, 199, 0.06);
    margin-bottom: 18px;
    overflow: hidden;
}

.kd-card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 18px;
    background: #f8fafc;
    border-bottom: 1px solid #e2e8f0;
}

.kd-card-title {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 13px;
    font-weight: 700;
    color: #0f172a;
}

.kd-card-title i { color: #0284c7; }

.btn-edit-info {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 5px 10px;
    background: #e0f2fe;
    color: #0369a1;
    border-radius: 4px;
    font-size: 11px;
    font-weight: 600;
    text-decoration: none;
    transition: background 0.15s ease;
}

.btn-edit-info:hover { background: #bae6fd; }

.kd-info-body {
    padding: 16px 20px;
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.kd-info-row { display: flex; align-items: center; }
.kd-info-row.kd-row-top { align-items: flex-start; }
.kd-info-row.kd-row-top label { padding-top: 8px; }
.kd-info-row label { width: 180px; flex-shrink: 0; font-size: 12px; font-weight: 700; color: #1e293b; }

.kd-info-box {
    flex: 1;
    min-height: 36px;
    padding: 7px 12px;
    background: #f1f5f9;
    border: 1px solid #cbd5e1;
    border-radius: 4px;
    font-size: 13px;
    color: #1e293b;
    display: flex;
    align-items: center;
}

.kd-textarea-box { min-height: 64px; align-items: flex-start; white-space: pre-wrap; }
.kd-bold { font-weight: 600; }
.kd-empty-text { color: #94a3b8; font-style: italic; }

.kd-top-actions { display: flex; gap: 8px; }

.btn-kd-tambah {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 7px 14px;
    background: linear-gradient(145deg, #16a6d4, #0083b5);
    color: #fff;
    border: none;
    border-radius: 5px;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    box-shadow: 0 2px 0 #00658c;
    transition: transform 0.12s ease, filter 0.15s ease;
}

.btn-kd-tambah:hover { filter: brightness(1.06); }
.btn-kd-tambah:active { transform: translateY(1px); }

.btn-kd-preview-main {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 7px 14px;
    background: linear-gradient(145deg, #a855f7, #7e22ce);
    color: #fff;
    border-radius: 5px;
    font-size: 12px;
    font-weight: 600;
    text-decoration: none;
    box-shadow: 0 2px 0 #581c87;
}

.kd-controls {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
    padding: 12px 18px;
}

.toolbar-left, .toolbar-right { display: flex; align-items: center; gap: 6px; }

.btn-tool {
    padding: 5px 11px;
    border: 1px solid #cbd5e1;
    border-radius: 4px;
    background: #f8fafc;
    color: #334155;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
}

.btn-tool:hover { background: #e2e8f0; }
.label-cari { font-size: 12px; font-weight: 600; color: #475569; }
.toolbar-right input { height: 32px; width: 190px; padding: 0 10px; border: 1px solid #cbd5e1; border-radius: 4px; font-size: 12px; }
.toolbar-right select { height: 32px; padding: 0 8px; border: 1px solid #cbd5e1; border-radius: 4px; font-size: 12px; }

.table-wrapper { width: 100%; overflow-x: auto; }
.kd-table { width: 100%; min-width: 850px; border-collapse: collapse; font-size: 12px; }
.kd-table th { background: #f8fafc; color: #1e293b; font-weight: 700; padding: 10px 12px; border: 1px solid #e2e8f0; text-align: left; }
.kd-table td { padding: 9px 12px; border: 1px solid #e2e8f0; color: #334155; vertical-align: middle; }
.kolom-no, .kolom-order, .kolom-col, .kolom-status, .kolom-aksi { text-align: center !important; }
.kolom-tipe { line-height: 1.45; }
.kd-actions { display: flex; justify-content: center; gap: 4px; }
.kd-actions form { margin: 0; display: inline-flex; }

.kd-btn {
    width: 26px;
    height: 26px;
    border: none;
    border-radius: 4px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    font-size: 11px;
    transition: transform 0.12s ease;
}

.kd-btn:hover { transform: scale(1.06); }
.btn-edit { background: #0284c7; color: #fff; }
.btn-hapus { background: #f1f5f9; color: #ef4444; border: 1px solid #cbd5e1; }

.url-cell-wrap { display: flex; align-items: center; justify-content: space-between; gap: 6px; max-width: 310px; }
.url-text { white-space: nowrap; overflow: hidden; text-overflow: ellipsis; font-family: monospace; font-size: 11px; background: #f8fafc; padding: 3px 6px; border-radius: 3px; border: 1px solid #e2e8f0; }
.btn-copy-url { border: 1px solid #cbd5e1; background: #fff; border-radius: 4px; padding: 3px 6px; cursor: pointer; color: #475569; flex-shrink: 0; }
.btn-copy-url:hover { background: #e2e8f0; color: #0f172a; }

.badge-status { display: inline-block; padding: 3px 9px; border-radius: 12px; font-size: 11px; font-weight: 600; }
.badge-aktif { background: #dcfce7; color: #166534; }
.badge-nonaktif { background: #fee2e2; color: #991b1b; }
.kd-kosong { text-align: center !important; padding: 20px !important; color: #64748b; }

.kd-footer { display: flex; justify-content: space-between; align-items: center; padding: 12px 18px; font-size: 12px; color: #475569; border-top: 1px solid #e2e8f0; }
.kd-pagination { display: flex; gap: 4px; }
.kd-pagination button { padding: 4px 10px; border: 1px solid #cbd5e1; background: #fff; border-radius: 4px; font-size: 12px; cursor: pointer; }
#kdHalaman { background: #0284c7; color: #fff; border-color: #0284c7; }

/* =========================================
   MODAL TAMBAH & EDIT KONTEN DATA + ANIMASI
========================================= */
.modal-kd-overlay {
    position: fixed;
    inset: 0;
    z-index: 99999;
    background: rgba(15, 23, 42, 0.55);
    backdrop-filter: blur(2px);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 16px;
    overflow-y: auto;
    opacity: 0;
    visibility: hidden;
    pointer-events: none;
    transition: opacity 0.25s ease, visibility 0.25s ease;
}

.modal-kd-overlay.aktif {
    opacity: 1;
    visibility: visible;
    pointer-events: auto;
}

.modal-kd-box {
    width: 100%;
    max-width: 780px;
    background: #ffffff;
    border-radius: 4px;
    box-shadow: 0 20px 30px -10px rgba(0, 0, 0, 0.28);
    overflow: hidden;
    margin: auto;
    transform: translateY(-22px) scale(0.97);
    opacity: 0;
    transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.25s ease, max-width 0.25s ease;
}

.modal-kd-overlay.aktif .modal-kd-box {
    transform: translateY(0) scale(1);
    opacity: 1;
}

.modal-kd-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 18px 22px 16px 22px;
    border-bottom: 3px solid #1aa3e8;
    background: #ffffff;
}

.modal-kd-header h3 {
    margin: 0;
    font-size: 20px;
    font-weight: 500;
    color: #333333;
}

.modal-kd-close {
    border: none;
    background: none;
    font-size: 22px;
    line-height: 1;
    cursor: pointer;
    color: #b0b7c3;
    transition: color 0.15s ease, transform 0.15s ease;
}

.modal-kd-close:hover {
    color: #475569;
    transform: rotate(90deg);
}

.modal-kd-body {
    padding: 20px 26px 14px 26px;
    display: flex;
    flex-direction: column;
    gap: 14px;
}

/* Mode Horizontal (Default selain Frame) */
.modal-kd-row {
    display: flex;
    align-items: center;
    transition: all 0.25s ease;
}

.modal-kd-row.modal-row-top {
    align-items: flex-start;
}

.modal-kd-row.modal-row-top label {
    padding-top: 8px;
}

.modal-kd-row label {
    width: 195px;
    flex-shrink: 0;
    font-size: 13px;
    font-weight: 700;
    color: #2b2f36;
}

.modal-kd-row input,
.modal-kd-row select,
.modal-kd-row textarea {
    flex: 1;
    padding: 8px 12px;
    border: 1px solid #c4cbd4;
    border-radius: 3px;
    font-size: 13px;
    color: #2b2f36;
    background-color: #ffffff;
    font-family: inherit;
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
}

/* Mode Vertikal (Aktif otomatis saat Tipe == Frame) */
.modal-kd-box.mode-frame {
    max-width: 600px;
}

.modal-kd-box.mode-frame .modal-kd-body {
    padding: 18px 20px 10px 20px;
    gap: 12px;
}

.modal-kd-box.mode-frame .modal-kd-row {
    flex-direction: column;
    align-items: stretch;
    gap: 5px;
}

.modal-kd-box.mode-frame .modal-kd-row.modal-row-top label {
    padding-top: 0;
}

.modal-kd-box.mode-frame .modal-kd-row label {
    width: 100%;
    font-size: 12.5px;
}

.modal-kd-box.mode-frame .modal-kd-row input,
.modal-kd-box.mode-frame .modal-kd-row select,
.modal-kd-box.mode-frame .modal-kd-row textarea {
    width: 100%;
}

/* Animasi kemunculan baris Height (px) */
.frame-only-row {
    display: none;
    overflow: hidden;
}

.frame-only-row.show {
    display: flex;
    animation: slideRevealField 0.28s cubic-bezier(0.22, 1, 0.36, 1);
}

@keyframes slideRevealField {
    from {
        opacity: 0;
        transform: translateY(-8px);
        max-height: 0;
    }
    to {
        opacity: 1;
        transform: translateY(0);
        max-height: 90px;
    }
}

.modal-kd-row input:focus,
.modal-kd-row select:focus,
.modal-kd-row textarea:focus {
    outline: none;
    border-color: #1aa3e8;
    box-shadow: 0 0 0 2px rgba(26, 163, 232, 0.16);
}

.modal-kd-footer {
    display: flex;
    justify-content: flex-end;
    align-items: center;
    gap: 10px;
    padding: 14px 20px 18px 20px;
    background: #ffffff;
}

.btn-modal-batal {
    padding: 8px 16px;
    border: 1px solid #d1d5db;
    background: #ffffff;
    color: #374151;
    border-radius: 3px;
    font-size: 13px;
    font-weight: 500;
    cursor: pointer;
    transition: background 0.15s ease, border-color 0.15s ease;
}

.btn-modal-batal:hover {
    background: #f3f4f6;
    border-color: #9ca3af;
}

.btn-modal-simpan {
    padding: 8px 18px;
    border: 1px solid #6b9a2b;
    background: linear-gradient(to bottom, #8bc33e 0%, #73a82c 100%);
    color: #ffffff;
    border-radius: 3px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: filter 0.15s ease, transform 0.12s ease;
}

.btn-modal-simpan:hover { filter: brightness(1.05); }
.btn-modal-simpan:active { transform: translateY(1px); }
.btn-modal-simpan:disabled { opacity: 0.7; cursor: not-allowed; }

@media (max-width: 640px) {
    .kd-info-row, .modal-kd-row {
        flex-direction: column;
        align-items: flex-start;
        gap: 4px;
    }
    .kd-info-row label, .modal-kd-row label { width: 100%; }
    .kd-info-box, .modal-kd-row input, .modal-kd-row select, .modal-kd-row textarea { width: 100%; }
}
</style>

<script>
(function () {
    const modal = document.getElementById('modalKontenData');
    const modalBox = document.getElementById('modalKontenBox');
    const form = document.getElementById('formKontenData');
    const judul = document.getElementById('judulModalKD');
    const methodInput = document.getElementById('methodKontenData');
    const btnSimpan = document.getElementById('btnSimpanKD');

    const selectTipe = document.getElementById('kd_tipe');
    const rowHeightPx = document.getElementById('rowHeightPx');
    const inputHeight = document.getElementById('kd_height');
    const rowColInput = document.getElementById('rowColInput');
    const inputCol = document.getElementById('kd_col_input');
    const rowColSelect = document.getElementById('rowColSelect');
    const selectCol = document.getElementById('kd_col_select');

    if (modal && modal.parentElement !== document.body) {
        document.body.appendChild(modal);
    }

    function sesuaikanTampilanTipe(tipeValue, currentColValue = '') {
        if (tipeValue === 'Frame') {
            modalBox.classList.add('mode-frame');
            rowHeightPx.classList.add('show');
            inputHeight.required = true;

            rowColInput.style.display = 'none';
            inputCol.disabled = true;
            inputCol.removeAttribute('name');

            rowColSelect.style.display = 'flex';
            selectCol.disabled = false;
            selectCol.setAttribute('name', 'col');
            selectCol.value = currentColValue && currentColValue >= 1 && currentColValue <= 12 ? currentColValue : '1';
        } else {
            modalBox.classList.remove('mode-frame');
            rowHeightPx.classList.remove('show');
            inputHeight.required = false;
            inputHeight.value = '';

            rowColSelect.style.display = 'none';
            selectCol.disabled = true;
            selectCol.removeAttribute('name');

            rowColInput.style.display = 'flex';
            inputCol.disabled = false;
            inputCol.setAttribute('name', 'col');
            if (currentColValue) inputCol.value = currentColValue;
        }
    }

    if (selectTipe) {
        selectTipe.addEventListener('change', function () {
            const nilaiColSaatIni = selectTipe.value === 'Frame' ? inputCol.value : selectCol.value;
            sesuaikanTampilanTipe(this.value, nilaiColSaatIni);
        });
    }

    window.bukaModalTambahData = function () {
        if (!modal) return;
        judul.textContent = 'Tambah Konten Data';
        form.action = "{{ route('kontendata.store', $konten->id) }}";
        methodInput.value = 'POST';

        document.getElementById('kd_order').value = "{{ $kontendatas->count() + 1 }}";
        selectTipe.value = '';
        inputHeight.value = '';
        document.getElementById('kd_url').value = '';
        inputCol.value = '';
        selectCol.value = '1';
        document.getElementById('kd_nama').value = '';
        document.getElementById('kd_deskripsi').value = '';
        document.getElementById('kd_status').value = 'Active';

        sesuaikanTampilanTipe('');

        if (btnSimpan) {
            btnSimpan.disabled = false;
            btnSimpan.textContent = 'Simpan';
        }

        modal.classList.add('aktif');
        setTimeout(() => document.getElementById('kd_order').focus(), 180);
    };

    window.bukaModalEditData = function (btn) {
        if (!modal) return;
        judul.textContent = 'Edit Konten Data';
        let updateUrl = "{{ route('kontendata.update', ':id') }}";
        form.action = updateUrl.replace(':id', btn.dataset.id);
        methodInput.value = 'PUT';

        document.getElementById('kd_order').value = btn.dataset.order;
        selectTipe.value = btn.dataset.tipe;
        document.getElementById('kd_url').value = btn.dataset.url;
        document.getElementById('kd_nama').value = btn.dataset.nama;
        document.getElementById('kd_deskripsi').value = btn.dataset.deskripsi || '';
        document.getElementById('kd_status').value = btn.dataset.status;

        sesuaikanTampilanTipe(btn.dataset.tipe, btn.dataset.col);
        if (btn.dataset.tipe === 'Frame') {
            inputHeight.value = btn.dataset.height || '580';
        }

        if (btnSimpan) {
            btnSimpan.disabled = false;
            btnSimpan.textContent = 'Simpan';
        }

        modal.classList.add('aktif');
    };

    window.tutupModalKD = function () {
        if (modal) modal.classList.remove('aktif');
    };

    document.addEventListener('click', function (e) {
        if (modal && e.target === modal) tutupModalKD();
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && modal && modal.classList.contains('aktif')) {
            tutupModalKD();
        }
    });

    if (form && btnSimpan) {
        form.addEventListener('submit', function () {
            btnSimpan.disabled = true;
            btnSimpan.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Menyimpan...';
        });
    }

    window.salinUrl = function (url) {
        navigator.clipboard.writeText(url).then(() => {
            alert('URL endpoint berhasil disalin!');
        });
    };

    const inputCari = document.getElementById('cariKontenData');
    const selectJumlah = document.getElementById('jumlahKontenData');
    const tabel = document.getElementById('tabelKontenData');
    const info = document.getElementById('infoKontenData');

    function filterTabel() {
        const keyword = inputCari.value.toLowerCase();
        const limit = selectJumlah.value === 'all' ? 9999 : parseInt(selectJumlah.value, 10);
        const rows = Array.from(tabel.querySelectorAll('tbody tr:not(.baris-kosong)'));
        let cocokCount = 0;
        let tampilCount = 0;

        rows.forEach(tr => {
            const cocok = tr.innerText.toLowerCase().includes(keyword);
            if (cocok) {
                cocokCount++;
                if (tampilCount < limit) {
                    tr.style.display = '';
                    tampilCount++;
                } else {
                    tr.style.display = 'none';
                }
            } else {
                tr.style.display = 'none';
            }
        });

        info.textContent = tampilCount > 0
            ? `1 sd ${tampilCount} dari ${cocokCount} data`
            : '0 data ditemukan';
    }

    if (inputCari && selectJumlah) {
        inputCari.addEventListener('input', filterTabel);
        selectJumlah.addEventListener('change', filterTabel);
        filterTabel();
    }

    window.salinTabelData = function () {
        const rows = Array.from(tabel.querySelectorAll('tbody tr:not(.baris-kosong)')).filter(tr => tr.style.display !== 'none');
        if (!rows.length) return alert('Tidak ada data untuk disalin.');
        const teks = rows.map(tr => {
            const td = tr.querySelectorAll('td');
            return [td[0].innerText.trim(), td[2].innerText.trim(), td[3].innerText.replace(/\s+/g, ' ').trim(), td[4].innerText.trim(), td[5].innerText.trim(), td[6].innerText.trim(), td[7].innerText.trim(), td[8].innerText.trim()].join('\t');
        }).join('\n');
        navigator.clipboard.writeText(teks).then(() => alert('Data tabel berhasil disalin!'));
    };

    window.unduhTabelCSV = function () {
        const rows = Array.from(tabel.querySelectorAll('tbody tr:not(.baris-kosong)')).filter(tr => tr.style.display !== 'none');
        if (!rows.length) return alert('Tidak ada data untuk diunduh.');
        const header = ['No', 'Order', 'Tipe', 'URL', 'Col', 'Nama', 'Deskripsi', 'Status'];
        const csvRows = [header.join(',')];
        rows.forEach(tr => {
            const td = tr.querySelectorAll('td');
            const rowData = [td[0].innerText.trim(), td[2].innerText.trim(), td[3].innerText.replace(/\s+/g, ' ').trim(), td[4].innerText.trim(), td[5].innerText.trim(), td[6].innerText.trim(), td[7].innerText.trim(), td[8].innerText.trim()]
                .map(v => '"' + v.replace(/"/g, '""') + '"');
            csvRows.push(rowData.join(','));
        });
        const blob = new Blob(['\uFEFF' + csvRows.join('\r\n')], { type: 'text/csv;charset=utf-8;' });
        const link = document.createElement('a');
        link.href = URL.createObjectURL(blob);
        link.download = 'detail-konten-{{ \Illuminate\Support\Str::slug($namaKonten) }}.csv';
        link.click();
    };
})();
</script>

@endsection