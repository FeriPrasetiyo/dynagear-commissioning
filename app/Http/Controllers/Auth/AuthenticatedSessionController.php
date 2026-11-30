<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function create(Request $request): View
    {
        // Cek apakah perlu menampilkan captcha (misal setelah 1x gagal atau session mencatat error)
        $showCaptcha = session('login_failed_count', 0) >= 1;
        
        $captchaQuestion = '';
        if ($showCaptcha) {
            $num1 = rand(1, 10);
            $num2 = rand(1, 10);
            session(['captcha_answer' => $num1 + $num2]);
            $captchaQuestion = "Berapa hasil dari {$num1} + {$num2}?";
        }

        return view('auth.login', compact('showCaptcha', 'captchaQuestion'));
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        // Jika captcha aktif, validasi jawabannya
        if (session('login_failed_count', 0) >= 1) {
            $request->validate([
                'captcha' => ['required', 'numeric'],
            ]);

            if ($request->captcha != session('captcha_answer')) {
                return back()->withInput($request->only('email'))
                             ->withErrors(['captcha' => 'Jawaban verifikasi (CAPTCHA) salah.']);
            }
        }

        try {
            $request->authenticate();
            $request->session()->regenerate();

            // Jika berhasil login, reset counter kegagalan
            session()->forget(['login_failed_count', 'captcha_answer']);

            return redirect()->intended(route('dashboard', absolute: false));
        } catch (\Illuminate\Validation\ValidationException $e) {
            // Jika login gagal, tambah counter kegagalan
            session(['login_failed_count' => session('login_failed_count', 0) + 1]);
            throw $e;
        }
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        session()->forget(['login_failed_count', 'captcha_answer']);
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}