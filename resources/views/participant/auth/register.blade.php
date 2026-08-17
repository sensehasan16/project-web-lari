@extends('layouts.participant')

@section('title', 'Daftar Akun Peserta Baru')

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
                            <i class="fa-solid fa-user-plus fa-lg text-white"></i>
                        </div>
                        <h4 class="fw-bold text-white mb-1" style="font-family: var(--font-display); letter-spacing: -0.02em; font-size: 1.5rem;">Daftar Akun Peserta</h4>
                        <p class="text-white-50 small mb-0">Mulai langkah larimu bersama GoRun</p>
                    </div>
                </div>

                <div class="card-body p-4 p-md-5">
                    
                    {{-- Form Registrasi --}}
                    <form method="POST" action="{{ route('participant.register') }}">
                        @csrf

                        {{-- Username --}}
                        <div class="mb-4">
                            <label for="username" class="form-label">Username</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fa-solid fa-user"></i></span>
                                <input type="text" name="username" id="username" 
                                       class="form-control @error('username') is-invalid @enderror" 
                                       placeholder="Pilih username unik (min. 4 karakter)" 
                                       value="{{ old('username') }}" required autofocus>
                            </div>
                            @error('username')
                                <span class="invalid-feedback d-block mt-2 small">{{ $message }}</span>
                            @enderror
                            <small class="form-text text-muted mt-2 d-block" style="font-size: 0.75rem;">
                                Hanya boleh menggunakan huruf dan angka tanpa spasi.
                            </small>
                        </div>

                        {{-- Password --}}
                        <div class="mb-4">
                            <label for="password" class="form-label">Password</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
                                <input type="password" name="password" id="password" 
                                       class="form-control @error('password') is-invalid @enderror" 
                                       placeholder="Password minimal 6 karakter" required>
                            </div>
                            @error('password')
                                <span class="invalid-feedback d-block mt-2 small">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Confirm Password --}}
                        <div class="mb-4">
                            <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
                                <input type="password" name="password_confirmation" id="password_confirmation" 
                                       class="form-control" 
                                       placeholder="Ketik ulang password Anda" required>
                            </div>
                        </div>

                        {{-- Submit Button --}}
                        <button type="submit" class="btn btn-brand w-100 py-3 fw-bold mb-3" style="border-radius: 12px; font-family: var(--font-display);">
                            Buat Akun & Masuk <i class="fa-solid fa-arrow-right ms-2"></i>
                        </button>

                        <div class="text-center mt-4">
                            <span class="text-muted small">Sudah memiliki akun peserta? </span>
                            <a href="{{ route('participant.login') }}" class="small fw-bold text-decoration-none" style="color: var(--color-primary);">
                                Login di sini
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
