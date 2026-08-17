@extends('layouts.participant')

@section('title', 'Pembayaran — ' . $registration->event->name)

@push('styles')
<style>
    
    .payment-page {
        min-height: 70vh;
        padding: 60px 0 80px;
    }

    
    .payment-ticket {
        background: #fff;
        border-radius: 20px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 4px 24px rgba(0, 0, 0, 0.06);
        overflow: hidden;
    }
    .payment-ticket-header {
        background: var(--gradient-primary);
        padding: 28px 32px;
        color: #fff;
    }
    .payment-ticket-header .event-category {
        font-size: 0.75rem;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        opacity: 0.8;
        margin-bottom: 6px;
    }
    .payment-ticket-header h3 {
        font-family: var(--font-display);
        font-size: 1.5rem;
        font-weight: 800;
        margin: 0;
        line-height: 1.3;
    }
    .payment-ticket-body {
        padding: 28px 32px;
    }
    .info-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 0;
        border-bottom: 1px dashed #e2e8f0;
        font-size: 0.9rem;
    }
    .info-row:last-child {
        border-bottom: none;
    }
    .info-label {
        color: #64748b;
        font-weight: 500;
    }
    .info-value {
        font-weight: 600;
        color: #0f172a;
        text-align: right;
    }
    .total-row {
        background: #f8fafc;
        border-radius: 8px;
        padding: 16px 20px;
        margin-top: 16px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .total-label {
        font-size: 0.9rem;
        font-weight: 600;
        color: #475569;
    }
    .total-amount {
        font-family: var(--font-body);
        font-size: 1.75rem;
        font-weight: 800;
        color: #14532d;
        letter-spacing: -0.02em;
    }

    
    .ticket-stub-divider {
        position: relative;
        height: 1px;
        background: repeating-linear-gradient(
            to right,
            #cbd5e1 0px,
            #cbd5e1 8px,
            transparent 8px,
            transparent 16px
        );
        margin: 0;
    }
    .ticket-stub-divider::before,
    .ticket-stub-divider::after {
        content: '';
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        width: 24px;
        height: 24px;
        background: #f1f5f9;
        border-radius: 50%;
        border: 1px solid #e2e8f0;
    }
    .ticket-stub-divider::before { left: -12px; }
    .ticket-stub-divider::after  { right: -12px; }

    
    .btn-pay {
        background: #14532d !important;
        color: #fff !important;
        font-family: var(--font-body);
        font-weight: 700;
        font-size: 1.05rem;
        border: none;
        border-radius: 8px;
        padding: 16px 36px;
        width: 100%;
        cursor: pointer;
        transition: all 0.15s ease;
        letter-spacing: 0.01em;
        box-shadow: none !important;
    }
    .btn-pay:hover:not(:disabled) {
        background: #0f3e21 !important;
    }
    .btn-pay:active:not(:disabled) {
        transform: translateY(0);
    }
    .btn-pay:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }

    
    #payment-status-overlay {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(9, 13, 22, 0.7);
        backdrop-filter: blur(6px);
        z-index: 9999;
        align-items: center;
        justify-content: center;
    }
    #payment-status-overlay.show {
        display: flex;
    }
    .status-card {
        background: #fff;
        border-radius: 20px;
        padding: 44px 40px;
        text-align: center;
        max-width: 420px;
        width: 90%;
        box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        animation: slideUp 0.4s cubic-bezier(0.16, 1, 0.3, 1);
    }
    @keyframes slideUp {
        from { transform: translateY(24px); opacity: 0; }
        to   { transform: translateY(0); opacity: 1; }
    }
    .status-icon {
        font-size: 3.5rem;
        margin-bottom: 16px;
        display: block;
    }
    .status-card h4 {
        font-family: var(--font-display);
        font-size: 1.4rem;
        font-weight: 800;
        margin-bottom: 10px;
    }
    .status-card p {
        color: #64748b;
        font-size: 0.9rem;
        line-height: 1.7;
        margin-bottom: 24px;
    }

    
    .security-note {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        background: rgba(37, 99, 235, 0.04);
        border: 1px solid rgba(37, 99, 235, 0.12);
        border-radius: 10px;
        padding: 12px 16px;
        font-size: 0.8rem;
        color: #475569;
        margin-top: 20px;
    }

    
    .status-badge-paid {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(34, 197, 94, 0.08);
        border: 1px solid rgba(34, 197, 94, 0.25);
        color: #15803d;
        border-radius: 30px;
        padding: 8px 18px;
        font-size: 0.8rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }
    .status-badge-failed {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(239, 68, 68, 0.07);
        border: 1px solid rgba(239, 68, 68, 0.2);
        color: #dc2626;
        border-radius: 30px;
        padding: 8px 18px;
        font-size: 0.8rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }
    .status-badge-pending {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #fff7ed;
        border: 1px solid #ffedd5;
        color: #c2410c;
        border-radius: 30px;
        padding: 8px 18px;
        font-size: 0.8rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }
</style>
@endpush

@section('content')
<div class="payment-page">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7 col-xl-6">

                {{-- Page Header --}}
                <div class="text-center mb-5">
                    <span class="fw-bold text-uppercase small" style="color: var(--color-accent); letter-spacing: 0.08em;">
                        <i class="fa-solid fa-credit-card me-1"></i>Pembayaran
                    </span>
                    <h2 class="fw-bold mt-1 mb-1 text-dark" style="font-family: var(--font-display); font-size: 2rem;">
                        Selesaikan Pembayaran
                    </h2>
                    <p class="text-muted small">Pembayaran aman diproses oleh Midtrans.</p>
                </div>

                {{-- Ticket Card --}}
                <div class="payment-ticket">

                    {{-- Header Ticket --}}
                    <div class="payment-ticket-header">
                        <div class="event-category">
                            <i class="fa-solid fa-person-running me-1"></i>
                            {{ $registration->event->category->name ?? 'Event Lari' }}
                        </div>
                        <h3>{{ $registration->event->name }}</h3>
                    </div>

                    {{-- Body: Detail Peserta --}}
                    <div class="payment-ticket-body">

                        {{-- Status Badge (jika bukan pending) --}}
                        @if ($registration->isPaid())
                            <div class="text-center mb-4">
                                <span class="status-badge-paid">
                                    <i class="fa-solid fa-circle-check"></i>Pembayaran Dikonfirmasi
                                </span>
                                @if ($registration->paid_at)
                                    <p class="text-muted small mt-2 mb-0">Dibayar pada {{ $registration->paid_at->format('d M Y, H:i') }}</p>
                                @endif
                            </div>
                        @elseif ($registration->isFailed())
                            <div class="text-center mb-4">
                                <span class="status-badge-failed">
                                    <i class="fa-solid fa-circle-xmark"></i>Pembayaran Gagal / Batal
                                </span>
                                <p class="text-muted small mt-2 mb-0">Kuota telah dikembalikan. Anda dapat mendaftar ulang.</p>
                            </div>
                        @else
                            <div class="text-center mb-4">
                                <span class="status-badge-pending">
                                    <i class="fa-solid fa-clock"></i>Menunggu Pembayaran
                                </span>
                            </div>
                        @endif

                        {{-- Informasi Detail --}}
                        <div class="info-row">
                            <span class="info-label"><i class="fa-solid fa-id-card me-2 text-primary" style="font-size:0.8rem;"></i>NIK</span>
                            <span class="info-value">{{ $registration->nik ?? '-' }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label"><i class="fa-solid fa-user me-2 text-primary" style="font-size:0.8rem;"></i>Peserta</span>
                            <span class="info-value">{{ $registration->full_name }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label"><i class="fa-solid fa-envelope me-2 text-primary" style="font-size:0.8rem;"></i>Email</span>
                            <span class="info-value">{{ $registration->email }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label"><i class="fa-solid fa-calendar-days me-2 text-primary" style="font-size:0.8rem;"></i>Tanggal Event</span>
                            <span class="info-value">{{ $registration->event->event_date->format('d M Y') }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label"><i class="fa-solid fa-location-dot me-2 text-primary" style="font-size:0.8rem;"></i>Kota</span>
                            <span class="info-value">{{ $registration->event->city->name }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label"><i class="fa-solid fa-shirt me-2 text-primary" style="font-size:0.8rem;"></i>Jersey</span>
                            <span class="info-value">Size {{ $registration->jersey_size }}</span>
                        </div>
                        @if ($registration->coupon_code)
                        <div class="info-row">
                            <span class="info-label"><i class="fa-solid fa-tag me-2 text-success" style="font-size:0.8rem;"></i>Kupon</span>
                            <span class="info-value text-success">{{ $registration->coupon_code }}</span>
                        </div>
                        @endif

                        {{-- Stub Divider --}}
                        <div class="ticket-stub-divider my-3"></div>

                        {{-- Total Harga --}}
                        <div class="total-row">
                            <span class="total-label">Total Pembayaran</span>
                            <span class="total-amount">Rp {{ number_format($registration->final_price, 0, ',', '.') }}</span>
                        </div>

                        {{-- Tombol Bayar / Status Final --}}
                        <div class="mt-4">
                            @if ($registration->isPending() && $registration->snap_token)
                                <button id="btn-pay" class="btn-pay" onclick="startPayment()">
                                    <i class="fa-solid fa-lock me-2"></i>Bayar Sekarang
                                </button>
                                <div class="security-note mt-3">
                                    <i class="fa-solid fa-shield-halved text-primary mt-1" style="font-size:0.9rem; flex-shrink:0;"></i>
                                    <span>Pembayaran diproses secara aman oleh <strong>Midtrans</strong>. Mendukung QRIS, GoPay, OVO, DANA, transfer bank, dan kartu kredit.</span>
                                </div>
                            @elseif ($registration->isPending() && !$registration->snap_token)
                                <div class="alert alert-warning border-0 rounded-3">
                                    <i class="fa-solid fa-triangle-exclamation me-2"></i>
                                    Token pembayaran tidak tersedia. Silakan hubungi panitia atau coba daftar ulang.
                                </div>
                            @elseif ($registration->isPaid())
                                <a href="{{ route('participant.my-events') }}" class="btn btn-brand w-100 py-3" style="font-size:1rem;">
                                    <i class="fa-solid fa-ticket me-2"></i>Lihat Tiket Saya
                                </a>
                            @elseif ($registration->isFailed())
                                <a href="{{ route('participant.events.index') }}" class="btn btn-brand w-100 py-3" style="font-size:1rem;">
                                    <i class="fa-solid fa-magnifying-glass me-2"></i>Cari Event Lain
                                </a>
                            @endif
                        </div>

                        {{-- BIB & Nomor Registrasi --}}
                        <div class="text-center mt-4">
                            <span class="text-muted" style="font-size: 0.75rem; letter-spacing: 0.06em; text-transform: uppercase; font-family: var(--font-display); font-weight: 700;">
                                BIB: GORUN-{{ str_pad($registration->id, 4, '0', STR_PAD_LEFT) }}
                            </span>
                        </div>

                    </div>
                </div>

                {{-- Link kembali --}}
                <div class="text-center mt-4">
                    <a href="{{ route('participant.my-events') }}" class="text-muted small text-decoration-none">
                        <i class="fa-solid fa-arrow-left me-1"></i>Kembali ke Event Saya
                    </a>
                </div>

            </div>
        </div>
    </div>
</div>

{{-- ── Overlay Status Pembayaran ───────────────────────────────────────────── --}}
<div id="payment-status-overlay">
    <div class="status-card" id="status-card-content">
        {{-- Konten diisi oleh JavaScript sesuai hasil pembayaran --}}
    </div>
</div>
@endsection

@push('scripts')
{{-- Script Midtrans Snap — data-client-key wajib menggunakan CLIENT KEY (bukan server key) --}}
<script
    src="{{ config('services.midtrans.snap_url') }}"
    data-client-key="{{ config('services.midtrans.client_key') }}">
</script>

<script>
    const snapToken      = @json($registration->snap_token);
    const statusUrl      = "{{ route('participant.payment.status', $registration->id) }}";
    const myEventsUrl    = "{{ route('participant.my-events') }}";
    const payBtn         = document.getElementById('btn-pay');
    const overlay        = document.getElementById('payment-status-overlay');
    const statusCard     = document.getElementById('status-card-content');

    
    function showStatusOverlay(type, extraMessage = '') {
        const configs = {
            success: {
                icon:    '🎉',
                color:   '#15803d',
                title:   'Pembayaran Berhasil!',
                message: 'Selamat! Tiket Anda sudah aktif. Sampai jumpa di garis start!',
                btn:     `<a href="${myEventsUrl}" class="btn btn-brand w-100 py-2 mt-2">Lihat Tiket Saya <i class="fa-solid fa-arrow-right ms-1"></i></a>`,
            },
            pending: {
                icon:    '⏳',
                color:   '#b45309',
                title:   'Menunggu Konfirmasi',
                message: 'Pembayaran Anda sedang diproses. Kami akan mengonfirmasi setelah pembayaran diterima. Cek kembali halaman ini dalam beberapa saat.',
                btn:     `<a href="${myEventsUrl}" class="btn btn-brand w-100 py-2 mt-2">Lihat Event Saya</a>`,
            },
            error: {
                icon:    '❌',
                color:   '#dc2626',
                title:   'Pembayaran Gagal',
                message: extraMessage || 'Terjadi kesalahan saat memproses pembayaran. Kuota Anda telah dikembalikan.',
                btn:     `<button onclick="closeOverlay()" class="btn btn-brand-outline w-100 py-2 mt-2">Coba Lagi</button>`,
            },
            close: {
                icon:    '💭',
                color:   '#475569',
                title:   'Lanjutkan Pembayaran?',
                message: 'Anda menutup jendela pembayaran sebelum selesai. Pembayaran belum dikonfirmasi.',
                btn:     `
                    <button onclick="startPayment()" class="btn btn-brand w-100 py-2 mt-2 mb-2">
                        <i class="fa-solid fa-lock me-1"></i>Bayar Sekarang
                    </button>
                    <a href="${myEventsUrl}" class="btn btn-brand-outline w-100 py-2">Bayar Nanti</a>
                `,
            },
        };

        const c = configs[type] || configs.pending;
        statusCard.innerHTML = `
            <span class="status-icon">${c.icon}</span>
            <h4 style="color:${c.color}">${c.title}</h4>
            <p>${c.message}</p>
            ${c.btn}
        `;
        overlay.classList.add('show');
    }

    function closeOverlay() {
        overlay.classList.remove('show');
    }

    
    async function pollPaymentStatus() {
        try {
            const res  = await fetch(statusUrl);
            if (res.status === 404) {
                return 'failed';
            }
            const data = await res.json();
            return data.status;
        } catch (e) {
            return 'pending';
        }
    }

    function startPayment() {
        if (!snapToken) {
            alert('Token pembayaran tidak tersedia. Silakan hubungi panitia.');
            return;
        }

        if (payBtn) payBtn.disabled = true;

        window.snap.pay(snapToken, {

            onSuccess: async function(result) {
                const status = await pollPaymentStatus();
                if (status === 'paid') {
                    window.location.href = myEventsUrl;
                } else {
                    showStatusOverlay('pending');
                }
            },

            onPending: async function(result) {
                const status = await pollPaymentStatus();
                if (status === 'paid') {
                    window.location.href = myEventsUrl;
                } else {
                    showStatusOverlay('pending');
                }
            },

            onError: function(result) {
                showStatusOverlay('error', result.status_message || '');
                if (payBtn) payBtn.disabled = false;
            },

            onClose: async function() {
                const status = await pollPaymentStatus();

                if (status === 'paid') {
                    window.location.href = myEventsUrl;
                } else if (status === 'failed' || status === 404) {
                    showStatusOverlay('error');
                } else {
                    showStatusOverlay('close');
                    if (payBtn) payBtn.disabled = false;
                }
            },
        });
    }
</script>
@endpush
