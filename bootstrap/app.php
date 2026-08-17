<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Kecualikan webhook Midtrans dari CSRF protection.
        // Server Midtrans tidak memiliki CSRF token Laravel saat mengirim notifikasi.
        // Keamanan digantikan oleh signature SHA512 di MidtransWebhookController.
        $middleware->validateCsrfTokens(except: [
            'peserta/payment/notification',
        ]);

        $middleware->alias([
            'is_admin'         => \App\Http\Middleware\IsAdmin::class,
            // Guard khusus peserta — alias ini dipakai di route group peserta
            'auth.participant' => \App\Http\Middleware\EnsureParticipantIsAuthenticated::class,
        ]); 
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*'),
        );
    })->create();
