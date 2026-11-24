@extends('layouts.app')

@section('title', 'Edit Subkategori')

@section('content')

<link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>
    .edit-subkategori-page {
        width: 100%;
        padding: 10px 0 25px;
        font-family: Inter, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
        -webkit-font-smoothing: antialiased;
        -moz-osx-font-smoothing: grayscale;
        color: #1e293b;
    }

    /* Animasi masuk kartu dengan efek spring halus */
    .edit-subkategori-card {
        max-width: 850px;
        margin: 0 auto;
        background: #fff;
        border: 1px solid #d4dce3;
        border-radius: 4px;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.06);
        overflow: hidden;
        animation: cardSpringEnter 0.45s cubic-bezier(0.22, 1, 0.36, 1) both;
    }

    .edit-subkategori-header {
        min-height: 49px;
        padding: 14px 20px;
        border-bottom: 2px solid #00aeef;
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 16px;
        font-weight: 600;
        color: #1e293b;
    }

    .edit-subkategori-header .header-title {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .edit-subkategori-header .title-icon {
        color: #00aeef;
        animation: iconFloat 2.4s ease-in-out infinite;
    }

    .edit-subkategori-header button {
        border: none;
        background: transparent;
        color: #94a3b8;
        cursor: pointer;
        font-size: 20px;
        line-height: 1;
        padding: 4px 8px;
        border-radius: 4px;
        transition: color 0.2s ease, transform 0.25s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .edit-subkategori-header button:hover {
        color: #ef4444;
        transform: rotate(90deg) scale(1.1);
    }

    .edit-subkategori-body {
        padding: 22px 26px 10px;
    }

    /* Animasi stagger bertahap untuk setiap baris input */
    .edit-subkategori-row {
        display: grid;
        grid-template-columns: 155px minmax(0, 1fr);
        align-items: center;
        gap: 12px;
        margin-bottom: 14px;
        opacity: 0;
        transform: translateY(12px);
        animation: fieldSlideUp 0.38s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        animation-delay: var(--delay, 0s);
    }

    .edit-subkategori-row label {
        font-size: 12px;
        font-weight: 700;
        color: #1e293b;
        display: flex;
        align-items: center;
        transition: color 0.2s ease;
    }

    .edit-subkategori-row label i {
        width: 18px;
        color: #64748b;
        margin-right: 6px;
        transition: color 0.2s ease, transform 0.2s ease;
    }

    .edit-subkategori-row:focus-within label {
        color: #a85584;
    }

    .edit-subkategori-row:focus-within label i {
        color: #a85584;
        transform: scale(1.12);
    }

    .edit-subkategori-row input,
    .edit-subkategori-row select {
        width: 100%;
        height: 34px;
        box-sizing: border-box;
        padding: 6px 11px;
        border: 1px solid #d7dde4;
        border-radius: 4px;
        background: #fff;
        color: #334155;
        font-size: 12px;
        outline: none;
        transition: border-color 0.22s ease, box-shadow 0.22s ease, background-color 0.22s ease;
    }

    .edit-subkategori-row input:focus,
    .edit-subkategori-row select:focus {
        border-color: #a85584;
        box-shadow: 0 0 0 3px rgba(168, 85, 132, 0.14);
    }

    .edit-subkategori-error {
        grid-column: 2;
        color: #dc2626;
        font-size: 11px;
        margin-top: -6px;
        animation: shakeError 0.35s ease;
    }

    /* Animasi stagger untuk tombol footer */
    .edit-subkategori-footer {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        padding: 12px 26px 22px;
        opacity: 0;
        transform: translateY(12px);
        animation: fieldSlideUp 0.38s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        animation-delay: 0.32s;
    }

    .edit-subkategori-btn {
        min-width: 78px;
        height: 34px;
        padding: 0 16px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        border-radius: 4px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        transition: background-color 0.2s ease, border-color 0.2s ease, transform 0.15s ease, box-shadow 0.2s ease;
    }

    .edit-subkategori-btn i {
        transition: transform 0.25s ease;
    }

    .edit-subkategori-btn-back {
        background: #fff;
        color: #374151;
        border: 1px solid #d1d5db;
    }

    .edit-subkategori-btn-back:hover {
        background: #f9fafb;
        border-color: #9ca3af;
        transform: translateY(-1px);
    }

    .edit-subkategori-btn-back:active {
        transform: scale(0.97);
    }

    .edit-subkategori-btn-save {
        background: #6da32f;
        border: 1px solid #6da32f;
        color: #fff;
    }

    .edit-subkategori-btn-save:hover {
        background: #5e8f26;
        border-color: #5e8f26;
        box-shadow: 0 4px 10px rgba(109, 163, 47, 0.28);
        transform: translateY(-1px);
    }

    .edit-subkategori-btn-save:hover i {
        transform: scale(1.12);
    }

    .edit-subkategori-btn-save:active {
        transform: scale(0.97);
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

    @media (max-width: 600px) {
        .edit-subkategori-body {
            padding: 18px 14px 8px;
        }

        .edit-subkategori-row {
            grid-template-columns: 1fr;
            gap: 6px;
        }

        .edit-subkategori-error {
            grid-column: 1;
        }

        .edit-subkategori-footer {
            padding: 12px 14px 18px;
        }
    }
</style>

<div class="edit-subkategori-page">
    <div class="edit-subkategori-card">

        <div class="edit-subkategori-header">
            <span class="header-title">
                <i class="fa-solid fa-folder-tree title-icon"></i>
                Edit Subkategori
            </span>

            <button type="button"
                    title="Tutup"
                    aria-label="Tutup"
                    onclick="window.location.href='{{ route('subkategori.index') }}'">
                &times;
            </button>
        </div>

        <form action="{{ route('subkategori.update', $subkategori->id) }}"
              method="POST"
              id="formEditSubkategori">
            @csrf
            @method('PUT')

            <div class="edit-subkategori-body">

                {{-- Pengguna --}}
                <div class="edit-subkategori-row" style="--delay: 0.06s;">
                    <label for="pengguna">
                        <i class="fa-solid fa-user-check"></i> Pengguna
                    </label>

                    <select name="pengguna" id="pengguna" required>
                        @foreach($penggunas as $pengguna)
                            <option value="{{ $pengguna->pengguna }}"
                                {{ old('pengguna', $subkategori->pengguna) == $pengguna->pengguna ? 'selected' : '' }}>
                                {{ $pengguna->pengguna }}
                            </option>
                        @endforeach
                    </select>

                    @error('pengguna')
                        <div class="edit-subkategori-error">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Kategori --}}
                <div class="edit-subkategori-row" style="--delay: 0.11s;">
                    <label for="kategori_id">
                        <i class="fa-solid fa-folder-open"></i> Kategori
                    </label>

                    <select name="kategori_id" id="kategori_id" required>
                        @foreach($kategori as $item)
                            <option value="{{ $item->id }}"
                                {{ old('kategori_id', $subkategori->kategori_id) == $item->id ? 'selected' : '' }}>
                                {{ $item->nama_kategori }}
                            </option>
                        @endforeach
                    </select>

                    @error('kategori_id')
                        <div class="edit-subkategori-error">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Order --}}
                <div class="edit-subkategori-row" style="--delay: 0.16s;">
                    <label for="order">
                        <i class="fa-solid fa-arrow-up-1-9"></i> Order
                    </label>

                    <input type="number"
                           name="order"
                           id="order"
                           min="1"
                           value="{{ old('order', $subkategori->order) }}"
                           required>

                    @error('order')
                        <div class="edit-subkategori-error">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Subkategori --}}
                <div class="edit-subkategori-row" style="--delay: 0.21s;">
                    <label for="nama_subkategori">
                        <i class="fa-solid fa-sitemap"></i> Subkategori
                    </label>

                    <input type="text"
                           name="nama_subkategori"
                           id="nama_subkategori"
                           value="{{ old('nama_subkategori', $subkategori->nama_subkategori) }}"
                           required>

                    @error('nama_subkategori')
                        <div class="edit-subkategori-error">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Status --}}
                <div class="edit-subkategori-row" style="--delay: 0.26s;">
                    <label for="status">
                        <i class="fa-solid fa-toggle-on"></i> Status
                    </label>

                    <select name="status" id="status" required>
                        <option value="Active"
                            {{ old('status', $subkategori->status) == 'Active' ? 'selected' : '' }}>
                            Active
                        </option>

                        <option value="Inactive"
                            {{ old('status', $subkategori->status) == 'Inactive' ? 'selected' : '' }}>
                            Inactive
                        </option>
                    </select>

                    @error('status')
                        <div class="edit-subkategori-error">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <div class="edit-subkategori-footer">
                <a href="{{ route('subkategori.index') }}"
                   class="edit-subkategori-btn edit-subkategori-btn-back">
                    Kembali
                </a>

                <button type="submit"
                        class="edit-subkategori-btn edit-subkategori-btn-save"
                        id="btnSimpanSubkategori">
                    <i class="fa-solid fa-floppy-disk"></i>
                    <span>Simpan</span>
                </button>
            </div>

        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const formSubkategori = document.getElementById('formEditSubkategori');
        const btnSimpan = document.getElementById('btnSimpanSubkategori');

        // Animasi indikator loading saat tombol Simpan diklik
        if (formSubkategori && btnSimpan) {
            formSubkategori.addEventListener('submit', function () {
                btnSimpan.disabled = true;
                btnSimpan.style.opacity = '0.85';
                btnSimpan.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> <span>Menyimpan...</span>';
            });
        }
    });
</script>

@endsection