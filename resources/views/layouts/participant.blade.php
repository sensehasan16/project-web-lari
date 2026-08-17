<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MauRun - @yield('title', 'Platform Event Lari Terlengkap')</title>

    {{-- Google Fonts: Space Grotesk (Display) & Inter (Body) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700;800&family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- Bootstrap 5.3 CDN --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- FontAwesome 6 CDN --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <style>
        :root {
            --font-display: 'Space Grotesk', sans-serif;
            --font-body: 'Inter', sans-serif;
            --color-primary: #14532d; 
            --color-neutral-dark: #111827;
            --color-neutral-light: #f9fafb;
            --color-border: #e5e7eb;
        }

        body {
            font-family: var(--font-body);
            background-color: var(--color-neutral-light);
            color: var(--color-neutral-dark);
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: var(--font-display);
            font-weight: 700;
            letter-spacing: -0.02em;
        }

        
        .navbar {
            background-color: #ffffff;
            border-bottom: 1px solid #e5e7eb;
            padding: 4px 0;
            
            transition: padding 0.3s cubic-bezier(0.16, 1, 0.3, 1),
                        box-shadow 0.3s cubic-bezier(0.16, 1, 0.3, 1),
                        border-color 0.3s ease;
        }
        
        .navbar.is-scrolled {
            padding: 2px 0;
            box-shadow: 0 4px 16px -4px rgba(0, 0, 0, 0.10);
            border-bottom-color: #d1d5db;
        }
        
        .nav-link {
            font-family: var(--font-body);
            font-weight: 600;
            font-size: 0.9rem;
            color: #4b5563 !important; 
            padding: 4px 0 !important;
            margin: 0 12px !important;
            border-bottom: 2px solid transparent;
            border-radius: 0 !important;
            transition: all 0.15s ease;
        }
        
        .nav-link:hover {
            color: #14532d !important;
            background-color: transparent !important;
        }
        
        .nav-link.active {
            color: #14532d !important;
            border-bottom-color: #14532d !important;
            background-color: transparent !important;
        }

        
        footer a {
            color: #cbd5e1 !important;
            transition: color 0.15s ease;
        }
        footer a:hover {
            color: #ffffff !important;
        }

        
        .alert {
            border-radius: 8px;
            padding: 16px 20px;
        }
        .nav-login-link {
            color: #4b5563 !important;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            transition: color 0.15s ease;
        }
        .nav-login-link:hover {
            color: #14532d !important;
        }
        .btn-register {
            background-color: #14532d !important;
            color: #ffffff !important;
            font-weight: 700 !important;
            font-size: 14px !important;
            padding: 8px 24px !important;
            border-radius: 6px !important;
            text-decoration: none !important;
            transition: all 0.15s ease;
        }
        .btn-register:hover {
            background-color: #166534 !important;
        }
        .footer-social-btn {
            width: 36px;
            height: 36px;
            background-color: #1f2937 !important;
            border: 1px solid #374151 !important;
            color: #cbd5e1 !important;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
            text-decoration: none;
        }
        .footer-social-btn:hover {
            background-color: #16a34a !important;
            border-color: #16a34a !important;
            color: #ffffff !important;
        }
        @media (min-width: 992px) {
            .navbar .container-fluid {
                position: relative;
            }
            .navbar-nav {
                position: absolute;
                left: 50%;
                transform: translateX(-50%);
                margin: 0 !important;
            }
            .navbar-collapse {
                display: flex !important;
                justify-content: flex-end;
            }
        }

        
        @keyframes fadeSlideIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes alertSlideIn {
            0% {
                opacity: 0;
                transform: translateY(-30px) scale(0.95);
            }
            70% {
                transform: translateY(10px) scale(1.02);
            }
            100% {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        @keyframes popIn {
            0% {
                transform: scale(0.92);
                opacity: 0;
            }
            100% {
                transform: scale(1);
                opacity: 1;
            }
        }

        @keyframes staggerFadeIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .page-entrance {
            animation: fadeSlideIn 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        .alert-animate {
            animation: alertSlideIn 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.15) forwards;
        }

        .stagger-item {
            opacity: 0;
            animation: staggerFadeIn 0.7s cubic-bezier(0.16, 1, 0.3, 1) forwards;
            animation-delay: calc(var(--stagger-index, 0) * 0.08s);
        }

        
        .event-card, .expand-card {
            transition: transform 0.4s cubic-bezier(0.16, 1, 0.3, 1), 
                        box-shadow 0.4s cubic-bezier(0.16, 1, 0.3, 1), 
                        border-color 0.4s cubic-bezier(0.16, 1, 0.3, 1) !important;
        }
        .event-card:hover {
            transform: translateY(-8px) scale(1.01) !important;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.08), 0 10px 10px -5px rgba(0, 0, 0, 0.03) !important;
            border-color: rgba(20, 83, 45, 0.25) !important;
        }
        .expand-card:hover {
            transform: translateY(-6px) scale(1.01) !important;
            box-shadow: 0 15px 20px -5px rgba(0, 0, 0, 0.06) !important;
            border-color: rgba(8, 109, 124, 0.25) !important;
        }

        
        .btn-register, .btn-lime, .btn-brand, .btn-apply-absolute, button[type="submit"], .btn-outline-white, .btn-outline-secondary {
            transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1) !important;
            position: relative;
        }
        .btn-register:hover, .btn-lime:hover, .btn-brand:hover, .btn-apply-absolute:hover, button[type="submit"]:hover:not(:disabled) {
            transform: translateY(-2px) scale(1.025) !important;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.08) !important;
        }
        .btn-register:active, .btn-lime:active, .btn-brand:active, .btn-apply-absolute:active, button[type="submit"]:active:not(:disabled) {
            transform: translateY(0) scale(0.97) !important;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.04) !important;
        }

        
        .form-control, .form-select {
            transition: border-color 0.2s cubic-bezier(0.16, 1, 0.3, 1), 
                        box-shadow 0.2s cubic-bezier(0.16, 1, 0.3, 1), 
                        background-color 0.2s ease !important;
        }
        .form-control:focus, .form-select:focus {
            transform: scale(1.005);
            box-shadow: 0 0 0 4px rgba(22, 163, 74, 0.1) !important;
        }

        
        .modal.fade .modal-dialog {
            transform: scale(0.95) translateY(15px);
            transition: transform 0.4s cubic-bezier(0.34, 1.56, 0.64, 1) !important;
        }
        .modal.show .modal-dialog {
            transform: scale(1) translateY(0);
        }

        
        .feedback-animate {
            animation: popIn 0.35s cubic-bezier(0.34, 1.56, 0.64, 1) forwards;
            transform-origin: left center;
        }
        .summary-row-animate {
            animation: popIn 0.35s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        
        #gr-toast-container {
            position: fixed;
            top: 80px; 
            right: 20px;
            z-index: 9999;
            display: flex;
            flex-direction: column;
            gap: 10px;
            pointer-events: none; 
        }
        .gr-toast {
            pointer-events: all;
            min-width: 300px;
            max-width: 400px;
            background: #ffffff;
            border-radius: 12px;
            padding: 14px 18px;
            display: flex;
            align-items: flex-start;
            gap: 12px;
            box-shadow: 0 8px 24px -4px rgba(0, 0, 0, 0.12), 0 0 0 1px rgba(0,0,0,0.04);
            
            transform: translateX(calc(100% + 30px));
            opacity: 0;
            transition: transform 0.4s cubic-bezier(0.34, 1.56, 0.64, 1),
                        opacity 0.35s ease;
        }
        .gr-toast.is-visible {
            transform: translateX(0);
            opacity: 1;
        }
        
        .gr-toast.is-dismissing {
            transform: translateX(calc(100% + 30px));
            opacity: 0;
            transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1),
                        opacity 0.25s ease;
        }
        .gr-toast-icon {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 15px;
        }
        .gr-toast--success .gr-toast-icon { background: #dcfce7; color: #15803d; }
        .gr-toast--error   .gr-toast-icon { background: #fee2e2; color: #b91c1c; }
        .gr-toast--info    .gr-toast-icon { background: #e0f2fe; color: #0369a1; }
        .gr-toast-body {
            flex: 1;
        }
        .gr-toast-title {
            font-family: var(--font-display);
            font-weight: 700;
            font-size: 13.5px;
            color: #111827;
            margin-bottom: 1px;
        }
        .gr-toast-msg {
            font-size: 13px;
            color: #6b7280;
            line-height: 1.4;
        }
        .gr-toast-close {
            background: none;
            border: none;
            color: #9ca3af;
            cursor: pointer;
            padding: 0;
            font-size: 14px;
            line-height: 1;
            flex-shrink: 0;
            transition: color 0.15s ease;
        }
        .gr-toast-close:hover { color: #374151; }
        
        .gr-toast-progress {
            position: absolute;
            bottom: 0;
            left: 0;
            height: 3px;
            border-radius: 0 0 12px 12px;
            width: 100%;
            transform-origin: left;
        }
        .gr-toast { position: relative; overflow: hidden; }
        .gr-toast--success .gr-toast-progress { background: #16a34a; }
        .gr-toast--error   .gr-toast-progress { background: #dc2626; }
        .gr-toast--info    .gr-toast-progress { background: #0891b2; }
        @keyframes gr-shrink {
            from { transform: scaleX(1); }
            to   { transform: scaleX(0); }
        }
        .gr-toast-progress.is-running {
            animation: gr-shrink linear forwards;
        }

        
        @keyframes gr-spin {
            to { transform: rotate(360deg); }
        }
        .gr-btn-spinner {
            display: inline-block;
            width: 14px;
            height: 14px;
            border: 2px solid rgba(255, 255, 255, 0.35);
            border-top-color: #ffffff;
            border-radius: 50%;
            animation: gr-spin 0.65s linear infinite;
            vertical-align: middle;
            margin-right: 6px;
            flex-shrink: 0;
        }

        
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
                scroll-behavior: auto !important;
            }
            .navbar {
                transition: none !important;
            }
            .gr-toast {
                transition: none !important;
                transform: none !important;
                opacity: 1 !important;
            }
            .gr-toast-progress {
                display: none !important;
            }
            .stagger-item {
                opacity: 1 !important;
                animation: none !important;
            }
            .page-entrance {
                animation: none !important;
            }
        }
    </style>
    @stack('styles')
</head>
<body>

    {{-- NAVBAR --}}
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container-fluid px-4">
            <a class="navbar-brand d-flex align-items-center" href="{{ route('landing') }}">
                <img src="/images/logo_transparent.png" alt="MauRun" style="max-height: 32px; width: auto; object-fit: contain; margin-left: -4px;" class="me-2">
                <span class="font-weight-black text-italic" style="font-family: var(--font-display); font-size: 1.4rem; font-style: italic; font-weight: 800; color: #14532d; letter-spacing: -0.5px;">Mau Run</span>
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('landing') ? 'active' : '' }}" href="{{ route('landing') }}">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('participant.events.*') ? 'active' : '' }}" href="{{ route('participant.events.index') }}">Event</a>
                    </li>
                    @if (Auth::guard('participant')->check())
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('participant.my-events') ? 'active' : '' }}" href="{{ route('participant.my-events') }}">Event Saya</a>
                        </li>
                    @endif
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/') }}#about-section">Tentang Kami</a>
                    </li>
                </ul>
                
                <div class="d-flex align-items-center gap-3">
                    {{-- Cek apakah peserta login via guard 'participant' --}}
                    @if (Auth::guard('participant')->check())
                        <a class="text-muted p-1" href="#" style="font-size: 18px;">
                            <i class="far fa-bell"></i>
                        </a>
                        
                        <div class="dropdown">
                            <a class="text-muted p-1 d-flex align-items-center" href="#" role="button" id="userMenu" data-bs-toggle="dropdown" aria-expanded="false" style="font-size: 20px;">
                                <i class="far fa-user-circle"></i>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 mt-2" aria-labelledby="userMenu" style="border-radius: 8px;">
                                <span class="dropdown-header text-left font-weight-bold text-dark">{{ Auth::guard('participant')->user()->username }}</span>
                                <div class="dropdown-divider"></div>
                                <li>
                                    <form method="POST" action="{{ route('participant.logout') }}" id="participant-logout-form" class="d-none">
                                        @csrf
                                    </form>
                                    <a class="dropdown-item text-danger" href="#" onclick="event.preventDefault(); document.getElementById('participant-logout-form').submit();">
                                        <i class="fa-solid fa-arrow-right-from-bracket me-2"></i>Keluar
                                    </a>
                                </li>
                            </ul>
                        </div>
                    @else
                        {{-- Jika guest --}}
                        <a href="{{ route('participant.login') }}" class="btn btn-register">Login</a>
                    @endif
                </div>
            </div>
        </div>
    </nav>

    {{-- MAIN CONTENT --}}
    <main class="page-entrance">
        @yield('content')
    </main>

    {{-- ═══════════════════════════════════════════════════
         TOAST CONTAINER — muncul di kanan atas, fixed
         Data session di-render sebagai JSON di data-attr
         agar dibaca JS setelah DOM siap (tidak ada
         inline PHP-echo di dalam JS block)
    ════════════════════════════════════════════════════ --}}
    <div id="gr-toast-container"
         data-flash-success="{{ addslashes(session('success') ?? '') }}"
         data-flash-error="{{ addslashes(session('error') ?? '') }}"
         aria-live="polite"
         aria-atomic="false">
    </div>

    {{-- FOOTER --}}
    <footer id="about-section" class="pt-5 pb-4 mt-auto" style="background-color: #121315; color: #9ca3af; border-top: 1px solid #1f2937;">
        <div class="container" style="max-width: 1200px;">
            <div class="row g-4 mb-4">
                
                <!-- Left Column (Brand Info) -->
                <div class="col-lg-4 col-md-6">
                    <div class="d-flex align-items-center mb-3">
                        <img src="/images/logo_transparent.png" alt="MauRun" style="max-height: 32px; width: auto; object-fit: contain; margin-left: -4px;" class="me-2">
                        <span class="font-weight-black text-italic" style="font-family: var(--font-display); font-size: 1.8rem; font-style: italic; font-weight: 800; color: #16a34a; letter-spacing: -0.5px;">Mau Run</span>
                    </div>
                    <p class="small mb-4" style="line-height: 1.6; font-size: 13.5px; color: #9ca3af; text-align: justify;">
                        Precision In Motion Start Running. Rasakan presisi penyelenggaraan race profesional yang dipadukan dengan energi atletik intensitas tinggi. Dari Fun Run hingga Full Marathon, bergabunglah dengan komunitas pelari elit dan amatir hari ini.
                    </p>
                    <div class="d-flex gap-2">
                        <a href="#" class="footer-social-btn">
                            <i class="fas fa-globe"></i>
                        </a>
                        <a href="#" class="footer-social-btn">
                            <i class="fas fa-share-alt"></i>
                        </a>
                        <a href="#" class="footer-social-btn">
                            <i class="fas fa-camera"></i>
                        </a>
                    </div>
                </div>

                <!-- Middle Column (Quick Links) -->
                <div class="col-lg-3 col-md-6 offset-lg-1">
                    <h5 class="fw-bold mb-3 text-uppercase" style="color: #22d3ee; font-size: 14px; letter-spacing: 1px;">Tautan Cepat</h5>
                    <ul class="list-unstyled d-flex flex-column gap-2" style="font-size: 14px;">
                        <li>
                            <a href="{{ route('landing') }}" class="text-decoration-none">Beranda</a>
                        </li>
                        <li>
                            <a href="{{ route('participant.events.index') }}" class="text-decoration-none">Daftar Event</a>
                        </li>
                        <li>
                            <a href="{{ route('participant.my-events') }}" class="text-decoration-none">Event Saya</a>
                        </li>
                        <li>
                            <a href="#" class="text-decoration-none">Leaderboard</a>
                        </li>
                        <li>
                            <a href="#" class="text-decoration-none">Race Results</a>
                        </li>
                        <li>
                            <a href="{{ route('login') }}" class="text-decoration-none"> <i style="font-size: 11px;"></i> Akses Admin</a>
                        </li>
                    </ul>
                </div>

                <!-- Right Column (Contact Info) -->
                <div class="col-lg-4 col-md-6">
                    <h5 class="fw-bold mb-3 text-uppercase" style="color: #22d3ee; font-size: 14px; letter-spacing: 1px;">Hubungi Kami</h5>
                    <ul class="list-unstyled d-flex flex-column gap-3" style="font-size: 14px; color: #9ca3af;">
                        <li class="d-flex align-items-start gap-2">
                            <i class="fas fa-map-marker-alt mt-1" style="color: #16a34a; font-size: 16px; width: 16px; flex-shrink: 0;"></i>
                            <span style="line-height: 1.5;">Jl. Mayjen Bambang Soegeng KM 5, Mertoyudan,<br>Magelang 61611, Jawa Tengah, Indonesia</span>
                        </li>
                        <li class="d-flex align-items-center gap-2">
                            <i class="fas fa-phone-alt" style="color: #16a34a; font-size: 14px; width: 16px; flex-shrink: 0;"></i>
                            <span>+62 812-3456-7890</span>
                        </li>
                        <li class="d-flex align-items-center gap-2">
                            <i class="fas fa-envelope" style="color: #16a34a; font-size: 14px; width: 16px; flex-shrink: 0;"></i>
                            <span>contact@maurun.id</span>
                        </li>
                    </ul>
                </div>

            </div>

            <!-- Divider -->
            <hr style="border-color: #1f2937; margin: 24px 0;">

            <!-- Bottom Row -->
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3" style="font-size: 12px; color: #6b7280;">
                <div>
                    &copy; 2026 Mau Run. Dibuat oleh Sense Hasan. Hak Cipta Dilindungi.
                </div>
                <div class="d-flex gap-4">
                    <a href="#" class="text-decoration-none">Kebijakan Privasi</a>
                    <a href="#" class="text-decoration-none">Syarat & Ketentuan</a>
                    <a href="#" class="text-decoration-none">Pengaturan Cookie</a>
                </div>
            </div>
        </div>
    </footer>

    {{-- Bootstrap 5.3 JS Bundle --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    {{-- ═══════════════════════════════════════════════════════════════
         GLOBAL PREMIUM INTERACTIONS
         1. Navbar scroll shrink
         2. Toast notification system
         3. Form submit loading spinner (setelah validasi HTML5 lolos)
    ════════════════════════════════════════════════════════════════ --}}
    <script>
    (function () {
        'use strict';

        
        var navbar = document.querySelector('.navbar.sticky-top');
        if (navbar) {
            function onScroll() {
                if (window.scrollY > 10) {
                    navbar.classList.add('is-scrolled');
                } else {
                    navbar.classList.remove('is-scrolled');
                }
            }
            window.addEventListener('scroll', onScroll, { passive: true });
            onScroll();
        }

        
        var TOAST_DURATION = 4000;

        
        function showToast(message, type) {
            if (!message) return;

            var container = document.getElementById('gr-toast-container');
            if (!container) return;

            var icons = {
                success: '<i class="fa-solid fa-circle-check"></i>',
                error:   '<i class="fa-solid fa-circle-exclamation"></i>',
                info:    '<i class="fa-solid fa-circle-info"></i>'
            };
            var titles = {
                success: 'Berhasil!',
                error:   'Terjadi Kesalahan',
                info:    'Informasi'
            };

            var toast = document.createElement('div');
            toast.className = 'gr-toast gr-toast--' + type;
            toast.setAttribute('role', 'alert');
            toast.setAttribute('aria-live', 'assertive');
            toast.innerHTML = [
                '<div class="gr-toast-icon">' + (icons[type] || icons.info) + '</div>',
                '<div class="gr-toast-body">',
                    '<div class="gr-toast-title">' + (titles[type] || 'Notifikasi') + '</div>',
                    '<div class="gr-toast-msg">' + message + '</div>',
                '</div>',
                '<button class="gr-toast-close" aria-label="Tutup">&times;</button>',
                '<div class="gr-toast-progress"></div>'
            ].join('');

            container.appendChild(toast);

            void toast.offsetWidth;

            toast.classList.add('is-visible');

            var bar = toast.querySelector('.gr-toast-progress');
            bar.style.animationDuration = TOAST_DURATION + 'ms';
            bar.classList.add('is-running');

            function dismiss() {
                toast.classList.remove('is-visible');
                toast.classList.add('is-dismissing');
                toast.addEventListener('transitionend', function onEnd() {
                    toast.removeEventListener('transitionend', onEnd);
                    if (toast.parentNode) toast.parentNode.removeChild(toast);
                }, { once: true });
            }

            toast.querySelector('.gr-toast-close').addEventListener('click', dismiss);

            var dismissTimer = setTimeout(dismiss, TOAST_DURATION);

            toast.addEventListener('mouseenter', function () {
                clearTimeout(dismissTimer);
                bar.style.animationPlayState = 'paused';
            });
            toast.addEventListener('mouseleave', function () {
                bar.style.animationPlayState = 'running';
                dismissTimer = setTimeout(dismiss, 1000);
            });
        }

        document.addEventListener('DOMContentLoaded', function () {
            var container = document.getElementById('gr-toast-container');
            if (!container) return;

            var successMsg = container.getAttribute('data-flash-success') || '';
            var errorMsg   = container.getAttribute('data-flash-error')   || '';

            if (successMsg) {
                setTimeout(function () { showToast(successMsg, 'success'); }, 400);
            }
            if (errorMsg) {
                setTimeout(function () { showToast(errorMsg, 'error'); }, 400);
            }
        });

        window.grShowToast = showToast;

        
        document.addEventListener('DOMContentLoaded', function () {
            var forms = document.querySelectorAll('form:not(.d-none)');

            forms.forEach(function (form) {
                var submitBtn = form.querySelector('button[type="submit"]');
                if (!submitBtn) return;

                var originalHTML = submitBtn.innerHTML;

                form.addEventListener('submit', function (e) {
                    if (form.checkValidity && !form.checkValidity()) {
                        return;
                    }

                    if (submitBtn.disabled) {
                        e.preventDefault();
                        return;
                    }

                    var spinnerHTML = '<span class="gr-btn-spinner" aria-hidden="true"></span>';
                    var loadingText = submitBtn.getAttribute('data-loading-text') || 'Memproses...';

                    submitBtn.innerHTML = spinnerHTML + loadingText;
                    submitBtn.disabled = true;

                    
                    setTimeout(function () {
                        if (submitBtn.disabled) {
                            submitBtn.innerHTML = originalHTML;
                            submitBtn.disabled = false;
                        }
                    }, 10000);
                });
            });
        });

    })();
    </script>

    @stack('scripts')
</body>
</html>
