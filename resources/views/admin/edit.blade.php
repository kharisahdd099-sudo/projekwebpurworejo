@extends('layouts.app')

@section('title', 'Edit Admin')

@section('content')

<link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>
    .edit-admin-page {
        width: 100%;
        padding: 10px 0 25px;
        color: #1e293b;
        font-family: Inter, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
        -webkit-font-smoothing: antialiased;
        -moz-osx-font-smoothing: grayscale;
    }

    /* Animasi masuk kartu dengan efek spring halus */
    .edit-admin-card {
        width: 100%;
        background: #fff;
        border: 1px solid #d4dce3;
        border-radius: 4px;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.06);
        overflow: hidden;
        animation: cardSpringEnter 0.45s cubic-bezier(0.22, 1, 0.36, 1) both;
    }

    .edit-admin-header {
        min-height: 49px;
        padding: 14px 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-bottom: 2px solid #00aeef;
        box-sizing: border-box;
    }

    .edit-admin-header h2 {
        margin: 0;
        color: #1e293b;
        font-size: 16px;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .edit-admin-header .title-icon {
        color: #00aeef;
        animation: iconFloat 2.4s ease-in-out infinite;
    }

    .edit-admin-close {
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

    .edit-admin-close:hover {
        color: #ef4444;
        transform: rotate(90deg) scale(1.1);
    }

    .edit-admin-body {
        padding: 22px 26px 10px;
    }

    /* Animasi stagger bertahap untuk setiap baris input */
    .edit-admin-row {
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

    .edit-admin-row label {
        font-size: 12px;
        font-weight: 700;
        color: #1e293b;
        display: flex;
        align-items: center;
        transition: color 0.2s ease;
    }

    .edit-admin-row label i {
        width: 18px;
        color: #64748b;
        margin-right: 6px;
        transition: color 0.2s ease, transform 0.2s ease;
    }

    .edit-admin-row:focus-within label {
        color: #a85584;
    }

    .edit-admin-row:focus-within label i {
        color: #a85584;
        transform: scale(1.12);
    }

    .edit-admin-row input {
        width: 100%;
        height: 34px;
        padding: 6px 11px;
        box-sizing: border-box;
        border: 1px solid #d7dde4;
        border-radius: 4px;
        background: #fff;
        color: #334155;
        font-family: inherit;
        font-size: 12px;
        outline: none;
        transition: border-color 0.22s ease, box-shadow 0.22s ease, background-color 0.22s ease;
    }

    .edit-admin-row input:focus {
        border-color: #a85584;
        box-shadow: 0 0 0 3px rgba(168, 85, 132, 0.14);
    }

    .edit-admin-row input[readonly] {
        background: #f1f5f9;
        color: #64748b;
        cursor: not-allowed;
        border-color: #e2e8f0;
    }

    .edit-admin-row input::placeholder {
        color: #94a3b8;
    }

    .edit-password-wrap {
        position: relative;
        width: 100%;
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

    .edit-admin-error {
        grid-column: 2;
        color: #dc2626;
        font-size: 11px;
        margin-top: -6px;
        animation: shakeError 0.35s ease;
    }

    .edit-admin-alert-error {
        background: #fef2f2;
        color: #b91c1c;
        border: 1px solid #fecaca;
        padding: 11px 14px;
        margin-bottom: 18px;
        font-size: 12px;
        border-radius: 4px;
        animation: shakeError 0.4s ease;
    }

    /* Animasi stagger untuk tombol footer */
    .edit-admin-footer {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 10px;
        padding: 14px 26px 22px;
        border-top: 1px solid #f1f5f9;
        margin-top: 10px;
        opacity: 0;
        transform: translateY(12px);
        animation: fieldSlideUp 0.38s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        animation-delay: 0.24s;
    }

    .edit-admin-btn {
        height: 34px;
        min-width: 78px;
        padding: 0 16px;
        display: inline-flex;
        justify-content: center;
        align-items: center;
        gap: 6px;
        border: 1px solid #d1d5db;
        border-radius: 4px;
        font-family: inherit;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        box-sizing: border-box;
        transition: background-color 0.2s ease, border-color 0.2s ease, transform 0.15s ease, box-shadow 0.2s ease;
    }

    .edit-admin-btn i {
        transition: transform 0.25s ease;
    }

    .edit-admin-btn-back {
        background: #fff;
        color: #374151;
    }

    .edit-admin-btn-back:hover {
        background: #f9fafb;
        border-color: #9ca3af;
        transform: translateY(-1px);
    }

    .edit-admin-btn-back:active {
        transform: scale(0.97);
    }

    .edit-admin-btn-save {
        background: #6da32f;
        border-color: #6da32f;
        color: #fff;
    }

    .edit-admin-btn-save:hover {
        background: #5e8f26;
        border-color: #5e8f26;
        box-shadow: 0 4px 10px rgba(109, 163, 47, 0.28);
        transform: translateY(-1px);
    }

    .edit-admin-btn-save:hover i {
        transform: scale(1.12);
    }

    .edit-admin-btn-save:active {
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
        .edit-admin-body {
            padding: 18px 14px 10px;
        }

        .edit-admin-row {
            grid-template-columns: 1fr;
            gap: 6px;
        }

        .edit-admin-error {
            grid-column: 1;
        }

        .edit-admin-footer {
            padding: 12px 14px 18px;
        }
    }
</style>

<div class="edit-admin-page">
    <div class="edit-admin-card">

        {{-- HEADER --}}
        <div class="edit-admin-header">
            <h2>
                <i class="fa-solid fa-user-shield title-icon"></i>
                Edit Admin
            </h2>

            <a href="{{ route('admin.index') }}"
               class="edit-admin-close"
               title="Tutup"
               aria-label="Tutup">
                &times;
            </a>
        </div>

        {{-- FORM EDIT ADMIN --}}
        <form action="{{ route('admin.update', $admin->id) }}"
              method="POST"
              id="formEditAdmin">
            @csrf
            @method('PUT')

            <div class="edit-admin-body">

                @if ($errors->any())
                    <div class="edit-admin-alert-error">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        <strong>Periksa kembali data yang kamu masukkan:</strong>
                        <ul style="margin:6px 0 0 20px;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- NAMA --}}
                <div class="edit-admin-row" style="--delay: 0.06s;">
                    <label for="nama">
                        <i class="fa-solid fa-id-card"></i> Nama
                    </label>

                    <input type="text"
                           id="nama"
                           name="nama"
                           value="{{ old('nama', $admin->nama ?? $admin->pengguna ?? '') }}"
                           required>

                    @error('nama')
                        <small class="edit-admin-error">{{ $message }}</small>
                    @enderror
                </div>

                {{-- USERNAME --}}
                <div class="edit-admin-row" style="--delay: 0.12s;">
                    <label for="username">
                        <i class="fa-solid fa-user"></i> Username
                    </label>

                    <input type="text"
                           id="username"
                           name="username"
                           value="{{ old('username', $admin->username) }}"
                           readonly>

                    @error('username')
                        <small class="edit-admin-error">{{ $message }}</small>
                    @enderror
                </div>

                {{-- PASSWORD --}}
                <div class="edit-admin-row" style="--delay: 0.18s;">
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
                                id="togglePasswordAdmin"
                                title="Tampilkan password"
                                aria-label="Tampilkan password">
                            <i class="fa-regular fa-eye"></i>
                        </button>
                    </div>

                    @error('password')
                        <small class="edit-admin-error">{{ $message }}</small>
                    @enderror
                </div>

            </div>

            {{-- TOMBOL --}}
            <div class="edit-admin-footer">
                <a href="{{ route('admin.index') }}"
                   class="edit-admin-btn edit-admin-btn-back">
                    Kembali
                </a>

                <button type="submit"
                        class="edit-admin-btn edit-admin-btn-save"
                        id="btnSimpanAdmin">
                    <i class="fa-solid fa-floppy-disk"></i>
                    <span>Simpan</span>
                </button>
            </div>

        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const passwordInput = document.getElementById('password');
        const toggleButton = document.getElementById('togglePasswordAdmin');
        const formAdmin = document.getElementById('formEditAdmin');
        const btnSimpan = document.getElementById('btnSimpanAdmin');

        // Toggle tampilkan / sembunyikan password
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
        if (formAdmin && btnSimpan) {
            formAdmin.addEventListener('submit', function () {
                btnSimpan.disabled = true;
                btnSimpan.style.opacity = '0.85';
                btnSimpan.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> <span>Menyimpan...</span>';
            });
        }
    });
</script>

@endsection