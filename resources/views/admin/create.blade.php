 @extends('layouts.app')

@section('title', 'Tambah Admin')

@section('content')

<style>
    .admin-modal-page,
    .admin-modal-page * {
        box-sizing: border-box;
    }

    .admin-modal-page {
        position: fixed;
        inset: 0;
        z-index: 9999;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 12px;
        background: rgba(30, 38, 48, 0.35);
        font-family: Arial, sans-serif;
        animation: adminFadeIn .25s ease;
    }

    .admin-modal {
        width: 100%;
        max-width: 700px;
        background: #fff;
        border: 1px solid #aeb4bd;
        border-radius: 5px;
        box-shadow: 0 8px 28px rgba(0, 0, 0, .15);
        overflow: hidden;
        animation: adminSlideIn .3s ease-out;
    }

    .admin-modal-header {
        min-height: 49px;
        padding: 0 16px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-bottom: 2px solid #168cff;
    }

    .admin-modal-header h2 {
        margin: 0;
        font-size: 14px;
        font-weight: 400;
        color: #333;
    }

    .admin-close {
        border: none;
        background: transparent;
        color: #9ca3af;
        font-size: 19px;
        font-weight: bold;
        cursor: pointer;
        transition: color .2s, transform .2s;
    }

    .admin-close:hover {
        color: #e74c3c;
        transform: rotate(90deg);
    }

    .admin-modal-body {
        padding: 16px 21px 15px;
    }

    .admin-form-row {
        display: grid;
        grid-template-columns: 138px minmax(0, 1fr);
        align-items: center;
        gap: 12px;
        margin-bottom: 12px;
    }

    .admin-form-row label {
        font-size: 11px;
        font-weight: 600;
        color: #252525;
    }

    .admin-form-row input {
        width: 100%;
        min-width: 0;
        height: 30px;
        padding: 5px 9px;
        border: 1px solid #d6dce3;
        border-radius: 4px;
        background: #fff;
        color: #333;
        font-family: Arial, sans-serif;
        font-size: 11px;
        outline: none;
        transition: border-color .2s, box-shadow .2s;
    }

    .admin-form-row input:focus {
        border-color: #bd75ff;
        box-shadow: 0 0 0 2px rgba(189, 117, 255, .15);
    }

    .admin-error {
        grid-column: 2;
        margin-top: -5px;
        font-size: 11px;
        color: #dc3545;
    }

    .admin-modal-footer {
        min-height: 47px;
        padding: 10px 16px;
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 8px;
        border-top: 1px solid #eee;
    }

    .admin-btn {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        min-height: 28px;
        padding: 5px 12px;
        border: 1px solid transparent;
        border-radius: 3px;
        font-family: Arial, sans-serif;
        font-size: 10px;
        text-decoration: none;
        cursor: pointer;
        transition: background .2s, transform .2s;
    }

    .admin-btn-back {
        color: #344054;
        background: #fff;
        border-color: #d6dce3;
    }

    .admin-btn-back:hover {
        background: #f1f2f4;
    }

    .admin-btn-save {
        min-width: 56px;
        color: #fff;
        background: #659d32;
    }

    .admin-btn-save:hover {
        background: #518426;
        transform: translateY(-1px);
    }

    @keyframes adminFadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    @keyframes adminSlideIn {
        from {
            opacity: 0;
            transform: translateY(-15px) scale(.98);
        }
        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    @media (max-width: 480px) {
        .admin-form-row {
            grid-template-columns: 95px minmax(0, 1fr);
            gap: 9px;
        }

        .admin-modal-body {
            padding: 14px 12px;
        }
    }
</style>

<div class="admin-modal-page">
    <div class="admin-modal"
         role="dialog"
         aria-modal="true"
         aria-labelledby="admin-modal-title">

        <div class="admin-modal-header">
            <h2 id="admin-modal-title">Tambah Admin</h2>

            <button type="button"
                    class="admin-close"
                    aria-label="Tutup"
                    onclick="window.location.href='{{ route('admin.index') }}'">
                &times;
            </button>
        </div>

        <form action="{{ route('admin.store') }}" method="POST">
            @csrf

            <div class="admin-modal-body">

                {{-- Nama --}}
                <div class="admin-form-row">
                    <label for="nama">Nama</label>
                    <input type="text"
                           name="nama"
                           id="nama"
                           value="{{ old('nama') }}"
                           maxlength="150"
                           required
                           autofocus>

                    @error('nama')
                        <div class="admin-error">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Username --}}
                <div class="admin-form-row">
                    <label for="username">Username</label>
                    <input type="text"
                           name="username"
                           id="username"
                           value="{{ old('username') }}"
                           maxlength="100"
                           autocomplete="username"
                           required>

                    @error('username')
                        <div class="admin-error">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Password --}}
                <div class="admin-form-row">
                    <label for="password">Password</label>
                    <input type="password"
                           name="password"
                           id="password"
                           minlength="8"
                           autocomplete="new-password"
                           required>

                    @error('password')
                        <div class="admin-error">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Konfirmasi Password --}}
                <div class="admin-form-row">
                    <label for="password_confirmation">
                        Konfirmasi Password
                    </label>

                    <input type="password"
                           name="password_confirmation"
                           id="password_confirmation"
                           minlength="8"
                           autocomplete="new-password"
                           required>
                </div>

            </div>

            <div class="admin-modal-footer">
                <a href="{{ route('admin.index') }}"
                   class="admin-btn admin-btn-back">
                    Kembali
                </a>

                <button type="submit"
                        class="admin-btn admin-btn-save">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>

@endsection