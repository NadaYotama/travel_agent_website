<?php

namespace Tests\Feature;

use Tests\TestCase;

class RegistrationPhoneValidationTest extends TestCase
{
    public function test_registration_rejects_letters_and_symbols_in_phone_number(): void
    {
        $this->from(route('register'))
            ->post(route('register'), ['phone' => '+62abc-123'])
            ->assertRedirect(route('register'))
            ->assertSessionHasErrors([
                'phone' => 'Nomor telepon hanya boleh berisi angka.',
            ]);
    }
}
