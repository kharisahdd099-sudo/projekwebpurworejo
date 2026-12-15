<!DOCTYPE html>
<html lang="id">
<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Promotor - Admin Purworejo Smart City</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <!-- Google Fonts: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background-color: #f4f6f9;
            color: #333333;
        }

        /* Sidebar Transition */
        #sidebar {
            transition: all 0.25s ease-in-out;
        }
        .sidebar-collapsed #sidebar {
            margin-left: -245px;
        }

        /* Custom Table Styling */
        .data-table th {
            background-color: #ffffff;
            border: 1px solid #dee2e6;
            border-bottom: 2px solid #dee2e6;
            font-size: 13px;
            font-weight: 700;
            color: #212529;
            padding: 10px 8px;
            user-select: none;
            cursor: pointer;
        }
        .data-table td {
            border: 1px solid #dee2e6;
            font-size: 13px;
            color: #212529;
            padding: 8px;
            vertical-align: top;
            background-color: #ffffff;
        }
        .data-table tbody tr:hover td {
            background-color: #f8f9fa;
        }

        /* MODAL TAMBAH DATA */
        #formModal .modal-content-promotor {
            width: 100%;
            max-width: 720px;
            background: #fff;
            border: 1px solid #555;
            border-radius: 4px;
            overflow: hidden;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.25);
            animation: modalMasuk 0.2s ease-out;
            transition: max-width 0.25s ease;
        }

        #formModal .modal-content-promotor.mode-frame {
            max-width: 600px;
        }

        #formModal .modal-header-promotor {
            min-height: 54px;
            padding: 12px 15px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #fff;
            border-bottom: 3px solid #29a9df;
        }

        #formModal .modal-header-promotor h3 {
            margin: 0;
            color: #333;
            font-size: 20px;
            font-weight: 400;
        }

        #formModal .modal-close-promotor {
            border: none;
            background: transparent;
            color: #bbb;
            font-size: 17px;
            cursor: pointer;
        }

        #formModal .modal-close-promotor:hover {
            color: #555;
        }

        #formModal .modal-body-promotor {
            padding: 14px 20px;
            background: #fff;
        }

        #formModal .form-row-promotor {
            display: grid;
            grid-template-columns: 25% 75%;
            align-items: center;
            margin-bottom: 10px;
        }

        /* Mode Vertikal saat Frame dipilih */
        #formModal .modal-content-promotor.mode-frame .form-row-promotor {
            grid-template-columns: 1fr;
            gap: 4px;
        }

        #formModal .form-row-promotor label {
            font-size: 12px;
            font-weight: 600;
            color: #333;
            padding-right: 12px;
        }

        #formModal .form-row-promotor input,
        #formModal .form-row-promotor select,
        #formModal .form-row-promotor textarea {
            width: 100%;
            min-height: 32px;
            padding: 5px 8px;
            border: 1px solid #bcbcbc;
            border-radius: 3px;
            background: #fff;
            color: #333;
            font-family: Arial, sans-serif;
            font-size: 12px;
            outline: none;
            box-sizing: border-box;
        }

        #formModal .form-row-promotor input:focus,
        #formModal .form-row-promotor select:focus,
        #formModal .form-row-promotor textarea:focus {
            border-color: #29a9df;
            box-shadow: 0 0 0 2px rgba(41, 169, 223, 0.15);
        }

        #formModal .form-row-promotor textarea {
            resize: vertical;
            min-height: 48px;
        }

        #formModal .modal-footer-promotor {
            min-height: 58px;
            padding: 10px 22px;
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 8px;
            background: #fff;
            border-top: 1px solid #ddd;
        }

        #formModal .btn-kembali-promotor,
        #formModal .btn-simpan-promotor {
            padding: 7px 14px;
            border-radius: 3px;
            font-size: 12px;
            cursor: pointer;
        }

        #formModal .btn-kembali-promotor {
            color: #333;
            background: #fff;
            border: 1px solid #ccc;
        }

        #formModal .btn-kembali-promotor:hover {
            background: #f2f2f2;
        }

        #formModal .btn-simpan-promotor {
            color: #fff;
            background: #70a536;
            border: 1px solid #70a536;
            font-weight: 600;
        }

        #formModal .btn-simpan-promotor:hover {
            background: #5f902b;
        }

        #formModal .btn-simpan-promotor:disabled {
            opacity: 0.7;
            cursor: not-allowed;
        }

        @keyframes modalMasuk {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 600px) {
            #formModal .modal-body-promotor {
                padding: 12px;
            }
            #formModal .form-row-promotor {
                grid-template-columns: 1fr;
                gap: 5px;
            }
            #formModal .form-row-promotor label {
                padding-right: 0;
            }
        }
    </style>
</head>
<body class="overflow-x-hidden">

    <div class="flex min-h-screen" id="app-wrapper">
        <!-- LEFT SIDEBAR -->
        <aside id="sidebar" class="w-[245px] shrink-0 bg-[#026597] text-white flex flex-col select-none z-30">
            <!-- Brand / Logo Area -->
            <div class="px-2.5 py-2 border-b border-white/15 flex items-center justify-center"
                 style="background: linear-gradient(180deg, #f3f7fa 0%, #c6dfee 65%, #3d8bb8 100%);">
                <a href="{{ url('/promotor') }}" class="flex items-center justify-center w-full">
                    <img src="{{ asset('images/logo.png') }}" alt="Purworejo Smart City" class="h-[64px] w-auto max-w-full object-contain mx-auto">
                </a>
            </div>

            <!-- Section Label -->
            <div class="px-5 pt-5 pb-3 text-[12px] font-bold uppercase tracking-wider text-white/95">
                MENU
            </div>

            <!-- Navigation Menu -->
            <nav class="flex-1 px-3 text-[13.5px] font-medium">
                <ul class="space-y-1.5">
                    <li>
                        <a href="{{ url('/pengguna') }}"
                        class="flex items-center gap-3.5 px-3.5 py-2.5 rounded-[5px] transition-colors {{ request()->is('pengguna*') ? 'bg-[#014366] text-white font-semibold shadow-xs' : 'text-white/95 hover:bg-[#01527c] hover:text-white' }}">
                            <span class="w-5 h-5 flex items-center justify-center shrink-0">
                                <svg class="w-[19px] h-[19px] fill-current" viewBox="0 0 24 24">
                                    <path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/>
                                </svg>
                            </span>
                            <span>Pengguna</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ url('/kategori') }}"
                        class="flex items-center gap-3.5 px-3.5 py-2.5 rounded-[5px] transition-colors {{ request()->is('kategori*') ? 'bg-[#014366] text-white font-semibold shadow-xs' : 'text-white/95 hover:bg-[#01527c] hover:text-white' }}">
                            <span class="w-5 h-5 flex items-center justify-center shrink-0">
                                <svg class="w-[19px] h-[19px] fill-current" viewBox="0 0 24 24">
                                    <path d="M11.99 18.54l-7.37-5.73L3 14.07l9 7 9-7-1.63-1.27-7.38 5.74zM12 16l7.36-5.73L21 9l-9-7-9 7 1.63 1.27L12 16z"/>
                                </svg>
                            </span>
                            <span>Kategori</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ url('/subkategori') }}"
                        class="flex items-center gap-3.5 px-3.5 py-2.5 rounded-[5px] transition-colors {{ request()->is('subkategori*') ? 'bg-[#014366] text-white font-semibold shadow-xs' : 'text-white/95 hover:bg-[#01527c] hover:text-white' }}">
                            <span class="w-5 h-5 flex items-center justify-center shrink-0">
                                <svg class="w-[19px] h-[19px] fill-current" viewBox="0 0 24 24">
                                    <path d="M4 10.5c-.83 0-1.5.67-1.5 1.5s.67 1.5 1.5 1.5 1.5-.67 1.5-1.5-.67-1.5-1.5-1.5zm0-6c-.83 0-1.5.67-1.5 1.5S3.17 7.5 4 7.5 5.5 6.83 5.5 6 4.83 4.5 4 4.5zm0 12c-.83 0-1.5.68-1.5 1.5s.68 1.5 1.5 1.5 1.5-.68 1.5-1.5-.67-1.5-1.5-1.5zM7 19h14v-2H7v2zm0-6h14v-2H7v2zm0-8v2h14V5H7z"/>
                                </svg>
                            </span>
                            <span>Subkategori</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ url('/konten') }}"
                        class="flex items-center gap-3.5 px-3.5 py-2.5 rounded-[5px] transition-colors {{ request()->is('konten*') ? 'bg-[#014366] text-white font-semibold shadow-xs' : 'text-white/95 hover:bg-[#01527c] hover:text-white' }}">
                            <span class="w-5 h-5 flex items-center justify-center shrink-0">
                                <svg class="w-[19px] h-[19px] fill-current" viewBox="0 0 24 24">
                                    <path d="M14 2H6c-1.1 0-1.99.9-1.99 2L4 20c0 1.1.89 2 1.99 2H18c1.1 0 2-.9 2-2V8l-6-6zm2 16H8v-2h8v2zm0-4H8v-2h8v2zm-3-5V3.5L18.5 9H13z"/>
                                </svg>
                            </span>
                            <span>Konten</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ url('/promotor') }}"
                        class="flex items-center gap-3.5 px-3.5 py-2.5 rounded-[5px] bg-[#014366] text-white font-semibold shadow-xs transition-colors">
                            <span class="w-5 h-5 flex items-center justify-center shrink-0">
                                <svg class="w-[19px] h-[19px] fill-current" viewBox="0 0 24 24">
                                    <path d="M18 11v2h4v-2h-4zm-2 6.61c.96.71 2.21 1.65 3.2 2.39.4-.53.8-1.07 1.2-1.6-.99-.74-2.24-1.68-3.2-2.4-.4.54-.8 1.08-1.2 1.61zM20.4 5.6c-.4-.53-.8-1.07-1.2-1.6-.99.74-2.24 1.68-3.2 2.4.4.53.8 1.07 1.2 1.6.96-.72 2.21-1.65 3.2-2.4zM4 9c-1.1 0-2 .9-2 2v2c0 1.1.9 2 2 2h1l5 3V6L5 9H4zm11.5 3c0-1.33-.58-2.53-1.5-3.35v6.69c.92-.81 1.5-2.01 1.5-3.34z"/>
                                </svg>
                            </span>
                            <span>Promotor</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ url('/admin') }}"
                        class="flex items-center gap-3.5 px-3.5 py-2.5 rounded-[5px] transition-colors {{ request()->is('admin*') ? 'bg-[#014366] text-white font-semibold shadow-xs' : 'text-white/95 hover:bg-[#01527c] hover:text-white' }}">
                            <span class="w-5 h-5 flex items-center justify-center shrink-0">
                                <svg class="w-[19px] h-[19px] fill-current" viewBox="0 0 24 24">
                                    <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h9.5c-.32-.61-.5-1.31-.5-2.05 0-1.65.87-3.09 2.18-3.91-.99-.03-2.1-.04-3.18-.04zm7.5-1.5L16 14v3c0 2.21 1.49 4.27 3.5 4.77 2.01-.5 3.5-2.56 3.5-4.77v-3l-3.5-1.5z"/>
                                </svg>
                            </span>
                            <span>Admin</span>
                        </a>
                    </li>
                </ul>
            </nav>
        </aside>

        <!-- MAIN CONTENT AREA -->
        <div class="flex-1 flex flex-col min-w-0 bg-[#f8f9fa]">
            <!-- TOP HEADER BAR -->
            <header class="h-[52px] bg-white border-b border-gray-200 px-4 flex items-center justify-between sticky top-0 z-20">
                <button id="toggleSidebarBtn" class="text-gray-700 hover:text-black p-2 rounded focus:outline-none" title="Toggle Sidebar">
                    <i class="fa-solid fa-bars text-lg"></i>
                </button>
                <div class="flex items-center gap-2 cursor-pointer hover:bg-gray-100 px-2 py-1 rounded">
                    <div class="w-7 h-7 rounded-full bg-gray-200 border border-gray-300 flex items-center justify-center overflow-hidden">
                        <svg class="w-6 h-6 text-gray-400 mt-1" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                        </svg>
                    </div>
                    <span class="text-[13px] text-gray-600 font-medium">Khari</span>
                </div>
            </header>

            <!-- PAGE CONTENT -->
            <main class="p-4 md:p-5 flex-1">
                <h1 class="text-[22px] font-normal text-[#333333] mb-4">Menu Promotor</h1>

                <!-- BOX 1: HEADER INFO -->
                <section class="bg-white border border-[#0088cc] rounded-[6px] p-4 md:p-5 mb-5 shadow-xs">
                    <div class="space-y-3">
                        <div class="grid grid-cols-1 md:grid-cols-12 gap-2 items-center">
                            <label class="md:col-span-3 text-[13px] font-bold text-[#212529]">Menu</label>
                            <div class="md:col-span-9">
                                <input type="text" id="headerMenu" value="{{ $promotor->menu ?? '' }}" readonly
                                    class="w-full bg-[#e9ecef] border border-[#ced4da] rounded-[3px] px-3 py-1.5 text-[13px] text-[#212529] focus:outline-none">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-12 gap-2 items-start">
                            <label class="md:col-span-3 text-[13px] font-bold text-[#212529] pt-1">Deskripsi</label>
                            <div class="md:col-span-9">
                                <textarea id="headerDeskripsi" rows="2" readonly
                                    class="w-full bg-[#e9ecef] border border-[#ced4da] rounded-[3px] px-3 py-1.5 text-[13px] text-[#212529] focus:outline-none resize-y max-h-[70px] overflow-y-auto">{{ $promotor->deskripsi ?? '' }}</textarea>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-12 gap-2 items-center">
                            <label class="md:col-span-3 text-[13px] font-bold text-[#212529]">Status</label>
                            <div class="md:col-span-9">
                                <input type="text" id="headerStatus" value="{{ $promotor->status ?? '' }}" readonly
                                    class="w-full bg-[#e9ecef] border border-[#ced4da] rounded-[3px] px-3 py-1.5 text-[13px] text-[#212529] focus:outline-none">
                            </div>
                        </div>
                    </div>
                </section>

                <!-- BOX 2: TABLE & CONTROLS -->
                <section class="bg-white border border-[#0088cc] rounded-[6px] p-4 md:p-5 shadow-xs">
                    <div class="flex flex-wrap items-center gap-2 mb-3">
                        <button type="button" onclick="openAddModal()"
                            class="bg-[#1976d2] hover:bg-[#1565c0] text-white text-[13px] font-medium px-3.5 py-1.5 rounded-[4px] inline-flex items-center gap-1.5 transition-colors shadow-xs">
                            <i class="fa-solid fa-circle-plus"></i>
                            <span>Tambah</span>
                        </button>
                        <button type="button" onclick="openPreviewModal()"
                            class="bg-[#ab47bc] hover:bg-[#9c27b0] text-white text-[13px] font-medium px-3.5 py-1.5 rounded-[4px] inline-flex items-center gap-1.5 transition-colors shadow-xs">
                            <i class="fa-solid fa-list-ul"></i>
                            <span>Preview</span>
                        </button>
                    </div>

                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-3">
                        <div class="inline-flex rounded-[3px] border border-gray-300 bg-white overflow-hidden w-fit">
                            <button type="button" onclick="copyTableData()" class="px-3 py-1 text-[12px] text-gray-700 hover:bg-gray-100 border-r border-gray-300 transition-colors">Copy</button>
                            <button type="button" onclick="exportCSV()" class="px-3 py-1 text-[12px] text-gray-700 hover:bg-gray-100 border-r border-gray-300 transition-colors">CSV</button>
                            <button type="button" onclick="openPreviewModal()" class="px-3 py-1 text-[12px] text-gray-700 hover:bg-gray-100 transition-colors">Preview</button>
                        </div>

                        <div class="flex flex-wrap items-center gap-2 text-[13px] text-gray-700">
                            <label for="searchInput" class="font-normal">Cari</label>
                            <input type="text" id="searchInput"
                                oninput="currentPage = 1; renderTable()"
                                class="border border-gray-300 rounded-[3px] px-2.5 py-1 text-[13px] w-40 sm:w-44 focus:outline-none focus:border-[#0088cc]">
                            <select id="pageLengthSelect"
                                onchange="currentPage = 1; renderTable()"
                                class="border border-gray-300 rounded-[3px] px-2 py-1 text-[13px] bg-white focus:outline-none focus:border-[#0088cc]">
                                <option value="10">10</option>
                                <option value="20" selected>20</option>
                                <option value="50">50</option>
                                <option value="100">100</option>
                            </select>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full border-collapse data-table" id="promotorDataTable">
                            <thead>
                                <tr>
                                    <th class="w-11 text-left" onclick="sortTable('order')">
                                        <div class="flex items-center justify-between"><span>No</span><i class="fa-solid fa-sort text-gray-300 text-[11px]"></i></div>
                                    </th>
                                    <th class="w-20 text-center cursor-default">Aksi</th>
                                    <th class="w-16 text-left" onclick="sortTable('order')">
                                        <div class="flex items-center justify-between"><span>Order</span><i class="fa-solid fa-sort text-gray-300 text-[11px]"></i></div>
                                    </th>
                                    <th class="w-24 text-left" onclick="sortTable('tipe')">
                                        <div class="flex items-center justify-between"><span>Tipe</span><i class="fa-solid fa-sort text-gray-300 text-[11px]"></i></div>
                                    </th>
                                    <th class="w-56 text-left" onclick="sortTable('url')">
                                        <div class="flex items-center justify-between"><span>URL</span><i class="fa-solid fa-sort text-gray-300 text-[11px]"></i></div>
                                    </th>
                                    <th class="w-12 text-left" onclick="sortTable('col')">
                                        <div class="flex items-center justify-between"><span>Col</span><i class="fa-solid fa-sort text-gray-300 text-[11px]"></i></div>
                                    </th>
                                    <th class="min-w-[210px] text-left" onclick="sortTable('nama')">
                                        <div class="flex items-center justify-between"><span>Nama</span><i class="fa-solid fa-sort text-gray-300 text-[11px]"></i></div>
                                    </th>
                                    <th class="w-56 text-left" onclick="sortTable('deskripsi')">
                                        <div class="flex items-center justify-between"><span>Deskripsi</span><i class="fa-solid fa-sort text-gray-300 text-[11px]"></i></div>
                                    </th>
                                    <th class="w-20 text-left" onclick="sortTable('status')">
                                        <div class="flex items-center justify-between"><span>Status</span><i class="fa-solid fa-sort text-gray-300 text-[11px]"></i></div>
                                    </th>
                                </tr>
                            </thead>
                            <tbody id="tableBody">
                                <!-- Dynamic rows -->
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3 flex flex-col sm:flex-row items-center justify-between text-[12px] text-gray-600 gap-2">
                        <div id="tableInfo">
                            Menampilkan 0 sampai 0 dari 0 entri
                        </div>

                        <div id="paginationContainer"
                             class="flex items-center gap-1 flex-wrap justify-center">
                        </div>
                    </div>
                </section>
            </main>
        </div>
    </div>

    <!-- MODAL TAMBAH / EDIT DATA -->
    <div id="formModal" class="fixed inset-0 bg-black/40 hidden items-center justify-center z-50 p-3">
        <div id="modalContentPromotor" class="modal-content-promotor">
            <div class="modal-header-promotor">
                <h3 id="modalTitle">Tambah Menu Data</h3>
                <button type="button" onclick="closeFormModal()" class="modal-close-promotor">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <form id="promotorForm" onsubmit="handleFormSubmit(event)">
                <input type="hidden" id="editItemId">
                <div class="modal-body-promotor">
                    <div class="form-row-promotor">
                        <label for="inputOrder">Order</label>
                        <input type="number" id="inputOrder" required min="1">
                    </div>
                    <div class="form-row-promotor">
                        <label for="inputTipe">Tipe</label>
                        <select id="inputTipe" required onchange="toggleFrameFields()">
                            <option value="">Silahkan Pilih</option>
                            <option value="Chart Line">Chart Line</option>
                            <option value="Chart Pie">Chart Pie</option>
                            <option value="Chart Bar">Chart Bar</option>
                            <option value="Datatable">Datatable</option>
                            <option value="Frame">Frame</option>
                        </select>
                    </div>
                    <div id="rowInputHeight" class="form-row-promotor" style="display: none;">
                        <label for="inputHeight">Height (px)</label>
                        <input type="number" id="inputHeight" min="100">
                    </div>
                    <div class="form-row-promotor">
                        <label for="inputUrl">URL</label>
                        <textarea id="inputUrl" required rows="2"></textarea>
                    </div>
                    <div class="form-row-promotor">
                        <label for="inputCol">Col</label>
                        <select id="inputCol" required>
                            @for ($i = 1; $i <= 12; $i++)
                                <option value="{{ $i }}">{{ $i }}</option>
                            @endfor
                        </select>
                    </div>
                    <div class="form-row-promotor">
                        <label for="inputNama">Nama</label>
                        <input type="text" id="inputNama" required>
                    </div>
                    <div class="form-row-promotor">
                        <label for="inputDeskripsi">Deskripsi</label>
                        <textarea id="inputDeskripsi" rows="3"></textarea>
                    </div>
                    <div class="form-row-promotor">
                        <label for="inputStatus">Status</label>
                        <select id="inputStatus">
                            <option value="Active">Active</option>
                            <option value="Disable">Disable</option>
                        </select>
                    </div>
                </div>

                <div class="modal-footer-promotor">
                    <button type="button" onclick="closeFormModal()" class="btn-kembali-promotor">Kembali</button>
                    <button type="submit" id="btnSimpanPromotor" class="btn-simpan-promotor">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL PREVIEW TAMPILAN PUBLIK -->
    <div id="previewModal" class="fixed inset-0 bg-black/60 hidden items-center justify-center z-50 p-4">
        <div class="bg-gray-100 rounded-lg shadow-2xl w-full max-w-5xl max-h-[90vh] flex flex-col overflow-hidden">
            <div class="bg-[#004d5b] text-white px-5 py-3.5 flex items-center justify-between shrink-0">
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-desktop text-cyan-300"></i>
                    <h3 class="text-[15px] font-semibold">Pratinjau Tampilan Publik</h3>
                </div>
                <button type="button" onclick="closePreviewModal()" class="text-white/80 hover:text-white text-lg"><i class="fa-solid fa-xmark"></i></button>
            </div>
            <div class="p-5 overflow-y-auto space-y-5 flex-1" id="previewContainer"></div>
            <div class="bg-white border-t border-gray-200 px-5 py-3 flex justify-between items-center shrink-0 text-[12px] text-gray-500">
                <span>Menampilkan item dengan status <strong>Active</strong>.</span>
                <button type="button" onclick="closePreviewModal()" class="px-4 py-1.5 bg-gray-700 hover:bg-gray-800 text-white rounded text-[13px]">Tutup Pratinjau</button>
            </div>
        </div>
    </div>

    <script>
        const storeUrl = @json(route('promotor.details.store', $promotor->id ?? 1));
        const updateUrl = @json(route('promotor.details.update', ['promotor' => $promotor->id ?? 1, 'detail' => '__ID__']));
        const deleteUrl = @json(route('promotor.details.destroy', ['promotor' => $promotor->id ?? 1, 'detail' => '__ID__']));
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

        let promotorItems = @js(isset($details) ? $details->map(fn ($detail) => [
            'id' => $detail->id,
            'order' => (int) ($detail->urutan ?? $detail->order ?? 1),
            'tipe' => $detail->tipe ?? '',
            'height' => $detail->height ?? null,
            'url' => $detail->url ?? '',
            'col' => (int) ($detail->col ?? 1),
            'nama' => $detail->nama ?? '',
            'deskripsi' => $detail->deskripsi ?? '',
            'status' => $detail->status ?? 'Disable',
        ])->values()->toArray() : []);

        let sortDirection = 1;
        let currentSortField = 'order';

        // Variabel pagination
        let currentPage = 1;
        let filteredItems = [];

        function toggleFrameFields() {
            const tipe = document.getElementById('inputTipe').value;
            const modalBox = document.getElementById('modalContentPromotor');
            const rowHeight = document.getElementById('rowInputHeight');
            const inputHeight = document.getElementById('inputHeight');

            if (tipe === 'Frame') {
                modalBox.classList.add('mode-frame');
                rowHeight.style.display = 'grid';
                inputHeight.required = true;
            } else {
                modalBox.classList.remove('mode-frame');
                rowHeight.style.display = 'none';
                inputHeight.required = false;
                inputHeight.value = '';
            }
        }

        function showModal(modalId) {
            const modal = document.getElementById(modalId);
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeModal(modalId) {
            const modal = document.getElementById(modalId);
            modal.classList.remove('flex');
            modal.classList.add('hidden');
        }

        function closeFormModal() { closeModal('formModal'); }
        function closePreviewModal() { closeModal('previewModal'); }

        function openPreviewModal() {
            const container = document.getElementById('previewContainer');
            const activeItems = promotorItems.filter(i => i.status === 'Active');
            if (!activeItems.length) {
                container.innerHTML = '<div class="text-center text-gray-500 py-8">Belum ada data dengan status Active.</div>';
            } else {
                container.innerHTML = activeItems.map(item => `
                    <div class="bg-white border border-gray-200 rounded p-4 shadow-xs">
                        <h4 class="font-bold text-[14px] text-gray-800 mb-1">${item.nama}</h4>
                        ${item.deskripsi ? `<p class="text-[12px] text-gray-600 mb-3">${item.deskripsi}</p>` : ''}
                        ${item.tipe === 'Frame'
                            ? `<iframe src="${item.url}" style="width:100%; height:${item.height || 580}px; border:1px solid #ddd;"></iframe>`
                            : `<div class="text-[12px] text-blue-600 break-all">Endpoint (${item.tipe}): ${item.url}</div>`
                        }
                    </div>
                `).join('');
            }
            showModal('previewModal');
        }

        function openAddModal() {
            document.getElementById('modalTitle').textContent = 'Tambah Menu Data';
            document.getElementById('promotorForm').reset();
            document.getElementById('editItemId').value = '';
            const maxOrder = promotorItems.reduce((max, item) => Math.max(max, Number(item.order) || 0), 0);
            document.getElementById('inputOrder').value = maxOrder + 1;
            document.getElementById('inputCol').value = '12';
            document.getElementById('inputStatus').value = 'Active';
            toggleFrameFields();
            showModal('formModal');
        }

        function openEditModal(id) {
            const item = promotorItems.find(i => Number(i.id) === Number(id));
            if (!item) return;

            document.getElementById('modalTitle').textContent = 'Edit Menu Data';
            document.getElementById('editItemId').value = item.id;
            document.getElementById('inputOrder').value = item.order;
            document.getElementById('inputTipe').value = item.tipe;
            toggleFrameFields();
            document.getElementById('inputHeight').value = item.height ?? '';
            document.getElementById('inputUrl').value = item.url;
            document.getElementById('inputCol').value = String(item.col);
            document.getElementById('inputNama').value = item.nama;
            document.getElementById('inputDeskripsi').value = item.deskripsi ?? '';
            document.getElementById('inputStatus').value = item.status;
            showModal('formModal');
        }

        function renderTable() {
            const tbody = document.getElementById('tableBody');
            const searchInput = document.getElementById('searchInput').value.toLowerCase().trim();
            const limit = parseInt(document.getElementById('pageLengthSelect').value, 10) || 20;

            tbody.innerHTML = '';

            // FILTER DATA
            filteredItems = promotorItems.filter(item => {
                return (
                    String(item.order).toLowerCase().includes(searchInput) ||
                    String(item.tipe).toLowerCase().includes(searchInput) ||
                    String(item.url).toLowerCase().includes(searchInput) ||
                    String(item.col).toLowerCase().includes(searchInput) ||
                    String(item.nama).toLowerCase().includes(searchInput) ||
                    String(item.deskripsi).toLowerCase().includes(searchInput) ||
                    String(item.status).toLowerCase().includes(searchInput)
                );
            });

            // JUMLAH HALAMAN
            const totalData = filteredItems.length;
            const totalPages = Math.max(1, Math.ceil(totalData / limit));

            // JIKA HALAMAN MELEBIHI TOTAL HALAMAN
            if (currentPage > totalPages) {
                currentPage = totalPages;
            }

            // DATA YANG DITAMPILKAN
            const startIndex = (currentPage - 1) * limit;
            const endIndex = Math.min(startIndex + limit, totalData);

            const visibleItems = filteredItems.slice(startIndex, endIndex);

            // JIKA DATA KOSONG
            if (totalData === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="9" class="text-center py-4 text-gray-500 italic">
                            Tidak ada data yang ditemukan.
                        </td>
                    </tr>
                `;

                document.getElementById('tableInfo').textContent =
                    'Menampilkan 0 sampai 0 dari 0 entri';

                renderPagination(0);

                return;
            }

            // TAMPILKAN DATA
            visibleItems.forEach((item, index) => {

                const tr = document.createElement('tr');

                const statusBadge = item.status === 'Active'
                    ? '<span class="px-2 py-0.5 text-[11px] font-semibold bg-green-100 text-green-700 rounded">Active</span>'
                    : '<span class="px-2 py-0.5 text-[11px] font-semibold bg-gray-100 text-gray-600 rounded">Disable</span>';

                const tipeText = (item.tipe === 'Frame' && item.height)
                    ? `<div>${item.tipe}</div><div>${item.height}px</div>`
                    : item.tipe;

                tr.innerHTML = `
                    <td class="text-center">${startIndex + index + 1}</td>

                    <td class="text-center whitespace-nowrap">
                        <button type="button"
                            onclick="openEditModal(${item.id})"
                            class="w-6 h-6 inline-flex items-center justify-center bg-[#0284c7] hover:bg-[#0369a1] text-white text-[11px] rounded-[4px] mr-1 transition-colors"
                            title="Edit">
                            <i class="fa-regular fa-pen-to-square"></i>
                        </button>

                        <button type="button"
                            onclick="deleteItem(${item.id})"
                            class="w-6 h-6 inline-flex items-center justify-center bg-[#f8fafc] hover:bg-[#fee2e2] text-[#ef4444] border border-[#cbd5e1] hover:border-[#fca5a5] text-[11px] rounded-[4px] transition-colors"
                            title="Hapus">
                            <i class="fa-regular fa-trash-can"></i>
                        </button>
                    </td>

                    <td>${item.order}</td>
                    <td>${tipeText}</td>
                    <td>
                        <div class="max-w-[200px] max-h-[60px] overflow-y-auto break-all pr-1" title="${item.url}">
                            ${item.url}
                        </div>
                    </td>
                    <td>${item.col}</td>
                    <td class="font-medium">${item.nama}</td>
                    <td>
                        <div class="max-w-[200px] max-h-[60px] overflow-y-auto break-words pr-1" title="${item.deskripsi}">
                            ${item.deskripsi}
                        </div>
                    </td>
                    <td>${statusBadge}</td>
                `;

                tbody.appendChild(tr);
            });

            // INFORMASI DATA
            document.getElementById('tableInfo').textContent =
                `Menampilkan ${startIndex + 1} sampai ${endIndex} dari ${totalData} entri`;

            // TAMPILKAN PAGINATION
            renderPagination(totalPages);
        }

        // MEMBUAT TOMBOL PAGINATION
        function renderPagination(totalPages) {
            const container = document.getElementById('paginationContainer');

            if (!container) return;

            container.innerHTML = '';

            function createButton(label, page, disabled = false, active = false) {
                const button = document.createElement('button');

                button.type = 'button';
                button.textContent = label;

                button.className = `
                    px-2.5 py-1 border text-[12px] rounded-[3px]
                    ${active
                        ? 'bg-[#1976d2] text-white border-[#1976d2] font-medium'
                        : 'bg-white text-gray-700 border-gray-300 hover:bg-gray-100'}
                    ${disabled ? 'opacity-50 cursor-not-allowed' : 'cursor-pointer'}
                `;

                button.disabled = disabled;

                if (!disabled) {
                    button.addEventListener('click', () => {
                        goToPage(page);
                    });
                }

                container.appendChild(button);
            }

            // SEBELUMNYA
            createButton('Sebelumnya', currentPage - 1, currentPage === 1);

            // NOMOR HALAMAN
            if (totalPages > 0) {
                for (let page = 1; page <= totalPages; page++) {
                    createButton(
                        String(page),
                        page,
                        false,
                        page === currentPage
                    );
                }
            } else {
                createButton('1', 1, true, true);
            }

            // SELANJUTNYA
            createButton(
                'Selanjutnya',
                currentPage + 1,
                currentPage >= totalPages || totalPages === 0
            );
        }

        // PINDAH HALAMAN
        function goToPage(page) {
            const limit = parseInt(document.getElementById('pageLengthSelect').value, 10) || 20;
            const totalPages = Math.max(1, Math.ceil(filteredItems.length / limit));

            if (page < 1 || page > totalPages) return;

            currentPage = page;
            renderTable();
        }

        async function handleFormSubmit(event) {
            event.preventDefault();

            const btnSimpan = document.getElementById('btnSimpanPromotor');
            const id = document.getElementById('editItemId').value;

            const orderInput = document.getElementById('inputOrder');
            const orderValue = orderInput.value.trim();

            if (orderValue === '' || Number(orderValue) < 1) {
                alert('Order wajib diisi minimal 1.');
                orderInput.focus();
                return;
            }

            const payload = {
                order: Number(orderValue),
                urutan: Number(orderValue),
                tipe: document.getElementById('inputTipe').value,
                height: document.getElementById('inputHeight').value || null,
                url: document.getElementById('inputUrl').value.trim(),
                col: Number(document.getElementById('inputCol').value),
                nama: document.getElementById('inputNama').value.trim(),
                deskripsi: document.getElementById('inputDeskripsi').value.trim(),
                status: document.getElementById('inputStatus').value
            };

            if (!payload.tipe || !payload.url || !payload.nama) {
                alert('Tipe, URL, dan Nama wajib diisi.');
                return;
            }

            const url = id
                ? updateUrl.replace('__ID__', id)
                : storeUrl;

            const method = id ? 'PUT' : 'POST';

            btnSimpan.disabled = true;
            btnSimpan.textContent = 'Menyimpan...';

            try {
                const response = await fetch(url, {
                    method: method,
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(payload)
                });

                const result = await response.json().catch(() => ({}));

                if (response.ok) {
                    alert('Data berhasil disimpan!');
                    closeFormModal();
                    window.location.reload();
                } else {
                    let errorMsg = result.message || 'Gagal menyimpan data.';

                    if (result.errors) {
                        errorMsg = Object.values(result.errors)
                            .flat()
                            .join('\n');
                    }

                    alert(errorMsg);
                }

            } catch (error) {
                alert('Terjadi kesalahan jaringan: ' + error.message);

            } finally {
                btnSimpan.disabled = false;
                btnSimpan.textContent = 'Simpan';
            }
        }

        async function deleteItem(id) {
            if (!confirm('Yakin ingin menghapus data ini?')) return;

            try {
                const response = await fetch(deleteUrl.replace('__ID__', id), {
                    method: 'DELETE',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                });

                if (!response.ok) {
                    alert('Gagal menghapus data.');
                    return;
                }

                promotorItems = promotorItems.filter(i => Number(i.id) !== Number(id));
                renderTable();
            } catch (error) {
                alert('Terjadi kesalahan jaringan saat menghapus data.');
            }
        }

        function sortTable(field) {
            if (currentSortField === field) {
                sortDirection *= -1;
            } else {
                currentSortField = field;
                sortDirection = 1;
            }

            promotorItems.sort((a, b) => {
                const valA = a[field] ?? '';
                const valB = b[field] ?? '';

                if (typeof valA === 'number' && typeof valB === 'number') {
                    return (valA - valB) * sortDirection;
                }
                return String(valA).localeCompare(String(valB), 'id', { numeric: true }) * sortDirection;
            });

            renderTable();
        }

        function copyTableData() {
            const headers = ['No', 'Order', 'Tipe', 'URL', 'Col', 'Nama', 'Deskripsi', 'Status'];
            const rows = filteredItems.map((item, idx) => [
                idx + 1,
                item.order,
                item.tipe,
                item.url,
                item.col,
                item.nama,
                item.deskripsi,
                item.status,
            ].join('\t'));

            navigator.clipboard?.writeText([headers.join('\t'), ...rows].join('\n'));
            alert('Data tabel berhasil disalin ke clipboard.');
        }

        function exportCSV() {
            const headers = ['No', 'Order', 'Tipe', 'URL', 'Col', 'Nama', 'Deskripsi', 'Status'];
            const rows = filteredItems.map((item, idx) => [
                idx + 1,
                item.order,
                item.tipe,
                item.url,
                item.col,
                item.nama,
                item.deskripsi,
                item.status,
            ].map(v => `"${String(v ?? '').replace(/"/g, '""')}"`).join(','));

            const blob = new Blob([[headers.join(','), ...rows].join('\n')], { type: 'text/csv;charset=utf-8;' });
            const link = document.createElement('a');
            link.href = URL.createObjectURL(blob);
            link.download = 'menu-promotor.csv';
            link.click();
        }

        document.getElementById('toggleSidebarBtn')?.addEventListener('click', () => {
            document.getElementById('app-wrapper')?.classList.toggle('sidebar-collapsed');
        });

        renderTable();
    </script>

<style id="promotor-plus-no-style">
    .promotor-plus-icon {
        display: none;
        align-items: center;
        justify-content: center;
        width: 16px;
        height: 16px;
        border-radius: 50%;
        background-color: #2c6ea5;
        color: #ffffff;
        font-size: 12px;
        font-weight: 700;
        line-height: 1;
        box-shadow: 0 0 0 1.5px #ffffff, 0 0 0 2.5px #c7d2de;
        flex-shrink: 0;
    }
    .promotor-no-wrap {
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    table.dataTable.dtr-inline.collapsed > tbody > tr > td.dtr-control .promotor-plus-icon,
    table.dataTable.dtr-inline.collapsed > tbody > tr > th.dtr-control .promotor-plus-icon,
    table.dataTable > tbody > tr.parent > td .promotor-plus-icon,
    table.dataTable > tbody > tr.dt-hasChild > td .promotor-plus-icon,
    tr.promotor-split-active .promotor-plus-icon {
        display: inline-flex;
    }

    table.dataTable.dtr-inline.collapsed > tbody > tr > td.dtr-control,
    table.dataTable.dtr-inline.collapsed > tbody > tr > th.dtr-control,
    tr.promotor-split-active .promotor-no-wrap {
        cursor: pointer;
    }

    table.dataTable.dtr-inline.collapsed > tbody > tr > td.dtr-control:before,
    table.dataTable.dtr-inline.collapsed > tbody > tr > th.dtr-control:before,
    table.dataTable.dtr-inline.collapsed > tbody > tr.parent > td.dtr-control:before,
    table.dataTable.dtr-inline.collapsed > tbody > tr.parent > th.dtr-control:before {
        display: none !important;
    }

    tr.promotor-detail-row > td {
        background-color: #f8fafc !important;
        padding: 12px 16px !important;
        border-top: 1px solid #e2e8f0 !important;
    }
    .promotor-full-detail-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 10px 18px;
        font-size: 13px;
    }
    .promotor-full-detail-item {
        display: flex;
        flex-direction: column;
        gap: 2px;
    }
    .promotor-full-detail-label {
        font-weight: 700;
        color: #1e293b;
        font-size: 12px;
    }
    .promotor-full-detail-value,
    .promotor-full-detail-value * {
        word-break: break-word !important;
        overflow-wrap: anywhere !important;
        white-space: normal !important;
        overflow: visible !important;
        max-height: none !important;
        resize: none !important;
    }
    .promotor-full-detail-value textarea,
    .promotor-full-detail-value .deskripsi-box {
        border: none !important;
        background: transparent !important;
        box-shadow: none !important;
        padding: 0 !important;
        min-height: 0 !important;
    }
    .dtr-details li,
    table.dataTable td:nth-child(5) {
        word-break: break-word;
        overflow-wrap: anywhere;
        white-space: normal !important;
        max-height: none !important;
    }
    .dtr-details textarea,
    .dtr-details .deskripsi-box {
        resize: none !important;
        border: none !important;
        background: transparent !important;
        box-shadow: none !important;
    }
</style>
<script id="promotor-plus-no-script">
document.addEventListener("DOMContentLoaded", function () {
    function isCellClippedOrHidden(td, tbl) {
        var style = window.getComputedStyle(td);
        if (style.display === "none" || style.visibility === "hidden") return true;

        var rect = td.getBoundingClientRect();
        if (rect.width <= 12) return true;

        var tblRect = tbl.getBoundingClientRect();
        if (rect.right > tblRect.right + 2 || rect.left < tblRect.left - 2) return true;

        var scrollParent = td.closest(".dataTables_scrollBody, .table-responsive");
        if (scrollParent) {
            var spRect = scrollParent.getBoundingClientRect();
            if (rect.right > spRect.right + 2 || rect.left < spRect.left - 2) return true;
        }

        if (td.scrollWidth > td.clientWidth + 2) return true;
        return false;
    }

    function buildDetailRow(tr, tbl) {
        var headers = Array.from(tbl.querySelectorAll("thead th")).map(function (th, idx) {
            var text = th.textContent.trim();
            return text || ("Kolom " + (idx + 1));
        });
        var cells = Array.from(tr.children).filter(function (el) {
            return el.tagName === "TD";
        });

        var items = [];
        cells.forEach(function (td, idx) {
            var label = (headers[idx] || "").toLowerCase();
            if (!label || label === "no" || label === "aksi") return;

            var isDtrHidden = td.classList.contains("dtr-hidden") || td.style.display === "none";
            var isClipped = isCellClippedOrHidden(td, tbl);
            if (isDtrHidden || isClipped) {
                var valHtml = td.innerHTML.trim() || "-";
                items.push(
                    '<div class="promotor-full-detail-item">' +
                        '<span class="promotor-full-detail-label">' + headers[idx] + '</span>' +
                        '<div class="promotor-full-detail-value">' + valHtml + '</div>' +
                    '</div>'
                );
            }
        });

        if (items.length === 0) {
            cells.forEach(function (td, idx) {
                var label = (headers[idx] || "").toLowerCase();
                if (!label || label === "no" || label === "aksi") return;
                items.push(
                    '<div class="promotor-full-detail-item">' +
                        '<span class="promotor-full-detail-label">' + headers[idx] + '</span>' +
                        '<div class="promotor-full-detail-value">' + (td.innerHTML.trim() || "-") + '</div>' +
                    '</div>'
                );
            });
        }

        var detailTr = document.createElement("tr");
        detailTr.className = "promotor-detail-row";
        var detailTd = document.createElement("td");
        detailTd.colSpan = Math.max(cells.length, 1);
        detailTd.innerHTML = '<div class="promotor-full-detail-grid">' + items.join("") + '</div>';
        detailTr.appendChild(detailTd);
        return detailTr;
    }

    function syncPromotorPlusState() {
        document.querySelectorAll("table").forEach(function (tbl) {
            var headers = Array.from(tbl.querySelectorAll("thead th")).map(function (th) {
                return th.textContent.trim().toLowerCase();
            });
            var noIdx = headers.indexOf("no");
            if (noIdx === -1) return;

            var hasResponsiveControl = !!tbl.querySelector("tbody tr td.dtr-control, tbody tr th.dtr-control");
            var isNarrowViewport = window.innerWidth <= 1100;

            Array.from(tbl.querySelectorAll("tbody tr")).forEach(function (tr) {
                if (tr.classList.contains("child") || tr.classList.contains("dtr-child") || tr.classList.contains("promotor-detail-row")) return;
                var cells = Array.from(tr.children).filter(function (el) { return el.tagName === "TD"; });
                var cell = cells[noIdx];
                if (!cell) return;

                var numText = (cell.querySelector(".promotor-no-text")?.textContent || cell.textContent).trim();
                if (!/^\d+$/.test(numText)) return;

                if (!cell.querySelector(".promotor-plus-icon")) {
                    cell.innerHTML = '<span class="promotor-no-wrap" title="Lihat semua kolom yang terpotong"><span class="promotor-plus-icon">+</span><span class="promotor-no-text">' + numText + '</span></span>';
                }

                var hasAnyClipped = cells.some(function (td, idx) {
                    var lbl = (headers[idx] || "").toLowerCase();
                    return lbl !== "no" && lbl !== "aksi" && isCellClippedOrHidden(td, tbl);
                });

                var isSplitRow = !!tr.querySelector("td.dtr-control, th.dtr-control") || hasAnyClipped || (!hasResponsiveControl && isNarrowViewport);
                tr.classList.toggle("promotor-split-active", isSplitRow);

                var plus = cell.querySelector(".promotor-plus-icon");
                var nextRow = tr.nextElementSibling;
                var isExpanded = !!(nextRow && nextRow.classList.contains("promotor-detail-row"));
                if (plus) {
                    plus.textContent = isExpanded ? "−" : "+";
                    plus.style.backgroundColor = isExpanded ? "#c93b2b" : "#2c6ea5";
                }
            });
        });
    }

    syncPromotorPlusState();
    window.addEventListener("resize", syncPromotorPlusState);

    document.addEventListener("click", function (e) {
        var wrap = e.target.closest(".promotor-no-wrap");
        if (!wrap) return;
        var tr = wrap.closest("tr");
        if (!tr || !tr.classList.contains("promotor-split-active")) return;

        var tbl = tr.closest("table");
        if (!tbl) return;

        var nextRow = tr.nextElementSibling;
        if (nextRow && nextRow.classList.contains("promotor-detail-row")) {
            nextRow.remove();
        } else {
            var newDetailRow = buildDetailRow(tr, tbl);
            tr.parentNode.insertBefore(newDetailRow, tr.nextSibling);
        }

        syncPromotorPlusState();
    });
});
</script>
<script id="promotor-dt-col-guard">
(function () {
    var origAlert = window.alert;
    window.alert = function (msg) {
        if (typeof msg === "string" && msg.indexOf("The selected col is invalid") !== -1) {
            return;
        }
        return origAlert.apply(window, arguments);
    };

    window.addEventListener("error", function (e) {
        if (e && e.message && e.message.indexOf("The selected col is invalid") !== -1) {
            e.preventDefault();
            return true;
        }
    });
})();
</script>
</body>
</html>