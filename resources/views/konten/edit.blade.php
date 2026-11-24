@extends('layouts.app')

@section('title', 'Edit Konten')

@section('content')

<link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>
    .edit-konten-wrapper {
        width: 100%;
        padding: 10px 0 25px;
        color: #1e293b;
        font-family: Inter, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
        -webkit-font-smoothing: antialiased;
        -moz-osx-font-smoothing: grayscale;
    }

    /* Animasi masuk kartu dengan efek spring halus */
    .edit-konten-card {
        width: 100%;
        background: #fff;
        border: 1px solid #d4dce3;
        border-radius: 4px;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.06);
        overflow: hidden;
        animation: cardSpringEnter 0.45s cubic-bezier(0.22, 1, 0.36, 1) both;
    }

    .edit-konten-header {
        min-height: 49px;
        padding: 14px 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-bottom: 2px solid #00aeef;
    }

    .edit-konten-header h5 {
        font-size: 16px;
        font-weight: 600;
        margin: 0;
        color: #1e293b;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .edit-konten-header .title-icon {
        color: #00aeef;
        animation: iconFloat 2.4s ease-in-out infinite;
    }

    .edit-konten-close {
        color: #94a3b8;
        text-decoration: none;
        font-size: 20px;
        line-height: 1;
        padding: 4px 8px;
        border-radius: 4px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: color 0.2s ease, transform 0.25s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .edit-konten-close:hover {
        color: #ef4444;
        transform: rotate(90deg) scale(1.1);
    }

    .edit-konten-body {
        padding: 22px 26px 10px;
    }

    /* Animasi stagger bertahap untuk setiap baris input */
    .edit-konten-row {
        display: grid;
        grid-template-columns: 155px minmax(0, 1fr);
        align-items: start;
        gap: 12px;
        margin-bottom: 14px;
        opacity: 0;
        transform: translateY(12px);
        animation: fieldSlideUp 0.38s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        animation-delay: var(--delay, 0s);
    }

    .edit-konten-row label {
        padding-top: 8px;
        font-size: 12px;
        font-weight: 700;
        color: #1e293b;
        display: flex;
        align-items: center;
        transition: color 0.2s ease;
    }

    .edit-konten-row label i {
        width: 18px;
        color: #64748b;
        margin-right: 6px;
        transition: color 0.2s ease, transform 0.2s ease;
    }

    .edit-konten-row:focus-within label {
        color: #a85584;
    }

    .edit-konten-row:focus-within label i {
        color: #a85584;
        transform: scale(1.12);
    }

    .edit-konten-row input,
    .edit-konten-row select,
    .edit-konten-row textarea {
        width: 100%;
        height: 34px;
        border: 1px solid #d7dde4;
        border-radius: 4px;
        padding: 6px 11px;
        font-size: 12px;
        color: #334155;
        background: #fff;
        outline: none;
        box-sizing: border-box;
        transition: border-color 0.22s ease, box-shadow 0.22s ease, background-color 0.22s ease;
    }

    .edit-konten-row input:focus,
    .edit-konten-row select:focus,
    .edit-konten-row textarea:focus {
        border-color: #a85584;
        box-shadow: 0 0 0 3px rgba(168, 85, 132, 0.14);
    }

    .edit-konten-row textarea {
        height: 76px;
        padding: 8px 11px;
        resize: vertical;
        line-height: 1.45;
    }

    /* Animasi stagger untuk tombol footer */
    .edit-konten-footer {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        padding: 14px 26px 22px;
        border-top: 1px solid #f1f5f9;
        opacity: 0;
        transform: translateY(12px);
        animation: fieldSlideUp 0.38s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        animation-delay: 0.40s;
    }

    .btn-kembali,
    .btn-simpan {
        min-width: 78px;
        height: 34px;
        padding: 0 16px;
        border-radius: 4px;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        cursor: pointer;
        transition: background-color 0.2s ease, border-color 0.2s ease, transform 0.15s ease, box-shadow 0.2s ease;
    }

    .btn-kembali {
        background: #fff;
        border: 1px solid #d1d5db;
        color: #374151;
    }

    .btn-simpan {
        background: #6da32f;
        border: 1px solid #6da32f;
        color: #fff;
    }

    .btn-kembali:hover {
        background: #f9fafb;
        border-color: #9ca3af;
        transform: translateY(-1px);
    }

    .btn-kembali:active {
        transform: scale(0.97);
    }

    .btn-simpan:hover {
        background: #5e8f26;
        border-color: #5e8f26;
        box-shadow: 0 4px 10px rgba(109, 163, 47, 0.28);
        transform: translateY(-1px);
    }

    .btn-simpan i {
        transition: transform 0.25s ease;
    }

    .btn-simpan:hover i {
        transform: scale(1.12);
    }

    .btn-simpan:active {
        transform: scale(0.97);
    }

    .edit-error {
        color: #dc2626;
        font-size: 11px;
        margin-top: 4px;
        animation: shakeError 0.35s ease;
    }

    /* KEYFRAMES */
    @keyframes cardSpringEnter {
        0% {
            opacity: 0;
            transform: translateY(-18px) scale(0.97);
        }
        100% {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    @keyframes fieldSlideUp {
        0% {
            opacity: 0;
            transform: translateY(12px);
        }
        100% {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes iconFloat {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-3px); }
    }

    @keyframes shakeError {
        0%, 100% { transform: translateX(0); }
        20%, 60% { transform: translateX(-4px); }
        40%, 80% { transform: translateX(4px); }
    }

    @media(max-width: 600px) {
        .edit-konten-body {
            padding: 18px 14px 10px;
        }

        .edit-konten-row {
            grid-template-columns: 1fr;
            gap: 5px;
        }

        .edit-konten-row label {
            padding-top: 0;
        }

        .edit-konten-footer {
            padding: 12px 14px 18px;
        }
    }
</style>

<div class="edit-konten-wrapper">

    <div class="edit-konten-card">

        {{-- HEADER --}}
        <div class="edit-konten-header">
            <h5>
                <i class="fa-solid fa-file-pen title-icon"></i>
                Edit Konten
            </h5>

            <a href="{{ route('konten.index') }}"
               class="edit-konten-close"
               title="Tutup"
               aria-label="Tutup">&times;</a>
        </div>

        {{-- FORM EDIT --}}
        <form action="{{ route('konten.update', $konten->id) }}"
              method="POST"
              id="formEditKonten">

            @csrf
            @method('PUT')

            <div class="edit-konten-body">

                {{-- PENGGUNA --}}
                <div class="edit-konten-row" style="--delay: 0.05s;">
                    <label for="pengguna_id">
                        <i class="fa-solid fa-user-check"></i> Pengguna
                    </label>

                    <div>
                        <select id="pengguna_id" name="pengguna_id" required>
                            <option value="">Pilih Pengguna</option>

                            @foreach($penggunas as $pengguna)
                                <option value="{{ $pengguna->id }}"
                                    {{ old('pengguna_id', $konten->pengguna_id) == $pengguna->id ? 'selected' : '' }}>
                                    {{ $pengguna->pengguna }}
                                </option>
                            @endforeach
                        </select>

                        @error('pengguna_id')
                            <div class="edit-error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- KATEGORI --}}
                <div class="edit-konten-row" style="--delay: 0.10s;">
                    <label for="kategori_id">
                        <i class="fa-solid fa-folder-open"></i> Kategori
                    </label>

                    <div>
                        <select id="kategori_id" name="kategori_id" required>
                            <option value="">Pilih Kategori</option>

                            @foreach($kategoris as $kategori)
                                <option value="{{ $kategori->id }}"
                                    {{ old('kategori_id', $konten->kategori_id) == $kategori->id ? 'selected' : '' }}>
                                    {{ $kategori->nama_kategori }}
                                </option>
                            @endforeach
                        </select>

                        @error('kategori_id')
                            <div class="edit-error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- SUBKATEGORI --}}
                <div class="edit-konten-row" style="--delay: 0.15s;">
                    <label for="subkategori_id">
                        <i class="fa-solid fa-sitemap"></i> Subkategori
                    </label>

                    <div>
                        <select id="subkategori_id" name="subkategori_id" required>
                            <option value="">Pilih Subkategori</option>

                            @foreach($subkategoris as $subkategori)
                                <option value="{{ $subkategori->id }}"
                                    {{ old('subkategori_id', $konten->subkategori_id) == $subkategori->id ? 'selected' : '' }}>
                                    {{ $subkategori->nama_subkategori }}
                                </option>
                            @endforeach
                        </select>

                        @error('subkategori_id')
                            <div class="edit-error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- ORDER --}}
                <div class="edit-konten-row" style="--delay: 0.20s;">
                    <label for="order">
                        <i class="fa-solid fa-arrow-up-1-9"></i> Order
                    </label>

                    <div>
                        <input type="number"
                               id="order"
                               name="order"
                               value="{{ old('order', $konten->order) }}"
                               min="0"
                               required>

                        @error('order')
                            <div class="edit-error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- KONTEN --}}
                <div class="edit-konten-row" style="--delay: 0.25s;">
                    <label for="nama_konten">
                        <i class="fa-solid fa-file-lines"></i> Konten
                    </label>

                    <div>
                        <input type="text"
                               id="nama_konten"
                               name="nama_konten"
                               value="{{ old('nama_konten', $konten->nama_konten) }}"
                               required>

                        @error('nama_konten')
                            <div class="edit-error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- DESKRIPSI --}}
                <div class="edit-konten-row" style="--delay: 0.30s;">
                    <label for="deskripsi">
                        <i class="fa-solid fa-align-left"></i> Deskripsi
                    </label>

                    <div>
                        <textarea id="deskripsi" name="deskripsi">{{ old('deskripsi', $konten->deskripsi) }}</textarea>

                        @error('deskripsi')
                            <div class="edit-error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- STATUS --}}
                <div class="edit-konten-row" style="--delay: 0.35s;">
                    <label for="status">
                        <i class="fa-solid fa-toggle-on"></i> Status
                    </label>

                    <div>
                        <select id="status" name="status" required>

                            <option value="Active"
                                {{ old('status', $konten->status) == 'Active' ? 'selected' : '' }}>
                                Active
                            </option>

                            <option value="Inactive"
                                {{ old('status', $konten->status) == 'Inactive' ? 'selected' : '' }}>
                                Inactive
                            </option>

                        </select>

                        @error('status')
                            <div class="edit-error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

            </div>

            {{-- FOOTER --}}
            <div class="edit-konten-footer">

                <a href="{{ route('konten.index') }}"
                   class="btn-kembali">
                    Kembali
                </a>

                <button type="submit"
                        class="btn-simpan"
                        id="btnSimpanKonten">
                    <i class="fa-solid fa-floppy-disk"></i>
                    <span>Simpan</span>
                </button>

            </div>

        </form>

    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const formKonten = document.getElementById('formEditKonten');
        const btnSimpan = document.getElementById('btnSimpanKonten');

        // Animasi indikator loading saat tombol Simpan diklik
        if (formKonten && btnSimpan) {
            formKonten.addEventListener('submit', function () {
                btnSimpan.disabled = true;
                btnSimpan.style.opacity = '0.85';
                btnSimpan.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> <span>Menyimpan...</span>';
            });
        }
    });
</script>

@endsection