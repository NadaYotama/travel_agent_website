<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Tests\TestCase;

class FaviconTest extends TestCase
{
    public function test_public_and_auth_pages_link_to_the_shared_favicon(): void
    {
        $pages = [
            '/',
            route('login'),
            route('register'),
            route('password.request'),
            route('password.reset', [
                'token' => 'sample-token',
                'email' => 'user@example.test',
            ]),
        ];

        foreach ($pages as $page) {
            $this->get($page)
                ->assertOk()
                ->assertSee(asset('favicon.png'))
                ->assertSee(asset('favicon.ico'));
        }
    }

    public function test_profile_layouts_for_all_roles_link_to_the_shared_favicon(): void
    {
        foreach (UserRole::cases() as $role) {
            $user = User::factory()->make(['role' => $role]);

            $this->actingAs($user)
                ->get(route('profile.edit'))
                ->assertOk()
                ->assertSee(asset('favicon.png'))
                ->assertSee(asset('favicon.ico'));
        }
    }
}
