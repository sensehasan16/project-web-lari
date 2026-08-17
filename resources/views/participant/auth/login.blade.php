@extends('layouts.participant')

@section('title', 'Login Akun Peserta')

@push('styles')
<style>
    .auth-card {
        border: 1px solid var(--color-border);
        border-radius: 24px;
        background: #ffffff;
        box-shadow: var(--shadow-lg);
        overflow: hidden;
    }
    .auth-hero-banner {
        position: relative;
        height: 220px;
        overflow: hidden;
        border-radius: 24px 24px 0 0;
    }
    .auth-hero-banner::before {
        content: '';
        position: absolute;
        inset: 0;
        background-image: url('{{ asset('images/hero_banner.jpg') }}');
        background-size: cover;
        background-position: center 30%;
        filter: brightness(0.35) contrast(1.1);
        transform: scale(1.05);
        z-index: 0;
    }
    .auth-hero-banner::after {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(
            135deg,
            rgba(37, 99, 235, 0.4) 0%,
            rgba(15, 23, 42, 0.7) 100%
        );
        z-index: 0;
    }
    .auth-hero-content {
        position: relative;
        z-index: 1;
        height: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }

    
    .form-control, .input-group-text {
        background-color: #f8fafc !important;
        border: 1px solid #e2e8f0 !important;
        font-size: 0.95rem;
        padding: 12px 16px;
        transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
        color: #0f172a !important;
    }
    .input-group > .form-control {
        border-top-right-radius: 12px !important;
        border-bottom-right-radius: 12px !important;
        border-top-left-radius: 0 !important;
        border-bottom-left-radius: 0 !important;
        border-left: none !important;
    }
    .input-group > .input-group-text {
        border-top-left-radius: 12px !important;
        border-bottom-left-radius: 12px !important;
        border-top-right-radius: 0 !important;
        border-bottom-right-radius: 0 !important;
        border-right: none !important;
        color: #64748b !important;
        background-color: #f8fafc !important;
        padding-right: 8px;
    }
    .form-control:focus {
        background-color: #ffffff !important;
        border-color: var(--color-primary) !important;
        box-shadow: none !important;
    }
    .input-group:focus-within > .input-group-text {
        background-color: #ffffff !important;
        border-color: var(--color-primary) !important;
    }
    .input-group:focus-within > .form-control {
        background-color: #ffffff !important;
        border-color: var(--color-primary) !important;
    }
    .input-group:focus-within {
        box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1) !important;
        border-radius: 12px;
    }
    
    .form-label {
        font-size: 0.8rem;
        font-weight: 700;
        color: #475569;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 8px;
        display: block;
    }
</style>
@endpush

@section('content')
<div class="container py-5 my-5">
    <div class="row justify-content-center">
        <div class="col-lg-5 col-md-8">
            <div class="card auth-card border-0">

                {{-- Hero Banner Photo --}}
                <div class="auth-hero-banner">
                    <div class="auth-hero-content px-4 text-center">
                        <div class="mb-3" style="width: 54px; height: 54px; border-radius: 50%; background: rgba(255, 255, 255, 0.1); backdrop-filter: blur(8px); display: flex; align-items: center; justify-content: center;">
                            <i class="fa-solid fa-person-running fa-lg text-white"></i>
                        </div>
                        <h4 class="fw-bold text-white mb-1" style="font-family: var(--font-display); letter-spacing: -0.02em; font-size: 1.5rem;">Masuk Akun Peserta</h4>
                        <p class="text-white-50 small mb-0">Kelola tiket dan daftar event lari MauRun</p>
                    </div>
                </div>

                <div class="card-body p-4 p-md-5">
                    
                    {{-- Form Login --}}
                    <form method="POST" action="{{ route('participant.login') }}">
                        @csrf

                        {{-- Username --}}
                        <div class="mb-4">
                            <label for="username" class="form-label">Username</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fa-solid fa-user"></i></span>
                                <input type="text" name="username" id="username" 
                                       class="form-control @error('username') is-invalid @enderror" 
                                       placeholder="Username Anda" 
                                       value="{{ old('username') }}" required autofocus>
                            </div>
                            @error('username')
                                <span class="invalid-feedback d-block mt-2 small">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Password --}}
                        <div class="mb-4">
                            <label for="password" class="form-label">Password</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
                                <input type="password" name="password" id="password" 
                                       class="form-control @error('password') is-invalid @enderror" 
                                       placeholder="Password Anda" required>
                            </div>
                            @error('password')
                                <span class="invalid-feedback d-block mt-2 small">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Remember Me --}}
                        <div class="form-check mb-4 d-flex align-items-center gap-2">
                            <input class="form-check-input mt-0" type="checkbox" name="remember" id="remember" style="width: 18px; height: 18px; border-radius: 6px; cursor: pointer;">
                            <label class="form-check-label text-muted small" for="remember" style="cursor: pointer; user-select: none;">
                                Ingat sesi login saya
                            </label>
                        </div>

                        {{-- Submit Button --}}
                        <button type="submit" class="btn btn-brand w-100 py-3 fw-bold mb-3" style="border-radius: 12px; font-family: var(--font-display);">
                            Masuk Ke Akun <i class="fa-solid fa-arrow-right-to-bracket ms-2"></i>
                        </button>

                        <div class="text-center mt-4">
                            <span class="text-muted small">Belum memiliki akun peserta? </span>
                            <a href="{{ route('participant.register') }}" class="small fw-bold text-decoration-none" style="color: var(--color-primary);">
                                Daftar di sini
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

