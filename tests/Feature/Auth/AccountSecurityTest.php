<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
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
            ->assertSee('Autentikasi Dua Faktor')
            ->assertSee('kode OTP')
            ->assertSee($user->email);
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

    public function test_legacy_two_factor_setup_routes_are_removed(): void
    {
        $this->assertFalse(Route::has('security.two-factor.enable'));
        $this->assertFalse(Route::has('security.two-factor.confirm'));
        $this->assertFalse(Route::has('security.two-factor.disable'));
    }
}
