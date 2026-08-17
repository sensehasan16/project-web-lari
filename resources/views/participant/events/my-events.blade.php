@extends('layouts.participant')

@section('title', 'Event Saya')

@push('styles')
<style>
    body {
        background-color: #f9fafb !important;
    }
    .status-badge {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .badge-paid {
        color: #16a34a;
    }
    .badge-pending {
        color: #ea580c;
    }
    .badge-failed {
        color: #dc2626;
    }

    .countdown-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #fff7ed;
        border: 1.5px solid #f97316;
        border-radius: 8px;
        padding: 5px 10px;
        font-size: 11px;
        font-weight: 800;
        color: #c2410c;
        letter-spacing: 0.3px;
        margin-top: 5px;
        transition: border-color 0.3s ease, background 0.3s ease;
    }
    .countdown-badge.urgent {
        background: #fef2f2;
        border-color: #ef4444;
        color: #b91c1c;
        animation: pulse-urgent 1s ease-in-out infinite;
    }
    .countdown-badge .timer-val {
        font-family: 'Courier New', monospace;
        font-size: 13px;
        font-weight: 900;
        min-width: 38px;
        text-align: center;
    }
    @keyframes pulse-urgent {
        0%, 100% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.3); }
        50%       { box-shadow: 0 0 0 5px rgba(239, 68, 68, 0); }
    }

    .bib-badge {
        display: inline-flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        background: #0f172a;
        border: 2px solid #a3e635;
        border-radius: 8px;
        padding: 6px 12px;
        min-width: 80px;
        text-align: center;
        animation: popIn 0.4s cubic-bezier(0.16, 1, 0.3, 1) both;
    }
    .bib-badge .bib-label {
        font-size: 8px;
        font-weight: 800;
        letter-spacing: 1px;
        text-transform: uppercase;
        color: #a3e635;
        line-height: 1;
        margin-bottom: 2px;
    }
    .bib-badge .bib-number {
        font-size: 14px;
        font-weight: 900;
        color: #ffffff;
        letter-spacing: -0.3px;
        line-height: 1.2;
        font-style: italic;
    }
    .bib-badge-pending {
        background: #1e293b;
        border-color: #475569;
    }
    .bib-badge-pending .bib-label {
        color: #64748b;
    }
    .bib-badge-pending .bib-number {
        color: #94a3b8;
        font-size: 11px;
        font-style: normal;
    }

    .bib-success-alert {
        background: linear-gradient(135deg, #0f172a 0%, #14532d 100%);
        border: none;
        border-radius: 12px;
        color: #ffffff;
        animation: alertSlideIn 0.5s cubic-bezier(0.16, 1, 0.3, 1) both;
    }
    .bib-success-alert .big-bib {
        font-size: 28px;
        font-weight: 900;
        color: #a3e635;
        letter-spacing: 1px;
        font-style: italic;
    }

    .expand-card {
        border: 1px solid #e5e7eb !important;
        border-radius: 12px;
        background-color: #ffffff;
        transition: all 0.2s ease;
        overflow: hidden;
    }
    .expand-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 20px -5px rgba(0, 0, 0, 0.05) !important;
    }
</style>
@endpush

@section('content')
<div class="container py-5" style="max-width: 1200px;">
    
    <div class="mb-5">
        <h1 class="font-weight-black text-dark text-uppercase mb-2" style="font-style: italic; font-weight: 800; letter-spacing: -0.5px;">EVENT SAYA</h1>
        <p class="text-muted small mb-0">Kelola event mendatang, lacak status pendaftaran, dan persiapkan diri Anda untuk tantangan race berikutnya.</p>
    </div>

    @if (session('success'))
        <div class="bib-success-alert p-4 mb-5 d-flex align-items-center justify-content-between gap-3" role="alert">
            <div class="d-flex align-items-center gap-3">
                <i class="fas fa-check-circle text-success" style="font-size: 22px;"></i>
                <div>
                    <div class="font-weight-bold mb-0" style="font-size: 15px;">{{ session('success') }}</div>
                    @if (session('bib_number'))
                        <div class="mt-1" style="font-size: 13px; color: #d1fae5;">Nomor BIB Anda telah ditetapkan:</div>
                    @endif
                </div>
            </div>
            @if (session('bib_number'))
                <div class="text-center flex-shrink-0">
                    <div style="font-size: 9px; font-weight: 800; letter-spacing: 1px; color: #a3e635; text-transform: uppercase;">Race BIB</div>
                    <div class="big-bib">{{ session('bib_number') }}</div>
                </div>
            @endif
        </div>
    @endif

    <div class="row g-4 mb-5">
        <div class="col-lg-4 col-md-5">
            <div class="card p-4 border-0" style="border: 1px solid #e5e7eb !important; border-radius: 12px; min-height: 140px; background-color: #ffffff; display: flex; flex-direction: column; justify-content: space-between;">
                <div>
                    <span class="text-muted font-weight-bold text-uppercase" style="font-size: 10px; letter-spacing: 0.5px;">Total Terdaftar</span>
                    <h2 class="font-weight-black text-dark mt-2 mb-0" style="font-size: 38px; font-weight: 800;">
                        {{ str_pad($registrations->count(), 2, '0', STR_PAD_LEFT) }}
                    </h2>
                </div>
                <div>
                    <span class="badge text-success px-2.5 py-1" style="background-color: #dcfce7; color: #15803d; font-size: 9px; font-weight: 800; border-radius: 4px; letter-spacing: 0.5px;">ACTIVE SEASON</span>
                </div>
            </div>
        </div>

        <div class="col-lg-8 col-md-7">
            <div class="card p-4 border-0 text-white position-relative overflow-hidden" style="border-radius: 12px; min-height: 140px; background-color: #0f172a; display: flex; flex-direction: column; justify-content: center;">
                <div class="position-absolute" style="right: 0; top: 0; bottom: 0; width: 40%; background-image: url('https://images.unsplash.com/photo-1476480862126-209bfaa8edc8?auto=format&fit=crop&q=80&w=300'); background-size: cover; background-position: center; opacity: 0.2; pointer-events: none;"></div>
                
                <h5 class="font-weight-bold mb-2 text-italic" style="font-size: 16px; color: #a3e635 !important; font-weight: 800;">"Order in motion."</h5>
                <p class="small mb-0" style="color: #9ca3af; max-width: 75%; line-height: 1.5;">
                    Your next milestone is 12 days away. Ensure your gear is ready and your logistics are confirmed.
                </p>
            </div>
        </div>
    </div>

    @if ($registrations->isEmpty())
        <div class="text-center py-5 bg-white rounded-3 border" style="border-color: #e5e7eb !important;">
            <div class="py-5">
                <i class="fa-solid fa-receipt text-muted display-4 mb-3"></i>
                <h5 class="fw-bold text-dark">Belum Ada Event Lari Diikuti</h5>
                <p class="text-muted small mx-auto mb-4" style="max-width: 400px; line-height: 1.6;">
                    Anda belum terdaftar di event lari manapun saat ini. Yuk cari event seru dan amankan tiket pertamamu!
                </p>
                <a href="{{ route('participant.events.index') }}" class="btn text-white font-weight-bold px-4 py-2" style="background-color: #14532d; border-radius: 6px; font-size: 13px; text-decoration: none;">
                    Cari Event Lari
                </a>
            </div>
        </div>
    @else
        <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
            <h5 class="font-weight-bold text-dark mb-0" style="font-size: 18px; letter-spacing: -0.2px;">Race Mendatang</h5>
            <div class="d-flex gap-3 text-muted small font-weight-bold" style="font-size: 11px; letter-spacing: 0.5px;">
                <span class="cursor-pointer hover-text-dark"><i class="fas fa-sliders-h mr-1"></i> FILTER</span>
                <span class="cursor-pointer hover-text-dark"><i class="fas fa-sort-amount-down mr-1"></i> URUTKAN</span>
            </div>
        </div>

        <div class="d-flex flex-column gap-3 mb-5">
            @foreach ($registrations as $reg)
                <div class="card p-3 border-0 shadow-sm stagger-item" style="border: 1px solid #e5e7eb !important; border-radius: 12px; background-color: #ffffff; --stagger-index: {{ $loop->index }};">
                    <div class="row align-items-center g-3">
                        
                        <div class="col-md-2 col-sm-3 col-12">
                            @php
                                $slug = Str::slug($reg->event->name, '_');
                                $imagePath = "images/events/{$slug}.png";
                                if (!file_exists(public_path($imagePath))) {
                                    $imagePath = "images/events/default_event.png";
                                }
                            @endphp
                            <img src="{{ asset($imagePath) }}" alt="{{ $reg->event->name }}" style="width: 100%; height: 90px; object-fit: cover; border-radius: 8px;">
                        </div>

                        <div class="col-md-1 col-sm-2 col-12 d-flex justify-content-center">
                            @if ($reg->bib_number)
                                <div class="bib-badge">
                                    <span class="bib-label">BIB</span>
                                    <span class="bib-number">{{ $reg->bib_number }}</span>
                                </div>
                            @else
                                <div class="bib-badge bib-badge-pending">
                                    <span class="bib-label">BIB</span>
                                    <span class="bib-number">N/A</span>
                                </div>
                            @endif
                        </div>

                        <div class="col-md-3 col-sm-5 col-12">
                            <div class="d-flex align-items-center gap-2 mb-1.5">
                                <span class="badge text-white px-2 py-0.5 text-uppercase font-weight-bold" style="background-color: #0f766e; font-size: 8px; letter-spacing: 0.5px; border-radius: 3px;">
                                    {{ $reg->event->category->name }}
                                </span>
                                <span class="text-muted" style="font-size: 10px; font-weight: 700; letter-spacing: 0.5px;">ID: MR-2024-{{ str_pad($reg->id, 3, '0', STR_PAD_LEFT) }}</span>
                            </div>
                            <h5 class="font-weight-bold text-dark mb-1" style="font-size: 15px;">{{ $reg->event->name }}</h5>
                            <span class="text-muted small" style="font-weight: 500;">
                                <i class="far fa-calendar-alt mr-1"></i> {{ $reg->event->event_date->format('M d, Y') }} &bull; <i class="fas fa-map-marker-alt mr-1"></i> {{ $reg->event->city->name }}
                            </span>
                        </div>

                        <div class="col-md-2 col-sm-4 col-6">
                            @if ($reg->isPaid())
                                <div class="d-flex align-items-start gap-2">
                                    <i class="fas fa-check-circle text-success mt-1" style="font-size: 14px;"></i>
                                    <div>
                                        <span class="d-block status-badge badge-paid">Terkonfirmasi</span>
                                        <small class="text-muted font-weight-bold" style="font-size: 10px;">
                                            BIB: {{ $reg->bib_number ?? '#GORUN-' . str_pad($reg->id, 4, '0', STR_PAD_LEFT) }}
                                        </small>
                                    </div>
                                </div>
                            @elseif ($reg->isPending())
                                <div class="d-flex align-items-start gap-2">
                                    <i class="fas fa-exclamation-circle text-warning mt-1" style="font-size: 14px;"></i>
                                    <div>
                                        <span class="d-block status-badge badge-pending">Perlu Tindakan</span>
                                        <small class="text-danger font-weight-bold" style="font-size: 10px; text-transform: uppercase;">Menunggu Pembayaran</small>
                                    </div>
                                </div>
                            @else
                                <div class="d-flex align-items-start gap-2">
                                    <i class="fas fa-times-circle text-danger mt-1" style="font-size: 14px;"></i>
                                    <div>
                                        <span class="d-block status-badge badge-failed">Dibatalkan</span>
                                        <small class="text-muted font-weight-bold" style="font-size: 10px;">PENDAFTARAN KADALUARSA</small>
                                    </div>
                                </div>
                            @endif
                        </div>

                        <div class="col-md-4 col-12 d-flex align-items-center justify-content-md-end justify-content-start gap-2 flex-wrap flex-md-nowrap">
                            @if ($reg->isPending())
                                @if ($reg->expired_at)
                                    <div class="countdown-badge"
                                         data-expired="{{ $reg->expired_at->toIso8601String() }}"
                                         id="countdown-{{ $reg->id }}"
                                         style="margin: 0 !important; white-space: nowrap;">
                                        <i class="fas fa-clock" style="font-size: 10px;"></i>
                                        Bayar dalam: <span class="timer-val">--:--</span>
                                    </div>
                                @endif
                                <a href="{{ route('participant.payment.show', $reg->id) }}"
                                   class="btn font-weight-bold"
                                   style="border-radius: 8px; font-size: 12px; background-color: #086d7c; color: #ffffff; border: none; padding: 10px 20px; min-width: 140px; text-align: center; letter-spacing: 0.3px; white-space: nowrap;">
                                    <i class="fas fa-credit-card me-1" style="font-size: 11px;"></i> Bayar Sekarang
                                </a>
                            @else
                                <a href="{{ route('participant.events.index') }}"
                                   class="btn font-weight-bold"
                                   style="border-radius: 8px; font-size: 12px; border: 1.5px solid #cbd5e1; color: #475569; background: transparent; padding: 10px 20px; min-width: 140px; text-align: center; white-space: nowrap;">
                                    <i class="fas fa-search me-1" style="font-size: 11px;"></i> Lihat Event
                                </a>
                            @endif
                        </div>

                    </div>
                </div>
            @endforeach
        </div>
    @endif

    <div class="mb-4 d-flex justify-content-between align-items-center">
        <h3 class="font-weight-black text-dark text-uppercase mb-0" style="font-style: italic; font-weight: 800; font-size: 20px; letter-spacing: -0.5px;">Kembangkan Perjalanan Anda</h3>
        <a href="{{ route('participant.events.index') }}" class="small font-weight-bold text-success text-uppercase" style="letter-spacing: 0.5px; text-decoration: none;">
            Lihat Semua <i class="fas fa-chevron-right ml-1" style="font-size: 9px;"></i>
        </a>
    </div>

    <div class="row g-4">
        <div class="col-lg-4 col-md-6 stagger-item" style="--stagger-index: 0;">
            <div class="expand-card h-100 d-flex flex-column">
                <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&q=80&w=400" alt="Running Shoes" style="width: 100%; height: 160px; object-fit: cover;">
                <div class="p-4 flex-grow-1 d-flex flex-column">
                    <span class="text-uppercase font-weight-bold mb-1" style="color: #086d7c; font-size: 9px; letter-spacing: 0.5px;">Rekomendasi Untuk Anda</span>
                    <h5 class="font-weight-bold text-dark mb-2" style="font-size: 15px;">Coastal Ultra 50K</h5>
                    <p class="text-muted small mb-4">January 2025 &bull; California Coast</p>
                    <a href="{{ route('participant.events.index') }}" class="small font-weight-bold text-success mt-auto text-decoration-none">
                        Daftar Sekarang <i class="fas fa-arrow-right ml-1" style="font-size: 9px;"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-6 stagger-item" style="--stagger-index: 1;">
            <div class="expand-card h-100 d-flex flex-column">
                <img src="https://images.unsplash.com/photo-1539185441755-769473a23570?auto=format&fit=crop&q=80&w=400" alt="Running Vest" style="width: 100%; height: 160px; object-fit: cover;">
                <div class="p-4 flex-grow-1 d-flex flex-column">
                    <span class="text-uppercase font-weight-bold mb-1" style="color: #086d7c; font-size: 9px; letter-spacing: 0.5px;">Training Gear</span>
                    <h5 class="font-weight-bold text-dark mb-2" style="font-size: 15px;">Official Mau Run Kit</h5>
                    <p class="text-muted small mb-4">New Season Drop &bull; Performance Gear</p>
                    <a href="#" class="small font-weight-bold text-success mt-auto text-decoration-none">
                        Beli Koleksi <i class="fas fa-arrow-right ml-1" style="font-size: 9px;"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-6 stagger-item" style="--stagger-index: 2;">
            <div class="expand-card h-100 d-flex flex-column">
                <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&q=80&w=400" alt="Meeting" style="width: 100%; height: 160px; object-fit: cover;">
                <div class="p-4 flex-grow-1 d-flex flex-column">
                    <span class="text-uppercase font-weight-bold mb-1" style="color: #086d7c; font-size: 9px; letter-spacing: 0.5px;">Komunitas</span>
                    <h5 class="font-weight-bold text-dark mb-2" style="font-size: 15px;">Volunteer at the Finish Line</h5>
                    <p class="text-muted small mb-4">Join the Kinetic Crew &bull; 2025 Season</p>
                    <a href="#" class="small font-weight-bold text-success mt-auto text-decoration-none">
                        Gabung Sekarang <i class="fas fa-arrow-right ml-1" style="font-size: 9px;"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
(function () {
    'use strict';

    function initCountdowns() {
        const badges = document.querySelectorAll('.countdown-badge[data-expired]');
        if (!badges.length) return;

        const intervals = [];

        badges.forEach(function (badge) {
            const timerEl   = badge.querySelector('.timer-val');
            const expiresAt = new Date(badge.dataset.expired).getTime();

            function tick() {
                const now       = Date.now();
                const remaining = expiresAt - now;

                if (remaining <= 0) {
                    timerEl.textContent = '00:00';
                    badge.classList.add('urgent');
                    showExpiredOverlay(badge);
                    intervals.forEach(clearInterval);

                    setTimeout(function () {
                        window.location.reload();
                    }, 3000);
                    return;
                }

                const totalSec = Math.floor(remaining / 1000);
                const mins     = Math.floor(totalSec / 60);
                const secs     = totalSec % 60;
                const display  = String(mins).padStart(2, '0') + ':' + String(secs).padStart(2, '0');

                timerEl.textContent = display;

                if (totalSec <= 120) {
                    badge.classList.add('urgent');
                } else {
                    badge.classList.remove('urgent');
                }
            }

            tick();
            intervals.push(setInterval(tick, 1000));
        });
    }

    function showExpiredOverlay(badge) {
        const card = badge.closest('.card');
        if (!card) return;

        const overlay = document.createElement('div');
        overlay.style.cssText = [
            'position:absolute', 'inset:0', 'border-radius:12px',
            'background:rgba(15,23,42,0.82)', 'display:flex',
            'flex-direction:column', 'align-items:center', 'justify-content:center',
            'z-index:10', 'gap:8px', 'animation:fadeSlideIn 0.3s ease both'
        ].join(';');

        overlay.innerHTML = `
            <i class="fas fa-clock" style="font-size:28px;color:#f97316;"></i>
            <div style="color:#fff;font-weight:800;font-size:14px;">Waktu Pembayaran Habis</div>
            <div style="color:#9ca3af;font-size:12px;text-align:center;padding:0 16px;">
                Kuota dikembalikan. Halaman akan diperbarui...
            </div>
        `;

        card.style.position = 'relative';
        card.style.overflow = 'hidden';
        card.appendChild(overlay);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initCountdowns);
    } else {
        initCountdowns();
    }
})();
</script>
@endpush
