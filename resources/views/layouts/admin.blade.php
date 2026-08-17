<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MAU RUN Admin - @yield('title', 'Dashboard')</title>

    {{-- Google Font Plus Jakarta Sans --}}
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- FontAwesome 5 --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    {{-- Bootstrap 4 + AdminLTE 3 --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">

    {{-- DataTables (Bootstrap 4 theme) --}}
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f9fafb;
            color: #1f2937;
        }

        
        .wrapper {
            background-color: #f9fafb;
        }
        .content-wrapper {
            background-color: #f9fafb !important;
            padding: 30px 40px !important;
        }

        
        .main-sidebar {
            background-color: #f3f4f6 !important; 
            border-right: 1px solid #e5e7eb !important;
            box-shadow: none !important;
            display: flex;
            flex-direction: column;
        }
        
        .sidebar {
            display: flex;
            flex-direction: column;
            height: calc(100vh - 120px) !important;
            padding: 10px 15px !important;
        }

        .sidebar nav {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .sidebar .nav-sidebar {
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        
        .sidebar .nav-item {
            width: 100%;
        }

        .sidebar .nav-link {
            color: #4b5563 !important; 
            font-weight: 600;
            font-size: 14px;
            border-radius: 8px !important;
            padding: 10px 14px !important;
            margin: 3px 0 !important;
            transition: all 0.15s ease;
            display: flex;
            align-items: center;
        }
        
        .sidebar .nav-link i {
            margin-right: 10px;
            font-size: 16px;
            width: 20px;
            text-align: center;
            color: #6b7280;
        }

        .sidebar .nav-link:hover {
            background-color: rgba(20, 83, 45, 0.05) !important;
            color: #14532d !important;
        }

        .sidebar .nav-link.active {
            background-color: #14532d !important; 
            color: #ffffff !important;
            font-weight: 600;
        }

        .sidebar .nav-link.active i {
            color: #ffffff !important;
        }
        
        .sidebar .nav-treeview {
            background-color: transparent !important;
            padding-left: 10px;
        }

        .sidebar .nav-treeview .nav-link {
            font-size: 13px;
            padding: 8px 14px !important;
            font-weight: 500;
        }
        
        .sidebar .nav-treeview .nav-link.active {
            background-color: rgba(20, 83, 45, 0.08) !important;
            color: #14532d !important;
            font-weight: 600;
        }
        
        .sidebar .nav-treeview .nav-link.active i {
            color: #14532d !important;
        }
        
        
        .main-header {
            background-color: #ffffff !important;
            border-bottom: 1px solid #f1f5f9 !important;
            box-shadow: none !important;
        }

        
        .info-box {
            border: 1px solid #e5e7eb !important;
            box-shadow: none !important;
            border-radius: 12px !important;
            padding: 24px !important;
            background-color: #ffffff !important;
            margin-bottom: 24px;
            min-height: 110px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        
        .info-box-icon {
            order: 2;
            border-radius: 10px !important;
            width: 48px !important;
            height: 48px !important;
            font-size: 20px !important;
            margin-right: 0 !important;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: none !important;
        }
        
        .info-box-content {
            order: 1;
            padding: 0 !important;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .info-box-text {
            color: #9ca3af !important; 
            font-size: 11px !important;
            font-weight: 700 !important;
            text-transform: uppercase !important;
            letter-spacing: 0.5px;
        }

        .info-box-number {
            color: #111827 !important; 
            font-size: 28px !important;
            font-weight: 800 !important;
            margin-top: 4px;
            margin-bottom: 2px;
            line-height: 1.1;
        }
        
        
        .info-box-sub {
            font-size: 11px;
            font-weight: 600;
            margin-top: 6px;
            display: flex;
            align-items: center;
        }
        
        .info-box-sub.positive {
            color: #16a34a; 
        }
        
        .info-box-sub.forecast {
            color: #9ca3af; 
        }

        .info-box-sub.negative {
            color: #e11d48;
        }

        
        .card {
            border: 1px solid #e5e7eb !important;
            box-shadow: none !important;
            border-radius: 12px !important;
            background-color: #ffffff;
            margin-bottom: 24px;
            overflow: hidden;
        }

        .card-header {
            background-color: #ffffff !important;
            border-bottom: 1px solid #f3f4f6 !important;
            padding: 20px 24px !important;
        }

        .card-title {
            font-size: 18px !important;
            font-weight: 800 !important;
            color: #111827;
            letter-spacing: -0.2px;
        }

        .card-body {
            padding: 24px !important;
        }

        
        .table {
            width: 100% !important;
            border-collapse: separate !important;
            border-spacing: 0 !important;
        }

        .table th {
            background-color: #f9fafb !important;
            border-top: none !important;
            border-bottom: 1px solid #e5e7eb !important;
            font-size: 11px !important;
            font-weight: 700 !important;
            letter-spacing: 0.5px !important;
            color: #6b7280 !important;
            text-transform: uppercase;
            padding: 12px 16px !important;
        }

        .table td {
            border-bottom: 1px solid #f3f4f6 !important;
            padding: 16px 16px !important;
            vertical-align: middle !important;
            font-size: 14px;
            color: #374151;
        }

        .table tr:hover td {
            background-color: #f9fafb;
        }

        
        .btn-brand {
            background-color: #14532d !important; 
            color: #ffffff !important;
            border: none !important;
            border-radius: 6px !important;
            font-weight: 700 !important;
            font-size: 13px !important;
            padding: 10px 18px !important;
            box-shadow: none !important;
            transition: all 0.15s ease;
        }

        .btn-brand:hover {
            background-color: #166534 !important; 
            color: #ffffff !important;
        }

        
        @keyframes fadeSlideIn {
            from {
                opacity: 0;
                transform: translateY(15px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes alertSlideIn {
            0% {
                opacity: 0;
                transform: translateY(-20px) scale(0.95);
            }
            70% {
                transform: translateY(5px) scale(1.01);
            }
            100% {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        @keyframes staggerFadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .page-entrance {
            animation: fadeSlideIn 0.5s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        .alert-animate {
            animation: alertSlideIn 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.1) forwards;
        }

        .stagger-item {
            opacity: 0;
            animation: staggerFadeIn 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards;
            animation-delay: calc(var(--stagger-index, 0) * 0.06s);
        }

        
        .info-box {
            transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1), 
                        box-shadow 0.3s cubic-bezier(0.16, 1, 0.3, 1), 
                        border-color 0.3s ease !important;
        }
        .info-box:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 20px -5px rgba(0, 0, 0, 0.05) !important;
            border-color: rgba(20, 83, 45, 0.2) !important;
        }

        
        .card {
            transition: transform 0.4s cubic-bezier(0.16, 1, 0.3, 1), 
                        box-shadow 0.4s cubic-bezier(0.16, 1, 0.3, 1) !important;
        }
        .card:hover {
            box-shadow: 0 12px 24px -10px rgba(0, 0, 0, 0.06) !important;
        }

        
        .sidebar .nav-link {
            transition: all 0.2s ease !important;
        }
        .sidebar .nav-link:hover {
            transform: translateX(4px);
        }

        
        .btn-brand, .btn-primary, .btn-secondary, .btn-success, .btn-danger, .btn-info, .btn-warning, button[type="submit"] {
            transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1) !important;
        }
        .btn-brand:hover, .btn-primary:hover, .btn-secondary:hover, .btn-success:hover, .btn-danger:hover:not(:disabled), button[type="submit"]:hover:not(:disabled) {
            transform: translateY(-1.5px) scale(1.02) !important;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05) !important;
        }
        .btn-brand:active, .btn-primary:active, .btn-secondary:active, .btn-success:active, .btn-danger:active, button[type="submit"]:active {
            transform: translateY(0) scale(0.97) !important;
            box-shadow: none !important;
        }

        
        .form-control, .form-select, .custom-select {
            transition: border-color 0.2s ease, box-shadow 0.2s ease !important;
        }
        .form-control:focus, .form-select:focus, .custom-select:focus {
            box-shadow: 0 0 0 3px rgba(20, 83, 45, 0.15) !important;
        }
    </style>
    @stack('styles')
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

    {{-- ============ NAVBAR ATAS ============ --}}
    <nav class="main-header navbar navbar-expand navbar-white navbar-light px-4" style="height: 70px;">
        <ul class="navbar-nav align-items-center" style="height: 100%;">
            <li class="nav-item mr-3 d-flex align-items-center">
                <a class="nav-link text-muted p-0 d-flex align-items-center" data-widget="pushmenu" href="#" role="button">
                    <i class="fas fa-bars" style="font-size: 18px;"></i>
                </a>
            </li>
            <li class="nav-item d-flex align-items-center">
                <h4 class="font-weight-bold mb-0" style="color: #111827; font-family: 'Plus Jakarta Sans', sans-serif; font-style: italic; line-height: 1;">
                    @yield('header_title', 'Overview')
                </h4>
            </li>
        </ul>

        <ul class="navbar-nav ml-auto align-items-center">
            <li class="nav-item d-none d-sm-block mr-3">
                <div class="input-group input-group-sm" style="width: 240px;">
                    <input type="text" class="form-control border-0 bg-light px-3 py-2" placeholder="Cari event..." style="border-radius: 20px; font-size: 13px; height: 36px;">
                </div>
            </li>
            <li class="nav-item mr-3">
                <a class="nav-link text-muted position-relative p-2" href="#">
                    <i class="far fa-bell" style="font-size: 18px;"></i>
                    <span class="badge badge-danger navbar-badge" style="font-size: 8px; top: 2px; right: 2px;">3</span>
                </a>
            </li>
            <li class="nav-item dropdown">
                <a class="nav-link p-0 d-flex align-items-center text-muted" href="#" data-toggle="dropdown" style="font-size: 26px;">
                    <i class="far fa-user-circle"></i>
                </a>
                <div class="dropdown-menu dropdown-menu-right shadow-sm border-0 mt-2" style="border-radius: 8px;">
                    <span class="dropdown-header text-left font-weight-bold text-dark">{{ auth()->user()->name ?? 'Admin' }}</span>
                    <div class="dropdown-divider"></div>
                    <form method="POST" action="{{ route('logout') }}" id="navbar-logout-form">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger">
                            <i class="fas fa-sign-out-alt mr-2"></i> Keluar
                        </button>
                    </form>
                </div>
            </li>
        </ul>
    </nav>

    {{-- ============ SIDEBAR KIRI ============ --}}
    <aside class="main-sidebar sidebar-light-primary">
        <div class="px-4 d-flex flex-column justify-content-center align-items-start" style="height: 70px; border-bottom: 1px solid #f1f5f9;">
            <img src="/images/logo_transparent.png" alt="MAU RUN Logo" style="max-height: 30px; width: auto; object-fit: contain;">
            <span class="text-muted" style="font-size: 9px; font-weight: 800; text-transform: uppercase; letter-spacing: 1px; margin-top: 2px; line-height: 1;">Event Logistics</span>
        </div>

        <div class="sidebar">
            <nav>
                <ul class="nav nav-pills nav-sidebar flex-column h-100" data-widget="treeview" role="menu">

                    <li class="nav-item">
                        <a href="{{ route('admin.dashboard') }}"
                           class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-th-large"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('admin.events.index') }}"
                           class="nav-link {{ request()->routeIs('admin.events.*') && !request()->routeIs('admin.events.create') && !request()->routeIs('admin.events.participants') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-calendar-alt"></i>
                            <p>Manajemen Event</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('admin.participants.index') }}"
                           class="nav-link {{ request()->routeIs('admin.participants.*') || request()->routeIs('admin.events.participants') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-users"></i>
                            <p>Manajemen Peserta</p>
                        </a>
                    </li>

                    {{-- Dropdown Master Data --}}
                    <li class="nav-item {{ request()->routeIs('admin.cities.*') || request()->routeIs('admin.categories.*') || request()->routeIs('admin.coupons.*') ? 'menu-open' : '' }}">
                        <a href="#" class="nav-link {{ request()->routeIs('admin.cities.*') || request()->routeIs('admin.categories.*') || request()->routeIs('admin.coupons.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-database"></i>
                            <p>
                                Master Data
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('admin.cities.index') }}"
                                   class="nav-link {{ request()->routeIs('admin.cities.*') ? 'active' : '' }}">
                                    <i class="fas fa-city nav-icon"></i>
                                    <p>Data Kota</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('admin.categories.index') }}"
                                   class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                                    <i class="fas fa-tags nav-icon"></i>
                                    <p>Data Jenis Event</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('admin.coupons.index') }}"
                                   class="nav-link {{ request()->routeIs('admin.coupons.*') ? 'active' : '' }}">
                                    <i class="fas fa-ticket-alt nav-icon"></i>
                                    <p>Data Kupon</p>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('admin.events.create') }}"
                           class="nav-link {{ request()->routeIs('admin.events.create') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-plus-circle"></i>
                            <p>Buat Event Baru</p>
                        </a>
                    </li>

                    <li class="nav-item mt-auto">
                        <a href="#" class="nav-link py-2">
                            <i class="nav-icon fas fa-cog"></i>
                            <p>Pengaturan</p>
                        </a>
                    </li>

                    <li class="nav-item mb-3">
                        <form method="POST" action="{{ route('logout') }}" id="sidebar-logout-form" class="d-none">
                            @csrf
                        </form>
                        <a href="#" onclick="event.preventDefault(); document.getElementById('sidebar-logout-form').submit();" class="nav-link py-2 text-danger">
                            <i class="nav-icon fas fa-sign-out-alt text-danger"></i>
                            <p>Keluar</p>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </aside>

    {{-- ============ KONTEN HALAMAN ============ --}}
    <div class="content-wrapper page-entrance">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible border-0 shadow-sm alert-animate" style="border-radius: 8px;">
                <button type="button" class="close text-white" data-dismiss="alert">&times;</button>
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible border-0 shadow-sm alert-animate" style="border-radius: 8px;">
                <button type="button" class="close text-white" data-dismiss="alert">&times;</button>
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </div>
</div>

{{-- JS Dependencies --}}
<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>

@stack('scripts')
</body>
</html>
