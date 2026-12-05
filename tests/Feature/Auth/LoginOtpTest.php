<?php

namespace Tests\Feature\Auth;

use App\Models\OtpCode;
use App\Models\User;
use App\Notifications\Auth\LoginApprovalNotification;
use App\Notifications\Auth\LoginOtpNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class LoginOtpTest extends TestCase
{
    use RefreshDatabase;

    public function test_challenge_redirects_to_login_when_there_is_no_active_code(): void
    {
        $this->get(route('login.otp.challenge'))
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');
    }

    public function test_approval_page_can_be_rendered_after_password_login(): void
    {
        $user = User::factory()->create();

        Notification::fake();

        $this->post(route('login.store'), [
            'accepted_tos' => '1',
            'accepted_tc' => '1',
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect(route('login.approval.challenge'));

        $this->get(route('login.approval.challenge'))
            ->assertOk()
            ->assertSee('Konfirmasi Email Anda')
            ->assertSee($user->email)
            ->assertSee('Ya, ini saya')
            ->assertSee('Bukan saya');
    }

    public function test_otp_page_can_be_rendered_after_email_approval(): void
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

        $this->get(route('login.otp.challenge'))
            ->assertOk()
            ->assertSee('Masukkan Kode OTP')
            ->assertSee($user->email)
            ->assertSee(route('login.otp.resend'))
            ->assertSee('Kirim ulang kode');
    }

    public function test_approval_email_contains_approve_and_deny_buttons(): void
    {
        $user = User::factory()->create();

        Notification::fake();

        $this->post(route('login.store'), [
            'accepted_tos' => '1',
            'accepted_tc' => '1',
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect(route('login.approval.challenge'));

        Notification::assertSentTo($user, LoginApprovalNotification::class, function (LoginApprovalNotification $notification) use ($user): bool {
            $html = (string) $notification->toMail($user)->render();

            $this->assertStringContainsString('Ya, ini saya', $html);
            $this->assertStringContainsString('Bukan saya', $html);
            $this->assertStringContainsString('login-konfirmasi', $html);

            return true;
        });
    }

    public function test_login_approved_page_signals_login_tab_and_tries_to_close_itself(): void
    {
        $this->get(route('login.approval.approved'))
            ->assertOk()
            ->assertSee('Konfirmasi Berhasil')
            ->assertSee('simko-login-approval')
            ->assertSee('window.close()', false);
    }

    public function test_clicking_approve_sends_otp_immediately_and_login_tab_reaches_otp(): void
    {
        $user = User::factory()->create();

        Notification::fake();

        $this->post(route('login.store'), [
            'accepted_tos' => '1',
            'accepted_tc' => '1',
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect(route('login.approval.challenge'));

        $approveUrl = $this->approvalUrl($user, 'approve');
        $this->get($approveUrl)->assertRedirect(route('login.approval.approved'));

        // OTP harus sudah terkirim tepat saat tombol "Ya, ini saya" ditekan,
        // tanpa menunggu polling dari tab login.
        Notification::assertSentTo($user, LoginOtpNotification::class);
        $this->assertDatabaseCount('otp_codes', 1);

        // Tab email tidak boleh mengadopsi OTP; alur login tetap di tab asal.
        $this->assertNull(session('login.otp_id'));
        $this->get(route('login.otp.challenge'))
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        // Tab login yang menunggu mengadopsi OTP yang sama, bukan membuat
        // kode baru yang akan menghanguskan kode di email.
        $this->getJson(route('login.approval.status'))
            ->assertOk()
            ->assertJsonPath('status', 'otp_sent');

        $this->getJson(route('login.approval.status'))
            ->assertOk()
            ->assertJsonPath('status', 'otp_sent');

        // Setelah adopsi, tab login dapat membuka halaman OTP.
        $this->get(route('login.otp.challenge'))
            ->assertOk()
            ->assertSee('Masukkan Kode OTP');

        $this->assertDatabaseCount('otp_codes', 1);
    }

    public function test_otp_is_not_sent_before_email_approval(): void
    {
        $user = User::factory()->create();

        Notification::fake();

        $this->post(route('login.store'), [
            'accepted_tos' => '1',
            'accepted_tc' => '1',
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect(route('login.approval.challenge'));

        Notification::assertSentTo($user, LoginApprovalNotification::class);
        Notification::assertNotSentTo($user, LoginOtpNotification::class);
        $this->assertDatabaseCount('otp_codes', 0);
    }

    public function test_otp_is_stored_only_as_hash_after_approval(): void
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

        $code = null;

        Notification::assertSentTo($user, LoginOtpNotification::class, function (LoginOtpNotification $notification) use (&$code) {
            $code = $notification->code;

            return true;
        });

        $raw = OtpCode::latest('id')->first();

        $this->assertStringNotContainsString((string) $code, (string) $raw->otp_hash);
        $this->assertTrue(Hash::check((string) $code, $raw->otp_hash));
        $this->assertSame($raw->id, session('login.otp_id'));
        $this->assertNull(session('login.otp_token'));
    }

    public function test_cancel_invalidates_the_code(): void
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

        $this->post(route('login.otp.cancel'))
            ->assertRedirect(route('login'))
            ->assertSessionHas('status');

        $this->assertGuest();
        $this->assertNotNull(OtpCode::latest('id')->first()->consumed_at);
    }

    public function test_denied_email_approval_blocks_account_and_does_not_send_otp(): void
    {
        $user = User::factory()->create();

        Notification::fake();

        $this->post(route('login.store'), [
            'accepted_tos' => '1',
            'accepted_tc' => '1',
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect(route('login.approval.challenge'));

        $denyUrl = $this->approvalUrl($user, 'deny');
        $this->get($denyUrl)->assertRedirect(route('login'));

        Notification::assertNotSentTo($user, LoginOtpNotification::class);
        $this->assertDatabaseCount('otp_codes', 0);
        $this->assertTrue($user->fresh()->is_blocked);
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
}
