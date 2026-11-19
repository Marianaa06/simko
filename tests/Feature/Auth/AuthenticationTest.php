<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PragmaRX\Google2FA\Google2FA;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_screen_can_be_rendered(): void
    {
        $this->get(route('login'))->assertOk();
    }

    public function test_regular_users_without_two_factor_can_login_directly(): void
    {
        $user = User::factory()->create();

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'password',
        ])->assertSessionHasNoErrors()
            ->assertRedirect(route('organizations.index'));

        $this->assertAuthenticatedAs($user);
        $this->assertNull($user->fresh()->two_factor_secret);
    }

    public function test_system_admins_without_two_factor_are_redirected_to_totp_setup(): void
    {
        $user = User::factory()->systemAdmin()->create();

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'password',
        ])->assertSessionHasNoErrors()
            ->assertRedirect(route('login.totp.setup'));

        $this->assertGuest();
        $this->assertNotNull($user->fresh()->two_factor_secret);
    }

    public function test_system_admins_can_complete_login_after_totp_setup(): void
    {
        $user = User::factory()->systemAdmin()->create();

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect(route('login.totp.setup'));

        $secret = decrypt($user->fresh()->two_factor_secret);
        $code = app(Google2FA::class)->getCurrentOtp($secret);

        $this->post(route('login.totp.setup.confirm'), [
            'code' => $code,
        ])->assertSessionHasNoErrors()
            ->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($user);
        $this->assertNotNull($user->fresh()->two_factor_confirmed_at);
    }

    public function test_users_with_confirmed_two_factor_are_redirected_to_totp_challenge(): void
    {
        [$user] = $this->userWithTotp();

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'password',
        ])->assertSessionHasNoErrors()
            ->assertRedirect(route('login.totp.challenge'));

        $this->assertGuest();
    }

    public function test_users_can_complete_login_with_totp_code(): void
    {
        [$user, $secret] = $this->userWithTotp();

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect(route('login.totp.challenge'));

        $code = app(Google2FA::class)->getCurrentOtp($secret);

        $this->post(route('login.totp.verify'), [
            'code' => $code,
        ])->assertSessionHasNoErrors()
            ->assertRedirect(route('organizations.index'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_users_can_complete_login_with_recovery_code(): void
    {
        [$user] = $this->userWithTotp(['recovery-code-1']);

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect(route('login.totp.challenge'));

        $this->post(route('login.totp.verify'), [
            'recovery_code' => 'recovery-code-1',
        ])->assertSessionHasNoErrors()
            ->assertRedirect(route('organizations.index'));

        $this->assertAuthenticatedAs($user);
        $this->assertNotContains('recovery-code-1', $user->fresh()->recoveryCodes());
    }

    public function test_wrong_totp_code_is_rejected(): void
    {
        [$user] = $this->userWithTotp();

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect(route('login.totp.challenge'));

        $this->post(route('login.totp.verify'), [
            'code' => '000000',
        ])->assertSessionHasErrorsIn('code');

        $this->assertGuest();
    }

    public function test_users_can_not_authenticate_with_invalid_password(): void
    {
        $user = User::factory()->create();

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'wrong-password',
        ])->assertSessionHasErrorsIn('email');

        $this->assertGuest();
    }

    public function test_users_can_logout(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('logout'))
            ->assertRedirect(route('home'));

        $this->assertGuest();
    }

    protected function userWithTotp(array $recoveryCodes = ['recovery-code-1']): array
    {
        $secret = app(Google2FA::class)->generateSecretKey();

        $user = User::factory()->create([
            'two_factor_secret' => encrypt($secret),
            'two_factor_recovery_codes' => encrypt(json_encode($recoveryCodes)),
            'two_factor_confirmed_at' => now(),
        ]);

        return [$user, $secret];
    }
}
