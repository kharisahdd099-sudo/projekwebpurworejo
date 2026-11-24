@extends('layouts.app')

@section('title', 'Edit Menu Promotor')

@section('content')

<link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>
    .edit-promotor-page {
        font-family: Inter, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
        -webkit-font-smoothing: antialiased;
        -moz-osx-font-smoothing: grayscale;
        color: #1e293b;
        width: 100%;
        padding: 10px 0 25px;
    }

    /* Animasi masuk kartu dengan efek spring halus */
    .edit-promotor-modal {
        width: 100%;
        background: #fff;
        border: 1px solid #d4dce3;
        border-radius: 4px;
        overflow: hidden;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.06);
        animation: cardSpringEnter 0.45s cubic-bezier(0.22, 1, 0.36, 1) both;
    }

    .edit-promotor-header {
        min-height: 49px;
        padding: 14px 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-bottom: 2px solid #00aeef;
        box-sizing: border-box;
    }

    .edit-promotor-header h3 {
        margin: 0;
        font-size: 16px;
        font-weight: 600;
        color: #1e293b;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .edit-promotor-header .title-icon {
        color: #00aeef;
        animation: iconFloat 2.4s ease-in-out infinite;
    }

    .edit-promotor-close {
        font-size: 20px;
        color: #94a3b8;
        text-decoration: none;
        cursor: pointer;
        line-height: 1;
        padding: 4px 8px;
        border-radius: 4px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: color 0.2s ease, transform 0.25s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .edit-promotor-close:hover {
        color: #ef4444;
        transform: rotate(90deg) scale(1.1);
    }

    .edit-promotor-body {
        padding: 22px 26px 10px;
    }

    /* Animasi stagger bertahap untuk setiap baris input */
    .edit-promotor-row {
        display: grid;
        grid-template-columns: 155px minmax(0, 1fr);
        align-items: center;
        column-gap: 12px;
        margin-bottom: 14px;
        opacity: 0;
        transform: translateY(12px);
        animation: fieldSlideUp 0.38s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        animation-delay: var(--delay, 0s);
    }

    .edit-promotor-row.row-top {
        align-items: flex-start;
    }

    .edit-promotor-row.row-top label {
        padding-top: 8px;
    }

    .edit-promotor-row label {
        font-size: 12px;
        font-weight: 700;
        color: #1e293b;
        display: flex;
        align-items: center;
        transition: color 0.2s ease;
    }

    .edit-promotor-row label i {
        width: 18px;
        color: #64748b;
        margin-right: 6px;
        transition: color 0.2s ease, transform 0.2s ease;
    }

    .edit-promotor-row:focus-within label {
        color: #a85584;
    }

    .edit-promotor-row:focus-within label i {
        color: #a85584;
        transform: scale(1.12);
    }

    .edit-promotor-row input[type="text"],
    .edit-promotor-row input[type="number"],
    .edit-promotor-row input[type="file"],
    .edit-promotor-row textarea,
    .edit-promotor-row select {
        width: 100%;
        min-width: 0;
        box-sizing: border-box;
        border: 1px solid #d7dde4;
        border-radius: 4px;
        background: #fff;
        color: #334155;
        font-family: inherit;
        font-size: 12px;
        transition: border-color 0.22s ease, box-shadow 0.22s ease, background-color 0.22s ease;
    }

    .edit-promotor-row input[type="text"],
    .edit-promotor-row input[type="number"],
    .edit-promotor-row select {
        height: 34px;
        padding: 6px 11px;
    }

    .edit-promotor-row input[type="file"] {
        height: 34px;
        padding: 4px 8px;
        cursor: pointer;
    }

    .edit-promotor-row input[type="file"]::file-selector-button {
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

    .edit-promotor-row input[type="file"]::file-selector-button:hover {
        background: #e2e8f0;
        border-color: #94a3b8;
    }

    .edit-promotor-row textarea {
        height: 76px;
        padding: 8px 11px;
        resize: vertical;
        line-height: 1.45;
    }

    .edit-promotor-row input:focus,
    .edit-promotor-row textarea:focus,
    .edit-promotor-row select:focus {
        outline: none;
        border-color: #a85584;
        box-shadow: 0 0 0 3px rgba(168, 85, 132, 0.14);
    }

    .edit-promotor-row .field-error {
        grid-column: 2;
        color: #dc2626;
        font-size: 11px;
        margin-top: 4px;
        animation: shakeError 0.35s ease;
    }

    /* Pratinjau Icon tanpa bingkai background terpotong */
    .edit-promotor-preview {
        margin-top: 8px;
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 8px 10px;
        background: #f8fafc;
        border: 1px dashed #cbd5e1;
        border-radius: 4px;
        transition: border-color 0.2s ease;
    }

    .edit-promotor-preview:hover {
        border-color: #00aeef;
    }

    .edit-promotor-preview img {
        width: auto;
        max-width: 90px;
        height: auto;
        max-height: 36px;
        object-fit: contain;
        background: transparent;
        border: none;
        box-shadow: none;
        transition: transform 0.25s ease;
    }

    .edit-promotor-preview:hover img {
        transform: scale(1.06);
    }

    .edit-promotor-preview-info {
        font-size: 11px;
        color: #64748b;
        line-height: 1.4;
    }

    /* Animasi stagger untuk tombol footer */
    .edit-promotor-footer {
        min-height: 45px;
        padding: 14px 26px 22px;
        border-top: 1px solid #f1f5f9;
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 10px;
        box-sizing: border-box;
        opacity: 0;
        transform: translateY(12px);
        animation: fieldSlideUp 0.38s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        animation-delay: 0.32s;
    }

    .edit-promotor-btn {
        min-width: 78px;
        height: 34px;
        padding: 0 16px;
        border-radius: 4px;
        font-family: inherit;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        justify-content: center;
        align-items: center;
        gap: 6px;
        box-sizing: border-box;
        cursor: pointer;
        transition: background-color 0.2s ease, border-color 0.2s ease, transform 0.15s ease, box-shadow 0.2s ease;
    }

    .edit-promotor-btn i {
        transition: transform 0.25s ease;
    }

    .edit-promotor-btn-back {
        color: #374151;
        background: #fff;
        border: 1px solid #d1d5db;
    }

    .edit-promotor-btn-back:hover {
        background: #f9fafb;
        border-color: #9ca3af;
        transform: translateY(-1px);
    }

    .edit-promotor-btn-save {
        color: #fff;
        background: #6da32f;
        border: 1px solid #6da32f;
    }

    .edit-promotor-btn-save:hover {
        background: #5e8f26;
        border-color: #5e8f26;
        box-shadow: 0 4px 10px rgba(109, 163, 47, 0.28);
        transform: translateY(-1px);
    }

    .edit-promotor-btn-save:hover i {
        transform: scale(1.12);
    }

    .edit-promotor-btn:active {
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
        .edit-promotor-row {
            grid-template-columns: 1fr;
            gap: 6px;
        }

        .edit-promotor-row.row-top label {
            padding-top: 0;
        }

        .edit-promotor-body {
            padding: 18px 14px 10px;
        }

        .edit-promotor-row .field-error {
            grid-column: 1;
        }

        .edit-promotor-footer {
            padding: 12px 14px 18px;
        }
    }
</style>

<div class="edit-promotor-page">
    <div class="edit-promotor-modal">

        <div class="edit-promotor-header">
            <h3>
                <i class="fa-solid fa-bullhorn title-icon"></i>
                Edit Menu Promotor
            </h3>

            <a href="{{ route('promotor.index') }}"
               class="edit-promotor-close"
               title="Tutup"
               aria-label="Tutup">
                &times;
            </a>
        </div>

        @php
            $role = strtolower(trim((string) (auth()->user()->role ?? session('role', 'pegawai'))));
            $isAdmin = $role === 'admin';
        @endphp

        @if ($isAdmin)

            <form action="{{ route('promotor.update', $promotor->id) }}"
                  method="POST"
                  enctype="multipart/form-data"
                  id="formEditPromotor">

                @csrf
                @method('PUT')

                <div class="edit-promotor-body">

                    {{-- ORDER --}}
                    <div class="edit-promotor-row" style="--delay: 0.06s;">
                        <label for="urutan">
                            <i class="fa-solid fa-arrow-up-1-9"></i> Order
                        </label>

                        <input type="number"
                               id="urutan"
                               name="urutan"
                               min="1"
                               value="{{ old('urutan', $promotor->urutan) }}"
                               required>

                        @error('urutan')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- MENU --}}
                    <div class="edit-promotor-row" style="--delay: 0.11s;">
                        <label for="menu">
                            <i class="fa-solid fa-bars-staggered"></i> Menu
                        </label>

                        <input type="text"
                               id="menu"
                               name="menu"
                               value="{{ old('menu', $promotor->menu) }}"
                               required>

                        @error('menu')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- DESKRIPSI --}}
                    <div class="edit-promotor-row row-top" style="--delay: 0.16s;">
                        <label for="deskripsi">
                            <i class="fa-solid fa-align-left"></i> Deskripsi
                        </label>

                        <textarea id="deskripsi"
                                  name="deskripsi"
                                  rows="3">{{ old('deskripsi', $promotor->deskripsi) }}</textarea>

                        @error('deskripsi')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- ICON --}}
                    <div class="edit-promotor-row row-top" style="--delay: 0.21s;">
                        <label for="icon">
                            <i class="fa-solid fa-image"></i> Icon
                        </label>

                        <div>
                            <input type="file"
                                   id="icon"
                                   name="icon"
                                   accept="image/*">

                            <div class="edit-promotor-preview"
                                 id="previewPromotorWrapper"
                                 style="{{ $promotor->icon ? '' : 'display:none;' }}">
                                <img id="previewPromotorImg"
                                     src="{{ $promotor->icon ? asset('storage/' . $promotor->icon) : '' }}"
                                     alt="Icon promotor">
                                <div class="edit-promotor-preview-info" id="previewPromotorText">
                                    Icon saat ini: {{ $promotor->icon ? basename($promotor->icon) : '-' }}
                                </div>
                            </div>
                        </div>

                        @error('icon')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- STATUS --}}
                    <div class="edit-promotor-row" style="--delay: 0.26s;">
                        <label for="status">
                            <i class="fa-solid fa-toggle-on"></i> Status
                        </label>

                        <select id="status" name="status" required>
                            <option value="Active"
                                {{ old('status', $promotor->status) === 'Active' ? 'selected' : '' }}>
                                Active
                            </option>

                            <option value="Inactive"
                                {{ old('status', $promotor->status) === 'Inactive' ? 'selected' : '' }}>
                                Inactive
                            </option>
                        </select>

                        @error('status')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                </div>

                <div class="edit-promotor-footer">
                    <a href="{{ route('promotor.index') }}"
                       class="edit-promotor-btn edit-promotor-btn-back">
                        Kembali
                    </a>

                    <button type="submit"
                            class="edit-promotor-btn edit-promotor-btn-save"
                            id="btnSimpanPromotor">
                        <i class="fa-solid fa-floppy-disk"></i>
                        <span>Simpan</span>
                    </button>
                </div>

            </form>

        @else

            <div class="edit-promotor-body">
                Anda tidak memiliki akses untuk mengubah data Promotor.
            </div>

            <div class="edit-promotor-footer">
                <a href="{{ route('promotor.index') }}"
                   class="edit-promotor-btn edit-promotor-btn-back">
                    Kembali
                </a>
            </div>

        @endif

    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const iconInput = document.getElementById('icon');
        const previewWrapper = document.getElementById('previewPromotorWrapper');
        const previewImg = document.getElementById('previewPromotorImg');
        const previewText = document.getElementById('previewPromotorText');
        const formPromotor = document.getElementById('formEditPromotor');
        const btnSimpan = document.getElementById('btnSimpanPromotor');

        // Pratinjau langsung ketika memilih file icon baru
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
        if (formPromotor && btnSimpan) {
            formPromotor.addEventListener('submit', function () {
                btnSimpan.disabled = true;
                btnSimpan.style.opacity = '0.85';
                btnSimpan.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> <span>Menyimpan...</span>';
            });
        }
    });
</script>

@endsection