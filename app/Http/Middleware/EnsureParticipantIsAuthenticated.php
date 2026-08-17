<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;


class EnsureParticipantIsAuthenticated
{
    public function handle(Request $request, Closure $next): Response
    {
        // Cek guard 'participant' — bukan guard 'web' (admin) bawaan Laravel
        if (! Auth::guard('participant')->check()) {
            // Simpan URL yang dituju agar bisa di-redirect balik setelah login
            return redirect()
                ->route('participant.login')
                ->with('error', 'Silakan login terlebih dahulu untuk mengakses halaman ini.');
        }

        return $next($request);
    }
}
