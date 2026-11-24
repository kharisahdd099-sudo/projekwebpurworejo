@extends('layouts.app')

@section('title', 'Edit Pengguna')

@section('content')

<link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>
    .edit-user-page {
        width: 100%;
        padding: 10px 0 25px;
        color: #283548;
        font-family: Inter, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
        -webkit-font-smoothing: antialiased;
        -moz-osx-font-smoothing: grayscale;
    }

    /* Animasi masuk kartu dengan efek spring halus */
    .edit-user-card {
        width: 100%;
        background: #fff;
        border: 1px solid #d4dce3;
        border-radius: 4px;
        overflow: hidden;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.06);
        animation: cardSpringEnter 0.45s cubic-bezier(0.22, 1, 0.36, 1) both;
    }

    .edit-user-header {
        min-height: 49px;
        padding: 14px 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-bottom: 2px solid #00aeef;
        color: #1e293b;
        font-size: 16px;
        font-weight: 600;
        position: relative;
    }

    .edit-user-header .title-icon {
        margin-right: 8px;
        color: #00aeef;
        animation: iconFloat 2.4s ease-in-out infinite;
    }

    .edit-close {
        color: #94a3b8;
        text-decoration: none;
        transition: color 0.2s ease, transform 0.25s cubic-bezier(0.22, 1, 0.36, 1);
        padding: 4px 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 4px;
    }

    .edit-close:hover {
        color: #ef4444;
        transform: rotate(90deg) scale(1.1);
    }

    .edit-user-body {
        padding: 22px 26px 20px;
    }

    /* Animasi stagger bertahap untuk setiap baris input */
    .edit-form-row {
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

    .edit-form-row label {
        font-size: 12px;
        font-weight: 700;
        color: #1e293b;
        display: flex;
        align-items: center;
        transition: color 0.2s ease;
    }

    .edit-form-row label i {
        width: 18px;
        color: #64748b;
        margin-right: 6px;
        transition: color 0.2s ease, transform 0.2s ease;
    }

    .edit-form-row:focus-within label {
        color: #a85584;
    }

    .edit-form-row:focus-within label i {
        color: #a85584;
        transform: scale(1.12);
    }

    .edit-form-row input,
    .edit-form-row select {
        width: 100%;
        height: 34px;
        padding: 6px 11px;
        border: 1px solid #d7dde4;
        border-radius: 4px;
        background: #fff;
        color: #334155;
        font-size: 12px;
        outline: none;
        transition: border-color 0.22s ease, box-shadow 0.22s ease, background-color 0.22s ease;
    }

    .edit-form-row input:focus,
    .edit-form-row select:focus {
        border-color: #a85584;
        box-shadow: 0 0 0 3px rgba(168, 85, 132, 0.14);
        background: #fff;
    }

    .edit-form-row input[readonly] {
        background: #f1f5f9;
        color: #64748b;
        cursor: not-allowed;
        border-color: #e2e8f0;
    }

    .edit-form-row input::placeholder {
        color: #94a3b8;
    }

    .edit-error {
        grid-column: 2;
        color: #dc2626;
        font-size: 11px;
        margin-top: -8px;
        animation: shakeError 0.35s ease;
    }

    .edit-password-wrap {
        position: relative;
    }

    .edit-password-wrap input {
        padding-right: 36px;
    }

    .toggle-password {
        position: absolute;
        right: 9px;
        top: 50%;
        transform: translateY(-50%);
        border: none;
        background: transparent;
        color: #94a3b8;
        cursor: pointer;
        padding: 4px;
        transition: color 0.2s ease, transform 0.2s ease;
    }

    .toggle-password:hover {
        color: #a85584;
        transform: translateY(-50%) scale(1.15);
    }

    /* Animasi stagger untuk tombol footer */
    .edit-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 26px;
        opacity: 0;
        transform: translateY(12px);
        animation: fieldSlideUp 0.38s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        animation-delay: 0.32s;
    }

    .edit-btn {
        min-width: 78px;
        height: 34px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 0 16px;
        border-radius: 4px;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        transition: background-color 0.2s ease, border-color 0.2s ease, transform 0.15s ease, box-shadow 0.2s ease;
    }

    .edit-btn i {
        transition: transform 0.25s ease;
    }

    .edit-btn-back {
        background: #fff;
        border: 1px solid #d1d5db;
        color: #374151;
    }

    .edit-btn-back:hover {
        background: #f9fafb;
        border-color: #9ca3af;
        transform: translateY(-1px);
    }

    .edit-btn-back:active {
        transform: scale(0.97);
    }

    .edit-btn-save {
        background: #6da32f;
        border: 1px solid #6da32f;
        color: #fff;
    }

    .edit-btn-save:hover {
        background: #5e8f26;
        border-color: #5e8f26;
        box-shadow: 0 4px 10px rgba(109, 163, 47, 0.28);
        transform: translateY(-1px);
    }

    .edit-btn-save:hover i {
        transform: scale(1.12);
    }

    .edit-btn-save:active {
        transform: scale(0.97);
    }

    .edit-alert {
        padding: 11px 14px;
        margin-bottom: 18px;
        border-radius: 4px;
        font-size: 12px;
        animation: shakeError 0.4s ease;
    }

    .edit-alert-error {
        background: #fef2f2;
        color: #b91c1c;
        border: 1px solid #fecaca;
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
        .edit-user-body {
            padding: 18px 14px;
        }

        .edit-form-row {
            grid-template-columns: 1fr;
            gap: 6px;
            margin-bottom: 14px;
        }

        .edit-error {
            grid-column: 1;
        }

        .edit-actions {
            margin-top: 20px;
        }
    }
</style>

<div class="edit-user-page">
    <div class="edit-user-card">

        <div class="edit-user-header">
            <span>
                <i class="fa-solid fa-user-pen title-icon"></i>
                Edit Pengguna
            </span>

            <a href="{{ route('pengguna.index') }}"
               class="edit-close"
               title="Tutup">
                <i class="fa-solid fa-xmark"></i>
            </a>
        </div>

        <div class="edit-user-body">

            @if ($errors->any())
                <div class="edit-alert edit-alert-error">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <strong>Periksa kembali data yang kamu masukkan:</strong>

                    <ul style="margin: 6px 0 0 20px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('pengguna.update', $pengguna->id) }}"
                  method="POST"
                  id="formEditPengguna">
                @csrf
                @method('PUT')

                {{-- Username --}}
                <div class="edit-form-row" style="--delay: 0.06s;">
                    <label for="username">
                        <i class="fa-solid fa-user"></i> Username
                    </label>

                    <input type="text"
                           id="username"
                           name="username"
                           value="{{ $pengguna->username }}"
                           readonly>
                </div>

                {{-- Password --}}
                <div class="edit-form-row" style="--delay: 0.11s;">
                    <label for="password">
                        <i class="fa-solid fa-lock"></i> Password
                    </label>

                    <div class="edit-password-wrap">
                        <input type="password"
                               id="password"
                               name="password"
                               placeholder="kosongkan jika tidak diubah"
                               autocomplete="new-password">

                        <button type="button"
                                class="toggle-password"
                                id="togglePassword"
                                title="Tampilkan password"
                                aria-label="Tampilkan password">
                            <i class="fa-regular fa-eye"></i>
                        </button>
                    </div>

                    @error('password')
                        <small class="edit-error">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Nama pengguna --}}
                <div class="edit-form-row" style="--delay: 0.16s;">
                    <label for="pengguna">
                        <i class="fa-solid fa-id-card"></i> Pengguna
                    </label>

                    <input type="text"
                           id="pengguna"
                           name="pengguna"
                           value="{{ old('pengguna', $pengguna->pengguna) }}"
                           required>

                    @error('pengguna')
                        <small class="edit-error">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Aplikasi --}}
                <div class="edit-form-row" style="--delay: 0.21s;">
                    <label for="aplikasi">
                        <i class="fa-solid fa-window-maximize"></i> Aplikasi
                    </label>

                    <select id="aplikasi" name="aplikasi" required>
                        @foreach ([
                            'Promotor',
                            'Dashboard',
                            'Setwan',
                            'User Promotor'
                        ] as $aplikasi)

                            <option value="{{ $aplikasi }}"
                                {{ old('aplikasi', $pengguna->aplikasi) == $aplikasi ? 'selected' : '' }}>
                                {{ $aplikasi }}
                            </option>

                        @endforeach
                    </select>

                    @error('aplikasi')
                        <small class="edit-error">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Status --}}
                <div class="edit-form-row" style="--delay: 0.26s;">
                    <label for="status">
                        <i class="fa-solid fa-toggle-on"></i> Status
                    </label>

                    <select id="status" name="status" required>
                        <option value="Active"
                            {{ old('status', $pengguna->status) == 'Active' ? 'selected' : '' }}>
                            Active
                        </option>

                        <option value="Inactive"
                            {{ old('status', $pengguna->status) == 'Inactive' ? 'selected' : '' }}>
                            Inactive
                        </option>
                    </select>

                    @error('status')
                        <small class="edit-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="edit-actions">
                    <a href="{{ route('pengguna.index') }}"
                       class="edit-btn edit-btn-back">
                        Kembali
                    </a>

                    <button type="submit"
                            class="edit-btn edit-btn-save"
                            id="btnSimpanEdit">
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
        const passwordInput = document.getElementById('password');
        const toggleButton = document.getElementById('togglePassword');
        const formEdit = document.getElementById('formEditPengguna');
        const btnSimpan = document.getElementById('btnSimpanEdit');

        if (toggleButton && passwordInput) {
            toggleButton.addEventListener('click', function () {
                const isPassword = passwordInput.type === 'password';

                passwordInput.type = isPassword ? 'text' : 'password';

                toggleButton.innerHTML = isPassword
                    ? '<i class="fa-regular fa-eye-slash"></i>'
                    : '<i class="fa-regular fa-eye"></i>';

                toggleButton.title = isPassword
                    ? 'Sembunyikan password'
                    : 'Tampilkan password';
            });
        }

        // Animasi indikator loading saat tombol Simpan diklik
        if (formEdit && btnSimpan) {
            formEdit.addEventListener('submit', function () {
                btnSimpan.disabled = true;
                btnSimpan.style.opacity = '0.85';
                btnSimpan.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> <span>Menyimpan...</span>';
            });
        }
    });
</script>

@endsection