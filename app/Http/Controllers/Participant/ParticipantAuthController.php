<?php

namespace App\Http\Controllers\Participant;

use App\Http\Controllers\Controller;
use App\Models\Participant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class ParticipantAuthController extends Controller
{
    public function showRegisterForm(): View|RedirectResponse
    {
        if (Auth::guard('participant')->check()) {
            return redirect()->route('participant.events.index');
        }

        return view('participant.auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'username' => ['required', 'string', 'min:4', 'max:50', 'unique:participants,username', 'alpha_num'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'username.required'  => 'Username wajib diisi.',
            'username.min'       => 'Username minimal 4 karakter.',
            'username.unique'    => 'Username sudah dipakai, pilih yang lain.',
            'username.alpha_num' => 'Username hanya boleh berisi huruf dan angka.',
            'password.required'  => 'Password wajib diisi.',
            'password.min'       => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $participant = Participant::create([
            'username' => $validated['username'],
            'password' => Hash::make($validated['password']),
        ]);

        Auth::guard('participant')->login($participant);

        return redirect()
            ->route('participant.events.index')
            ->with('success', 'Selamat datang, ' . $participant->username . '! Akun berhasil dibuat.');
    }

    public function showLoginForm(): View|RedirectResponse
    {
        if (Auth::guard('participant')->check()) {
            return redirect()->route('participant.events.index');
        }

        return view('participant.auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $credentials = [
            'username' => $request->username,
            'password' => $request->password,
        ];

        if (Auth::guard('participant')->attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            return redirect()
                ->intended(route('participant.events.index'))
                ->with('success', 'Selamat datang kembali, ' . Auth::guard('participant')->user()->username . '!');
        }

        return back()
            ->withInput($request->only('username'))
            ->withErrors(['username' => 'Username atau password salah.']);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('participant')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('landing')
            ->with('success', 'Anda berhasil keluar. Sampai jumpa di event berikutnya! 🏃');
    }
}
