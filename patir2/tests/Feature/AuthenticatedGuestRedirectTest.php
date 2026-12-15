<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class AuthenticatedGuestRedirectTest extends TestCase
{
    public function test_authenticated_users_are_redirected_away_from_login_to_beranda(): void
    {
        $this->actingAs(User::factory()->make())
            ->get('/')
            ->assertRedirect('/login');

        $this->get(route('login'))
            ->assertRedirect(route('beranda'));
    }
}
