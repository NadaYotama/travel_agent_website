<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    private const MAX_LOGIN_ATTEMPTS = 3;

    private const LOGIN_DECAY_SECONDS = 60;

    /**
     * Tampilkan halaman login.
     */
    public function create(Request $request): View
    {
        return view('auth.login', [
            'captcha' => $this->generateCaptcha($request),
        ]);
    }

    /**
     * Muat soal CAPTCHA baru tanpa membocorkan jawabannya.
     */
    public function refreshCaptcha(Request $request): JsonResponse
    {
        $captcha = $this->generateCaptcha($request);

        return response()->json($captcha);
    }

    /**
     * Proses autentikasi login pengguna.
     */
    public function store(Request $request): RedirectResponse
    {
        $captchaAnswer = $request->session()->pull('login_captcha_answer');

        $credentials = $request->validate([
            'email'    => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
            'captcha'  => ['required', 'integer', 'between:2,18'],
        ]);

        if ($captchaAnswer === null || (int) $credentials['captcha'] !== $captchaAnswer) {
            throw ValidationException::withMessages([
                'captcha' => __('Jawaban kode keamanan tidak sesuai. Silakan coba lagi.'),
            ]);
        }

        unset($credentials['captcha']);
        $remember = $request->boolean('remember');
        $throttleKey = Str::transliterate('login:'.Str::lower($credentials['email']).'|'.$request->ip());
        $lockoutKey = $throttleKey.':lockout';
        $this->ensureLoginIsNotLockedOut($lockoutKey);

        if (! Auth::attempt($credentials, $remember)) {
            RateLimiter::hit($throttleKey, self::LOGIN_DECAY_SECONDS);

            if (RateLimiter::tooManyAttempts($throttleKey, self::MAX_LOGIN_ATTEMPTS)) {
                RateLimiter::hit($lockoutKey, self::LOGIN_DECAY_SECONDS);
                RateLimiter::clear($throttleKey);
                $this->ensureLoginIsNotLockedOut($lockoutKey);
            }

            throw ValidationException::withMessages([
                'email' => __('Email atau kata sandi yang Anda masukkan salah.'),
            ]);
        }

        RateLimiter::clear($throttleKey);
        RateLimiter::clear($lockoutKey);

        // Cek status aktif akun
        if (! Auth::user()->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            throw ValidationException::withMessages([
                'email' => __('Akun Anda dinonaktifkan. Silakan hubungi admin.'),
            ]);
        }

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    /**
     * Logout pengguna dan hancurkan sesi.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    /**
     * Buat soal pertambahan dan simpan jawabannya hanya di sesi.
     *
     * @return array{first: int, second: int}
     */
    private function generateCaptcha(Request $request): array
    {
        $first = random_int(1, 9);
        $second = random_int(1, 9);

        $request->session()->put('login_captcha_answer', $first + $second);

        return [
            'first' => $first,
            'second' => $second,
        ];
    }

    private function ensureLoginIsNotLockedOut(string $lockoutKey): void
    {
        if (RateLimiter::tooManyAttempts($lockoutKey, 1)) {
            throw ValidationException::withMessages([
                'email' => __('Terlalu banyak percobaan login. Silakan tunggu :seconds detik sebelum mencoba lagi.', [
                    'seconds' => RateLimiter::availableIn($lockoutKey),
                ]),
            ]);
        }
    }
}

