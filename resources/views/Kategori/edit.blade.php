@extends('layouts.app')

@section('title', 'Edit Kategori - Purworejo Smart City')

@section('content')

<link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>
    .edit-kategori-wrapper {
        width: 100%;
        min-height: 300px;
        padding: 10px 0 25px;
        color: #1e293b;
        font-family: Inter, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
        -webkit-font-smoothing: antialiased;
        -moz-osx-font-smoothing: grayscale;
    }

    /* Animasi masuk kartu dengan efek spring halus */
    .edit-kategori-card {
        width: 100%;
        background: #fff;
        border: 1px solid #d4dce3;
        border-radius: 4px;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.06);
        overflow: hidden;
        animation: cardSpringEnter 0.45s cubic-bezier(0.22, 1, 0.36, 1) both;
    }

    .edit-kategori-header {
        min-height: 49px;
        padding: 14px 20px;
        border-bottom: 2px solid #00aeef;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .edit-kategori-header h2 {
        margin: 0;
        color: #1e293b;
        font-size: 16px;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .edit-kategori-header .title-icon {
        color: #00aeef;
        animation: iconFloat 2.4s ease-in-out infinite;
    }

    .edit-kategori-close {
        color: #94a3b8;
        text-decoration: none;
        font-size: 18px;
        line-height: 1;
        padding: 4px 8px;
        border-radius: 4px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: color 0.2s ease, transform 0.25s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .edit-kategori-close:hover {
        color: #ef4444;
        transform: rotate(90deg) scale(1.1);
    }

    .edit-kategori-body {
        padding: 22px 26px 20px;
    }

    /* Animasi stagger bertahap untuk setiap baris input */
    .edit-kategori-row {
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

    .edit-kategori-row.row-top {
        align-items: flex-start;
    }

    .edit-kategori-row.row-top label {
        padding-top: 8px;
    }

    .edit-kategori-row label {
        color: #1e293b;
        font-size: 12px;
        font-weight: 700;
        display: flex;
        align-items: center;
        transition: color 0.2s ease;
    }

    .edit-kategori-row label i {
        width: 18px;
        color: #64748b;
        margin-right: 6px;
        transition: color 0.2s ease, transform 0.2s ease;
    }

    .edit-kategori-row:focus-within label {
        color: #a85584;
    }

    .edit-kategori-row:focus-within label i {
        color: #a85584;
        transform: scale(1.12);
    }

    .edit-kategori-row input,
    .edit-kategori-row select {
        width: 100%;
        height: 34px;
        padding: 6px 11px;
        background: #fff;
        border: 1px solid #d7dde4;
        border-radius: 4px;
        color: #334155;
        font-size: 12px;
        box-sizing: border-box;
        outline: none;
        transition: border-color 0.22s ease, box-shadow 0.22s ease, background-color 0.22s ease;
    }

    .edit-kategori-row input:focus,
    .edit-kategori-row select:focus {
        border-color: #a85584;
        box-shadow: 0 0 0 3px rgba(168, 85, 132, 0.14);
    }

    .edit-kategori-row input[type="file"] {
        height: 34px;
        padding: 4px 8px;
        font-size: 12px;
        cursor: pointer;
    }

    .edit-kategori-row input[type="file"]::file-selector-button {
        font-size: 11px;
        font-weight: 500;
        padding: 3px 10px;
        margin-right: 8px;
        border: 1px solid #cbd5e1;
        border-radius: 3px;
        background: #f8fafc;
        color: #334155;
        cursor: pointer;
        transition: background-color 0.2s ease, border-color 0.2s ease;
    }

    .edit-kategori-row input[type="file"]::file-selector-button:hover {
        background: #e2e8f0;
        border-color: #94a3b8;
    }

    .edit-kategori-preview {
        margin-top: 8px;
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 8px 10px;
        background: #f8fafc;
        border: 1px dashed #cbd5e1;
        border-radius: 4px;
        transition: transform 0.2s ease, border-color 0.2s ease;
    }

    .edit-kategori-preview:hover {
        border-color: #00aeef;
    }

    .edit-kategori-preview img {
        width: 40px;
        height: 40px;
        object-fit: contain;
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 4px;
        padding: 3px;
        transition: transform 0.25s ease;
    }

    .edit-kategori-preview:hover img {
        transform: scale(1.08);
    }

    .edit-kategori-preview-info {
        font-size: 11px;
        color: #64748b;
        line-height: 1.4;
    }

    /* Animasi stagger untuk tombol footer */
    .edit-kategori-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 26px;
        opacity: 0;
        transform: translateY(12px);
        animation: fieldSlideUp 0.38s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        animation-delay: 0.32s;
    }

    .edit-kategori-btn {
        min-width: 78px;
        height: 34px;
        padding: 0 16px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        border: 1px solid #d1d5db;
        border-radius: 4px;
        text-decoration: none;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: background-color 0.2s ease, border-color 0.2s ease, transform 0.15s ease, box-shadow 0.2s ease;
    }

    .edit-kategori-btn i {
        transition: transform 0.25s ease;
    }

    .edit-kategori-btn-back {
        background: #fff;
        color: #374151;
    }

    .edit-kategori-btn-back:hover {
        background: #f9fafb;
        border-color: #9ca3af;
        transform: translateY(-1px);
    }

    .edit-kategori-btn-back:active {
        transform: scale(0.97);
    }

    .edit-kategori-btn-save {
        background: #6da32f;
        border-color: #6da32f;
        color: #fff;
    }

    .edit-kategori-btn-save:hover {
        background: #5e8f26;
        border-color: #5e8f26;
        box-shadow: 0 4px 10px rgba(109, 163, 47, 0.28);
        transform: translateY(-1px);
    }

    .edit-kategori-btn-save:hover i {
        transform: scale(1.12);
    }

    .edit-kategori-btn-save:active {
        transform: scale(0.97);
    }

    .edit-kategori-alert-error {
        padding: 11px 14px;
        margin-bottom: 18px;
        background: #fef2f2;
        color: #b91c1c;
        border: 1px solid #fecaca;
        font-size: 12px;
        border-radius: 4px;
        animation: shakeError 0.4s ease;
    }

    .edit-kategori-error {
        grid-column: 2;
        color: #dc2626;
        font-size: 11px;
        margin-top: 3px;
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

    @media (max-width: 600px) {
        .edit-kategori-row {
            grid-template-columns: 1fr;
            gap: 6px;
            margin-bottom: 14px;
        }

        .edit-kategori-row.row-top label {
            padding-top: 0;
        }

        .edit-kategori-body {
            padding: 18px 14px;
        }

        .edit-kategori-error {
            grid-column: 1;
        }
    }
</style>

<div class="edit-kategori-wrapper">
    <div class="edit-kategori-card">

        <div class="edit-kategori-header">
            <h2>
                <i class="fa-solid fa-pen-to-square title-icon"></i>
                Edit Kategori
            </h2>
            <a href="{{ route('kategori.index') }}"
               class="edit-kategori-close"
               title="Tutup"
               aria-label="Tutup">
                <i class="fa-solid fa-xmark"></i>
            </a>
        </div>

        <div class="edit-kategori-body">

            @if ($errors->any())
                <div class="edit-kategori-alert-error">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <strong>Periksa kembali data yang kamu masukkan:</strong>
                    <ul style="margin:6px 0 0 20px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('kategori.update', $kategori->id) }}"
                  method="POST"
                  enctype="multipart/form-data"
                  id="formEditKategori">
                @csrf
                @method('PUT')

                {{-- Pengguna --}}
                <div class="edit-kategori-row" style="--delay: 0.06s;">
                    <label for="aplikasi">
                        <i class="fa-solid fa-user-check"></i> Pengguna
                    </label>
                    <select id="aplikasi" name="aplikasi">
                        <option value="">-- Pilih Pengguna --</option>
                        <option value="Kepala daerah"
                            {{ old('aplikasi', $kategori->aplikasi) == 'Kepala daerah' ? 'selected' : '' }}>
                            Kepala daerah
                        </option>
                        <option value="Setwan Dashboard"
                            {{ old('aplikasi', $kategori->aplikasi) == 'Setwan Dashboard' ? 'selected' : '' }}>
                            Setwan Dashboard
                        </option>
                        <option value="Dashboard"
                            {{ old('aplikasi', $kategori->aplikasi) == 'Dashboard' ? 'selected' : '' }}>
                            Dashboard
                        </option>
                        <option value="Promotor"
                            {{ old('aplikasi', $kategori->aplikasi) == 'Promotor' ? 'selected' : '' }}>
                            Promotor
                        </option>
                    </select>
                </div>

                {{-- Order --}}
                <div class="edit-kategori-row" style="--delay: 0.11s;">
                    <label for="order">
                        <i class="fa-solid fa-arrow-up-1-9"></i> Order
                    </label>
                    <input type="number"
                           id="order"
                           name="order"
                           min="1"
                           value="{{ old('order', $kategori->order ?? 1) }}">
                </div>

                {{-- Kategori --}}
                <div class="edit-kategori-row" style="--delay: 0.16s;">
                    <label for="nama_kategori">
                        <i class="fa-solid fa-folder-open"></i> Kategori
                    </label>
                    <input type="text"
                           id="nama_kategori"
                           name="nama_kategori"
                           value="{{ old('nama_kategori', $kategori->nama_kategori) }}"
                           required>
                </div>

                {{-- Icon --}}
                <div class="edit-kategori-row row-top" style="--delay: 0.21s;">
                    <label for="icon">
                        <i class="fa-solid fa-image"></i> Icon
                    </label>
                    <div>
                        <input type="file"
                               id="icon"
                               name="icon"
                               accept="image/png,image/jpeg,image/webp">

                        <div class="edit-kategori-preview"
                             id="previewWrapper"
                             style="{{ $kategori->icon ? '' : 'display:none;' }}">
                            <img id="previewIconImg"
                                 src="{{ $kategori->icon ? asset('storage/' . $kategori->icon) : '' }}"
                                 alt="Icon kategori">
                            <div class="edit-kategori-preview-info" id="previewIconText">
                                Icon saat ini. Pilih gambar baru jika ingin menggantinya.
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Status --}}
                <div class="edit-kategori-row" style="--delay: 0.26s;">
                    <label for="status">
                        <i class="fa-solid fa-toggle-on"></i> Status
                    </label>
                    <select id="status" name="status" required>
                        <option value="Active"
                            {{ old('status', $kategori->status) == 'Active' ? 'selected' : '' }}>
                            Active
                        </option>
                        <option value="Inactive"
                            {{ old('status', $kategori->status) == 'Inactive' ? 'selected' : '' }}>
                            Inactive
                        </option>
                    </select>
                </div>

                <div class="edit-kategori-actions">
                    <a href="{{ route('kategori.index') }}"
                       class="edit-kategori-btn edit-kategori-btn-back">
                        Kembali
                    </a>

                    <button type="submit"
                            class="edit-kategori-btn edit-kategori-btn-save"
                            id="btnSimpanKategori">
                        <i class="fa-solid fa-floppy-disk"></i>
                        <span>Simpan</span>
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const iconInput = document.getElementById('icon');
        const previewWrapper = document.getElementById('previewWrapper');
        const previewImg = document.getElementById('previewIconImg');
        const previewText = document.getElementById('previewIconText');
        const formKategori = document.getElementById('formEditKategori');
        const btnSimpan = document.getElementById('btnSimpanKategori');

        // Pratinjau langsung ketika memilih file gambar baru
        if (iconInput && previewWrapper && previewImg) {
            iconInput.addEventListener('change', function (event) {
                const file = event.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function (e) {
                        previewImg.src = e.target.result;
                        previewWrapper.style.display = 'flex';
                        if (previewText) {
                            previewText.textContent = 'Pratinjau icon baru: ' + file.name;
                        }
                    };
                    reader.readAsDataURL(file);
                }
            });
        }

        // Animasi indikator loading saat tombol Simpan diklik
        if (formKategori && btnSimpan) {
            formKategori.addEventListener('submit', function () {
                btnSimpan.disabled = true;
                btnSimpan.style.opacity = '0.85';
                btnSimpan.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> <span>Menyimpan...</span>';
            });
        }
    });
</script>

@endsection