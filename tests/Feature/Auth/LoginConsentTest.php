<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class LoginConsentTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_has_consent_checkboxes_for_both_documents(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('name="accepted_tos"', false)
            ->assertSee('name="accepted_tc"', false)
            ->assertSee(route('legal.terms-of-service'))
            ->assertSee(route('legal.terms-and-conditions'));
    }

    public function test_login_without_consent_is_rejected(): void
    {
        $user = User::factory()->create();

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'password',
        ])->assertSessionHasErrors(['accepted_tos', 'accepted_tc']);

        $this->assertGuest();
    }

    public function test_login_with_only_one_consent_is_rejected(): void
    {
        $user = User::factory()->create();

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'password',
            'accepted_tos' => '1',
        ])->assertSessionHasErrors('accepted_tc');

        $this->assertGuest();
    }

    public function test_login_with_both_consents_succeeds_and_records_agreements(): void
    {
        $user = User::factory()->create();

        $this->loginWithOtp($user);

        $this->assertAuthenticatedAs($user);

        $this->assertSame(
            ['tc', 'tos'],
            $user->agreements()->pluck('document_type')->sort()->values()->all()
        );

        foreach ($user->agreements as $agreement) {
            $this->assertSame((string) config('legal.version'), $agreement->version);
            $this->assertNotNull(
                DB::table('user_agreements')->where('id', $agreement->id)->value('accepted_at')
            );
        }
    }

    public function test_repeated_login_does_not_duplicate_agreements(): void
    {
        $user = User::factory()->create();

        $credentials = [
            'email' => $user->email,
            'password' => 'password',
            'accepted_tos' => '1',
            'accepted_tc' => '1',
        ];

        $this->loginWithOtp($user);
        $this->post(route('logout'));

        $this->loginWithOtp($user);

        $this->assertSame(2, $user->agreements()->count());
    }
}
