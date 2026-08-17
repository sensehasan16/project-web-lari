@extends('layouts.participant')

@section('title', 'Temukan Event Lari Terbaikmu')

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Anybody:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,300;1,400;1,500;1,600;1,700;1,800&display=swap" rel="stylesheet">
<style>
    
    .hero-section {
        position: relative;
        width: 100%;
        aspect-ratio: 1024 / 571;
        min-height: 480px;
        background: #090d16;
        overflow: hidden;
        display: flex;
        align-items: center;
        padding: 40px 0;
    }
    .hero-section::before {
        content: '';
        position: absolute;
        inset: 0;
        background-image: url('{{ asset('images/hero_banner.jpg') }}');
        background-size: cover;
        background-position: center center;
        filter: brightness(0.75) contrast(1.05);
        z-index: 0;
    }
    
    .hero-glow-green {
        position: absolute;
        top: -10%;
        left: -10%;
        width: 600px;
        height: 600px;
        background: radial-gradient(circle, rgba(16, 185, 129, 0.25) 0%, transparent 100%);
        filter: blur(80px);
        z-index: 1;
        pointer-events: none;
    }

    .hero-inner {
        position: relative;
        z-index: 2;
    }
    .hero-title {
        font-size: 3.8rem;
        font-weight: 800;
        line-height: 1.05;
        color: #ffffff;
        letter-spacing: -1.5px;
        font-style: italic;
        font-family: var(--font-display);
    }
    .hero-subtitle {
        color: #e5e7eb;
        font-size: 1.1rem;
        line-height: 1.6;
        max-width: 600px;
        font-weight: 400;
    }
    
    
    .btn-lime {
        background-color: #a3e635 !important; 
        color: #0f172a !important;
        border: none !important;
        font-weight: 700 !important;
        font-size: 14px !important;
        padding: 12px 24px !important;
        border-radius: 6px !important;
        transition: all 0.15s ease;
    }
    .btn-lime:hover {
        background-color: #bef264 !important; 
    }
    .btn-outline-white {
        border: 2px solid #ffffff !important;
        color: #ffffff !important;
        background: transparent !important;
        font-weight: 700 !important;
        font-size: 14px !important;
        padding: 10px 24px !important;
        border-radius: 6px !important;
        transition: all 0.15s ease;
    }
    .btn-outline-white:hover {
        background-color: rgba(255, 255, 255, 0.1) !important;
    }

    
    .filter-bar {
        background-color: #ffffff;
        border-bottom: 1px solid #e5e7eb;
        padding: 18px 0;
    }
    .filter-btn {
        border-radius: 6px;
        font-weight: 700;
        font-size: 12px;
        padding: 8px 16px;
        border: 1px solid transparent;
        background-color: #e5e7eb;
        color: #4b5563;
        transition: all 0.15s ease;
        text-transform: capitalize;
    }
    .filter-btn:hover {
        background-color: #d1d5db;
        color: #1f2937;
    }
    .filter-btn.active {
        background-color: #0f766e !important; 
        color: #ffffff !important;
    }
    .filter-input-group {
        display: flex;
        align-items: center;
        background-color: #f3f4f6;
        border: 1px solid #e5e7eb;
        border-radius: 6px;
        height: 38px;
        padding: 0 12px;
        transition: all 0.15s ease;
    }
    .filter-input-group:focus-within {
        background-color: #ffffff;
        border-color: #0f766e;
    }
    .filter-input-group input {
        background: transparent !important;
        border: none !important;
        outline: none !important;
        font-size: 13px;
        height: 100%;
        width: 100%;
        color: #1f2937;
        padding: 0 !important;
    }
    .filter-input-group select {
        background: transparent !important;
        border: none !important;
        outline: none !important;
        font-size: 13px;
        height: 100%;
        width: 100%;
        color: #1f2937;
        padding: 0 24px 0 0 !important;
        cursor: pointer;
    }

    
    .event-card {
        border: 1px solid #e5e7eb !important;
        border-radius: 12px;
        background: #ffffff;
        transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        overflow: hidden;
        box-shadow: none !important;
    }
    .event-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05) !important;
    }
    .event-card-title {
        font-size: 18px;
        font-weight: 800;
        color: #111827;
        letter-spacing: -0.2px;
    }
    .progress {
        background-color: #e5e7eb;
        border-radius: 10px;
        height: 6px;
        overflow: hidden;
    }
    .progress-bar {
        border-radius: 10px;
    }

    
    @keyframes gr-blob-float {
        0%   { transform: translate(0, 0) scale(1); }
        33%  { transform: translate(18px, -24px) scale(1.06); }
        66%  { transform: translate(-12px, 12px) scale(0.96); }
        100% { transform: translate(0, 0) scale(1); }
    }
    @keyframes gr-blob-float-2 {
        0%   { transform: translate(0, 0) scale(1); }
        40%  { transform: translate(-20px, 16px) scale(1.04); }
        80%  { transform: translate(14px, -10px) scale(0.97); }
        100% { transform: translate(0, 0) scale(1); }
    }
    .hero-blob {
        position: absolute;
        border-radius: 50%;
        filter: blur(70px);
        opacity: 0.22;
        pointer-events: none;
        will-change: transform;
        z-index: 1;
    }
    .hero-blob-1 {
        width: 520px;
        height: 520px;
        background: radial-gradient(circle, #10b981 0%, transparent 70%);
        top: -15%;
        left: -10%;
        animation: gr-blob-float 9s ease-in-out infinite;
    }
    .hero-blob-2 {
        width: 380px;
        height: 380px;
        background: radial-gradient(circle, #2563eb 0%, transparent 70%);
        bottom: -20%;
        right: 5%;
        animation: gr-blob-float-2 12s ease-in-out infinite;
    }
    .hero-blob-3 {
        width: 260px;
        height: 260px;
        background: radial-gradient(circle, #a3e635 0%, transparent 70%);
        top: 20%;
        right: 25%;
        opacity: 0.14;
        animation: gr-blob-float 7s ease-in-out infinite reverse;
    }

    
    @keyframes marquee-left {
        0% {
            transform: translateX(0);
        }
        100% {
            transform: translateX(-25%);
        }
    }
    .stats-bar {
        background-color: #0f172a;
        padding: 12px 0; 
        border-bottom: 1px solid #1e293b;
        overflow: hidden;
        width: 100%;
        display: flex;
        align-items: center;
    }
    .marquee-container {
        overflow: hidden;
        width: 100%;
        display: flex;
        align-items: center;
    }
    .marquee-content {
        display: flex;
        align-items: center;
        width: max-content;
        animation: marquee-left 25s linear infinite;
        will-change: transform;
    }
    .marquee-content:hover {
        animation-play-state: paused;
    }
    .stat-item {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 0 40px;
        flex-shrink: 0;
    }
    .stat-value {
        font-family: var(--font-display);
        font-size: 1.4rem;
        font-weight: 800;
        color: #22d3ee; 
        letter-spacing: -0.5px;
        line-height: 1;
        display: inline-block;
    }
    .stat-label {
        font-size: 0.725rem;
        font-weight: 700;
        color: #94a3b8; 
        text-transform: uppercase;
        letter-spacing: 0.08em;
        display: inline-block;
        white-space: nowrap;
    }
    .stat-divider {
        width: 6px;
        height: 6px;
        background-color: #a3e635; 
        border-radius: 50%;
        opacity: 0.7;
        align-self: center;
        flex-shrink: 0;
    }

    
    .onboarding-section {
        background: linear-gradient(to bottom, #faf9f6, #f2f1ec); 
        padding: 80px 0;
        border-top: 1px solid #e2e8f0;
        position: relative;
        overflow: hidden;
    }
    .onboarding-title {
        font-family: 'Anybody', sans-serif;
        font-size: 2.2rem;
        font-weight: 800;
        color: #14532d; 
        text-align: center;
        letter-spacing: -0.5px;
    }
    .onboarding-subtitle {
        font-family: 'Inter', sans-serif;
        font-size: 0.95rem;
        color: #4b5563;
        text-align: center;
        max-width: 600px;
        margin: 0 auto 50px auto;
    }
    .onboarding-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 32px;
        margin-top: 20px;
        position: relative;
    }
    @media (min-width: 768px) {
        .onboarding-grid {
            grid-template-columns: repeat(3, 1fr);
        }
        .onboarding-card-highlight {
            transform: translateY(30px); 
        }
        .onboarding-card-highlight.revealed {
            transform: translateY(-16px);
        }
        .onboarding-card-highlight.revealed:hover {
            transform: translateY(-20px) scale(1.02) !important;
        }
    }
    .onboarding-card {
        background-color: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(12px);
        border-radius: 16px;
        padding: 32px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
        border: 1px solid rgba(0, 0, 0, 0.05); 
        display: flex;
        flex-direction: column;
        height: 100%;
        position: relative;
        font-family: 'Inter', sans-serif;
        z-index: 2;
        
        opacity: 0;
        transform: translateY(30px);
        transition: opacity 0.8s cubic-bezier(0.16, 1, 0.3, 1), 
                    transform 0.8s cubic-bezier(0.16, 1, 0.3, 1),
                    box-shadow 0.3s ease;
    }
    .onboarding-card.revealed {
        opacity: 1;
        transform: translateY(0);
    }
    .onboarding-card.revealed:hover {
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.08), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        transform: translateY(-6px);
    }
    
    .onboarding-card:nth-child(2) {
        transition-delay: 0.1s;
    }
    .onboarding-card:nth-child(3) {
        transition-delay: 0.3s;
    }
    .onboarding-card:nth-child(4) {
        transition-delay: 0.5s;
    }
    
    .onboarding-card-highlight {
        border: 1.5px solid rgba(62, 123, 62, 0.4); 
        box-shadow: 0 20px 30px rgba(62, 123, 62, 0.08), 0 10px 10px -5px rgba(0, 0, 0, 0.02);
    }
    
    
    .onboarding-svg-line {
        position: absolute;
        left: 0;
        width: 100%;       
        height: 220px;
        bottom: 26%;       
        z-index: 1;
        pointer-events: none;
        display: none;     
    }
    @media (min-width: 768px) {
        .onboarding-svg-line {
            display: block;
        }
    }
    .onboarding-path {
        
        transition: stroke-dashoffset 1.6s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        transition-delay: 0.15s;
    }
    @media (prefers-reduced-motion: reduce) {
        .onboarding-path {
            transition: none;
        }
    }
    .onboarding-icon-badge {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        margin-bottom: 24px;
    }
    .onboarding-card-title {
        font-family: 'Anybody', sans-serif;
        font-size: 1.25rem;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 12px;
    }
    .onboarding-card-text {
        font-size: 0.9rem;
        line-height: 1.6;
        color: #4b5563;
        margin: 0;
    }

    
    .testimonials-section {
        background-color: #F4F7F4; 
        padding: 60px 0;
        border-top: 1px solid #e2e8f0;
        border-bottom: 1px solid #e2e8f0;
        overflow: hidden;
    }
    .testimonials-title {
        font-family: 'Anybody', sans-serif;
        font-size: 2.2rem;
        font-weight: 800;
        color: #14532d; 
        text-align: center;
        letter-spacing: -0.5px;
    }
    .testimonials-subtitle {
        font-family: 'Inter', sans-serif;
        font-size: 0.95rem;
        color: #4b5563;
        text-align: center;
        max-width: 600px;
        margin: 0 auto 40px auto;
    }
    @keyframes testimonial-marquee-left {
        0% { transform: translateX(0); }
        100% { transform: translateX(-50%); }
    }
    @keyframes testimonial-marquee-right {
        0% { transform: translateX(-50%); }
        100% { transform: translateX(0); }
    }
    .testimonial-marquee-container {
        display: flex;
        flex-direction: column;
        gap: 24px;
        width: 100%;
    }
    .testimonial-marquee-row {
        display: flex;
        width: 100%;
        overflow: hidden;
        padding: 16px 0;
    }
    .testimonial-marquee-content {
        display: flex;
        align-items: center;
        gap: 24px;
        width: max-content;
        will-change: transform;
    }
    .testimonial-marquee-row-left .testimonial-marquee-content {
        animation: testimonial-marquee-left 35s linear infinite;
    }
    .testimonial-marquee-row-right .testimonial-marquee-content {
        animation: testimonial-marquee-right 35s linear infinite;
    }
    .testimonial-marquee-row:hover .testimonial-marquee-content {
        animation-play-state: paused;
    }
    .testimonial-card {
        background-color: #FFFFFF;
        border-radius: 16px;
        padding: 28px;
        width: 360px;
        min-height: 240px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
        border: 1px solid rgba(0, 0, 0, 0.05);
        flex-shrink: 0;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        font-family: 'Inter', sans-serif;
        transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .testimonial-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.06);
    }
    .testimonial-stars {
        color: #F59E0B; 
        font-size: 0.9rem;
        margin-bottom: 12px;
    }
    .testimonial-quote {
        color: #3E7B3E; 
        font-size: 2.5rem;
        font-family: 'Anybody', sans-serif;
        line-height: 0.8;
        margin-bottom: -10px;
        margin-top: -10px;
    }
    .testimonial-text {
        font-size: 0.925rem;
        line-height: 1.6;
        color: #374151; 
        margin-bottom: 20px;
        font-style: italic;
    }
    .testimonial-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-top: 1px solid #f3f4f6;
        padding-top: 16px;
        margin-top: auto;
    }
    .testimonial-author {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .testimonial-name {
        font-weight: 700;
        font-size: 0.875rem;
        color: #1f2937;
    }
    .testimonial-role {
        font-size: 0.75rem;
        color: #6b7280;
    }
    
    .testimonial-badge-teal {
        background-color: rgba(0, 152, 166, 0.1);
        color: #0098A6; 
        font-size: 0.75rem;
        font-weight: 700;
        padding: 4px 10px;
        border-radius: 9999px;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }
    .testimonial-badge-rose {
        background-color: rgba(167, 83, 114, 0.1);
        color: #A75372; 
        font-size: 0.75rem;
        font-weight: 700;
        padding: 4px 10px;
        border-radius: 9999px;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

</style>
@endpush

@section('content')

    {{-- HERO SECTION --}}
    <section class="hero-section">
        {{-- Animated decorative blobs — GPU-accelerated, tidak blok klik --}}
        <div class="hero-blob hero-blob-1" aria-hidden="true"></div>
        <div class="hero-blob hero-blob-2" aria-hidden="true"></div>
        <div class="hero-blob hero-blob-3" aria-hidden="true"></div>

        <div class="hero-glow-green"></div>
        <div class="container hero-inner" style="max-width: 1200px;">
            <div class="row align-items-center">
                <div class="col-lg-7 text-left">
                    <h1 class="hero-title mb-4">
                        KEEP MOVING<br>START RUNNING
                    </h1>
                    <p class="hero-subtitle mb-4">
                        Rasakan presisi penyelenggaraan race profesional yang dipadukan dengan semangat komunitas pelari yang luar biasa. Dari Fun Run hingga Marathon, temukan tantangan Anda berikutnya hari ini.
                    </p>
                    <div class="d-flex gap-3 mt-4">
                        <a href="{{ route('participant.events.index') }}" class="btn btn-lime d-flex align-items-center gap-2">
                            Lihat Semua Event <i class="fas fa-arrow-right" style="font-size: 12px;"></i>
                        </a>
                        <a href="#tentang" class="btn btn-outline-white d-flex align-items-center justify-content-center">
                            Pelajari Selengkapnya
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- STATS BAR — compact infinite marquee --}}
    <section class="stats-bar">
        <div class="marquee-container">
            <div class="marquee-content">
                <div class="stat-item">
                    <span class="stat-value" data-count-up data-target="{{ $totalEvents ?? 24 }}" data-suffix="+">0</span>
                    <span class="stat-label">Event Aktif</span>
                </div>
                <div class="stat-divider"></div>
                <div class="stat-item">
                    <span class="stat-value" data-count-up data-target="{{ $totalParticipants ?? 1800 }}" data-suffix="+">0</span>
                    <span class="stat-label">Peserta Terdaftar</span>
                </div>
                <div class="stat-divider"></div>
                <div class="stat-item">
                    <span class="stat-value" data-count-up data-target="{{ $totalCities ?? 12 }}" data-suffix="+">0</span>
                    <span class="stat-label">Kota</span>
                </div>
                <div class="stat-divider"></div>
                <div class="stat-item">
                    <span class="stat-value" data-count-up data-target="98" data-suffix="%">0</span>
                    <span class="stat-label">Kepuasan Peserta</span>
                </div>
                <div class="stat-divider"></div>

                <div class="stat-item">
                    <span class="stat-value" data-count-up data-target="{{ $totalEvents ?? 24 }}" data-suffix="+">0</span>
                    <span class="stat-label">Event Aktif</span>
                </div>
                <div class="stat-divider"></div>
                <div class="stat-item">
                    <span class="stat-value" data-count-up data-target="{{ $totalParticipants ?? 1800 }}" data-suffix="+">0</span>
                    <span class="stat-label">Peserta Terdaftar</span>
                </div>
                <div class="stat-divider"></div>
                <div class="stat-item">
                    <span class="stat-value" data-count-up data-target="{{ $totalCities ?? 12 }}" data-suffix="+">0</span>
                    <span class="stat-label">Kota</span>
                </div>
                <div class="stat-divider"></div>
                <div class="stat-item">
                    <span class="stat-value" data-count-up data-target="98" data-suffix="%">0</span>
                    <span class="stat-label">Kepuasan Peserta</span>
                </div>
                <div class="stat-divider"></div>

                <div class="stat-item">
                    <span class="stat-value" data-count-up data-target="{{ $totalEvents ?? 24 }}" data-suffix="+">0</span>
                    <span class="stat-label">Event Aktif</span>
                </div>
                <div class="stat-divider"></div>
                <div class="stat-item">
                    <span class="stat-value" data-count-up data-target="{{ $totalParticipants ?? 1800 }}" data-suffix="+">0</span>
                    <span class="stat-label">Peserta Terdaftar</span>
                </div>
                <div class="stat-divider"></div>
                <div class="stat-item">
                    <span class="stat-value" data-count-up data-target="{{ $totalCities ?? 12 }}" data-suffix="+">0</span>
                    <span class="stat-label">Kota</span>
                </div>
                <div class="stat-divider"></div>
                <div class="stat-item">
                    <span class="stat-value" data-count-up data-target="98" data-suffix="%">0</span>
                    <span class="stat-label">Kepuasan Peserta</span>
                </div>
                <div class="stat-divider"></div>

                <div class="stat-item">
                    <span class="stat-value" data-count-up data-target="{{ $totalEvents ?? 24 }}" data-suffix="+">0</span>
                    <span class="stat-label">Event Aktif</span>
                </div>
                <div class="stat-divider"></div>
                <div class="stat-item">
                    <span class="stat-value" data-count-up data-target="{{ $totalParticipants ?? 1800 }}" data-suffix="+">0</span>
                    <span class="stat-label">Peserta Terdaftar</span>
                </div>
                <div class="stat-divider"></div>
                <div class="stat-item">
                    <span class="stat-value" data-count-up data-target="{{ $totalCities ?? 12 }}" data-suffix="+">0</span>
                    <span class="stat-label">Kota</span>
                </div>
                <div class="stat-divider"></div>
                <div class="stat-item">
                    <span class="stat-value" data-count-up data-target="98" data-suffix="%">0</span>
                    <span class="stat-label">Kepuasan Peserta</span>
                </div>
                <div class="stat-divider"></div>
            </div>
        </div>
    </section>



    {{-- HOW IT WORKS / ONBOARDING SECTION --}}
    <section class="onboarding-section" id="onboarding-section">

        {{-- Decorative line-draw: direct child of section → spans full screen width --}}
        <svg class="onboarding-svg-line" id="onboarding-svg-line"
             viewBox="0 0 1000 220" preserveAspectRatio="none"
             fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <defs>
                <linearGradient id="lineGrad" x1="0%" y1="0%" x2="100%" y2="0%">
                    <stop offset="0%"   stop-color="#14532d" stop-opacity="0.05"/>
                    <stop offset="20%"  stop-color="#3E7B3E" stop-opacity="0.8"/>
                    <stop offset="50%"  stop-color="#0098A6" stop-opacity="1"/>
                    <stop offset="80%"  stop-color="#3E7B3E" stop-opacity="0.8"/>
                    <stop offset="100%" stop-color="#14532d" stop-opacity="0.05"/>
                </linearGradient>
            </defs>
            {{-- Path from x=0 (left screen edge) to x=1000 (right screen edge) --}}
            {{-- Flat at y=140 on sides, arcs to y=60 at center (card-2 elevated) --}}
            <path id="onboarding-path" class="onboarding-path"
                  d="M 0 140 C 220 140, 350 60, 500 60 C 650 60, 780 140, 1000 140"
                  stroke="url(#lineGrad)"
                  stroke-width="2.5"
                  stroke-linecap="round"
                  fill="none"/>
        </svg>

        <div class="container" style="max-width: 1200px;">
            <h2 class="onboarding-title mb-2">Mulai Langkahmu Bersama Mau Run</h2>
            <p class="onboarding-subtitle">Alur pendaftaran event lari yang cepat, mudah, dan terintegrasi dalam 3 langkah sederhana.</p>
            
            <div class="onboarding-grid">

                {{-- Card 1: Step 1 --}}
                <div class="onboarding-card">
                    <div class="onboarding-icon-badge" style="background-color: rgba(0, 152, 166, 0.1); color: #0098A6;">
                        <i class="fa-solid fa-route"></i>
                    </div>
                    <h3 class="onboarding-card-title">1. Pilih Event Lari Terbaik</h3>
                    <p class="onboarding-card-text">Temukan berbagai event lari bergengsi di seluruh Indonesia (seperti Grow Run, H Run, hingga Sae Run). Pilih kategori jarak mulai dari 2.5K, 5K, 10K, hingga Full Marathon sesuai targetmu.</p>
                </div>

                <div class="onboarding-card onboarding-card-highlight">
                    <div class="onboarding-icon-badge" style="background-color: rgba(62, 123, 62, 0.1); color: #3E7B3E;">
                        <i class="fa-solid fa-shirt"></i>
                    </div>
                    <h3 class="onboarding-card-title" style="color: #3E7B3E;">2. Daftar & Custom Jersey</h3>
                    <p class="onboarding-card-text">Isi data pendaftaran dengan cepat, pilih ukuran jersey lari favoritmu (S hingga XXL), dan manfaatkan kode kupon diskon spesial untuk mendapatkan potongan harga tiket instan.</p>
                </div>

                <div class="onboarding-card">
                    <div class="onboarding-icon-badge" style="background-color: rgba(167, 83, 114, 0.1); color: #A75372;">
                        <i class="fa-solid fa-credit-card"></i>
                    </div>
                    <h3 class="onboarding-card-title">3. Bayar & Raih Nomor BIB</h3>
                    <p class="onboarding-card-text">Selesaikan pembayaran dengan aman sebelum batas waktu habis. Sistem otomatis mencetak Nomor BIB eksklusifmu (contoh: BIB-01-1001) dan e-tiket siap digunakan untuk pengambilan race pack!</p>
                </div>
            </div>
        </div>
    </section>

    {{-- TESTIMONIALS SECTION --}}
    <section class="testimonials-section">
        <div class="container-fluid">
            <h2 class="testimonials-title mb-2">Apa Kata Mereka?</h2>
            <p class="testimonials-subtitle">Dengarkan pengalaman langsung dari para pelari yang telah menemukan dan mengikuti race terbaik mereka bersama MauRun.</p>
            
            <div class="testimonial-marquee-container">
                <div class="testimonial-marquee-row testimonial-marquee-row-left">
                    <div class="testimonial-marquee-content">
                        <div class="testimonial-card">
                            <div>
                                <div class="testimonial-stars">
                                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                                </div>
                                <div class="testimonial-quote">“</div>
                                <p class="testimonial-text">"Proses pendaftaran sangat mulus! Cukup sekali klik, data terintegrasi, dan Strava sync langsung jalan begitu selesai lari. Rekomendasi buat pelari race."</p>
                            </div>
                            <div class="testimonial-footer">
                                <div class="testimonial-author">
                                    <div class="avatar-initials" style="background: linear-gradient(135deg, #3E7B3E, #0098A6); color: white; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.85rem;">AW</div>
                                    <div>
                                        <div class="testimonial-name">Andi Wijaya</div>
                                        <div class="testimonial-role">Pelari Amatir</div>
                                    </div>
                                </div>
                                <span class="testimonial-badge-teal">Half Marathon</span>
                            </div>
                        </div>
                        
                        <div class="testimonial-card">
                            <div>
                                <div class="testimonial-stars">
                                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                                </div>
                                <div class="testimonial-quote">“</div>
                                <p class="testimonial-text">"Websitenya cepat sekali, gak lemot pas war tiket event lari kemarin. Pembayarannya praktis dan konfirmasinya instan."</p>
                            </div>
                            <div class="testimonial-footer">
                                <div class="testimonial-author">
                                    <div class="avatar-initials" style="background: linear-gradient(135deg, #A75372, #3E7B3E); color: white; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.85rem;">SR</div>
                                    <div>
                                        <div class="testimonial-name">Siti Rahma</div>
                                        <div class="testimonial-role">Kolektor Finisher Medal</div>
                                    </div>
                                </div>
                                <span class="testimonial-badge-rose">Fun Run</span>
                            </div>
                        </div>

                        <div class="testimonial-card">
                            <div>
                                <div class="testimonial-stars">
                                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                                </div>
                                <div class="testimonial-quote">“</div>
                                <p class="testimonial-text">"Race pack delivery-nya tepat waktu, jersey dan BIB dalam kondisi rapi. Tracking status pengiriman di dashboard sangat membantu."</p>
                            </div>
                            <div class="testimonial-footer">
                                <div class="testimonial-author">
                                    <div class="avatar-initials" style="background: linear-gradient(135deg, #3E7B3E, #0098A6); color: white; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.85rem;">BS</div>
                                    <div>
                                        <div class="testimonial-name">Budi Santoso</div>
                                        <div class="testimonial-role">Marathon Runner</div>
                                    </div>
                                </div>
                                <span class="testimonial-badge-teal">Full Marathon</span>
                            </div>
                        </div>

                        <div class="testimonial-card">
                            <div>
                                <div class="testimonial-stars">
                                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                                </div>
                                <div class="testimonial-quote">“</div>
                                <p class="testimonial-text">"Suka banget sama fiturnya! Sangat memudahkan untuk mencari event lari terdekat berdasarkan kota. UI-nya sangat ramah pengguna."</p>
                            </div>
                            <div class="testimonial-footer">
                                <div class="testimonial-author">
                                    <div class="avatar-initials" style="background: linear-gradient(135deg, #A75372, #3E7B3E); color: white; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.85rem;">RH</div>
                                    <div>
                                        <div class="testimonial-name">Rian Hidayat</div>
                                        <div class="testimonial-role">Running Enthusiast</div>
                                    </div>
                                </div>
                                <span class="testimonial-badge-rose">10K Run</span>
                            </div>
                        </div>

                        <div class="testimonial-card">
                            <div>
                                <div class="testimonial-stars">
                                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                                </div>
                                <div class="testimonial-quote">“</div>
                                <p class="testimonial-text">"Proses pendaftaran sangat mulus! Cukup sekali klik, data terintegrasi, dan Strava sync langsung jalan begitu selesai lari. Rekomendasi buat pelari race."</p>
                            </div>
                            <div class="testimonial-footer">
                                <div class="testimonial-author">
                                    <div class="avatar-initials" style="background: linear-gradient(135deg, #3E7B3E, #0098A6); color: white; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.85rem;">AW</div>
                                    <div>
                                        <div class="testimonial-name">Andi Wijaya</div>
                                        <div class="testimonial-role">Pelari Amatir</div>
                                    </div>
                                </div>
                                <span class="testimonial-badge-teal">Half Marathon</span>
                            </div>
                        </div>
                        
                        <div class="testimonial-card">
                            <div>
                                <div class="testimonial-stars">
                                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                                </div>
                                <div class="testimonial-quote">“</div>
                                <p class="testimonial-text">"Websitenya cepat sekali, gak lemot pas war tiket event lari kemarin. Pembayarannya praktis dan konfirmasinya instan."</p>
                            </div>
                            <div class="testimonial-footer">
                                <div class="testimonial-author">
                                    <div class="avatar-initials" style="background: linear-gradient(135deg, #A75372, #3E7B3E); color: white; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.85rem;">SR</div>
                                    <div>
                                        <div class="testimonial-name">Siti Rahma</div>
                                        <div class="testimonial-role">Kolektor Finisher Medal</div>
                                    </div>
                                </div>
                                <span class="testimonial-badge-rose">Fun Run</span>
                            </div>
                        </div>

                        <div class="testimonial-card">
                            <div>
                                <div class="testimonial-stars">
                                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                                </div>
                                <div class="testimonial-quote">“</div>
                                <p class="testimonial-text">"Race pack delivery-nya tepat waktu, jersey dan BIB dalam kondisi rapi. Tracking status pengiriman di dashboard sangat membantu."</p>
                            </div>
                            <div class="testimonial-footer">
                                <div class="testimonial-author">
                                    <div class="avatar-initials" style="background: linear-gradient(135deg, #3E7B3E, #0098A6); color: white; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.85rem;">BS</div>
                                    <div>
                                        <div class="testimonial-name">Budi Santoso</div>
                                        <div class="testimonial-role">Marathon Runner</div>
                                    </div>
                                </div>
                                <span class="testimonial-badge-teal">Full Marathon</span>
                            </div>
                        </div>

                        <div class="testimonial-card">
                            <div>
                                <div class="testimonial-stars">
                                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                                </div>
                                <div class="testimonial-quote">“</div>
                                <p class="testimonial-text">"Suka banget sama fiturnya! Sangat memudahkan untuk mencari event lari terdekat berdasarkan kota. UI-nya sangat ramah pengguna."</p>
                            </div>
                            <div class="testimonial-footer">
                                <div class="testimonial-author">
                                    <div class="avatar-initials" style="background: linear-gradient(135deg, #A75372, #3E7B3E); color: white; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.85rem;">RH</div>
                                    <div>
                                        <div class="testimonial-name">Rian Hidayat</div>
                                        <div class="testimonial-role">Running Enthusiast</div>
                                    </div>
                                </div>
                                <span class="testimonial-badge-rose">10K Run</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="testimonial-marquee-row testimonial-marquee-row-right">
                    <div class="testimonial-marquee-content">
                        <div class="testimonial-card">
                            <div>
                                <div class="testimonial-stars">
                                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                                </div>
                                <div class="testimonial-quote">“</div>
                                <p class="testimonial-text">"Baru pertama kali ikut event lari lewat MauRun. Pengalamannya luar biasa mudah, dari registrasi sampai panduan race-day lengkap banget."</p>
                            </div>
                            <div class="testimonial-footer">
                                <div class="testimonial-author">
                                    <div class="avatar-initials" style="background: linear-gradient(135deg, #3E7B3E, #0098A6); color: white; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.85rem;">DL</div>
                                    <div>
                                        <div class="testimonial-name">Dewi Lestari</div>
                                        <div class="testimonial-role">Pelari Pemula</div>
                                    </div>
                                </div>
                                <span class="testimonial-badge-teal">Fun Run</span>
                            </div>
                        </div>

                        <div class="testimonial-card">
                            <div>
                                <div class="testimonial-stars">
                                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                                </div>
                                <div class="testimonial-quote">“</div>
                                <p class="testimonial-text">"Fitur sinkronisasi rute dan waktu lari ke profil sangat akurat. Mantap untuk memantau pencapaian pribadi setelah race selesai."</p>
                            </div>
                            <div class="testimonial-footer">
                                <div class="testimonial-author">
                                    <div class="avatar-initials" style="background: linear-gradient(135deg, #A75372, #3E7B3E); color: white; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.85rem;">EP</div>
                                    <div>
                                        <div class="testimonial-name">Eko Prasetyo</div>
                                        <div class="testimonial-role">Ultra Runner</div>
                                    </div>
                                </div>
                                <span class="testimonial-badge-rose">Half Marathon</span>
                            </div>
                        </div>

                        <div class="testimonial-card">
                            <div>
                                <div class="testimonial-stars">
                                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                                </div>
                                <div class="testimonial-quote">“</div>
                                <p class="testimonial-text">"Desain e-ticket dan struk pembayarannya sangat modern dan rapi. Layanan customer service juga responsif saat saya ada kendala transfer."</p>
                            </div>
                            <div class="testimonial-footer">
                                <div class="testimonial-author">
                                    <div class="avatar-initials" style="background: linear-gradient(135deg, #3E7B3E, #0098A6); color: white; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.85rem;">MU</div>
                                    <div>
                                        <div class="testimonial-name">Mega Utami</div>
                                        <div class="testimonial-role">Casual Runner</div>
                                    </div>
                                </div>
                                <span class="testimonial-badge-teal">5K Run</span>
                            </div>
                        </div>

                        <div class="testimonial-card">
                            <div>
                                <div class="testimonial-stars">
                                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                                </div>
                                <div class="testimonial-quote">“</div>
                                <p class="testimonial-text">"Event management-nya profesional. Mulai dari reminder jadwal race hingga integrasi hasil lomba, semuanya teratur dengan baik di platform ini."</p>
                            </div>
                            <div class="testimonial-footer">
                                <div class="testimonial-author">
                                    <div class="avatar-initials" style="background: linear-gradient(135deg, #A75372, #3E7B3E); color: white; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.85rem;">FA</div>
                                    <div>
                                        <div class="testimonial-name">Fikri Alamsyah</div>
                                        <div class="testimonial-role">Competitive Runner</div>
                                    </div>
                                </div>
                                <span class="testimonial-badge-rose">Full Marathon</span>
                            </div>
                        </div>

                        <div class="testimonial-card">
                            <div>
                                <div class="testimonial-stars">
                                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                                </div>
                                <div class="testimonial-quote">“</div>
                                <p class="testimonial-text">"Baru pertama kali ikut event lari lewat MauRun. Pengalamannya luar biasa mudah, dari registrasi sampai panduan race-day lengkap banget."</p>
                            </div>
                            <div class="testimonial-footer">
                                <div class="testimonial-author">
                                    <div class="avatar-initials" style="background: linear-gradient(135deg, #3E7B3E, #0098A6); color: white; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.85rem;">DL</div>
                                    <div>
                                        <div class="testimonial-name">Dewi Lestari</div>
                                        <div class="testimonial-role">Pelari Pemula</div>
                                    </div>
                                </div>
                                <span class="testimonial-badge-teal">Fun Run</span>
                            </div>
                        </div>

                        <div class="testimonial-card">
                            <div>
                                <div class="testimonial-stars">
                                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                                </div>
                                <div class="testimonial-quote">“</div>
                                <p class="testimonial-text">"Fitur sinkronisasi rute dan waktu lari ke profil sangat akurat. Mantap untuk memantau pencapaian pribadi setelah race selesai."</p>
                            </div>
                            <div class="testimonial-footer">
                                <div class="testimonial-author">
                                    <div class="avatar-initials" style="background: linear-gradient(135deg, #A75372, #3E7B3E); color: white; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.85rem;">EP</div>
                                    <div>
                                        <div class="testimonial-name">Eko Prasetyo</div>
                                        <div class="testimonial-role">Ultra Runner</div>
                                    </div>
                                </div>
                                <span class="testimonial-badge-rose">Half Marathon</span>
                            </div>
                        </div>

                        <div class="testimonial-card">
                            <div>
                                <div class="testimonial-stars">
                                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                                </div>
                                <div class="testimonial-quote">“</div>
                                <p class="testimonial-text">"Desain e-ticket dan struk pembayarannya sangat modern dan rapi. Layanan customer service juga responsif saat saya ada kendala transfer."</p>
                            </div>
                            <div class="testimonial-footer">
                                <div class="testimonial-author">
                                    <div class="avatar-initials" style="background: linear-gradient(135deg, #3E7B3E, #0098A6); color: white; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.85rem;">MU</div>
                                    <div>
                                        <div class="testimonial-name">Mega Utami</div>
                                        <div class="testimonial-role">Casual Runner</div>
                                    </div>
                                </div>
                                <span class="testimonial-badge-teal">5K Run</span>
                            </div>
                        </div>

                        <div class="testimonial-card">
                            <div>
                                <div class="testimonial-stars">
                                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                                </div>
                                <div class="testimonial-quote">“</div>
                                <p class="testimonial-text">"Event management-nya profesional. Mulai dari reminder jadwal race hingga integrasi hasil lomba, semuanya teratur dengan baik di platform ini."</p>
                            </div>
                            <div class="testimonial-footer">
                                <div class="testimonial-author">
                                    <div class="avatar-initials" style="background: linear-gradient(135deg, #A75372, #3E7B3E); color: white; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.85rem;">FA</div>
                                    <div>
                                        <div class="testimonial-name">Fikri Alamsyah</div>
                                        <div class="testimonial-role">Competitive Runner</div>
                                    </div>
                                </div>
                                <span class="testimonial-badge-rose">Full Marathon</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection

@push('scripts')
<script>
(function () {
    'use strict';

    var prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    function animateCount(el) {
        var target = parseInt(el.getAttribute('data-target'), 10) || 0;
        var suffix = el.getAttribute('data-suffix') || '';
        var duration = 1400;
        var start = null;

        if (prefersReduced) {
            el.textContent = target.toLocaleString('id-ID') + suffix;
            return;
        }

        function step(timestamp) {
            if (!start) start = timestamp;
            var progress = Math.min((timestamp - start) / duration, 1);
            var eased = 1 - Math.pow(1 - progress, 3);
            var current = Math.floor(eased * target);
            el.textContent = current.toLocaleString('id-ID') + suffix;
            if (progress < 1) {
                requestAnimationFrame(step);
            } else {
                el.textContent = target.toLocaleString('id-ID') + suffix;
            }
        }
        requestAnimationFrame(step);
    }

   
    var countEls = document.querySelectorAll('[data-count-up]');
    if (countEls.length && 'IntersectionObserver' in window) {
        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    animateCount(entry.target);
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.4 });

        countEls.forEach(function (el) { observer.observe(el); });
    } else {
     
        countEls.forEach(function (el) {
            var target = parseInt(el.getAttribute('data-target'), 10) || 0;
            var suffix = el.getAttribute('data-suffix') || '';
            el.textContent = target.toLocaleString('id-ID') + suffix;
        });
    }

    
    (function () {
        var section  = document.getElementById('onboarding-section');
        var cards    = section ? Array.prototype.slice.call(section.querySelectorAll('.onboarding-card')) : [];
        var pathEl   = document.getElementById('onboarding-path');
        var reduced  = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        var fired    = false;

        if (!section || !cards.length) return;

        
        if (pathEl && pathEl.getTotalLength) {
            var len = pathEl.getTotalLength();
            pathEl.style.strokeDasharray  = len;
            pathEl.style.strokeDashoffset = reduced ? 0 : len;
        }

        function reveal() {
            if (fired) return;
            fired = true;

            
            cards.forEach(function (card) {
                card.classList.add('revealed');
            });

            
            if (pathEl) {
                if (reduced) {
                    pathEl.style.strokeDashoffset = 0;
                } else {
                    
                    requestAnimationFrame(function () {
                        requestAnimationFrame(function () {
                            pathEl.style.strokeDashoffset = 0;
                        });
                    });
                }
            }
        }

        if ('IntersectionObserver' in window) {
            var obs = new IntersectionObserver(function (entries) {
                if (entries[0].isIntersecting) {
                    reveal();
                    obs.disconnect();
                }
            }, { threshold: 0.15 });
            obs.observe(section);
        } else {
            reveal(); 
        }
    })();

})();
</script>
@endpush
