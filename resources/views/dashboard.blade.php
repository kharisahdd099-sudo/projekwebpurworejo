<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard e-Government</title>

    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap"
        rel="stylesheet"
    >

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
    >

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Poppins, sans-serif;
            background: #f5f6fa;
        }

        /* NAVBAR */
        .navbar {
            min-height: 65px;
            background: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, .08);
        }

        .navbar-title {
            color: #74309a;
            font-weight: 700;
            font-size: 18px;
        }

        /* LOGOUT */
        .logout {
            background: #ff5b08;
            color: white;
            border: none;
            padding: 9px 18px;
            border-radius: 6px;
            cursor: pointer;
            font-family: Poppins, sans-serif;
        }

        .logout:hover {
            background: #e84e00;
        }

        /* CONTENT */
        .content {
            padding: 30px;
        }

        /* WELCOME */
        .welcome {
            background: linear-gradient(135deg, #74309a, #9226a5);
            color: white;
            padding: 30px;
            border-radius: 12px;
            margin-bottom: 25px;
        }

        .welcome h1 {
            margin-top: 0;
            margin-bottom: 10px;
            font-size: 30px;
        }

        .welcome p {
            margin-bottom: 0;
            font-size: 16px;
        }

        /* CARDS */
        .cards {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 20px;
        }

        .card {
            display: block;
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, .06);
            text-decoration: none;
            color: #222;
            transition: .2s;
            cursor: pointer;
        }

        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 7px 20px rgba(0, 0, 0, .12);
        }

        .card h3 {
            color: #74309a;
            margin-top: 0;
            margin-bottom: 10px;
            font-size: 20px;
        }

        .card p {
            margin: 0;
            color: #444;
            line-height: 1.6;
        }

        /* ICON */
        .card-icon {
            width: 45px;
            height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f0e5f5;
            color: #74309a;
            border-radius: 8px;
            margin-bottom: 15px;
            font-size: 20px;
        }

        /* RESPONSIVE */
        @media (max-width: 800px) {
            .cards {
                grid-template-columns: 1fr;
            }

            .content {
                padding: 20px;
            }

            .welcome h1 {
                font-size: 24px;
            }

            .navbar {
                padding: 0 20px;
            }
        }
    </style>
</head>

<body>

    {{-- NAVBAR --}}
    <nav class="navbar">
        <div class="navbar-title">
            Dashboard e-Government
        </div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf

            <button type="submit" class="logout">
                Keluar
            </button>
        </form>
    </nav>

    {{-- CONTENT --}}
    <main class="content">

        {{-- WELCOME --}}
        @php
            $akun = Auth::user();

            $namaTampil = $akun->pengguna
                ?? $akun->name
                ?? $akun->username
                ?? 'Pengguna';

            $roleTampil = $akun->role ?? 'pegawai';
        @endphp

        <div class="welcome">
            <h1>
                Selamat Datang, {{ $namaTampil }}
            </h1>

            <p>
                Anda login sebagai
                <strong>
                    {{ strtolower($roleTampil) === 'admin' ? 'admin' : 'pegawai' }}
                </strong>
            </p>
        </div>

        {{-- CARDS --}}
        <div class="cards">

            {{-- PENGGUNA --}}
            <a href="{{ route('pengguna.index') }}" class="card">
                <div class="card-icon">
                    <i class="fa-solid fa-users"></i>
                </div>

                <h3>Pengguna</h3>

                <p>Manajemen data pengguna sistem.</p>
            </a>

            {{-- KATEGORI --}}
            <a href="{{ route('kategori.index') }}" class="card">
                <div class="card-icon">
                    <i class="fa-solid fa-layer-group"></i>
                </div>

                <h3>Kategori</h3>

                <p>Manajemen kategori informasi.</p>
            </a>

            {{-- PUBLIKASI --}}
            <a href="{{ route('konten.index') }}" class="card">
                <div class="card-icon">
                    <i class="fa-solid fa-file-lines"></i>
                </div>

                <h3>Publikasi</h3>

                <p>Manajemen publikasi informasi.</p>
            </a>

            {{-- DASHBOARD PROMOTOR --}}
            <a href="{{ route('webpromotor.dashboard') }}" class="card">
                <div class="card-icon">
                    <i class="fa-solid fa-chart-line"></i>
                </div>

                <h3>Dashboard Promotor</h3>

                <p>Buka Purworejo Dalam Monitor.</p>
            </a>

        </div>
    </main>

</body>
</html>