<?php

namespace Tests\Feature\Auth;

use App\Models\OtpCode;
use App\Models\User;
use App\Notifications\Auth\LoginApprovalNotification;
use App\Notifications\Auth\LoginOtpNotification;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_screen_can_be_rendered(): void
    {
        $this->get(route('login'))->assertOk();
    }

    public function test_correct_password_redirects_regular_user_to_login_approval(): void
    {
        Notification::fake();

        $user = User::factory()->create();

        $this->post(route('login.store'), [
            'accepted_tos' => '1',
            'accepted_tc' => '1',
            'email' => $user->email,
            'password' => 'password',
        ])->assertSessionHasNoErrors()
            ->assertRedirect(route('login.approval.challenge'));

        $this->assertGuest();

        Notification::assertSentTo($user, LoginApprovalNotification::class);
        Notification::assertNotSentTo($user, LoginOtpNotification::class);
    }

    public function test_system_admin_and_super_admin_require_approval_and_otp(): void
    {
        Notification::fake();

        foreach ([User::factory()->systemAdmin()->create(), User::factory()->superAdmin()->create()] as $user) {
            $this->post(route('login.store'), [
                'accepted_tos' => '1',
                'accepted_tc' => '1',
                'email' => $user->email,
                'password' => 'password',
            ])->assertSessionHasNoErrors()
                ->assertRedirect(route('login.approval.challenge'));

            $this->assertGuest();

            Notification::assertSentTo($user, LoginApprovalNotification::class);
            Notification::assertNotSentTo($user, LoginOtpNotification::class);
        }
    }

    public function test_correct_otp_completes_login(): void
    {
        $user = User::factory()->create();

        Notification::fake();

        $this->post(route('login.store'), [
            'accepted_tos' => '1',
            'accepted_tc' => '1',
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect(route('login.approval.challenge'));

        $this->approvePendingLogin($user);

        $this->post(route('login.otp.verify'), ['code' => $this->otpCodeFor($user)])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('organizations.index'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_system_admin_completes_login_after_otp(): void
    {
        $user = User::factory()->systemAdmin()->create();

        Notification::fake();

        $this->post(route('login.store'), [
            'accepted_tos' => '1',
            'accepted_tc' => '1',
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect(route('login.approval.challenge'));

        $this->approvePendingLogin($user);

        $this->post(route('login.otp.verify'), ['code' => $this->otpCodeFor($user)])
            ->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_wrong_otp_is_rejected_and_counted(): void
    {
        $user = User::factory()->create();

        Notification::fake();

        $this->post(route('login.store'), [
            'accepted_tos' => '1',
            'accepted_tc' => '1',
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect(route('login.approval.challenge'));

        $this->approvePendingLogin($user);

        $wrongCode = $this->otpCodeFor($user) === '999999' ? '000000' : '999999';

        $this->post(route('login.otp.verify'), ['code' => $wrongCode])
            ->assertSessionHasErrors('code');

        $this->assertSame(1, OtpCode::latest('id')->first()->attempts);
        $this->assertGuest();
    }

    public function test_otp_is_invalidated_after_max_attempts(): void
    {
        $user = User::factory()->create();

        Notification::fake();

        $this->post(route('login.store'), [
            'accepted_tos' => '1',
            'accepted_tc' => '1',
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect(route('login.approval.challenge'));

        $this->approvePendingLogin($user);

        $code = $this->otpCodeFor($user);
        $wrongCode = $code === '999999' ? '000000' : '999999';

        $response = null;
        for ($i = 0; $i < 5; $i++) {
            $response = $this->post(route('login.otp.verify'), ['code' => $wrongCode]);
        }

        $response->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
        $this->assertNotNull(OtpCode::latest('id')->first()->consumed_at);

        $this->post(route('login.otp.verify'), ['code' => $code])
            ->assertRedirect(route('login'));
    }

    public function test_otp_expires_after_configured_minutes(): void
    {
        $user = User::factory()->create();

        Notification::fake();

        $this->post(route('login.store'), [
            'accepted_tos' => '1',
            'accepted_tc' => '1',
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect(route('login.approval.challenge'));

        $this->approvePendingLogin($user);

        $code = $this->otpCodeFor($user);

        $this->travel(config('security.otp_expires_minutes') + 1)->minutes();

        $this->post(route('login.otp.verify'), ['code' => $code])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_resend_issues_new_code_and_invalidates_the_old_one(): void
    {
        $user = User::factory()->create();

        Notification::fake();

        $credentials = [
            'accepted_tos' => '1',
            'accepted_tc' => '1',
            'email' => $user->email,
            'password' => 'password',
        ];

        $this->post(route('login.store'), $credentials)
            ->assertRedirect(route('login.approval.challenge'));

        $this->approvePendingLogin($user);

        $oldCode = $this->otpCodeFor($user);

        $this->travel(61)->seconds();

        $this->post(route('login.otp.resend'))
            ->assertRedirect(route('login.otp.challenge'))
            ->assertSessionHas('status');

        $newCode = $this->otpCodeFor($user);

        $this->assertNotSame($oldCode, $newCode);

        $this->post(route('login.otp.verify'), ['code' => $oldCode])
            ->assertSessionHasErrors('code');

        $this->assertGuest();

        $this->post(route('login.otp.verify'), ['code' => $newCode])
            ->assertRedirect(route('organizations.index'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_resend_is_rate_limited(): void
    {
        $user = User::factory()->create();

        Notification::fake();

        $this->post(route('login.store'), [
            'accepted_tos' => '1',
            'accepted_tc' => '1',
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect(route('login.approval.challenge'));

        $this->approvePendingLogin($user);

        config(['security.otp_resend_cooldown_seconds' => 0]);

        for ($i = 0; $i < 5; $i++) {
            $this->post(route('login.otp.resend'))->assertRedirect(route('login.otp.challenge'));
        }

        $this->post(route('login.otp.resend'))->assertStatus(429);
    }

    public function test_unverified_email_cannot_receive_otp(): void
    {
        $user = User::factory()->unverified()->create();

        Notification::fake();

        $this->post(route('login.store'), [
            'accepted_tos' => '1',
            'accepted_tc' => '1',
            'email' => $user->email,
            'password' => 'password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
        Notification::assertSentTo($user, VerifyEmail::class);
        Notification::assertNotSentTo($user, LoginApprovalNotification::class);
        $this->assertDatabaseCount('otp_codes', 0);
    }

    public function test_legacy_two_factor_feature_and_routes_are_disabled(): void
    {
        $this->assertFalse(Features::enabled(Features::twoFactorAuthentication()));
        $this->assertFalse(Route::has('login.totp.challenge'));
        $this->assertFalse(Route::has('security.two-factor.enable'));
    }

    public function test_users_can_not_authenticate_with_invalid_password(): void
    {
        $user = User::factory()->create();

        $this->post(route('login.store'), [
            'accepted_tos' => '1',
            'accepted_tc' => '1',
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

    private function approvePendingLogin(User $user): void
    {
        $approveUrl = $this->approvalUrl($user, 'approve');
        $this->get($approveUrl)->assertRedirect(route('login.approval.approved'));

        $this->getJson(route('login.approval.status'))
            ->assertOk()
            ->assertJsonPath('status', 'otp_sent');
    }

    private function approvalUrl(User $user, string $decision): string
    {
        $url = null;

        Notification::assertSentTo($user, LoginApprovalNotification::class, function (LoginApprovalNotification $notification) use (&$url, $decision) {
            $url = $notification->urls[$decision] ?? null;

            return is_string($url) && $url !== '';
        });

        return (string) $url;
    }

    private function otpCodeFor(User $user): string
    {
        $code = null;

        Notification::assertSentTo($user, LoginOtpNotification::class, function (LoginOtpNotification $notification) use (&$code) {
            $code = $notification->code;

            return true;
        });

        return (string) $code;
    }
}
