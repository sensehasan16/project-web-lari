@extends('layouts.participant')

@section('title', 'Daftar Event Lari Aktif')

@push('styles')
<style>
    .filter-btn {
        border-radius: 30px;
        font-weight: 600;
        font-size: 0.85rem;
        padding: 10px 24px;
        transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        border: 1px solid #e2e8f0;
        background-color: #ffffff;
        color: #475569;
        font-family: var(--font-display);
    }
    .filter-btn.active, .filter-btn:hover {
        background: var(--gradient-primary);
        color: #ffffff !important;
        border-color: transparent;
        box-shadow: 0 4px 14px rgba(37, 99, 235, 0.25);
        transform: translateY(-1px);
    }
    
    
    .event-card {
        border: 1px solid var(--color-border);
        border-radius: 20px;
        background: #ffffff;
        transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        overflow: hidden;
        box-shadow: var(--shadow-sm);
    }
    .event-card:hover {
        transform: translateY(-8px);
        box-shadow: var(--shadow-lg);
        border-color: rgba(37, 99, 235, 0.15);
    }
    .event-card-img-wrapper {
        position: relative;
        overflow: hidden;
        border-radius: 20px 20px 0 0;
    }
    .event-card-img-wrapper img {
        transition: transform 0.5s ease;
    }
    .event-card:hover .event-card-img-wrapper img {
        transform: scale(1.06);
    }

    
    .event-badge {
        font-size: 0.72rem;
        font-weight: 800;
        padding: 5px 14px;
        border-radius: 30px;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        display: inline-block;
    }
    
    .badge-cat-5k, .badge-cat-5-k {
        background-color: rgba(6, 182, 212, 0.1);
        color: #0891b2;
    }
    .badge-cat-10k, .badge-cat-10-k {
        background-color: rgba(34, 197, 94, 0.1);
        color: #16a34a;
    }
    .badge-cat-half-marathon, .badge-cat-half-maraton, .badge-cat-21k, .badge-cat-21-k {
        background-color: rgba(249, 115, 22, 0.1);
        color: #ea580c;
    }
    .badge-cat-full-marathon, .badge-cat-full-maraton, .badge-cat-42k, .badge-cat-42-k {
        background-color: rgba(239, 68, 68, 0.1);
        color: #dc2626;
    }
    .event-badge:not([class*="badge-cat-"]) {
        background-color: rgba(37, 99, 235, 0.1);
        color: var(--color-primary);
    }

    .event-price {
        font-family: var(--font-display);
        font-weight: 800;
        color: var(--color-primary);
        font-size: 1.3rem;
        letter-spacing: -0.02em;
    }
    .progress {
        border-radius: 30px;
        background-color: #f1f5f9;
        overflow: hidden;
        box-shadow: inset 0 1px 2px rgba(0,0,0,0.05);
    }
    .progress-bar {
        background: var(--gradient-primary) !important;
        border-radius: 30px;
        
        width: 0 !important;
        transition: width 0.9s cubic-bezier(0.16, 1, 0.3, 1);
    }
    
    .progress-bar.is-revealed {
        width: var(--bar-target-width) !important;
    }
</style>
@endpush

@section('content')
<div class="container py-5">
    
    {{-- Header Halaman --}}
    <div class="text-center mb-5">
        <h2 class="fw-bold mb-3 text-dark" style="font-size: 2.5rem; font-family: var(--font-display);">Daftar Event Lari MauRun</h2>
        <p class="text-muted mx-auto" style="max-width: 500px; font-size: 0.95rem;">Pilih dan amankan tiket event lari terbaik yang menantang batas kemampuanmu.</p>
    </div>

    {{-- Filter Kategori --}}
    <div class="mb-5 text-center">
        <div class="d-flex flex-wrap justify-content-center gap-2">
            <a href="{{ route('participant.events.index') }}" 
               class="filter-btn text-decoration-none {{ is_null($selectedCategory) ? 'active' : '' }}">
                Semua Kategori
            </a>
            
            @foreach ($categories as $category)
                @if(!in_array(strtolower($category->name), ['half maraton', 'full maraton', 'half marathon', 'full marathon']))
                    <a href="{{ route('participant.events.index', ['category_id' => $category->id]) }}" 
                       class="filter-btn text-decoration-none {{ $selectedCategory === $category->id ? 'active' : '' }}">
                        {{ $category->name }}
                    </a>
                @endif
            @endforeach
        </div>
    </div>

    {{-- Grid Event --}}
    @if ($events->isEmpty())
        <div class="text-center py-5 bg-white rounded-4 border" style="border-color: var(--color-border) !important;">
            <div class="py-4">
                <i class="fa-regular fa-calendar-xmark text-muted display-4 mb-3"></i>
                <h5 class="fw-bold text-dark" style="font-family: var(--font-display);">Tidak Ada Event Ditemukan</h5>
                <p class="text-muted small">Coba pilih kategori filter lain atau kembali lagi nanti.</p>
                <a href="{{ route('participant.events.index') }}" class="btn btn-brand btn-sm mt-3" style="border-radius: 8px;">Reset Filter</a>
            </div>
        </div>
    @else
        <div class="row g-4">
            @foreach ($events as $event)
                <div class="col-lg-4 col-md-6 stagger-item" style="--stagger-index: {{ $loop->index }};">
                    <div class="event-card h-100 d-flex flex-column">
                        @php
                            $slug = Str::slug($event->name, '_');
                            $imagePath = "images/events/{$slug}.png";
                            if (!file_exists(public_path($imagePath))) {
                                $imagePath = "images/events/default_event.png";
                            }
                        @endphp
                        <div class="event-card-img-wrapper" style="height: 190px;">
                            <img src="{{ asset($imagePath) }}" alt="{{ $event->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                        </div>
                        <div class="p-4 flex-grow-1">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="event-badge badge-cat-{{ Str::slug($event->category->name) }}">{{ $event->category->name }}</span>
                                <span class="text-muted small fw-semibold">
                                    <i class="fa-regular fa-clock me-1"></i>06:00 WIB
                                </span>
                            </div>
                            <h4 class="fw-bold text-dark mb-3" style="min-height: 54px; font-size: 1.2rem; line-height: 1.35; font-family: var(--font-display);">
                                {{ $event->name }}
                            </h4>

                            <div class="d-flex flex-column gap-2 mb-4">
                                <div class="d-flex align-items-center gap-2 text-muted small">
                                    <i class="fa-solid fa-location-dot" style="color: var(--color-primary); width: 16px;"></i>
                                    <span>{{ $event->city->name }}</span>
                                </div>
                                <div class="d-flex align-items-center gap-2 text-muted small">
                                    <i class="fa-solid fa-calendar" style="color: var(--color-primary); width: 16px;"></i>
                                    <span>{{ $event->event_date->format('d F Y') }}</span>
                                </div>
                                <div class="d-flex align-items-center gap-2 text-muted small">
                                    <i class="fa-solid fa-wallet" style="color: var(--color-primary); width: 16px;"></i>
                                    <span class="fw-bold text-dark">Rp {{ number_format($event->price, 0, ',', '.') }}</span>
                                </div>
                            </div>

                            {{-- Deskripsi Ringkas --}}
                            @if ($event->description)
                                <p class="text-muted small line-clamp-3 mb-4" style="min-height: 54px; line-height: 1.6;">
                                    {{ Str::limit($event->description, 100) }}
                                </p>
                            @endif

                            {{-- Progress Bar Quota --}}
                            <div class="mb-2">
                                <div class="d-flex justify-content-between text-xs mb-1">
                                    <span class="text-muted small">Sisa Kuota</span>
                                    <span class="fw-bold small" style="color: var(--color-primary);">{{ $event->remaining_quota }} / {{ $event->max_quota }}</span>
                                </div>
                                <div class="progress" style="height: 8px;">
                                    <div class="progress-bar"
                                         role="progressbar"
                                         style="--bar-target-width: {{ $event->quota_percentage }}%"
                                         aria-valuenow="{{ $event->quota_percentage }}"
                                         aria-valuemin="0"
                                         aria-valuemax="100"></div>
                                </div>
                            </div>
                        </div>

                        {{-- Action Button --}}
                        <div class="px-4 pb-4 pt-0 mt-auto">
                            <hr class="mt-0 mb-3" style="color: var(--color-border);">
                            
                            @if (in_array($event->id, $registeredEventIds))
                                <button class="btn btn-success w-100 py-2.5 fw-bold" style="border-radius: 10px;" disabled>
                                    <i class="fa-solid fa-circle-check me-2"></i>Sudah Terdaftar
                                </button>
                            @elseif ($event->remaining_quota <= 0)
                                <button class="btn btn-secondary w-100 py-2.5 fw-bold" style="border-radius: 10px;" disabled>
                                    <i class="fa-solid fa-ban me-2"></i>Kuota Penuh
                                </button>
                            @else
                                <a href="{{ route('participant.events.register.form', $event) }}" class="btn btn-brand w-100 py-2.5 fw-bold text-center" style="border-radius: 10px;">
                                    Daftar Sekarang <i class="fa-solid fa-chevron-right ms-1"></i>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
(function () {
    'use strict';
    
    var bars = document.querySelectorAll('.progress-bar');
    if ('IntersectionObserver' in window) {
        var barObserver = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-revealed');
                    barObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.3 });
        bars.forEach(function (bar) { barObserver.observe(bar); });
    } else {
        bars.forEach(function (bar) { bar.classList.add('is-revealed'); });
    }
})();
</script>
@endpush
