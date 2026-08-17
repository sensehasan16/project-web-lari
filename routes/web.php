<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CityController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\Admin\ParticipantController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\MidtransWebhookController;
use App\Http\Controllers\Participant\ParticipantAuthController;
use App\Http\Controllers\Participant\ParticipantEventController;
use App\Http\Controllers\Participant\PaymentController;
use App\Http\Controllers\Participant\RegistrationController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;


// LANDING PAGE (Publik)

Route::get('/', [LandingController::class, 'index'])->name('landing');

Route::post('/peserta/payment/notification', [MidtransWebhookController::class, 'handle'])
    ->name('payment.notification');

// SISI PESERTA (prefix: /peserta, name: participant.)

Route::prefix('peserta')->name('participant.')->group(function () {

    // ── AREA GUEST: hanya untuk yang BELUM login sebagai peserta 

    Route::get('register', [ParticipantAuthController::class, 'showRegisterForm'])->name('register');
    Route::post('register', [ParticipantAuthController::class, 'register']);

    Route::get('login', [ParticipantAuthController::class, 'showLoginForm'])->name('login');
    Route::post('login', [ParticipantAuthController::class, 'login']);

    // Daftar semua event yang tersedia (dengan filter kategori) - Terbuka untuk Guest & Logged-in
    Route::get('events', [ParticipantEventController::class, 'index'])->name('events.index');

    // AREA TERPROTEKSI: hanya untuk peserta yang SUDAH login 
    // Menggunakan middleware 'auth.participant' (guard 'participant'),
    // BUKAN middleware 'auth' (guard 'web' untuk admin).
    Route::middleware('auth.participant')->group(function () {
        Route::post('logout', [ParticipantAuthController::class, 'logout'])->name('logout');

        // Form pendaftaran ke event tertentu
        Route::get('events/{event}/register', [ParticipantEventController::class, 'showRegisterForm'])->name('events.register.form');

        // Proses pendaftaran (submit form) — menggunakan DB transaction + atomic decrement
        Route::post('events/{event}/register', [RegistrationController::class, 'store'])->name('events.register');

        // Event yang sudah diikuti peserta
        Route::get('my-events', [RegistrationController::class, 'myEvents'])->name('my-events');

        //  PEMBAYARAN MIDTRANS
        // Halaman ringkasan & popup pembayaran Snap
        Route::get('payment/{registrationId}', [PaymentController::class, 'show'])
            ->name('payment.show');

        // Endpoint AJAX polling status pembayaran (dipanggil oleh JS di halaman payment)
        Route::get('payment/{registrationId}/status', [PaymentController::class, 'status'])
            ->name('payment.status');
    });
});


// BREEZE DEFAULT ROUTES (Dashboard & Profile untuk user/admin)

Route::get('/dashboard', function () {
    if (auth()->user() && auth()->user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


// ADMIN ROUTES (prefix: /admin, middleware: auth + is_admin)

Route::middleware(['auth', 'is_admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::resource('events', EventController::class);
        Route::resource('cities', CityController::class);
        Route::resource('categories', CategoryController::class);
        Route::resource('coupons', CouponController::class);

        // Participant Management
        Route::get('/participants', [ParticipantController::class, 'index'])->name('participants.index');
        Route::get('/participants/export', [ParticipantController::class, 'exportCsv'])->name('participants.export');
        Route::delete('/participants/purge-unpaid', [ParticipantController::class, 'purgeUnpaid'])->name('participants.purge-unpaid');
        Route::delete('/participants/{registration}', [ParticipantController::class, 'destroyPending'])->name('participants.destroy');
        Route::get('/events/{event}/participants', [ParticipantController::class, 'eventParticipants'])->name('events.participants');
    });

require __DIR__.'/auth.php';