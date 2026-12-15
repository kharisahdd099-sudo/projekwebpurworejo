@extends('layouts.app')

@section('title', 'Subkategori')

@section('content')

@php
    $role = strtolower(trim((string) (auth()->user()->role ?? session('role', 'pegawai'))));
    $isAdmin = $role === 'admin';
@endphp

<div class="subkategori-page">

    {{-- Header Halaman --}}
    <div class="content-header">
        <div>
            @if(isset($selectedKategori))
                <h1>
                    {{ $selectedKategori->aplikasi ? $selectedKategori->aplikasi . ' — ' : '' }}{{ $selectedKategori->nama_kategori }}
                </h1>
                <div class="breadcrumb" style="font-size: 14px; font-weight: 600; color: #334155;">
                    — Subkategori
                </div>
            @else
                <h1>Subkategori</h1>
                <div class="breadcrumb">Halo &nbsp; / &nbsp; Subkategori</div>
            @endif
        </div>

        <div class="user-name">
            <strong>{{ auth()->user()->username ?? 'Pengguna' }}</strong>
        </div>
    </div>

    {{-- Notifikasi --}}
    @if (session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert-error">
            <ul style="margin:0; padding-left:18px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="subkategori-card">

        {{-- Header Card & Tombol Tambah --}}
        <div class="card-header">
            <div class="card-title">
                <i class="fa-solid fa-list-check"></i>
                <span>Subkategori</span>
            </div>

            @if ($isAdmin)
                <div class="custom-tooltip-wrapper" data-tooltip="Tambah Subkategori">
                    <button
                        type="button"
                        class="btn-tambah"
                        onclick="bukaModalSubkategori()">
                        <i class="fa-solid fa-plus"></i>&nbsp; Tambah
                    </button>
                </div>
            @endif
        </div>

        {{-- =========================================
             MODAL TAMBAH SUBKATEGORI (SESUAI PENGGUNA)
        ========================================= --}}
        @if ($isAdmin)
            <div
                id="modalTambahSubkategori"
                class="modal-subkategori"
                aria-hidden="true">

                <div
                    class="modal-subkategori-content"
                    role="dialog"
                    aria-modal="true"
                    aria-labelledby="judulModalSubkategori">

                    {{-- Header Modal --}}
                    <div class="modal-subkategori-header">
                        <h3 id="judulModalSubkategori">Tambah Subkategori</h3>

                        <button
                            type="button"
                            class="btn-tutup-modal"
                            onclick="tutupModalSubkategori()"
                            aria-label="Tutup modal">
                            &times;
                        </button>
                    </div>

                    <form action="{{ route('subkategori.store') }}" method="POST">
                        @csrf

                        <div class="modal-subkategori-body">

                            {{-- Pengguna --}}
                            <div class="form-subkategori anim-field" style="--delay: 0.06s;">
                                <label for="pengguna_sub">Pengguna</label>
                                <div class="modal-input-wrap">
                                    @php
                                        $defaultPenggunaSub = old('pengguna', isset($selectedKategori) ? $selectedKategori->aplikasi : '');
                                    @endphp
                                    <select id="pengguna_sub" name="pengguna" required>
                                        <option value="">Silakan Pilih</option>
                                        <option value="Kepala Daerah" {{ $defaultPenggunaSub == 'Kepala Daerah' ? 'selected' : '' }}>Kepala Daerah</option>
                                        <option value="Setwan Dashboard" {{ $defaultPenggunaSub == 'Setwan Dashboard' ? 'selected' : '' }}>Setwan Dashboard</option>
                                        <option value="Dashboard" {{ $defaultPenggunaSub == 'Dashboard' ? 'selected' : '' }}>Dashboard</option>
                                        <option value="Promotor" {{ $defaultPenggunaSub == 'Promotor' ? 'selected' : '' }}>Promotor</option>
                                    </select>
                                </div>
                            </div>

                            {{-- Kategori --}}
                            <div class="form-subkategori anim-field" style="--delay: 0.11s;">
                                <label for="kategori_id">Kategori</label>
                                <div class="modal-input-wrap">
                                    @php
                                        $defaultKategoriId = old('kategori_id', isset($selectedKategori) ? $selectedKategori->id : '');
                                    @endphp
                                    <select id="kategori_id" name="kategori_id" required>
                                        <option value="">Silakan Pilih</option>
                                        @foreach (\App\Models\Kategori::orderBy('nama_kategori')->get() as $kategori)
                                            <option
                                                value="{{ $kategori->id }}"
                                                {{ $defaultKategoriId == $kategori->id ? 'selected' : '' }}>
                                                {{ $kategori->nama_kategori }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            {{-- Order --}}
                            <div class="form-subkategori anim-field" style="--delay: 0.16s;">
                                <label for="order_sub">Order</label>
                                <div class="modal-input-wrap">
                                    <input
                                        type="number"
                                        id="order_sub"
                                        name="order"
                                        value="{{ old('order', 1) }}"
                                        min="1"
                                        required>
                                </div>
                            </div>

                            {{-- Subkategori --}}
                            <div class="form-subkategori anim-field" style="--delay: 0.21s;">
                                <label for="nama_subkategori">Subkategori</label>
                                <div class="modal-input-wrap">
                                    <input
                                        type="text"
                                        id="nama_subkategori"
                                        name="nama_subkategori"
                                        value="{{ old('nama_subkategori') }}"
                                        maxlength="255"
                                        required>
                                </div>
                            </div>

                            {{-- Status --}}
                            <div class="form-subkategori anim-field" style="--delay: 0.26s;">
                                <label for="status_sub">Status</label>
                                <div class="modal-input-wrap">
                                    <select id="status_sub" name="status" required>
                                        <option value="Active" {{ old('status', 'Active') == 'Active' ? 'selected' : '' }}>Active</option>
                                        <option value="Inactive" {{ old('status') == 'Inactive' ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                </div>
                            </div>

                        </div>

                        {{-- Footer Modal --}}
                        <div class="modal-subkategori-footer anim-field" style="--delay: 0.30s;">
                            <button
                                type="button"
                                class="btn-kembali-sub"
                                onclick="tutupModalSubkategori()">
                                Kembali
                            </button>

                            <button type="submit" class="btn-simpan-sub">
                                Simpan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @endif

        {{-- Toolbar Copy, CSV, Preview & Filter Search --}}
        <div class="subkategori-control">
            <div class="toolbar-left">
                <div class="custom-tooltip-wrapper" data-tooltip="Salin Data Tabel">
                    <button type="button" class="btn-tool btn-copy" onclick="copyTable()">
                        <i class="fa-solid fa-copy"></i> Copy
                    </button>
                </div>

                <div class="custom-tooltip-wrapper" data-tooltip="Unduh Format CSV">
                    <button type="button" class="btn-tool btn-csv" onclick="downloadCSV()">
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
                    id="searchSubkategori"
                    placeholder="Cari subkategori..."
                    aria-label="Cari subkategori">

                {{-- DROPDOWN JUMLAH DATA (10, 20, 50, 100, Semua) --}}
                <select id="showSelect" aria-label="Jumlah data per halaman">
                    <option value="10" selected>10</option>
                    <option value="20">20</option>
                    <option value="50">50</option>
                    <option value="100">100</option>
                    <option value="all">Semua</option>
                </select>
            </div>
        </div>

        {{-- Tabel Subkategori --}}
        <div class="table-wrapper">
            <table class="subkategori-table" id="tabelSubkategori">
                <thead>
                    <tr>
                        <th class="kolom-no">No</th>
                        <th class="kolom-aksi">Aksi</th>
                        <th>Pengguna</th>
                        <th>Kategori</th>
                        <th>Order</th>
                        <th>Subkategori</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody id="isiSubkategori">
                    @forelse ($subkategoris as $item)
                        <tr>
                            <td class="kolom-no">{{ $loop->iteration }}</td>

                            <td class="kolom-aksi">
                                <div class="aksi">
                                    {{-- KONTEN --}}
                                    <div class="custom-tooltip-wrapper" data-tooltip="Konten">
                                        <a
                                            href="{{ route('konten.show', $item->id) }}"
                                            class="btn-aksi btn-detail"
                                            aria-label="Konten">
                                            <i class="fa-solid fa-list-ul"></i>
                                        </a>
                                    </div>

                                    @if ($isAdmin)
                                        {{-- EDIT --}}
                                        <div class="custom-tooltip-wrapper" data-tooltip="Edit">
                                            <a
                                                href="{{ url('/subkategori/'.$item->id.'/edit') }}"
                                                class="btn-aksi btn-edit"
                                                aria-label="Edit">
                                                <i class="fa-solid fa-pen"></i>
                                            </a>
                                        </div>

                                        {{-- HAPUS --}}
                                        <div class="custom-tooltip-wrapper" data-tooltip="Hapus">
                                            <form
                                                action="{{ url('/subkategori/'.$item->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                                @csrf
                                                @method('DELETE')

                                                <button
                                                    type="submit"
                                                    class="btn-aksi btn-hapus"
                                                    aria-label="Hapus">
                                                    <i class="fa-solid fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    @endif
                                </div>
                            </td>

                            <td>{{ $item->pengguna ?? '-' }}</td>
                            <td>{{ $item->kategori->nama_kategori ?? '-' }}</td>
                            <td>{{ $item->order ?? '-' }}</td>
                            <td>{{ $item->nama_subkategori ?? '-' }}</td>

                            <td>
                                <span class="{{ in_array(strtolower($item->status ?? ''), ['active', 'aktif']) ? 'status-aktif' : 'status-nonaktif' }}">
                                    {{ $item->status ?? 'Active' }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr class="baris-kosong">
                            <td colspan="7" class="pesan-kosong">
                                Belum ada data subkategori.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Footer dan Pagination --}}
        <div class="subkategori-footer">
            <span id="infoData">Memuat data...</span>

            <div class="pagination" id="paginationWrapper">
                <button id="sebelumnya" type="button">Prev</button>
                <button id="halamanAktif" type="button" disabled>1</button>
                <button id="berikutnya" type="button">Next</button>
            </div>
        </div>

    </div>
</div>

<style>
body, table, input, select, button, div, span, h1, h3 {
    font-family: Inter, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif !important;
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
}

.subkategori-page {
    width: 100%;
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

.subkategori-card {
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

.btn-tambah {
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
    cursor: pointer;
    box-shadow: 0 3px 0 #00658c;
    transition: transform 0.15s ease;
}

.btn-tambah i {
    font-size: 11px;
}

.btn-tambah:hover {
    transform: translateY(-1px);
}

.btn-tambah:active {
    transform: translateY(2px);
    box-shadow: 0 1px 0 #00658c;
}

.subkategori-control {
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

.table-wrapper {
    width: 100%;
    overflow-x: auto;
}

.subkategori-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 12px !important;
}

.subkategori-table th {
    font-size: 12px !important;
    font-weight: 700 !important;
    color: #1e293b !important;
    padding: 11px 12px !important;
    background-color: #f8fafc !important;
    border: 1px solid #e2e8f0 !important;
    text-align: left;
    white-space: nowrap;
}

.subkategori-table td {
    font-size: 12px !important;
    font-weight: 400 !important;
    color: #334155 !important;
    padding: 10px 12px !important;
    line-height: 1.4 !important;
    border: 1px solid #e2e8f0 !important;
    vertical-align: middle;
}

.subkategori-table tbody tr:hover {
    background-color: #f8fafc !important;
}

.subkategori-table td.kolom-no {
    font-size: 12px !important;
    color: #1e293b !important;
    font-weight: 500 !important;
    width: 45px;
}

.subkategori-table td.kolom-aksi {
    white-space: nowrap;
    width: 110px;
    text-align: center;
    overflow: visible !important;
}

.pesan-kosong {
    text-align: center;
    padding: 20px !important;
    color: #64748b !important;
    font-size: 13px !important;
    font-weight: 500 !important;
}

.aksi {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 4px;
}

.aksi form {
    margin: 0;
    padding: 0;
    display: inline-flex;
}

.btn-aksi {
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

.btn-aksi i {
    font-size: 11px !important;
    line-height: 1;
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

.btn-aksi:hover {
    transform: translateY(-1px);
}

.btn-aksi:active {
    transform: translateY(2px);
    box-shadow: 0 1px 0 rgba(0, 0, 0, 0.2) !important;
}

.status-aktif,
.status-nonaktif {
    display: inline-block;
    padding: 3px 10px !important;
    border-radius: 4px !important;
    font-size: 12px !important;
    font-weight: 600 !important;
    line-height: 1.2;
}

.status-aktif {
    background-color: #dcfce7 !important;
    color: #166534 !important;
}

.status-nonaktif {
    background-color: #fee2e2 !important;
    color: #991b1b !important;
}

.alert-success {
    padding: 10px 16px;
    margin-bottom: 14px;
    border-radius: 5px;
    font-size: 12px !important;
    color: #166534;
    background: #dcfce7;
    border: 1px solid #bbf7d0;
}

.alert-error {
    padding: 10px 16px;
    margin-bottom: 14px;
    border-radius: 5px;
    font-size: 12px !important;
    color: #991b1b;
    background: #fee2e2;
    border: 1px solid #fca5a5;
}

.subkategori-footer {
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
    gap: 6px;
    font-size: 12px !important;
}

.pagination button {
    padding: 5px 12px;
    border: 1px solid #d1d5db;
    border-radius: 4px;
    background: #ffffff;
    color: #374151;
    font-size: 12px !important;
    cursor: pointer;
}

.pagination button:hover:not(:disabled) {
    background: #f3f4f6;
    border-color: #9ca3af;
}

.pagination button:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}

#halamanAktif {
    background: #7c3aed !important;
    color: #ffffff !important;
    border-color: #7c3aed !important;
    font-weight: 600;
}

.modal-subkategori {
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

.modal-subkategori.show {
    background: rgba(51, 65, 85, 0.72) !important;
    backdrop-filter: blur(2px);
    pointer-events: auto;
}

.modal-subkategori-content {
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

.modal-subkategori.show .modal-subkategori-content {
    transform: translateY(0) scale(1);
    opacity: 1;
}

.modal-subkategori .anim-field {
    opacity: 0;
    transform: translateY(10px);
    transition:
        opacity 0.32s ease var(--delay, 0s),
        transform 0.32s cubic-bezier(0.22, 1, 0.36, 1) var(--delay, 0s);
}

.modal-subkategori.show .anim-field {
    opacity: 1;
    transform: translateY(0);
}

.modal-subkategori-header {
    display: flex;
    justify-content: space-between;
    align-items: center;

    padding: 18px 26px;
    border-bottom: 2px solid #00aeef;
}

.modal-subkategori-header h3 {
    margin: 0;
    font-size: 18px !important;
    font-weight: 500 !important;
    color: #1e293b !important;
    letter-spacing: -0.01em;
}

.btn-tutup-modal {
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

.btn-tutup-modal:hover {
    color: #ef4444;
    transform: rotate(90deg);
}

.modal-subkategori-body {
    padding: 26px 32px 10px 32px;
}

.form-subkategori {
    display: flex;
    align-items: center;
    margin-bottom: 16px;
}

.form-subkategori label {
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

.modal-subkategori-footer {
    display: flex;
    justify-content: flex-end;
    align-items: center;
    gap: 10px;

    padding: 14px 32px 26px 32px;
}

.btn-kembali-sub {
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

.btn-kembali-sub:hover {
    background: #f9fafb;
    border-color: #9ca3af;
}

.btn-kembali-sub:active {
    transform: scale(0.97);
}

.btn-simpan-sub {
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

.btn-simpan-sub:hover {
    background: #5e8f26;
    box-shadow: 0 3px 8px rgba(109, 163, 47, 0.3);
}

.btn-simpan-sub:active {
    transform: scale(0.97);
}

@media (max-width: 640px) {
    .subkategori-control {
        align-items: stretch;
    }

    .toolbar-right {
        width: 100%;
    }

    .toolbar-right input {
        flex: 1;
        min-width: 0;
    }

    .modal-subkategori-header {
        padding: 14px 18px;
    }

    .modal-subkategori-body {
        padding: 18px 18px 6px 18px;
    }

    .form-subkategori {
        flex-direction: column;
        align-items: flex-start;
        gap: 6px;
    }

    .form-subkategori label {
        width: 100%;
    }

    .modal-input-wrap {
        width: 100%;
    }

    .modal-subkategori-footer {
        padding: 12px 18px 20px 18px;
    }
}

@media print {
    .subkategori-control,
    .btn-tambah,
    .pagination,
    .subkategori-table th.kolom-aksi,
    .subkategori-table td.kolom-aksi,
    .modal-subkategori,
    .content-header .user-name {
        display: none !important;
    }

    .subkategori-card {
        box-shadow: none !important;
        border: none !important;
    }
}
</style>

<script>
(function () {
    'use strict';

    const modal = document.getElementById('modalTambahSubkategori');

    if (modal && modal.parentElement !== document.body) {
        document.body.appendChild(modal);
    }

    window.bukaModalSubkategori = function () {
        if (!modal) return;

        modal.classList.add('show');
        modal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';

        const inputPertama = modal.querySelector('select');
        setTimeout(function () {
            if (inputPertama) inputPertama.focus();
        }, 180);
    };

    window.tutupModalSubkategori = function () {
        if (!modal) return;

        modal.classList.remove('show');
        modal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
    };

    document.addEventListener('click', function (event) {
        if (modal && event.target === modal) {
            window.tutupModalSubkategori();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && modal && modal.classList.contains('show')) {
            window.tutupModalSubkategori();
        }
    });

    window.copyTable = async function () {
        const tabel = document.getElementById('tabelSubkategori');
        if (!tabel) return;

        const rows = Array.from(tabel.querySelectorAll('tr')).filter(function (row) {
            return row.style.display !== 'none' && !row.classList.contains('baris-kosong');
        });

        if (rows.length <= 1) {
            alert('Tidak ada data untuk disalin.');
            return;
        }

        const text = rows.map(function (row) {
            return Array.from(row.querySelectorAll('th, td'))
                .filter(function (cell) { return cell.cellIndex !== 1; })
                .map(function (cell) { return cell.innerText.trim(); })
                .join('\t');
        }).join('\n');

        try {
            await navigator.clipboard.writeText(text);
            alert('Data subkategori berhasil disalin.');
        } catch (error) {
            alert('Gagal menyalin data.');
        }
    };

    window.downloadCSV = function () {
        const tabel = document.getElementById('tabelSubkategori');
        if (!tabel) return;

        const rows = Array.from(tabel.querySelectorAll('tr')).filter(function (row) {
            return row.style.display !== 'none' && !row.classList.contains('baris-kosong');
        });

        if (rows.length <= 1) {
            alert('Tidak ada data untuk diunduh.');
            return;
        }

        const csv = rows.map(function (row) {
            return Array.from(row.querySelectorAll('th, td'))
                .filter(function (cell) { return cell.cellIndex !== 1; })
                .map(function (cell) { return '"' + cell.innerText.trim().replace(/"/g, '""') + '"'; })
                .join(',');
        }).join('\r\n');

        const blob = new Blob(['\uFEFF' + csv], { type: 'text/csv;charset=utf-8;' });
        const url = URL.createObjectURL(blob);
        const link = document.createElement('a');

        link.href = url;
        link.download = 'data-subkategori.csv';

        document.body.appendChild(link);
        link.click();
        link.remove();
    };

    document.addEventListener('DOMContentLoaded', function () {
        const tabel = document.getElementById('tabelSubkategori');
        const pencarian = document.getElementById('searchSubkategori');
        const jumlah = document.getElementById('showSelect');
        const info = document.getElementById('infoData');
        const paginationWrapper = document.getElementById('paginationWrapper');
        const nomorHalaman = document.getElementById('halamanAktif');
        const sebelumnya = document.getElementById('sebelumnya');
        const berikutnya = document.getElementById('berikutnya');

        if (!tabel || !pencarian || !jumlah) return;

        const semuaBaris = Array.from(tabel.querySelectorAll('tbody tr'));
        const barisData = semuaBaris.filter(function (tr) {
            return tr.querySelectorAll('td').length === 7 &&
                   !tr.classList.contains('baris-kosong');
        });

        const barisKosong = semuaBaris.find(function (tr) {
            return tr.classList.contains('baris-kosong');
        });

        let halaman = 1;
        let hasilPencarian = barisData.slice();

        function getPerHalaman() {
            if (jumlah.value === 'all') {
                return Math.max(1, hasilPencarian.length);
            }
            return Math.max(1, Number(jumlah.value) || 10);
        }

        function tampilkanData() {
            const isAll = jumlah.value === 'all';
            const perHalaman = getPerHalaman();
            const totalHalaman = isAll ? 1 : Math.max(1, Math.ceil(hasilPencarian.length / perHalaman));

            if (halaman > totalHalaman) halaman = totalHalaman;

            semuaBaris.forEach(function (tr) {
                tr.style.display = 'none';
            });

            if (hasilPencarian.length === 0) {
                if (barisKosong) {
                    barisKosong.style.display = '';
                    const sel = barisKosong.querySelector('td');
                    if (sel) {
                        sel.textContent = barisData.length === 0
                            ? 'Belum ada data subkategori.'
                            : 'Tidak ada data ditemukan.';
                    }
                }
                info.textContent = 'Menampilkan 0 dari 0 data';
                if (paginationWrapper) paginationWrapper.style.display = 'none';
            } else {
                if (barisKosong) barisKosong.style.display = 'none';
                if (paginationWrapper) paginationWrapper.style.display = isAll ? 'none' : 'flex';

                const mulai = isAll ? 0 : (halaman - 1) * perHalaman;
                const akhir = isAll ? hasilPencarian.length : Math.min(mulai + perHalaman, hasilPencarian.length);

                hasilPencarian.forEach(function (tr, index) {
                    if (index >= mulai && index < akhir) {
                        tr.style.display = '';
                        tr.cells[0].textContent = index + 1;
                    }
                });

                info.textContent = 'Menampilkan ' + (mulai + 1) +
                    ' sampai ' + akhir + ' dari ' + hasilPencarian.length + ' data';
            }

            nomorHalaman.textContent = halaman;
            sebelumnya.disabled = halaman <= 1;
            berikutnya.disabled = halaman >= totalHalaman;
        }

        function cariData() {
            const kata = pencarian.value.trim().toLowerCase();
            hasilPencarian = barisData.filter(function (tr) {
                return tr.innerText.toLowerCase().includes(kata);
            });
            halaman = 1;
            tampilkanData();
        }

        pencarian.addEventListener('input', cariData);

        jumlah.addEventListener('change', function () {
            halaman = 1;
            tampilkanData();
        });

        sebelumnya.addEventListener('click', function () {
            if (halaman > 1) {
                halaman--;
                tampilkanData();
            }
        });

        berikutnya.addEventListener('click', function () {
            const isAll = jumlah.value === 'all';
            const perHalaman = getPerHalaman();
            const totalHalaman = isAll ? 1 : Math.ceil(hasilPencarian.length / perHalaman);
            if (halaman < totalHalaman) {
                halaman++;
                tampilkanData();
            }
        });

        tampilkanData();
    });
})();
</script>

@endsection