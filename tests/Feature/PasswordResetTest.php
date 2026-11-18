<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Password;
use Mockery;
use Symfony\Component\Mailer\Exception\TransportException;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    public function test_guest_can_open_password_reset_forms_from_login(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee(route('password.request'));

        $this->get(route('password.request'))
            ->assertOk()
            ->assertSee(route('password.email'));

        $this->get(route('password.reset', [
            'token' => 'sample-token',
            'email' => 'user@example.test',
        ]))
            ->assertOk()
            ->assertSee('sample-token')
            ->assertSee('user@example.test');
    }

    public function test_email_request_is_sent_to_the_password_broker(): void
    {
        config(['mail.default' => 'array']);

        Password::shouldReceive('sendResetLink')
            ->once()
            ->with(['email' => 'user@example.test'])
            ->andReturn(Password::RESET_LINK_SENT);

        $this->from(route('password.request'))
            ->post(route('password.email'), ['email' => 'user@example.test'])
            ->assertRedirect(route('password.request'))
            ->assertSessionHas('status');
    }

    public function test_email_request_shows_configuration_error_when_smtp_credentials_are_missing(): void
    {
        config([
            'mail.default' => 'smtp',
            'mail.from.address' => null,
            'mail.mailers.smtp.username' => null,
            'mail.mailers.smtp.password' => null,
        ]);

        $this->from(route('password.request'))
            ->post(route('password.email'), ['email' => 'user@example.test'])
            ->assertRedirect(route('password.request'))
            ->assertSessionHasErrors('email');
    }

    public function test_smtp_failure_returns_a_friendly_error_instead_of_an_exception_page(): void
    {
        config(['mail.default' => 'array']);

        Password::shouldReceive('sendResetLink')
            ->once()
            ->with(['email' => 'user@example.test'])
            ->andThrow(new TransportException('SMTP authentication failed'));

        Log::shouldReceive('error')
            ->once()
            ->with('Password reset email could not be sent.', Mockery::on(
                fn (array $context): bool => $context['exception'] instanceof TransportException
            ));

        $this->from(route('password.request'))
            ->post(route('password.email'), ['email' => 'user@example.test'])
            ->assertRedirect(route('password.request'))
            ->assertSessionHasErrors([
                'email' => 'Email reset gagal dikirim. Pastikan MAIL_USERNAME adalah alamat Gmail Anda dan MAIL_PASSWORD adalah Google App Password.',
            ]);
    }

    public function test_successful_password_reset_updates_password_and_dispatches_event(): void
    {
        $user = Mockery::mock(User::class)->makePartial();
        $user->shouldReceive('forceFill')
            ->once()
            ->with(Mockery::on(function (array $attributes): bool {
                return Hash::check('New-password-123!', $attributes['password'])
                    && strlen($attributes['remember_token']) === 60;
            }))
            ->andReturnSelf();
        $user->shouldReceive('save')->once();

        Password::shouldReceive('reset')
            ->once()
            ->with(
                [
                    'email' => 'user@example.test',
                    'password' => 'New-password-123!',
                    'password_confirmation' => 'New-password-123!',
                    'token' => 'valid-token',
                ],
                Mockery::type('Closure')
            )
            ->andReturnUsing(function (array $credentials, callable $callback) use ($user): string {
                $callback($user, $credentials['password']);

                return Password::PASSWORD_RESET;
            });

        Event::fake();

        $this->post(route('password.update'), [
            'email' => 'user@example.test',
            'password' => 'New-password-123!',
            'password_confirmation' => 'New-password-123!',
            'token' => 'valid-token',
        ])->assertRedirect(route('login'))
            ->assertSessionHas('status');

        Event::assertDispatched(PasswordReset::class);
    }
}
