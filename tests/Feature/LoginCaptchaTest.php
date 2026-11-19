<?php

namespace Tests\Feature;

use App\Http\Middleware\RedirectIfAuthenticated;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class LoginCaptchaTest extends TestCase
{
    public function test_login_page_displays_an_addition_challenge(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Kode keamanan')
            ->assertSee(' = ?');
    }

    public function test_login_rejects_an_incorrect_captcha_answer(): void
    {
        $this->from(route('login'))
            ->withSession(['login_captcha_answer' => 12])
            ->post(route('login'), [
                'email' => 'user@example.test',
                'password' => 'password',
                'captcha' => 11,
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('captcha');
    }

    public function test_correct_captcha_allows_login_credentials_to_be_checked(): void
    {
        Auth::shouldReceive('attempt')
            ->once()
            ->with([
                'email' => 'user@example.test',
                'password' => 'password',
            ], false)
            ->andReturn(false);

        $this->withoutMiddleware(RedirectIfAuthenticated::class)
            ->from(route('login'))
            ->withSession(['login_captcha_answer' => 12])
            ->post(route('login'), [
                'email' => 'user@example.test',
                'password' => 'password',
                'captcha' => 12,
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email')
            ->assertSessionDoesntHaveErrors('captcha');
    }

    public function test_login_is_blocked_for_one_minute_after_three_incorrect_passwords(): void
    {
        Auth::shouldReceive('attempt')
            ->times(3)
            ->with([
                'email' => 'user@example.test',
                'password' => 'wrong-password',
            ], false)
            ->andReturn(false);

        $this->withoutMiddleware(RedirectIfAuthenticated::class);

        for ($attempt = 1; $attempt <= 4; $attempt++) {
            $response = $this->from(route('login'))
                ->withSession(['login_captcha_answer' => 12])
                ->post(route('login'), [
                    'email' => 'user@example.test',
                    'password' => 'wrong-password',
                    'captcha' => 12,
                ])
                ->assertRedirect(route('login'));

            if ($attempt >= 3) {
                $response->assertSessionHas('errors', function ($errors): bool {
                    $message = $errors->first('email');

                    return str_contains($message, 'tunggu')
                        && preg_match('/\d+ detik/', $message) === 1;
                });
            }
        }
    }

    public function test_captcha_refresh_returns_only_the_addition_operands(): void
    {
        $this->get(route('login.captcha.refresh'))
            ->assertOk()
            ->assertJsonStructure(['first', 'second'])
            ->assertJsonMissingPath('answer');
    }
}
