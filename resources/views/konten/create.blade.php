
@extends('layouts.app')

@section('title', 'Tambah Konten')

@section('content')

<style>
    .konten-modal-page,
    .konten-modal-page * {
        box-sizing: border-box;
    }

    .konten-modal-page {
        position: fixed;
        inset: 0;
        z-index: 9999;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 12px;
        background: rgba(35, 42, 50, 0.42);
        font-family: Arial, sans-serif;
        animation: backdropMasuk .25s ease;
    }

    .konten-modal {
        width: 100%;
        max-width: 700px;
        background: #fff;
        border: 1px solid #aab2bd;
        border-radius: 5px;
        overflow: hidden;
        box-shadow: 0 10px 35px rgba(0, 0, 0, .2);
        animation: modalMasuk .35s ease-out;
    }

    .konten-modal-header {
        min-height: 35px;
        padding: 8px 12px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-bottom: 2px solid #168cff;
    }

    .konten-modal-header h2 {
        margin: 0;
        font-size: 14px;
        font-weight: 400;
        color: #333;
    }

    .konten-modal-close {
        border: none;
        background: transparent;
        color: #999;
        font-size: 19px;
        line-height: 18px;
        cursor: pointer;
        transition: color .2s, transform .2s;
    }

    .konten-modal-close:hover {
        color: #e74c3c;
        transform: rotate(90deg);
    }

    .konten-modal-body {
        padding: 13px 16px 11px;
    }

    .konten-form-row {
        display: grid;
        grid-template-columns: 94px minmax(0, 1fr);
        align-items: center;
        gap: 12px;
        margin-bottom: 9px;
    }

    .konten-form-row label {
        font-size: 10px;
        font-weight: 600;
        color: #222;
    }

    .konten-form-row input,
    .konten-form-row select,
    .konten-form-row textarea {
        display: block;
        width: 100%;
        min-width: 0;
        height: 23px;
        padding: 3px 7px;
        border: 1px solid #c8cdd3;
        border-radius: 3px;
        background-color: #fff;
        color: #444;
        font-family: Arial, sans-serif;
        font-size: 10px;
        outline: none;
        transition: border-color .2s, box-shadow .2s;
    }

    .konten-form-row input:focus,
    .konten-form-row select:focus,
    .konten-form-row textarea:focus {
        border-color: #168cff;
        box-shadow: 0 0 0 2px rgba(22, 140, 255, .12);
    }

    .konten-form-row textarea {
        height: 36px;
        resize: vertical;
    }

    .konten-form-row select {
        cursor: pointer;
    }

    .konten-modal-footer {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 7px;
        padding: 8px 13px;
        border-top: 1px solid #eee;
    }

    .konten-modal-btn {
        min-width: 48px;
        padding: 6px 12px;
        border: 1px solid transparent;
        border-radius: 3px;
        font-size: 10px;
        cursor: pointer;
        text-decoration: none;
        text-align: center;
        transition: background .2s, transform .2s;
    }

    .konten-btn-back {
        color: #555;
        background: #fff;
        border-color: #ddd;
    }

    .konten-btn-back:hover {
        background: #eee;
    }

    .konten-btn-save {
        color: #fff;
        background: #659d32;
    }

    .konten-btn-save:hover {
        background: #518426;
        transform: translateY(-1px);
    }

    .konten-error {
        grid-column: 2;
        margin-top: -5px;
        color: #dc3545;
        font-size: 10px;
    }

    .konten-alert-error {
        margin: 10px 16px 0;
        padding: 8px 10px;
        color: #842029;
        background: #f8d7da;
        border: 1px solid #f5c2c7;
        border-radius: 4px;
        font-size: 11px;
    }

    @keyframes modalMasuk {
        from {
            opacity: 0;
            transform: translateY(-18px) scale(.98);
        }
        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    @keyframes backdropMasuk {
        from {
            opacity: 0;
        }
        to {
            opacity: 1;
        }
    }

    @media (max-width: 480px) {
        .konten-modal-page {
            padding: 8px;
        }

        .konten-form-row {
            grid-template-columns: 78px minmax(0, 1fr);
            gap: 8px;
        }

        .konten-modal-body {
            padding: 12px 10px;
        }
    }
</style>

<div class="konten-modal-page">
    <div class="konten-modal"
         role="dialog"
         aria-modal="true"
         aria-labelledby="judulModalKonten">

        <div class="konten-modal-header">
            <h2 id="judulModalKonten">Tambah Konten</h2>

            <button type="button"
                    class="konten-modal-close"
                    aria-label="Tutup"
                    onclick="window.location.href='{{ route('konten.index') }}'">
                &times;
            </button>
        </div>

        @if ($errors->any())
            <div class="konten-alert-error">
                <strong>Data belum dapat disimpan.</strong>
                Silakan periksa kembali isian formulir.
            </div>
        @endif

        <form action="{{ route('konten.store') }}" method="POST">
            @csrf

            <div class="konten-modal-body">

                <div class="konten-form-row">
                    <label for="pengguna_id">Pengguna</label>

                    <select name="pengguna_id" id="pengguna_id" required>
                        <option value="">Silahkan Pilih</option>

                        @foreach ($penggunas as $pengguna)
                            <option value="{{ $pengguna->id }}"
                                {{ old('pengguna_id') == $pengguna->id ? 'selected' : '' }}>
                                {{ $pengguna->pengguna ?? $pengguna->username }}
                            </option>
                        @endforeach
                    </select>

                    @error('pengguna_id')
                        <div class="konten-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="konten-form-row">
                    <label for="kategori_id">Kategori</label>

                    <select name="kategori_id" id="kategori_id" required>
                        <option value="">Silahkan Pilih</option>

                        @foreach ($kategoris as $kategori)
                            <option value="{{ $kategori->id }}"
                                {{ old('kategori_id') == $kategori->id ? 'selected' : '' }}>
                                {{ $kategori->nama_kategori }}
                            </option>
                        @endforeach
                    </select>

                    @error('kategori_id')
                        <div class="konten-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="konten-form-row">
                    <label for="subkategori_id">Subkategori</label>

                    <select name="subkategori_id" id="subkategori_id" required>
                        <option value="">Silahkan Pilih</option>

                        @foreach ($subkategoris as $subkategori)
                            <option value="{{ $subkategori->id }}"
                                {{ old('subkategori_id') == $subkategori->id ? 'selected' : '' }}>
                                {{ $subkategori->nama_subkategori
                                    ?? $subkategori->subkategori
                                    ?? 'Subkategori '.$subkategori->id }}
                            </option>
                        @endforeach
                    </select>

                    @error('subkategori_id')
                        <div class="konten-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="konten-form-row">
                    <label for="order">Order</label>

                    <input type="number"
                           name="order"
                           id="order"
                           min="0"
                           value="{{ old('order', 0) }}"
                           required>

                    @error('order')
                        <div class="konten-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="konten-form-row">
                    <label for="konten">Konten</label>

                    <input type="text"
                           name="nama_konten"
                           id="nama_konten"
                           value="{{ old('nama_konten') }}"
                           required>

                    @error('nama_konten')
                        <div class="konten-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="konten-form-row">
                    <label for="deskripsi">Deskripsi</label>

                    <textarea name="deskripsi"
                              id="deskripsi">{{ old('deskripsi') }}</textarea>

                    @error('deskripsi')
                        <div class="konten-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="konten-form-row">
                    <label for="status">Status</label>

                    <select name="status" id="status" required>
                        <option value="Active"
                            {{ old('status', 'Active') == 'Active' ? 'selected' : '' }}>
                            Active
                        </option>

                        <option value="Inactive"
                            {{ old('status') == 'Inactive' ? 'selected' : '' }}>
                            Inactive
                        </option>
                    </select>

                    @error('status')
                        <div class="konten-error">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <div class="konten-modal-footer">
                <a href="{{ route('konten.index') }}"
                   class="konten-modal-btn konten-btn-back">
                    Kembali
                </a>

                <button type="submit"
                        class="konten-modal-btn konten-btn-save">
                    Simpan
                </button>
            </div>
        </form>

    </div>
</div>

@endsection