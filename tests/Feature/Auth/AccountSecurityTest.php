<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PragmaRX\Google2FA\Google2FA;
use Tests\TestCase;

class AccountSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_account_security_page(): void
    {
        $this->get(route('security.index'))->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_view_account_security_page(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('security.index'))
            ->assertOk()
            ->assertSee('Autentikasi Dua Faktor');
    }

    public function test_system_admin_can_view_account_security_page(): void
    {
        $user = User::factory()->systemAdmin()->create();

        $this->actingAs($user)
            ->get(route('security.index'))
            ->assertOk()
            ->assertSee('Autentikasi Dua Faktor')
            ->assertSee('wajib');
    }

    public function test_regular_user_can_enable_and_confirm_two_factor(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('security.two-factor.enable'))
            ->assertRedirect(route('security.index'));

        $this->assertNotNull($user->fresh()->two_factor_secret);

        $secret = decrypt($user->fresh()->two_factor_secret);
        $code = app(Google2FA::class)->getCurrentOtp($secret);

        $this->actingAs($user)
            ->post(route('security.two-factor.confirm'), ['code' => $code])
            ->assertRedirect(route('security.index'));

        $this->assertNotNull($user->fresh()->two_factor_confirmed_at);
    }

    public function test_regular_user_can_disable_two_factor(): void
    {
        $user = User::factory()->withTwoFactor()->create();

        $this->actingAs($user)
            ->post(route('security.two-factor.disable'))
            ->assertRedirect(route('security.index'));

        $this->assertNull($user->fresh()->two_factor_secret);
        $this->assertNull($user->fresh()->two_factor_confirmed_at);
    }

    public function test_system_admin_cannot_disable_two_factor(): void
    {
        $user = User::factory()->systemAdmin()->withTwoFactor()->create();

        $this->actingAs($user)
            ->post(route('security.two-factor.disable'))
            ->assertRedirect(route('security.index'));

        $this->assertNotNull($user->fresh()->two_factor_secret);
        $this->assertNotNull($user->fresh()->two_factor_confirmed_at);
    }
}
