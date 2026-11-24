@extends('layouts.app')

@section('title', 'Tambah Menu Promotor')

@section('content')

<style>
    .promotor-modal-page,
    .promotor-modal-page * {
        box-sizing: border-box;
    }

    .promotor-modal-page {
        position: fixed;
        inset: 0;
        z-index: 9999;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 16px;
        background: rgba(30, 38, 48, 0.45);
        font-family: Arial, sans-serif;
        animation: promotorFadeIn .25s ease;
    }

    .promotor-modal {
        width: 100%;
        max-width: 820px;
        background: #fff;
        border: 1px solid #aeb4bd;
        border-radius: 4px;
        box-shadow: 0 8px 28px rgba(0, 0, 0, .18);
        overflow: hidden;
        animation: promotorSlideIn .3s ease-out;
    }

    .promotor-modal-header {
        height: 52px;
        padding: 0 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 3px solid #0095e8;
    }

    .promotor-modal-header h2 {
        margin: 0;
        font-size: 18px;
        font-weight: 400;
        color: #333;
    }

    .promotor-close {
        border: none;
        background: transparent;
        color: #b5b5c3;
        font-size: 20px;
        font-weight: bold;
        cursor: pointer;
        line-height: 1;
        transition: color .2s, transform .2s;
    }

    .promotor-close:hover {
        color: #e74c3c;
        transform: rotate(90deg);
    }

    .promotor-modal-body {
        padding: 20px 24px 16px;
    }

    .promotor-form-row {
        display: grid;
        grid-template-columns: 180px minmax(0, 1fr);
        align-items: center;
        gap: 16px;
        margin-bottom: 12px;
    }

    .promotor-form-row.align-top {
        align-items: start;
    }

    .promotor-form-row.align-top label {
        padding-top: 8px;
    }

    .promotor-form-row label {
        font-size: 12px;
        font-weight: 700;
        color: #3f4254;
    }

    .promotor-form-row input[type="number"],
    .promotor-form-row input[type="text"],
    .promotor-form-row select,
    .promotor-form-row textarea {
        width: 100%;
        min-width: 0;
        height: 36px;
        padding: 6px 10px;
        border: 1px solid #c8cdd5;
        border-radius: 4px;
        background: #fff;
        color: #333;
        font-family: Arial, sans-serif;
        font-size: 12px;
        outline: none;
        transition: border-color .2s, box-shadow .2s;
    }

    /* Styling khusus untuk input file agar menyerupai kotak input standar */
    .promotor-file-wrapper {
        width: 100%;
        border: 1px solid #c8cdd5;
        border-radius: 4px;
        padding: 5px 8px;
        background: #fff;
        display: flex;
        align-items: center;
        min-height: 36px;
    }

    .promotor-file-wrapper input[type="file"] {
        width: 100%;
        font-size: 12px;
        color: #333;
        border: none;
        outline: none;
        background: transparent;
    }

    .promotor-form-row textarea {
        height: 48px;
        resize: vertical;
    }

    .promotor-form-row input:focus,
    .promotor-form-row select:focus,
    .promotor-form-row textarea:focus,
    .promotor-file-wrapper:focus-within {
        border-color: #bd75ff;
        box-shadow: 0 0 0 2px rgba(189, 117, 255, .18);
    }

    .promotor-icon-preview {
        grid-column: 2;
        margin-top: 4px;
        display: none;
        align-items: center;
        gap: 10px;
        font-size: 11px;
        color: #666;
    }

    .promotor-icon-preview img {
        width: 36px;
        height: 36px;
        object-fit: contain;
        border: 1px solid #ddd;
        border-radius: 4px;
        padding: 2px;
        background: #f9f9f9;
    }

    .promotor-error {
        grid-column: 2;
        color: #dc3545;
        font-size: 11px;
        margin-top: -6px;
    }

    .promotor-alert {
        margin: 14px 24px 0;
        padding: 10px 14px;
        border: 1px solid #f5c2c7;
        border-radius: 4px;
        background: #f8d7da;
        color: #842029;
        font-size: 12px;
    }

    .promotor-modal-footer {
        padding: 14px 24px;
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 8px;
        border-top: 1px solid #ebedf3;
    }

    .promotor-btn {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        height: 32px;
        padding: 0 14px;
        border: 1px solid transparent;
        border-radius: 4px;
        font-size: 12px;
        font-weight: 500;
        text-decoration: none;
        cursor: pointer;
        transition: background .2s, transform .15s;
    }

    .promotor-btn-back {
        background: #fff;
        color: #444;
        border-color: #c8cdd5;
    }

    .promotor-btn-back:hover {
        background: #f3f6f9;
    }

    .promotor-btn-save {
        background: #6ea132;
        color: #fff;
    }

    .promotor-btn-save:hover {
        background: #5a8726;
        transform: translateY(-1px);
    }

    @keyframes promotorFadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    @keyframes promotorSlideIn {
        from {
            opacity: 0;
            transform: translateY(-15px) scale(.98);
        }
        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    @media (max-width: 600px) {
        .promotor-form-row {
            grid-template-columns: 1fr;
            gap: 6px;
        }
        .promotor-error,
        .promotor-icon-preview {
            grid-column: 1;
        }
    }
</style>

<div class="promotor-modal-page">
    <div class="promotor-modal"
         role="dialog"
         aria-modal="true"
         aria-labelledby="promotor-title">

        <div class="promotor-modal-header">
            <h2 id="promotor-title">Tambah Menu Promotor</h2>

            <button type="button"
                    class="promotor-close"
                    aria-label="Tutup"
                    onclick="window.location.href='{{ route('promotor.index') }}'">
                &times;
            </button>
        </div>

        @if ($errors->any())
            <div class="promotor-alert">
                <strong>Data belum dapat disimpan.</strong>
                Periksa kembali isian formulir di bawah.
            </div>
        @endif

        {{-- Wajib menambahkan enctype="multipart/form-data" untuk upload file --}}
        <form action="{{ route('promotor.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="promotor-modal-body">

                <div class="promotor-form-row">
                    <label for="urutan">Order</label>
                    <input type="number"
                           name="urutan"
                           id="urutan"
                           value="{{ old('urutan') }}"
                           min="1"
                           required>

                    @error('urutan')
                        <div class="promotor-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="promotor-form-row">
                    <label for="menu">Menu</label>
                    <input type="text"
                           name="menu"
                           id="menu"
                           value="{{ old('menu') }}"
                           maxlength="255"
                           required>

                    @error('menu')
                        <div class="promotor-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="promotor-form-row align-top">
                    <label for="deskripsi">Deskripsi</label>
                    <textarea name="deskripsi"
                              id="deskripsi">{{ old('deskripsi') }}</textarea>

                    @error('deskripsi')
                        <div class="promotor-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="promotor-form-row">
                    <label for="icon">Icon</label>
                    <div class="promotor-file-wrapper">
                        <input type="file"
                               name="icon"
                               id="icon"
                               accept="image/png, image/jpeg, image/jpg, image/svg+xml, image/webp"
                               onchange="previewPromotorIcon(event)">
                    </div>

                    {{-- Preview otomatis saat gambar dipilih --}}
                    <div class="promotor-icon-preview" id="icon-preview-box">
                        <img id="icon-preview-img" src="#" alt="Preview Icon">
                        <span>Preview icon terpilih</span>
                    </div>

                    @error('icon')
                        <div class="promotor-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="promotor-form-row">
                    <label for="status">Status</label>
                    <select name="status" id="status" required>
                        <option value="Active" {{ old('status', 'Active') == 'Active' ? 'selected' : '' }}>
                            Active
                        </option>
                        <option value="Inactive" {{ old('status') == 'Inactive' ? 'selected' : '' }}>
                            Inactive
                        </option>
                    </select>

                    @error('status')
                        <div class="promotor-error">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <div class="promotor-modal-footer">
                <a href="{{ route('promotor.index') }}"
                   class="promotor-btn promotor-btn-back">
                    Kembali
                </a>

                <button type="submit"
                        class="promotor-btn promotor-btn-save">
                    Simpan
                </button>
            </div>
        </form>

    </div>
</div>

<script>
    function previewPromotorIcon(event) {
        const input = event.target;
        const previewBox = document.getElementById('icon-preview-box');
        const previewImg = document.getElementById('icon-preview-img');

        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                previewImg.src = e.target.result;
                previewBox.style.display = 'flex';
            };
            reader.readAsDataURL(input.files[0]);
        } else {
            previewBox.style.display = 'none';
            previewImg.src = '#';
        }
    }
</script>

@endsection