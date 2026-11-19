<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use App\Services\LoginSecurityService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_blocked_users_cannot_authenticate(): void
    {
        $user = User::factory()->blocked()->create();

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'password',
        ])->assertSessionHasErrorsIn('email');

        $this->assertGuest();
    }

    public function test_locked_users_cannot_authenticate(): void
    {
        $user = User::factory()->create([
            'locked_until' => now()->addMinutes(5),
        ]);

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'password',
        ])->assertSessionHasErrorsIn('email');

        $this->assertGuest();
    }

    public function test_failed_attempts_lock_the_account(): void
    {
        $user = User::factory()->create();

        $service = app(LoginSecurityService::class);

        for ($i = 0; $i < 5; $i++) {
            $service->registerFailure($user);
        }

        $user->refresh();

        $this->assertSame(1, $user->lockout_count);
        $this->assertTrue($user->isLocked());
    }

    public function test_repeated_lockouts_block_the_account(): void
    {
        config([
            'security.max_failed_attempts' => 2,
            'security.block_after_lockouts' => 2,
        ]);

        $user = User::factory()->create();

        $service = app(LoginSecurityService::class);

        for ($i = 0; $i < 4; $i++) {
            $service->registerFailure($user);
        }

        $user->refresh();

        $this->assertTrue($user->isBlocked());
        $this->assertSame(2, $user->lockout_count);
        $this->assertNotNull($user->blocked_at);
    }

    public function test_successful_login_resets_failed_attempts(): void
    {
        $user = User::factory()->create([
            'failed_login_attempts' => 3,
            'lockout_count' => 1,
        ]);

        app(LoginSecurityService::class)->registerSuccess($user);

        $user->refresh();

        $this->assertSame(0, $user->failed_login_attempts);
        $this->assertSame(0, $user->lockout_count);
        $this->assertNull($user->locked_until);
        $this->assertNotNull($user->last_login_at);
    }

    public function test_expired_lock_allows_login_attempt(): void
    {
        $user = User::factory()->create([
            'locked_until' => now()->subMinute(),
        ]);

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'password',
        ])->assertSessionHasNoErrors()
            ->assertRedirect(route('organizations.index'));

        $this->assertAuthenticatedAs($user);
    }
}
