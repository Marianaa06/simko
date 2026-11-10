<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SessionSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_idle_users_are_logged_out(): void
    {
        config(['security.idle_timeout' => 300]);

        $user = User::factory()->create();

        $this->actingAs($user)
            ->withSession(['last_activity_at' => now()->subMinutes(10)->getTimestamp()])
            ->get(route('dashboard'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_active_users_are_not_logged_out(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->withSession(['last_activity_at' => now()->getTimestamp()])
            ->get(route('dashboard'))
            ->assertOk();
    }

    public function test_blocked_users_are_logged_out_on_next_request(): void
    {
        $user = User::factory()->blocked()->create();

        $this->actingAs($user)
            ->withSession(['last_activity_at' => now()->getTimestamp()])
            ->get(route('dashboard'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }
}
