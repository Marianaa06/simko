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
            'accepted_tos' => '1',
            'accepted_tc' => '1',
            'email' => $user->email,
            'password' => 'password',
        ])->assertSessionHasErrorsIn('email');

        $this->assertGuest();
    }

    public function test_blocked_message_mentions_admin_or_super_admin(): void
    {
        $user = User::factory()->blocked()->create();

        $this->post(route('login.store'), [
            'accepted_tos' => '1',
            'accepted_tc' => '1',
            'email' => $user->email,
            'password' => 'password',
        ])->assertSessionHasErrorsIn('email');

        $this->assertStringContainsString(
            'Admin atau Super Admin',
            session('errors')->first('email')
        );
    }

    public function test_locked_users_cannot_authenticate(): void
    {
        $user = User::factory()->create([
            'locked_until' => now()->addMinutes(5),
        ]);

        $this->post(route('login.store'), [
            'accepted_tos' => '1',
            'accepted_tc' => '1',
            'email' => $user->email,
            'password' => 'password',
        ])->assertSessionHasErrorsIn('email');

        $this->assertGuest();
    }

    public function test_failed_attempts_lock_the_account(): void
    {
        $user = User::factory()->create();

        $service = app(LoginSecurityService::class);

        for ($i = 0; $i < 3; $i++) {
            $service->registerFailure($user);
        }

        $user->refresh();

        $this->assertSame(1, $user->lockout_count);
        $this->assertTrue($user->isLocked());
    }

    public function test_third_failed_attempt_returns_lock_message_immediately(): void
    {
        $user = User::factory()->create();

        $response = null;

        for ($i = 0; $i < 3; $i++) {
            $response = $this->post(route('login.store'), [
                'accepted_tos' => '1',
                'accepted_tc' => '1',
                'email' => $user->email,
                'password' => 'password-yang-salah',
            ]);
        }

        $response->assertSessionHasErrorsIn('email');

        $this->assertStringContainsString(
            'dikunci sementara',
            session('errors')->first('email')
        );
        $this->assertTrue($user->fresh()->isLocked());
    }

    public function test_attempts_during_lockout_do_not_increase_the_counter(): void
    {
        $user = User::factory()->create([
            'failed_login_attempts' => 0,
            'lockout_count' => 1,
            'locked_until' => now()->addMinutes(2),
        ]);

        $this->post(route('login.store'), [
            'accepted_tos' => '1',
            'accepted_tc' => '1',
            'email' => $user->email,
            'password' => 'password-yang-salah',
        ])->assertSessionHasErrorsIn('email');

        $user->refresh();

        $this->assertSame(0, $user->failed_login_attempts);
        $this->assertSame(1, $user->lockout_count);
        $this->assertTrue($user->isLocked());
    }

    public function test_second_lockout_blocks_the_account_and_returns_block_message(): void
    {
        $user = User::factory()->create();

        for ($i = 0; $i < 3; $i++) {
            $this->post(route('login.store'), [
                'accepted_tos' => '1',
                'accepted_tc' => '1',
                'email' => $user->email,
                'password' => 'password-yang-salah',
            ])->assertSessionHasErrorsIn('email');
        }

        $this->assertTrue($user->fresh()->isLocked());

        // Lewati masa kunci 3 menit sekaligus jendela rate limiter login.
        $this->travel(4)->minutes();

        $response = null;

        for ($i = 0; $i < 3; $i++) {
            $response = $this->post(route('login.store'), [
                'accepted_tos' => '1',
                'accepted_tc' => '1',
                'email' => $user->email,
                'password' => 'password-yang-salah',
            ]);
        }

        $response->assertSessionHasErrorsIn('email');

        $user->refresh();

        $this->assertTrue($user->isBlocked());
        $this->assertSame(2, $user->lockout_count);
        $this->assertNotNull($user->blocked_at);
        $this->assertStringContainsString(
            'Admin atau Super Admin',
            session('errors')->first('email')
        );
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

        $this->loginWithOtp($user);

        $this->assertAuthenticatedAs($user);
    }
}
