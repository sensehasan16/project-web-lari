@extends('layouts.participant')

@section('title', 'Pendaftaran Event - ' . $event->name)

@push('styles')
<style>
    body {
        background-color: #f9fafb !important;
    }
    .form-card {
        border: 1px solid #e5e7eb !important;
        border-radius: 12px;
        background: #ffffff;
        box-shadow: none !important;
        overflow: hidden;
    }
    .form-control, .form-select {
        background-color: #f9fafb !important;
        border: 1px solid #e5e7eb !important;
        font-size: 0.95rem;
        padding: 12px 16px;
        border-radius: 8px;
        color: #111827 !important;
        box-shadow: none !important;
        transition: all 0.15s ease;
    }
    .form-control:focus, .form-select:focus {
        background-color: #ffffff !important;
        border-color: #16a34a !important;
    }
    .form-label {
        font-size: 0.75rem;
        font-weight: 700;
        color: #374151;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 6px;
        display: block;
    }
    .form-check-input {
        width: 18px;
        height: 18px;
        cursor: pointer;
    }
    .form-check-input:checked {
        background-color: #14532d !important;
        border-color: #14532d !important;
    }
    .form-check-label {
        cursor: pointer;
        font-weight: 500;
        font-size: 0.9rem;
        color: #374151;
    }
    .btn-apply-absolute {
        position: absolute;
        right: 6px;
        top: 6px;
        bottom: 6px;
        z-index: 10;
        border-radius: 6px;
        background-color: #0d9488 !important;
        font-size: 11px;
        font-weight: 700 !important;
        letter-spacing: 0.5px;
        padding: 0 16px;
        height: calc(100% - 12px);
        border: none !important;
        transition: all 0.15s ease;
    }
    .btn-apply-absolute:hover {
        background-color: #0f766e !important;
    }

    #discountRow {
        overflow: hidden;
        max-height: 0;
        opacity: 0;
        transform: translateY(-6px);
        transition: max-height 0.4s cubic-bezier(0.16, 1, 0.3, 1),
                    opacity 0.35s ease,
                    transform 0.35s cubic-bezier(0.16, 1, 0.3, 1),
                    margin 0.3s ease;
        margin-bottom: 0;
    }
    #discountRow:not(.d-none) {
        max-height: 60px;
        opacity: 1;
        transform: translateY(0);
        margin-bottom: 12px;
    }

    @keyframes gr-price-flash {
        0%   { color: #ca8a04; transform: scale(1.08); }
        50%  { color: #16a34a; }
        100% { color: #16a34a; transform: scale(1); }
    }
    .gr-price-flash {
        animation: gr-price-flash 0.55s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }
</style>
@endpush

@section('content')
<div class="container py-5" style="max-width: 1200px;">
    <div class="row g-4">
        
        <div class="col-lg-5">
            <div class="card border-0 mb-4" style="border: 1px solid #e5e7eb !important; border-radius: 12px; overflow: hidden; background-color: #ffffff;">
                @php
                    $slug = \Illuminate\Support\Str::slug($event->name, '_');
                    $imagePath = "images/events/{$slug}.png";
                    if (!file_exists(public_path($imagePath))) {
                        $imagePath = "images/events/default_event.png";
                    }
                @endphp
                <img src="{{ asset($imagePath) }}" alt="{{ $event->name }}" style="width: 100%; height: 240px; object-fit: cover;">
                
                <div class="card-body p-4">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="badge text-white px-2.5 py-1 text-uppercase font-weight-bold" style="background-color: #0f766e; font-size: 10px; letter-spacing: 0.5px; border-radius: 4px;">
                            {{ $event->category->name }}
                        </span>
                        <span class="text-muted small font-weight-bold text-uppercase" style="letter-spacing: 0.5px;">
                            {{ $event->event_date->format('M d, Y') }}
                        </span>
                    </div>

                    <h3 class="font-weight-black text-dark mb-3" style="font-style: italic; font-weight: 800; letter-spacing: -0.5px; line-height: 1.2;">
                        {{ $event->name }}
                    </h3>
                    
                    <p class="text-muted small mb-4" style="line-height: 1.6;">
                        {{ $event->description ?? 'Experience the peak of kinetic order. Join thousands of runners in the most structured and high-energy marathon of the year.' }}
                    </p>

                    <hr class="my-3" style="border-color: #f3f4f6;">

                    <div class="d-flex justify-content-between align-items-center mb-2" style="font-size: 13px;">
                        <span class="text-muted font-weight-bold text-uppercase" style="letter-spacing: 0.5px;">Registration Fee</span>
                        <span class="text-success font-weight-black" style="font-size: 18px; font-weight: 800;">
                            Rp {{ number_format($event->price, 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-0" style="font-size: 13px;">
                        <span class="text-muted font-weight-bold text-uppercase" style="letter-spacing: 0.5px;">Location</span>
                        <span class="text-dark font-weight-bold">{{ $event->city->name }}</span>
                    </div>
                </div>
            </div>

            <div class="card p-4 border-0" style="background-color: #ecfeff; border-radius: 12px; border: 1px solid #c5f2f7 !important;">
                <h6 class="font-weight-bold mb-3" style="color: #0891b2; font-size: 15px; display: flex; align-items: center; gap: 8px;">
                    <i class="fas fa-info-circle"></i> Participant Perks
                </h6>
                <ul class="list-unstyled d-flex flex-column gap-2 mb-0" style="font-size: 13px; color: #164e63; font-weight: 600;">
                    <li class="d-flex align-items-center gap-2">
                        <i class="fas fa-check text-success"></i> High-performance Dry-fit Jersey
                    </li>
                    <li class="d-flex align-items-center gap-2">
                        <i class="fas fa-check text-success"></i> Finisher Medal
                    </li>
                    <li class="d-flex align-items-center gap-2">
                        <i class="fas fa-check text-success"></i> Refreshments & BIB Number
                    </li>
                </ul>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card form-card border-0">
                <div class="card-body p-4 p-md-5">
                    <div class="mb-4">
                        <h3 class="font-weight-black text-dark mb-1" style="font-style: italic; font-weight: 800; letter-spacing: -0.5px;">
                            Pendaftaran Peserta
                        </h3>
                        <p class="text-muted small mb-0">
                            Lengkapi formulir di bawah ini untuk mengamankan tiket Anda di {{ $event->name }}.
                        </p>
                    </div>

                    <form method="POST" action="{{ route('participant.events.register', $event) }}" id="registrationForm">
                        @csrf

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label for="nik" class="form-label">NIK</label>
                                <input type="text" name="nik" id="nik" 
                                       class="form-control @error('nik') is-invalid @enderror" 
                                       placeholder="NIK (Unik)" 
                                       value="{{ old('nik') }}" 
                                       maxlength="16" required>
                                @error('nik')
                                    <span class="invalid-feedback d-block mt-2 small">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="full_name" class="form-label">Nama Lengkap</label>
                                <input type="text" name="full_name" id="full_name" 
                                       class="form-control @error('full_name') is-invalid @enderror" 
                                       placeholder="Berisi Nama Peserta" 
                                       value="{{ old('full_name') }}" required>
                                @error('full_name')
                                    <span class="invalid-feedback d-block mt-2 small">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" name="email" id="email" 
                                       class="form-control @error('email') is-invalid @enderror" 
                                       placeholder="isian email" 
                                       value="{{ old('email') }}" required>
                                @error('email')
                                    <span class="invalid-feedback d-block mt-2 small">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="phone" class="form-label">Nomer HP</label>
                                <input type="tel" name="phone" id="phone" 
                                       class="form-control @error('phone') is-invalid @enderror" 
                                       placeholder="085388290" 
                                       value="{{ old('phone') }}" required>
                                @error('phone')
                                    <span class="invalid-feedback d-block mt-2 small">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label">Jenis Kelamin</label>
                                <div class="d-flex gap-4 align-items-center" style="height: 48px;">
                                    <div class="form-check d-flex align-items-center gap-2">
                                        <input class="form-check-input @error('gender') is-invalid @enderror" type="radio" name="gender" id="gender_male" value="male" {{ old('gender') === 'male' ? 'checked' : '' }} required>
                                        <label class="form-check-label font-weight-bold" for="gender_male">Laki-Laki</label>
                                    </div>
                                    <div class="form-check d-flex align-items-center gap-2">
                                        <input class="form-check-input @error('gender') is-invalid @enderror" type="radio" name="gender" id="gender_female" value="female" {{ old('gender') === 'female' ? 'checked' : '' }} required>
                                        <label class="form-check-label font-weight-bold" for="gender_female">Perempuan</label>
                                    </div>
                                </div>
                                @error('gender')
                                    <span class="invalid-feedback d-block mt-1 small">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="jersey_size" class="form-label">Ukuran Jersey</label>
                                <select name="jersey_size" id="jersey_size" class="form-select @error('jersey_size') is-invalid @enderror" required>
                                    <option value="">-- Pilih Ukuran Jersey --</option>
                                    <option value="S" {{ old('jersey_size') === 'S' ? 'selected' : '' }}>S</option>
                                    <option value="M" {{ old('jersey_size') === 'M' ? 'selected' : '' }}>M</option>
                                    <option value="L" {{ old('jersey_size') === 'L' ? 'selected' : '' }}>L</option>
                                    <option value="XL" {{ old('jersey_size') === 'XL' ? 'selected' : '' }}>XL</option>
                                    <option value="XXL" {{ old('jersey_size') === 'XXL' ? 'selected' : '' }}>XXL</option>
                                </select>
                                @error('jersey_size')
                                    <span class="invalid-feedback d-block mt-2 small">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="row g-3 mb-5">
                            <div class="col-md-12">
                                <label for="coupon_code" class="form-label">Kode Kupon</label>
                                <div class="input-group" style="position: relative;">
                                    <input type="text" name="coupon_code" id="coupon_code" 
                                           class="form-control text-uppercase @error('coupon_code') is-invalid @enderror" 
                                           placeholder="ENTER CODE" 
                                           value="{{ old('coupon_code') }}"
                                           style="padding-right: 90px; border-radius: 8px !important;">
                                    <button type="button" class="btn btn-apply-absolute text-white" id="btnApplyCoupon">APPLY</button>
                                </div>
                                @error('coupon_code')
                                    <span class="invalid-feedback d-block mt-2 small">{{ $message }}</span>
                                @enderror
                                <div id="couponFeedback" class="form-text mt-2 text-xs fw-semibold"></div>
                            </div>
                        </div>

                        <div class="card p-4 border-0 mb-4" style="background-color: #f3f4f6; border-left: 4px solid #16a34a; border-radius: 8px;">
                            <div class="d-flex justify-content-between align-items-center mb-3 text-muted small" style="font-weight: 500;">
                                <span>Biaya Pendaftaran Awal</span>
                                <span id="basePriceDisplay" class="text-dark font-weight-bold" data-value="{{ $event->price }}">
                                    Rp {{ number_format($event->price, 0, ',', '.') }}
                                </span>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-3 text-success d-none small" id="discountRow" style="font-weight: 500;">
                                <span id="couponCodeLabel">Potongan Kupon</span>
                                <span id="discountPriceDisplay" class="font-weight-bold">-Rp 0</span>
                            </div>

                            <hr class="my-3" style="border-color: #e5e7eb;">

                            <div class="d-flex justify-content-between align-items-center mb-0" style="font-weight: 600; font-size: 14px;">
                                <span class="text-dark" style="font-style: italic;">Total Harga</span>
                                <span class="text-success font-weight-black" id="finalPriceDisplay" style="font-size: 16px; font-weight: 800;">
                                    Rp {{ number_format($event->price, 0, ',', '.') }}
                                </span>
                            </div>
                        </div>

                        <button type="submit" class="btn w-100 py-3 text-white font-weight-bold" style="background-color: #14532d; border-radius: 8px; font-size: 15px; border: none;">
                            Selesaikan Pendaftaran
                        </button>
                    </form>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const availableCoupons = @json($couponsData ?? []);

    const couponInput = document.getElementById('coupon_code');
    const btnApply = document.getElementById('btnApplyCoupon');
    const feedback = document.getElementById('couponFeedback');
    
    const basePrice = parseFloat(document.getElementById('basePriceDisplay').getAttribute('data-value'));
    const discountRow = document.getElementById('discountRow');
    const couponCodeLabel = document.getElementById('couponCodeLabel');
    const discountDisplay = document.getElementById('discountPriceDisplay');
    const finalDisplay = document.getElementById('finalPriceDisplay');

    function formatRupiah(value) {
        return 'Rp ' + Math.max(0, value).toLocaleString('id-ID');
    }

    function calculateDiscount() {
        const code = couponInput.value.trim().toUpperCase();
        
        if (code === '') {
            discountRow.classList.add('d-none');
            discountRow.classList.remove('summary-row-animate');
            finalDisplay.textContent = formatRupiah(basePrice);
            feedback.className = "form-text mt-1 text-xs text-muted";
            feedback.textContent = "";
            return;
        }

        feedback.classList.remove('feedback-animate');
        void feedback.offsetWidth;

        if (availableCoupons.hasOwnProperty(code)) {
            const coupon = availableCoupons[code];
            let cutAmount = 0;

            if (coupon.type === 'percent') {
                cutAmount = (basePrice * coupon.value) / 100;
            } else {
                cutAmount = coupon.value;
            }

            cutAmount = Math.min(basePrice, cutAmount);
            const finalPrice = Math.max(0, basePrice - cutAmount);
            
            discountRow.classList.remove('d-none');
            discountRow.classList.add('summary-row-animate');
            couponCodeLabel.textContent = `Diskon (${code})`;
            discountDisplay.textContent = `-Rp ${cutAmount.toLocaleString('id-ID')}`;
            
            finalDisplay.style.transition = 'color 0.3s ease';
            finalDisplay.textContent = formatRupiah(finalPrice);

            finalDisplay.classList.remove('gr-price-flash');
            void finalDisplay.offsetWidth;
            finalDisplay.classList.add('gr-price-flash');
            finalDisplay.addEventListener('animationend', function () {
                finalDisplay.classList.remove('gr-price-flash');
            }, { once: true });
            
            feedback.className = "form-text mt-1 text-xs text-success feedback-animate";
            feedback.innerHTML = `<i class="fa-solid fa-circle-check me-1"></i> Kupon berhasil dipasang! Hemat ${formatRupiah(cutAmount)}`;
        } else {
            discountRow.classList.add('d-none');
            discountRow.classList.remove('summary-row-animate');
            finalDisplay.textContent = formatRupiah(basePrice);
            
            feedback.className = "form-text mt-1 text-xs text-danger feedback-animate";
            feedback.innerHTML = `<i class="fa-solid fa-circle-xmark me-1"></i> Kode kupon tidak valid atau tidak berlaku untuk event ini.`;
        }
    }

    btnApply.addEventListener('click', calculateDiscount);
    couponInput.addEventListener('keydown', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            calculateDiscount();
        }
    });

    if (couponInput.value.trim() !== '') {
        calculateDiscount();
    }
});
</script>
@endpush
