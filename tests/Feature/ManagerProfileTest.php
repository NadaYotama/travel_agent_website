<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Tests\TestCase;

class ManagerProfileTest extends TestCase
{
    public function test_manager_can_open_their_profile_from_the_manager_layout(): void
    {
        $manager = User::factory()->make([
            'name' => 'Manager Test',
            'email' => 'manager@example.test',
            'role' => UserRole::MANAGER,
        ]);

        $this->actingAs($manager)
            ->get(route('profile.edit'))
            ->assertOk()
            ->assertSee('Profil Akun')
            ->assertSee('Manager Test')
            ->assertSee(route('manager.dashboard'))
            ->assertSee(route('profile.update'));
    }
}
