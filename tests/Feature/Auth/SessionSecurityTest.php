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

    public function test_idle_logout_shows_explanatory_message_on_login_page(): void
    {
        config(['security.idle_timeout' => 60]);

        $user = User::factory()->create();

        $this->actingAs($user)
            ->withSession(['last_activity_at' => now()->subMinutes(5)->getTimestamp()])
            ->get(route('dashboard'))
            ->assertRedirect(route('login'))
            ->assertSessionHas(
                'status',
                'Anda otomatis logout karena tidak ada aktivitas selama 60 detik. Silakan login kembali.'
            );

        $this->assertGuest();

        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Anda otomatis logout karena tidak ada aktivitas selama 60 detik.');
    }

    public function test_idle_logout_message_uses_minutes_for_whole_minutes(): void
    {
        config(['security.idle_timeout' => 300]);

        $user = User::factory()->create();

        $this->actingAs($user)
            ->withSession(['last_activity_at' => now()->subMinutes(10)->getTimestamp()])
            ->get(route('dashboard'))
            ->assertSessionHas(
                'status',
                'Anda otomatis logout karena tidak ada aktivitas selama 5 menit. Silakan login kembali.'
            );
    }

    public function test_active_users_are_not_logged_out(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->withSession(['last_activity_at' => now()->getTimestamp()])
            ->get(route('organizations.index'))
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

    public function test_keep_alive_endpoint_refreshes_last_activity(): void
    {
        config(['security.idle_timeout' => 60]);

        $user = User::factory()->create();
        $previousActivity = now()->subSeconds(30)->getTimestamp();

        $this->actingAs($user)
            ->withSession(['last_activity_at' => $previousActivity])
            ->post(route('session.keep-alive'))
            ->assertNoContent();

        $this->assertGreaterThan($previousActivity, session('last_activity_at'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_authenticated_pages_include_idle_warning_modal(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->withSession(['last_activity_at' => now()->getTimestamp()])
            ->get(route('organizations.index'))
            ->assertOk()
            ->assertSee('id="idle-warning"', false)
            ->assertSee('id="idle-countdown"', false)
            ->assertSee('Lanjut')
            ->assertSee('Logout sekarang');
    }
}
