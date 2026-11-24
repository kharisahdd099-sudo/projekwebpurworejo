
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Pengguna</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #27313d;
            background: #f1f3f5;
        }

        .modal {
            width: 100%;
            background: #fff;
            border: 1px solid #c9cdd1;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .12);
        }

        .modal-header {
            height: 32px;
            padding: 8px 14px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #d9dce0;
        }

        .modal-header h3 {
            margin: 0;
            font-size: 12px;
            font-weight: normal;
        }

        .close {
            text-decoration: none;
            color: #89919a;
            font-size: 15px;
        }

        .modal-body {
            padding: 10px 13px 12px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 80px minmax(0, 1fr);
            align-items: center;
            gap: 10px;
            margin-bottom: 6px;
        }

        .form-row label {
            font-size: 9px;
            font-weight: bold;
        }

        .form-row input,
        .form-row select {
            width: 100%;
            height: 25px;
            padding: 4px 6px;
            border: 1px solid #dce0e5;
            border-radius: 2px;
            background: #fff;
            color: #3e4650;
            font-family: Arial, sans-serif;
            font-size: 10px;
            outline: none;
        }

        .form-row input:focus,
        .form-row select:focus {
            border-color: #c477bc;
        }

        .form-row select {
            cursor: pointer;
        }

        .error {
            grid-column: 2;
            color: #d9534f;
            font-size: 11px;
            margin-top: -3px;
        }

        .validation-message {
            color: #d9534f;
            font-size: 11px;
            margin-bottom: 10px;
        }

        .modal-footer {
            display: flex;
            justify-content: flex-end;
            gap: 6px;
            padding-top: 8px;
        }

        .btn {
            min-width: 60px;
            padding: 7px 12px;
            border: 1px solid transparent;
            border-radius: 2px;
            font-size: 10px;
            text-align: center;
            text-decoration: none;
            cursor: pointer;
        }

        .btn-back {
            background: #fff;
            border-color: #dfe3e7;
            color: #56606b;
        }

        .btn-save {
            background: #659d32;
            border-color: #659d32;
            color: #fff;
        }

        .btn-save:hover {
            background: #4f8126;
        }

        @media (max-width: 360px) {
            .form-row {
                grid-template-columns: 65px minmax(0, 1fr);
            }
        }
    </style>
</head>

<body>

<div class="modal">

    <div class="modal-header">
        <h3>Tambah Pengguna</h3>

        <a href="{{ route('pengguna.index') }}"
           class="close"
           aria-label="Tutup">&times;</a>
    </div>

    <div class="modal-body">

        @if ($errors->any())
            <div class="validation-message">
                Periksa kembali data yang Anda masukkan.
            </div>
        @endif

        <form action="{{ route('pengguna.store') }}" method="POST">
            @csrf

            {{-- USERNAME --}}
            <div class="form-row">
                <label for="username">Username</label>

                <input
                    type="text"
                    id="username"
                    name="username"
                    value="{{ old('username') }}"
                    required
                    autofocus
                >

                @error('username')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            {{-- PASSWORD --}}
            <div class="form-row">
                <label for="password">Password</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    required
                >

                @error('password')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            {{-- PENGGUNA --}}
            <div class="form-row">
                <label for="pengguna">Pengguna</label>

                <input
                    type="text"
                    id="pengguna"
                    name="pengguna"
                    value="{{ old('pengguna') }}"
                    required
                >

                @error('pengguna')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            
            {{-- APLIKASI --}}
            <div class="form-row">
                <label for="aplikasi">Aplikasi</label>

                <select id="aplikasi" name="aplikasi" required>
                    <option value="">Silakan Pilih</option>

                    <option value="e-Government"
                        {{ old('aplikasi') == 'e-Government' ? 'selected' : '' }}>
                        e-Government
                    </option>

                    <option value="Website"
                        {{ old('aplikasi') == 'Website' ? 'selected' : '' }}>
                        Website
                    </option>

                    <option value="Smart City"
                        {{ old('aplikasi') == 'Smart City' ? 'selected' : '' }}>
                        Smart City
                    </option>
                </select>

                @error('aplikasi')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            {{-- STATUS --}}
            <div class="form-row">
                <label for="status">Status</label>

                <select id="status" name="status" required>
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
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            
            {{-- ROLE --}}
            <div class="form-row">
                <label for="role">Role</label>

                <select id="role" name="role" required>
                    <option value="">Silakan Pilih</option>

                    <option value="pegawai"
                        {{ old('role') == 'pegawai' ? 'selected' : '' }}>
                        Pegawai
                    </option>

                    <option value="admin"
                        {{ old('role') == 'admin' ? 'selected' : '' }}>
                        Admin
                    </option>
                </select>

                @error('role')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>


            {{-- TOMBOL --}}
            <div class="modal-footer">
                <a href="{{ route('pengguna.index') }}"
                   class="btn btn-back">
                    Kembali
                </a>

                <button type="submit" class="btn btn-save">
                    Simpan
                </button>
            </div>

        </form>

    </div>
</div>

</body>
</html>
