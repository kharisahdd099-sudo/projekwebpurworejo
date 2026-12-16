<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Purworejo Smart City')</title>

    {{-- FONT --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- FONT AWESOME --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        /* =====================================================
           RESET & VARIABLES
        ===================================================== */
        :root {
            --sidebar-width: 230px;
            --sidebar-collapsed-width: 60px;
            --sidebar-background: #005f92;
            --sidebar-hover: #004b73;
            --sidebar-active-bg: #003857;
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        html, body {
            margin: 0;
            padding: 0;
            min-height: 100%;
            width: 100%;
            max-width: 100%;
            overflow-x: hidden;
        }

        body {
            background: #f1f5f8;
            color: #40545b;
            font-family: 'Poppins', sans-serif;
            font-size: 13px;
        }

        /* =====================================================
           SIDEBAR - UKURAN DAN TAMPILAN TETAP
        ===================================================== */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;

            width: var(--sidebar-width);
            min-width: var(--sidebar-width);
            max-width: var(--sidebar-width);

            height: 100vh;
            background: var(--sidebar-background);
            color: #ffffff;

            z-index: 1000;
            overflow-y: auto;
            overflow-x: hidden;

            flex-shrink: 0;

            transition: width 0.3s ease,
                        min-width 0.3s ease,
                        max-width 0.3s ease;
        }

        /* LOGO DENGAN GRADASI PUTIH DI AREA ATAS */
        .sidebar-logo {
            height: 105px;
            width: 100%;

            display: flex;
            align-items: center;
            justify-content: center;

            padding: 8px;
            overflow: hidden;

            background: linear-gradient(
                180deg,
                rgba(255, 255, 255, 0.94) 0%,
                rgba(255, 255, 255, 0.78) 58%,
                rgba(255, 255, 255, 0.14) 100%
            );
            border-bottom: 1px solid rgba(255, 255, 255, 0.16);
        }

        .sidebar-logo img {
            width: 100%;
            height: 100%;
            max-width: 100%;
            max-height: 100%;

            object-fit: contain;
            display: block;
        }

        /* JUDUL MENU */
        .menu-title {
            padding: 17px 14px 11px;
            color: #cdeaff;
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            white-space: nowrap;
        }

        /* NAVIGASI */
        .sidebar-menu {
            display: flex;
            flex-direction: column;
            padding: 0 8px;
        }

        .sidebar-menu a {
            width: 100%;
            min-height: 40px;

            display: flex;
            align-items: center;
            gap: 10px;

            padding: 9px 10px;
            margin-bottom: 4px;

            color: #f4fbff;
            text-decoration: none;

            border-radius: 5px;

            font-size: 13px;
            font-weight: 600;
            line-height: 1.5;
            letter-spacing: 0.1px;

            white-space: nowrap;

            transition: background 0.2s ease,
                        color 0.2s ease,
                        transform 0.2s ease;
        }

        /* IKON */
        .sidebar-menu a i {
            width: 17px;
            min-width: 17px;
            text-align: center;
            font-size: 13px;
            flex-shrink: 0;
        }

        /* TEKS */
        .sidebar-menu a span {
            display: inline-block;
            white-space: nowrap;
        }

        /* HOVER DAN AKTIF */
        .sidebar-menu a:hover {
            background: var(--sidebar-hover);
            color: #ffffff !important;
            font-weight: 700;
            transform: translateX(2px);
        }

        .sidebar-menu a.active {
            background: var(--sidebar-active-bg);
            color: #ffffff !important;
            font-weight: 700;
        }

        /* =====================================================
           SIDEBAR COLLAPSED
        ===================================================== */
        .sidebar.collapsed {
            width: var(--sidebar-collapsed-width);
            min-width: var(--sidebar-collapsed-width);
            max-width: var(--sidebar-collapsed-width);
        }

        .sidebar.collapsed .menu-title,
        .sidebar.collapsed .sidebar-menu a span {
            display: none;
        }

        .sidebar.collapsed .sidebar-logo {
            padding: 8px;
        }

        .sidebar.collapsed .sidebar-logo img {
            width: 38px;
            height: 38px;
        }

        .sidebar.collapsed .sidebar-menu {
            padding: 0 6px;
        }

        .sidebar.collapsed .sidebar-menu a {
            justify-content: center;
            padding: 10px 0;
        }

        .sidebar.collapsed .sidebar-menu a i {
            width: auto;
            min-width: auto;
            font-size: 15px;
        }

        /* =====================================================
           MAIN CONTENT
        ===================================================== */
        .main {
            min-height: 100vh;

            margin-left: var(--sidebar-width);
            width: calc(100% - var(--sidebar-width));

            display: flex;
            flex-direction: column;

            transition: margin-left 0.3s ease,
                        width 0.3s ease;

            min-width: 0;
        }

        .main.collapsed {
            margin-left: var(--sidebar-collapsed-width);
            width: calc(100% - var(--sidebar-collapsed-width));
        }

        .main .content {
            flex: 1;
            width: 100%;
            min-width: 0;

            padding: 15px;
            box-sizing: border-box;

            overflow-x: auto;
        }

        /* =====================================================
           TOPBAR
        ===================================================== */
        .topbar {
            height: 48px;
            min-height: 48px;

            background: #ffffff;
            border-bottom: 1px solid #e3e8ea;

            display: flex;
            align-items: center;

            padding: 0 15px;
            position: relative;
            width: 100%;

            z-index: 100;
        }

        .menu-toggle {
            width: 28px;
            height: 28px;

            display: flex;
            align-items: center;
            justify-content: center;

            border: none;
            background: transparent;

            color: #587078;
            font-size: 13px;

            cursor: pointer;
            border-radius: 4px;

            transition: background 0.2s ease,
                        color 0.2s ease;

            flex-shrink: 0;
        }

        .menu-toggle:hover {
            background: #e3f2fa;
            color: var(--sidebar-background);
        }

        /* =====================================================
           USER PROFILE
        ===================================================== */
        .user-area {
            margin-left: auto;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .profile-dropdown {
            position: relative;
        }

        .profile-dropdown details {
            cursor: pointer;
        }

        .profile-info {
            display: flex;
            align-items: center;
            gap: 8px;
            list-style: none;
        }

        .profile-info::-webkit-details-marker {
            display: none;
        }

        .user-info {
            display: flex;
            flex-direction: column;
            text-align: right;
            line-height: 1.3;
        }

        .user-info strong {
            color: #425960;
            font-size: 12px;
            font-weight: 700;
        }

        .user-info span {
            color: #71858b;
            font-size: 10px;
            font-weight: 500;
        }

        .user-avatar {
            width: 30px;
            height: 30px;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 50%;
            background: #dbeefa;
            color: var(--sidebar-background);

            font-size: 12px;
            font-weight: 700;
        }

        /* DROPDOWN */
        .profile-menu {
            position: absolute;
            right: 0;
            top: 100%;

            margin-top: 5px;

            background: #ffffff;
            border: 1px solid #e3e8ea;
            border-radius: 4px;

            box-shadow: 0 4px 12px rgba(0,0,0,0.08);

            padding: 6px;
            z-index: 100;
            min-width: 120px;
        }

        .logout-button {
            width: 100%;

            background: none;
            border: none;

            padding: 8px 10px;

            color: #e11d48;
            font-family: inherit;
            font-size: 12px;
            font-weight: 600;

            text-align: left;
            cursor: pointer;
            border-radius: 3px;

            display: flex;
            align-items: center;
            gap: 6px;
        }

        .logout-button:hover {
            background: #ffe4e6;
        }

        /* =====================================================
           CARD & TABLE
        ===================================================== */
        .card {
            width: 100%;
            background: #ffffff;
            border: 1px solid #e4eaec;
            border-radius: 4px;
            padding: 12px;
            box-shadow: 0 1px 4px rgba(0,0,0,0.04);
        }

        .card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 10px;
        }

        .card-title {
            color: #29464e;
            font-size: 12px;
            font-weight: 600;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
            border: 1px solid #e1e7e9;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: #ffffff;
        }

        table th {
            background: #f8fafb;
            color: #52646a;
            font-size: 11px;
            font-weight: 600;
            padding: 8px 10px;
            border-bottom: 1px solid #dfe6e8;
            text-align: left;
            white-space: nowrap;
        }

        table td {
            color: #596b71;
            font-size: 11px;
            padding: 8px 10px;
            border-bottom: 1px solid #edf0f1;
            white-space: nowrap;
        }

        table tbody tr:hover {
            background: #f8fbfc;
        }

        /* =====================================================
           FOOTER
        ===================================================== */
        .footer {
            padding: 10px 15px;
            color: #8b9a9f;
            font-size: 10px;
            text-align: left;
            background: transparent;
        }

        /* =====================================================
           HILANGKAN BREADCRUMB DAN NAMA PENGGUNA DI HEADER
        ===================================================== */
        .content-header .breadcrumb,
        .content-header .user-name,
        .content-header .user-info,
        .content-header .username {
            display: none !important;
        }

        /* =====================================================
           RESPONSIVE MOBILE
           Sidebar tetap 230px, tetapi menjadi off-canvas
        ===================================================== */
        @media screen and (max-width: 700px) {

            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }

            .sidebar.mobile-open {
                transform: translateX(0);
            }

            .main,
            .main.collapsed {
                margin-left: 0;
                width: 100%;
            }

            .sidebar.collapsed {
                width: var(--sidebar-width);
                min-width: var(--sidebar-width);
                max-width: var(--sidebar-width);
            }

            .sidebar.collapsed .menu-title,
            .sidebar.collapsed .sidebar-menu a span {
                display: block;
            }

            .sidebar.collapsed .sidebar-menu a {
                justify-content: flex-start;
                padding: 9px 10px;
            }

            .sidebar.collapsed .sidebar-menu a i {
                width: 17px;
                min-width: 17px;
                font-size: 13px;
            }

            .sidebar.collapsed .sidebar-logo img {
                width: 100%;
                height: 100%;
            }

            .main .content {
                padding: 10px;
            }

            .topbar {
                padding: 0 10px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    @php
        $role = strtolower(trim((string) (auth()->user()->role ?? session('role', 'pegawai'))));
        $isAdmin = $role === 'admin';
    @endphp

    {{-- SIDEBAR --}}
    <aside class="sidebar" id="sidebar">

        <div class="sidebar-logo">
            <img src="{{ asset('images/logo.png') }}" alt="Purworejo Smart City">
        </div>

        <div class="menu-title">MENU</div>

        <nav class="sidebar-menu">

            {{-- PENGGUNA --}}
            <a href="{{ route('pengguna.index') }}"
               class="{{ request()->routeIs('pengguna.*') ? 'active' : '' }}">
                <i class="fa-solid fa-users"></i>
                <span>Pengguna</span>
            </a>

            {{-- KATEGORI --}}
            <a href="{{ route('kategori.index') }}"
               class="{{ request()->routeIs('kategori.*') ? 'active' : '' }}">
                <i class="fa-solid fa-layer-group"></i>
                <span>Kategori</span>
            </a>

            {{-- SUBKATEGORI --}}
            <a href="{{ route('subkategori.index') }}"
               class="{{ request()->routeIs('subkategori.*') ? 'active' : '' }}">
                <i class="fa-solid fa-list"></i>
                <span>Subkategori</span>
            </a>

            {{-- KONTEN --}}
            <a href="{{ route('konten.index') }}"
               class="{{ request()->routeIs('konten.*') ? 'active' : '' }}">
                <i class="fa-solid fa-file-lines"></i>
                <span>Konten</span>
            </a>

            {{-- PROMOTOR --}}
            <a href="{{ route('promotor.index') }}"
               class="{{ request()->routeIs('promotor.*') ? 'active' : '' }}">
                <i class="fa-solid fa-bullhorn"></i>
                <span>Promotor</span>
            </a>

            {{-- DASHBOARD PROMOTOR --}}
            <a href="{{ route('webpromotor.dashboard') }}"
               class="{{ request()->routeIs('webpromotor.*') ? 'active' : '' }}">
                <i class="fa-solid fa-chart-line"></i>
                <span>Dashboard Promotor</span>
            </a>

            {{-- ADMIN --}}
            @if($isAdmin)
                <a href="{{ route('admin.index') }}"
                   class="{{ request()->routeIs('admin.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-user-shield"></i>
                    <span>Admin</span>
                </a>
            @endif

        </nav>
    </aside>

    {{-- MAIN CONTENT --}}
    <main class="main" id="mainContent">

        {{-- TOPBAR --}}
        <header class="topbar">

            <button
                type="button"
                class="menu-toggle"
                id="menuToggle"
                aria-label="Buka atau tutup sidebar"
                aria-expanded="true"
                title="Buka atau tutup menu">

                <i class="fa-solid fa-bars"></i>
            </button>

            <div class="user-area">

                <div class="profile-dropdown">

                    <details>
                        <summary class="profile-info">

                            <div class="user-info">
                                <strong>{{ auth()->user()->username ?? 'Pengguna' }}</strong>
                                <span>{{ $isAdmin ? 'Admin Sistem' : 'Pegawai' }}</span>
                            </div>

                            <div class="user-avatar">
                                {{ strtoupper(substr(auth()->user()->username ?? 'P', 0, 1)) }}
                            </div>

                        </summary>

                        <div class="profile-menu">

                            <form action="{{ route('logout') }}" method="POST">
                                @csrf

                                <button type="submit" class="logout-button">
                                    <i class="fas fa-sign-out-alt"></i>
                                    Logout
                                </button>
                            </form>

                        </div>
                    </details>

                </div>

            </div>
        </header>

        {{-- CONTENT --}}
        <section class="content">
            @yield('content')
        </section>

        {{-- FOOTER --}}
        <footer class="footer">
            Purworejo v2.4.0 © 2025
        </footer>

    </main>

    {{-- SCRIPT SIDEBAR --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const menuToggle = document.getElementById('menuToggle');
            const sidebar = document.getElementById('sidebar');
            const main = document.getElementById('mainContent');

            if (!menuToggle || !sidebar || !main) return;

            function updateSidebar() {

                const isMobile = window.innerWidth <= 700;

                if (isMobile) {
                    sidebar.classList.remove('collapsed');
                    main.classList.remove('collapsed');
                    sidebar.classList.remove('mobile-open');

                    menuToggle.setAttribute('aria-expanded', 'false');

                } else {
                    sidebar.classList.remove('mobile-open');
                    sidebar.classList.remove('collapsed');
                    main.classList.remove('collapsed');

                    menuToggle.setAttribute('aria-expanded', 'true');
                }
            }

            menuToggle.addEventListener('click', function () {

                const isMobile = window.innerWidth <= 700;

                if (isMobile) {

                    sidebar.classList.toggle('mobile-open');

                    const isOpen = sidebar.classList.contains('mobile-open');

                    menuToggle.setAttribute(
                        'aria-expanded',
                        isOpen ? 'true' : 'false'
                    );

                } else {

                    sidebar.classList.toggle('collapsed');
                    main.classList.toggle('collapsed');

                    const isOpen = !sidebar.classList.contains('collapsed');

                    menuToggle.setAttribute(
                        'aria-expanded',
                        isOpen ? 'true' : 'false'
                    );
                }
            });

            window.addEventListener('resize', updateSidebar);

            updateSidebar();

        });
    </script>

    @stack('scripts')

<script src="{{ asset('js/modal-scroll-nav.js') }}"></script>
</body>
</html>