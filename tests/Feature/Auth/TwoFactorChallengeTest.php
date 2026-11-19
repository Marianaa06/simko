<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Fortify\Features;
use Tests\TestCase;

class TwoFactorChallengeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->skipUnlessFortifyHas(Features::twoFactorAuthentication());
    }

    public function test_totp_challenge_redirects_to_login_when_no_challenge_exists(): void
    {
        $this->get(route('login.totp.challenge'))
            ->assertRedirect(route('login'));
    }

    public function test_totp_challenge_can_be_rendered(): void
    {
        $user = User::factory()->withTwoFactor()->create();

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect(route('login.totp.challenge'));

        $this->get(route('login.totp.challenge'))
            ->assertOk()
            ->assertSee('Masukkan Kode Authenticator');
    }

    public function test_totp_setup_page_can_be_rendered(): void
    {
        $user = User::factory()->systemAdmin()->create();

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect(route('login.totp.setup'));

        $this->get(route('login.totp.setup'))
            ->assertOk()
            ->assertSee('Aktifkan Authenticator');
    }
}
