<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - Pengelolaan Operasional Gudang</title>
    <style>
        :root {
            --primary: #406354;
            --primary-hover: #324f43;
            --primary-dark: #324f43;
            --primary-light: #e6eee9;
            --primary-text: #234234;
            --sidebar-bg: #ffffff;
            --topbar-bg: #ffffff;
            --body-bg: #f8fafc;
            --card-bg: #ffffff;
            --border: #edf2ee;
            --text-dark: #0f172a;
            --text-muted: #64748b;
            --sidebar-width: 240px;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
        }

        body {
            background-color: var(--body-bg);
            color: var(--text-dark);
            display: flex;
            min-height: 100vh;
            font-size: 13.5px;
            overflow-x: hidden;
        }

        /* Sidebar */
        aside.sidebar {
            width: var(--sidebar-width);
            background-color: var(--sidebar-bg);
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            height: 100vh;
            max-height: 100vh;
            z-index: 120;
            overflow: hidden;
            transition: transform 0.25s ease;
        }

        .sidebar-header {
            padding: 20px 18px 16px 18px;
            display: flex;
            align-items: center;
            gap: 11px;
            flex-shrink: 0;
        }

        .sidebar-logo-icon {
            width: 34px;
            height: 34px;
            border: 2px solid var(--primary);
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary);
            flex-shrink: 0;
        }

        .sidebar-logo-text {
            font-size: 13.5px;
            font-weight: 700;
            line-height: 1.25;
            color: var(--text-dark);
            flex: 1;
        }

        .sidebar-close-btn {
            display: none;
            background: #f1f5f9;
            border: 1px solid var(--border);
            color: #475569;
            width: 32px;
            height: 32px;
            border-radius: 8px;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            flex-shrink: 0;
        }

        .sidebar-nav {
            padding: 12px 12px;
            flex: 1;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 3px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 9px 12px;
            color: #475569;
            text-decoration: none;
            border-radius: 8px;
            font-size: 13.5px;
            font-weight: 500;
            transition: all 0.2s;
        }

        .nav-item:hover {
            background-color: #f1f5f9;
            color: var(--text-dark);
        }

        .nav-item.active {
            background-color: var(--primary-light);
            color: var(--primary-text);
            font-weight: 600;
        }

        .nav-item svg {
            width: 20px;
            height: 20px;
            color: currentColor;
            stroke-width: 2;
        }

        /* Prevent SVGs from rendering without size constraints */
        svg:not([width]):not([style*="width"]) {
            max-width: 24px;
            max-height: 24px;
        }

        /* Submenu */
        .submenu-group {
            margin-bottom: 2px;
        }

        .submenu-list {
            padding-left: 34px;
            margin-top: 2px;
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .submenu-item {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 6px 10px;
            font-size: 13px;
            color: var(--text-muted);
            text-decoration: none;
            border-radius: 6px;
            transition: color 0.2s;
        }

        .submenu-item:hover {
            color: var(--primary);
        }

        .submenu-item.active {
            color: var(--primary);
            font-weight: 600;
        }

        .submenu-bullet {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background-color: currentColor;
        }

        .sidebar-footer {
            margin-top: auto;
            padding: 14px 12px;
            border-top: 1px solid var(--border);
            background-color: #ffffff;
            flex-shrink: 0;
        }

        .btn-sidebar-logout {
            display: flex;
            align-items: center;
            gap: 11px;
            width: 100%;
            padding: 9px 12px;
            background: none;
            border: none;
            color: #475569;
            font-size: 13.5px;
            font-weight: 500;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-sidebar-logout:hover {
            background-color: #f1f5f9;
            color: #0f172a;
        }

        /* Main Container */
        .main-wrapper {
            margin-left: var(--sidebar-width);
            flex: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        /* Topbar */
        header.topbar {
            height: 60px;
            background-color: var(--topbar-bg);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 24px;
            position: sticky;
            top: 0;
            z-index: 50;
            gap: 12px;
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
            flex: 1;
        }

        .mobile-menu-btn {
            display: none;
            background: #f8fafc;
            border: 1px solid var(--border);
            color: var(--text-dark);
            width: 36px;
            height: 36px;
            border-radius: 8px;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            flex-shrink: 0;
        }

        .topbar-page-title {
            font-size: 15.5px;
            font-weight: 600;
            color: var(--text-dark);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .topbar-user-info {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-shrink: 0;
        }

        .user-avatar-circle {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background-color: #e2ece4;
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .user-name-text {
            font-size: 13.5px;
            font-weight: 600;
            color: var(--text-dark);
        }

        /* Content */
        main.content-area {
            padding: 22px 24px;
            flex: 1;
            min-width: 0;
        }

        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.45);
            z-index: 110;
        }

        .sidebar-overlay.active {
            display: block;
        }

        /* Table responsive utility */
        .table-responsive {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        /* Flash Message */
        .flash-alert {
            padding: 12px 16px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .flash-success {
            background-color: #ecfdf5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }

        .flash-error {
            background-color: #fef2f2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        /* Responsive */
        @media (max-width: 900px) {
            aside.sidebar {
                transform: translateX(-100%);
                box-shadow: 4px 0 24px rgba(15, 23, 42, 0.14);
            }
            aside.sidebar.open {
                transform: translateX(0);
            }
            .sidebar-close-btn {
                display: inline-flex;
            }
            .mobile-menu-btn {
                display: inline-flex;
            }
            .main-wrapper {
                margin-left: 0;
            }
            header.topbar {
                padding: 0 14px;
                height: 56px;
            }
            main.content-area {
                padding: 16px 14px;
            }
        }
    </style>
</head>
<body>

    <!-- Mobile Sidebar Overlay -->
    <div id="sidebarOverlay" class="sidebar-overlay" onclick="toggleMobileSidebar(false)"></div>

    <!-- Sidebar Navigation -->
    <aside class="sidebar" id="appSidebar">
        <!-- Logo Header -->
        <div class="sidebar-header">
            <div class="sidebar-logo-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width: 18px; height: 18px;">
                    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                    <polyline points="9 22 9 12 15 12 15 22"></polyline>
                </svg>
            </div>
            <div class="sidebar-logo-text">
                Pengelolaan<br>Operasional Gudang
            </div>
            <button type="button" class="sidebar-close-btn" onclick="toggleMobileSidebar(false)" aria-label="Tutup Menu">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 18px; height: 18px;"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
            </button>
        </div>

        <!-- Navigation Menu -->
        <nav class="sidebar-nav">
            <!-- 1. Dashboard -->
            <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
                <span>Dashboard</span>
            </a>

            @if(Auth::check() && Auth::user()->isAdmin())
                <!-- Customer -->
                <a href="{{ route('customer.index') }}" class="nav-item {{ request()->routeIs('customer.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                    <span>Customer</span>
                </a>

                <!-- Barang -->
                <a href="{{ route('barang.index') }}" class="nav-item {{ request()->routeIs('barang.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>
                    <span>Barang</span>
                </a>

                <!-- Gudang -->
                <a href="{{ route('gudang.index') }}" class="nav-item {{ request()->routeIs('gudang.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
                    <span>Gudang</span>
                </a>

                <!-- Tarif -->
                <a href="{{ route('tarif.index') }}" class="nav-item {{ request()->routeIs('tarif.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"></path><line x1="7" y1="7" x2="7.01" y2="7"></line></svg>
                    <span>Tarif</span>
                </a>

                <!-- Transaksi (dengan Sub-menu) -->
                <div class="submenu-group">
                    <a href="{{ route('transaksi.masuk.index') }}" class="nav-item {{ request()->is('transaksi*') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
                        <span>Transaksi</span>
                    </a>
                    <div class="submenu-list">
                        <a href="{{ route('transaksi.masuk.index') }}" class="submenu-item {{ request()->is('transaksi/masuk*') ? 'active' : '' }}">
                            <span class="submenu-bullet"></span>
                            <span>Barang Masuk</span>
                        </a>
                        <a href="{{ route('transaksi.keluar.index') }}" class="submenu-item {{ request()->is('transaksi/keluar*') ? 'active' : '' }}">
                            <span class="submenu-bullet"></span>
                            <span>Barang Keluar</span>
                        </a>
                    </div>
                </div>

                <!-- Pembayaran -->
                <a href="{{ route('pembayaran.index') }}" class="nav-item {{ request()->is('pembayaran*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"></rect><line x1="1" y1="10" x2="23" y2="10"></line></svg>
                    <span>Pembayaran</span>
                </a>
            @endif

            <!-- Stok Barang (Admin & User) -->
            <a href="{{ route('stok.index') }}" class="nav-item {{ request()->is('stok*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>
                <span>Stok Barang</span>
            </a>

            <!-- Riwayat Transaksi (Admin & User) -->
            <a href="{{ route('riwayat.index') }}" class="nav-item {{ request()->is('riwayat*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 14 14"></polyline></svg>
                <span>Riwayat Transaksi</span>
            </a>

            <!-- Estimasi Biaya (Admin & User) -->
            <a href="{{ route('estimasi.index') }}" class="nav-item {{ request()->is('estimasi*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><rect x="4" y="2" width="16" height="20" rx="2"></rect><line x1="8" y1="6" x2="16" y2="6"></line><line x1="16" y1="14" x2="16" y2="14.01"></line><line x1="12" y1="14" x2="12" y2="14.01"></line><line x1="8" y1="14" x2="8" y2="14.01"></line><line x1="16" y1="18" x2="16" y2="18.01"></line><line x1="12" y1="18" x2="12" y2="18.01"></line><line x1="8" y1="18" x2="8" y2="18.01"></line></svg>
                <span>Estimasi Biaya</span>
            </a>

            <!-- Laporan (dengan Sub-menu) -->
            <div class="submenu-group">
                <a href="{{ route('laporan.masuk') }}" class="nav-item {{ request()->is('laporan*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><line x1="18" y1="20" x2="18" y2="10"></line><line x1="12" y1="20" x2="12" y2="4"></line><line x1="6" y1="20" x2="6" y2="14"></line></svg>
                    <span>Laporan</span>
                </a>
                <div class="submenu-list">
                    <a href="{{ route('laporan.masuk') }}" class="submenu-item {{ request()->routeIs('laporan.masuk') || request()->routeIs('laporan.index') ? 'active' : '' }}">
                        <span class="submenu-bullet"></span>
                        <span>Barang Masuk</span>
                    </a>
                    <a href="{{ route('laporan.keluar') }}" class="submenu-item {{ request()->routeIs('laporan.keluar') ? 'active' : '' }}">
                        <span class="submenu-bullet"></span>
                        <span>Barang Keluar</span>
                    </a>
                    <a href="{{ route('laporan.stok') }}" class="submenu-item {{ request()->routeIs('laporan.stok') ? 'active' : '' }}">
                        <span class="submenu-bullet"></span>
                        <span>Stok Barang</span>
                    </a>
                    <a href="{{ route('laporan.keuangan') }}" class="submenu-item {{ request()->routeIs('laporan.keuangan') ? 'active' : '' }}">
                        <span class="submenu-bullet"></span>
                        <span>Tagihan Operasional</span>
                    </a>
                </div>
            </div>
        </nav>

        <!-- Footer: Log Out -->
        <div class="sidebar-footer">
            <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                @csrf
                <button type="submit" class="btn-sidebar-logout">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" style="width: 18px; height: 18px;"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
                    <span>Log Out</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Wrapper -->
    <div class="main-wrapper">
        <!-- Topbar -->
        <header class="topbar">
            <div class="topbar-left">
                <button type="button" class="mobile-menu-btn" onclick="toggleMobileSidebar(true)" aria-label="Buka Menu">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 20px; height: 20px;"><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>
                </button>
                <span class="topbar-page-title">@yield('title', 'Dashboard')</span>
            </div>
            <div class="topbar-user-info">
                <div class="user-avatar-circle">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 16px; height: 16px;"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                </div>
                <span class="user-name-text">{{ ucfirst(Auth::user()->username ?? 'Admin') }}</span>
            </div>
        </header>

        <!-- Main Content -->
        <main class="content-area">
            @if(session('success'))
                <div class="flash-alert flash-success">
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="flash-alert flash-error">
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <!-- Global Balanced Scale & Responsive Mobile Styles -->
    <style>
        /* 1. Page Header & Typography */
        main.content-area .page-header,
        main.content-area .page-header-flex,
        main.content-area .header-section {
            margin-bottom: 20px !important;
        }

        main.content-area .page-title {
            font-size: 22px !important;
            font-weight: 700 !important;
            color: var(--text-dark) !important;
            letter-spacing: -0.02em !important;
            margin-bottom: 4px !important;
            line-height: 1.25 !important;
        }

        main.content-area .page-subtitle {
            font-size: 13px !important;
            color: var(--text-muted) !important;
            line-height: 1.4 !important;
        }

        /* 2. Primary Action Buttons */
        main.content-area .btn-primary-action,
        main.content-area .btn-primary,
        main.content-area .btn-add {
            font-size: 13.5px !important;
            padding: 9px 16px !important;
            border-radius: 8px !important;
            font-weight: 600 !important;
            gap: 8px !important;
            transition: all 0.2s !important;
        }

        main.content-area .btn-primary-action svg,
        main.content-area .btn-primary svg {
            width: 17px !important;
            height: 17px !important;
        }

        main.content-area .btn-secondary {
            font-size: 13px !important;
            padding: 9px 14px !important;
            border-radius: 8px !important;
            font-weight: 600 !important;
        }

        /* 3. Cards & Panels */
        main.content-area .card-table,
        main.content-area .card-panel,
        main.content-area .card-filter,
        main.content-area .card-modern,
        main.content-area .card-form,
        main.content-area .card-detail,
        main.content-area .card-calc,
        main.content-area .card-summary {
            padding: 20px !important;
            border-radius: 12px !important;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.02) !important;
        }

        main.content-area .card-table-title,
        main.content-area .panel-title,
        main.content-area .section-title {
            font-size: 15.5px !important;
            font-weight: 700 !important;
            color: var(--text-dark) !important;
        }

        /* 4. Toolbar & Search Inputs */
        main.content-area .table-toolbar,
        main.content-area .filter-bar {
            margin-bottom: 16px !important;
            gap: 12px !important;
        }

        main.content-area .search-filter-box {
            max-width: 320px !important;
        }

        main.content-area .search-filter-input {
            padding: 9px 14px 9px 36px !important;
            font-size: 13px !important;
            border-radius: 8px !important;
        }

        main.content-area .search-filter-icon svg {
            width: 15px !important;
            height: 15px !important;
        }

        /* 5. Filter Inputs & Controls */
        main.content-area .filter-label {
            font-size: 12px !important;
            font-weight: 600 !important;
            margin-bottom: 5px !important;
        }

        main.content-area .filter-input,
        main.content-area .filter-select {
            padding: 8px 12px !important;
            font-size: 13px !important;
            border-radius: 8px !important;
        }

        main.content-area .btn-filter,
        main.content-area .btn-reset {
            font-size: 13px !important;
            padding: 8px 14px !important;
            border-radius: 8px !important;
            font-weight: 600 !important;
        }

        /* 6. Tables & Actions */
        main.content-area .data-table th,
        main.content-area .table-modern th,
        main.content-area table:not(.no-scale) th {
            padding: 10px 12px !important;
            font-size: 11.5px !important;
            font-weight: 600 !important;
            letter-spacing: 0.03em !important;
        }

        main.content-area .data-table td,
        main.content-area .table-modern td,
        main.content-area table:not(.no-scale) td {
            padding: 11px 12px !important;
            font-size: 13px !important;
            line-height: 1.4 !important;
        }

        main.content-area .btn-action-edit,
        main.content-area .btn-action-delete,
        main.content-area .btn-action-detail,
        main.content-area .btn-action-lunas,
        main.content-area .btn-action-view,
        main.content-area .btn-bayar,
        main.content-area .btn-lunasi {
            font-size: 12px !important;
            padding: 6px 11px !important;
            border-radius: 6px !important;
            font-weight: 600 !important;
            gap: 5px !important;
            cursor: pointer !important;
            display: inline-flex !important;
            align-items: center !important;
            text-decoration: none !important;
            transition: all 0.2s !important;
            white-space: nowrap !important;
        }

        /* Edit Button: Soft Blue background, Crisp Dark Blue text */
        main.content-area .btn-action-edit {
            background-color: #eff6ff !important;
            color: #1d4ed8 !important;
            border: 1px solid #bfdbfe !important;
        }

        main.content-area .btn-action-edit:hover {
            background-color: #dbeafe !important;
            color: #1e40af !important;
            border-color: #93c5fd !important;
        }

        /* Delete Button: Soft Red background, Crisp Dark Red text */
        main.content-area .btn-action-delete {
            background-color: #fef2f2 !important;
            color: #dc2626 !important;
            border: 1px solid #fecaca !important;
        }

        main.content-area .btn-action-delete:hover {
            background-color: #fee2e2 !important;
            color: #b91c1c !important;
            border-color: #fca5a5 !important;
        }

        /* Detail/View Button: Soft Slate */
        main.content-area .btn-action-detail,
        main.content-area .btn-action-view {
            background-color: #f8fafc !important;
            color: #334155 !important;
            border: 1px solid #e2e8f0 !important;
        }

        main.content-area .btn-action-detail:hover,
        main.content-area .btn-action-view:hover {
            background-color: #f1f5f9 !important;
            color: #0f172a !important;
        }

        /* Payment Buttons: Solid background with Crisp White text */
        main.content-area .btn-bayar {
            background-color: var(--primary, #406354) !important;
            color: #ffffff !important;
            border: none !important;
        }

        main.content-area .btn-bayar:hover {
            background-color: var(--primary-hover, #324f43) !important;
            color: #ffffff !important;
        }

        main.content-area .btn-lunasi {
            background-color: #d97706 !important;
            color: #ffffff !important;
            border: none !important;
        }

        main.content-area .btn-lunasi:hover {
            background-color: #b45309 !important;
            color: #ffffff !important;
        }

        main.content-area .btn-action-edit svg,
        main.content-area .btn-action-delete svg,
        main.content-area .btn-action-detail svg,
        main.content-area .btn-action-lunas svg,
        main.content-area .btn-action-view svg,
        main.content-area .btn-bayar svg,
        main.content-area .btn-lunasi svg {
            width: 14px !important;
            height: 14px !important;
        }

        /* 7. Summary & Metric Cards across all menus */
        main.content-area .summary-cards-grid,
        main.content-area .stats-grid {
            gap: 16px !important;
            margin-bottom: 20px !important;
        }

        main.content-area .summary-card,
        main.content-area .stat-card {
            padding: 18px 18px !important;
            border-radius: 12px !important;
        }

        main.content-area .summary-value,
        main.content-area .summary-card-val,
        main.content-area .summary-card-value,
        main.content-area .card-value {
            font-size: 22px !important;
            font-weight: 700 !important;
            line-height: 1.2 !important;
        }

        main.content-area .summary-label,
        main.content-area .summary-card-label,
        main.content-area .card-label {
            font-size: 12.5px !important;
            font-weight: 500 !important;
            margin-top: 4px !important;
        }

        /* 8. Tabs Navigation */
        main.content-area .tab-btn,
        main.content-area .nav-tab-btn {
            font-size: 13px !important;
            padding: 9px 16px !important;
            border-radius: 8px !important;
            font-weight: 600 !important;
        }

        /* 9. Badges */
        main.content-area .badge,
        main.content-area [class*="badge-"] {
            font-size: 11.5px !important;
            padding: 4px 9px !important;
            border-radius: 6px !important;
            font-weight: 600 !important;
            white-space: nowrap !important;
        }

        /* 10. Forms, Detail Views & Modals */
        main.content-area .form-group {
            margin-bottom: 16px !important;
        }

        main.content-area .form-label,
        main.content-area label:not(.toggle-label):not(.checkbox-label) {
            font-size: 13px !important;
            font-weight: 600 !important;
            margin-bottom: 6px !important;
            display: inline-block !important;
        }

        main.content-area .form-input,
        main.content-area .form-select,
        main.content-area .form-control {
            font-size: 13px !important;
            padding: 9px 12px !important;
            border-radius: 8px !important;
        }

        main.content-area .modal-box {
            border-radius: 14px !important;
            padding: 24px !important;
            max-width: 520px !important;
        }

        main.content-area .modal-title {
            font-size: 17px !important;
            font-weight: 700 !important;
        }

        main.content-area .detail-label {
            font-size: 13px !important;
            color: var(--text-muted) !important;
        }

        main.content-area .detail-value {
            font-size: 14px !important;
            font-weight: 600 !important;
            color: var(--text-dark) !important;
        }

        /* 11. Mobile & Tablet Responsive Refinements */
        @media (max-width: 900px) {
            main.content-area .page-header-flex {
                flex-direction: column !important;
                align-items: flex-start !important;
                gap: 12px !important;
                margin-bottom: 16px !important;
            }

            main.content-area .page-title {
                font-size: 19px !important;
            }

            main.content-area .card-table,
            main.content-area .card-panel,
            main.content-area .card-filter,
            main.content-area .card-modern,
            main.content-area .card-form,
            main.content-area .card-detail,
            main.content-area .card-calc,
            main.content-area .card-summary {
                padding: 14px !important;
                border-radius: 10px !important;
                overflow-x: auto !important;
            }

            main.content-area .search-filter-box {
                max-width: 100% !important;
            }

            main.content-area .filter-bar {
                flex-direction: column !important;
                align-items: stretch !important;
            }

            main.content-area .filter-bar > *,
            main.content-area .filter-bar .filter-input {
                width: 100% !important;
            }

            main.content-area .btn-action-group {
                flex-wrap: wrap !important;
                width: 100% !important;
            }

            main.content-area .laporan-tabs {
                flex-wrap: nowrap !important;
                overflow-x: auto !important;
                -webkit-overflow-scrolling: touch !important;
                padding-bottom: 8px !important;
                margin-bottom: 16px !important;
            }

            main.content-area .laporan-tab-item {
                white-space: nowrap !important;
                flex-shrink: 0 !important;
                padding: 8px 13px !important;
                font-size: 12.5px !important;
            }

            main.content-area .data-table th,
            main.content-area .table-modern th,
            main.content-area table:not(.no-scale) th {
                padding: 9px 10px !important;
                font-size: 11px !important;
                white-space: nowrap !important;
            }

            main.content-area .data-table td,
            main.content-area .table-modern td,
            main.content-area table:not(.no-scale) td {
                padding: 9px 10px !important;
                font-size: 12.5px !important;
            }

            main.content-area .modal-box {
                width: calc(100vw - 24px) !important;
                max-width: calc(100vw - 24px) !important;
                max-height: 90vh !important;
                overflow-y: auto !important;
                padding: 18px !important;
            }
        }

        @media (max-width: 640px) {
            main.content-area .form-row {
                grid-template-columns: 1fr !important;
            }

            main.content-area .summary-value,
            main.content-area .summary-card-val,
            main.content-area .summary-card-value,
            main.content-area .card-value {
                font-size: 20px !important;
            }
        }
    </style>

    <script>
        function toggleMobileSidebar(open) {
            const sidebar = document.getElementById('appSidebar');
            const overlay = document.getElementById('sidebarOverlay');
            if (!sidebar || !overlay) return;

            if (open) {
                sidebar.classList.add('open');
                overlay.classList.add('active');
                document.body.style.overflow = 'hidden';
            } else {
                sidebar.classList.remove('open');
                overlay.classList.remove('active');
                document.body.style.overflow = '';
            }
        }

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                toggleMobileSidebar(false);
            }
        });
    </script>
</body>
</html>
