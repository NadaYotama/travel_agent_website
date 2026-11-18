<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class PasswordResetController extends Controller
{
    public function create(): View
    {
        return view('auth.passwords.email');
    }

    public function sendResetLink(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        if (
            config('mail.default') === 'smtp'
            && (
                blank(config('mail.mailers.smtp.username'))
                || blank(config('mail.mailers.smtp.password'))
                || blank(config('mail.from.address'))
            )
        ) {
            return back()->withErrors([
                'email' => 'Email belum dapat dikirim. Isi MAIL_USERNAME dan MAIL_PASSWORD di .env. Alamat pengirim dapat memakai MAIL_USERNAME atau diatur melalui MAIL_FROM_ADDRESS.',
            ]);
        }

        try {
            $status = Password::sendResetLink($request->only('email'));
        } catch (TransportExceptionInterface $exception) {
            Log::error('Password reset email could not be sent.', [
                'exception' => $exception,
            ]);

            return back()->withErrors([
                'email' => 'Email reset gagal dikirim. Pastikan MAIL_USERNAME adalah alamat Gmail Anda dan MAIL_PASSWORD adalah Google App Password.',
            ]);
        }

        if ($status === Password::RESET_THROTTLED) {
            return back()->withErrors([
                'email' => 'Anda baru saja meminta tautan reset. Silakan coba beberapa saat lagi.',
            ]);
        }

        return back()->with(
            'status',
            'Jika alamat email terdaftar, tautan untuk mengatur ulang password akan segera dikirim.'
        );
    }

    public function edit(Request $request, string $token): View
    {
        return view('auth.passwords.reset', [
            'token' => $token,
            'email' => $request->query('email'),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, string $password): void {
                $user->forceFill([
                    'password' => Hash::make($password),
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()->route('login')
                ->with('status', 'Password berhasil diubah. Silakan masuk dengan password baru.');
        }

        $message = $status === Password::RESET_THROTTLED
            ? 'Terlalu banyak percobaan. Silakan tunggu sebelum mencoba kembali.'
            : 'Tautan reset tidak valid atau sudah kedaluwarsa. Silakan minta tautan baru.';

        return back()->withErrors(['email' => $message]);
    }
}
