<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AuthAdminController extends Controller
{
    public function tampilMasuk(): View
    {
        return view('admin.masuk');
    }

    public function prosesMasuk(Request $request): RedirectResponse
    {
        $kredensial = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $kunciRate = 'masuk-admin:'.Str::lower((string) $kredensial['email']).'|'.$request->ip();

        if (RateLimiter::tooManyAttempts($kunciRate, 5)) {
            $detik = RateLimiter::availableIn($kunciRate);

            return back()
                ->withInput($request->only('email'))
                ->withErrors([
                    'email' => "Terlalu banyak percobaan masuk. Silakan coba lagi dalam {$detik} detik.",
                ])
                ->setStatusCode(429);
        }

        if (! Auth::attempt($kredensial, $request->boolean('ingat_saya'))) {
            RateLimiter::hit($kunciRate, 60);

            return back()
                ->withInput($request->only('email'))
                ->withErrors([
                    'email' => 'Email atau kata sandi tidak sesuai.',
                ]);
        }

        RateLimiter::clear($kunciRate);
        $request->session()->regenerate();

        return redirect()->intended(route('admin.dashboard'));
    }

    public function keluar(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.masuk');
    }
}
