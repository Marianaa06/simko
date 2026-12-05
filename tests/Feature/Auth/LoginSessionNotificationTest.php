<?php

namespace Tests\Feature\Auth;

use App\Models\AuditLog;
use App\Models\LoginSession;
use App\Models\LoginSessionNotification;
use App\Models\User;
use App\Notifications\Auth\LoginFromNewDeviceNotification;
use App\Services\LoginSessionService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Session\ArraySessionHandler;
use Illuminate\Session\Store;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class LoginSessionNotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_successful_login_is_recorded_with_device_details(): void
    {
        $user = User::factory()->create();

        Notification::fake();

        $this->withHeaders([
            'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
        ])->withServerVariables([
            'REMOTE_ADDR' => '203.0.113.42',
        ])->loginWithOtp($user);

        $session = LoginSession::firstOrFail();

        $this->assertSame($user->id, $session->user_id);
        $this->assertSame('Google Chrome', $session->browser);
        $this->assertSame('Windows 10/11', $session->os);
        $this->assertSame('Desktop', $session->device);
        $this->assertSame('203.0.113.42', $session->ip_address);
        $this->assertStringContainsString('Chrome/120.0.0.0', (string) $session->user_agent);
        $this->assertSame('active', $session->status);
        $this->assertNotNull(
            DB::table('login_sessions')->where('id', $session->id)->value('logged_in_at')
        );
        $this->assertNotNull(
            DB::table('login_sessions')->where('id', $session->id)->value('session_id_hash')
        );
    }

    public function test_new_login_notifies_other_active_sessions_with_two_signed_links(): void
    {
        $user = User::factory()->create();

        Notification::fake();

        $first = $this->registerSession($user, str_repeat('a', 40));
        $this->registerSession($user, str_repeat('b', 40));

        $record = LoginSessionNotification::latest('id')->firstOrFail();
        $mail = $this->sentNotification($user);

        $this->assertSame('pending', $record->status);
        $this->assertSame([$first->session_id_hash], $record->recipient_session_hashes);
        $this->assertTrue($record->expires_at->isFuture());
        $this->assertNotSame($record->approve_token_hash, $record->deny_token_hash);
        $this->assertStringContainsString('signature=', $mail->urls['approve']);
        $this->assertStringContainsString('signature=', $mail->urls['deny']);
        $this->assertStringContainsString('decision=approve', $mail->urls['approve']);
        $this->assertStringContainsString('decision=deny', $mail->urls['deny']);
        $this->assertStringContainsString('expires=', $mail->urls['approve']);
        $this->assertSame(
            hash('sha256', $this->tokenFromUrl($mail->urls['approve'])),
            $record->approve_token_hash,
        );
        $this->assertSame(
            hash('sha256', $this->tokenFromUrl($mail->urls['deny'])),
            $record->deny_token_hash,
        );
    }

    public function test_polling_shows_notification_to_recipient_session_and_it_survives_email_expiry(): void
    {
        $user = User::factory()->create();

        Notification::fake();

        $this->registerSession($user, str_repeat('a', 40));
        $newSession = $this->registerSession($user, str_repeat('b', 40));
        $mail = $this->sentNotification($user);

        $this->useSession(str_repeat('a', 40), $user);

        $this->getJson(route('login-session.poll'))
            ->assertOk()
            ->assertJsonCount(1, 'notifications')
            ->assertJsonPath('notifications.0.id', LoginSessionNotification::firstOrFail()->id)
            ->assertJsonPath('notifications.0.ip', '203.0.113.10')
            ->assertJsonPath('notifications.0.email_expired', false);

        config(['security.idle_timeout' => 0]);
        $this->travel(11)->minutes();

        $this->getJson(route('login-session.poll'))
            ->assertOk()
            ->assertJsonCount(1, 'notifications')
            ->assertJsonPath('notifications.0.email_expired', true);

        $this->get($mail->urls['approve'])
            ->assertRedirect(route('login'))
            ->assertSessionHas('error');

        $this->assertSame('pending', LoginSessionNotification::firstOrFail()->status);

        $this->postJson(route('login-session.respond.in-app', LoginSessionNotification::firstOrFail()), [
            'decision' => 'approve',
        ])->assertOk()->assertJsonPath('status', 'approved');

        $this->assertSame('verified', $newSession->fresh()->status);
    }

    public function test_approved_login_is_marked_verified_and_link_is_one_time(): void
    {
        $user = User::factory()->create();

        Notification::fake();

        $this->registerSession($user, str_repeat('a', 40));
        $newSession = $this->registerSession($user, str_repeat('b', 40));
        $mail = $this->sentNotification($user);

        $this->get($mail->urls['approve'])
            ->assertRedirect(route('login'))
            ->assertSessionHas('status');

        $this->assertSame('verified', $newSession->fresh()->status);
        $this->assertNotNull($newSession->fresh()->verified_at);
        $this->assertSame('approved', LoginSessionNotification::firstOrFail()->status);

        $this->get($mail->urls['approve'])
            ->assertRedirect(route('login'))
            ->assertSessionHas('error');
    }

    public function test_denial_from_email_invalidates_new_session_and_ends_other_sessions(): void
    {
        $user = User::factory()->create();

        Notification::fake();

        $this->registerSession($user, str_repeat('a', 40));
        $this->registerSession($user, str_repeat('b', 40));
        $suspicious = $this->registerSession($user, str_repeat('c', 40));
        $mail = $this->sentNotification($user);

        $this->get($mail->urls['deny'])
            ->assertRedirect(route('login'))
            ->assertSessionHas('status');

        $this->assertSame('suspicious', $suspicious->fresh()->status);
        $this->assertNotNull($suspicious->fresh()->ended_at);
        $this->assertSame(0, LoginSession::whereIn('status', ['active', 'verified'])->count());
        $this->assertSame('denied', LoginSessionNotification::latest('id')->firstOrFail()->status);
        $this->assertTrue(AuditLog::where('action', 'SUSPICIOUS_LOGIN_DENIED')->exists());
    }

    public function test_denial_from_app_keeps_responder_and_ends_other_sessions(): void
    {
        $user = User::factory()->create();

        Notification::fake();

        $responder = $this->registerSession($user, str_repeat('a', 40));
        $other = $this->registerSession($user, str_repeat('b', 40));
        $suspicious = $this->registerSession($user, str_repeat('c', 40));
        $notification = LoginSessionNotification::latest('id')->firstOrFail();

        $this->useSession(str_repeat('a', 40), $user);

        $this->postJson(route('login-session.respond.in-app', $notification), [
            'decision' => 'deny',
        ])->assertOk()
            ->assertJsonPath('status', 'denied')
            ->assertJsonPath('message', 'Login baru ditolak. Sesi lain diakhiri; segera ubah password Anda.');

        $this->assertSame('active', $responder->fresh()->status);
        $this->assertSame('ended', $other->fresh()->status);
        $this->assertSame('suspicious', $suspicious->fresh()->status);
        $this->assertSame('denied', $notification->fresh()->status);
    }

    public function test_activity_login_page_lists_sessions_and_can_terminate_another_session(): void
    {
        $user = User::factory()->create();

        Notification::fake();

        $current = $this->registerSession($user, str_repeat('a', 40));
        $other = $this->registerSession($user, str_repeat('b', 40));

        $this->useSession(str_repeat('a', 40), $user);

        $this->get(route('activity-login.index'))
            ->assertOk()
            ->assertSee('Aktivitas Login')
            ->assertSee('Google Chrome')
            ->assertSee('203.0.113.10')
            ->assertSee('ubah password Anda');

        $this->post(route('activity-login.terminate', $other))
            ->assertRedirect(route('activity-login.index'))
            ->assertSessionHas('status');

        $this->assertSame('ended', $other->fresh()->status);
        $this->assertSame('active', $current->fresh()->status);
        $this->assertTrue(AuditLog::where('action', 'SESSION_TERMINATED')->exists());
    }

    public function test_user_cannot_terminate_the_current_session_from_activity_page(): void
    {
        $user = User::factory()->create();

        Notification::fake();

        $current = $this->registerSession($user, str_repeat('a', 40));

        $this->useSession(str_repeat('a', 40), $user);

        $this->from(route('activity-login.index'))
            ->post(route('activity-login.terminate', $current))
            ->assertRedirect(route('activity-login.index'))
            ->assertSessionHas('error');

        $this->assertSame('active', $current->fresh()->status);
    }

    public function test_system_admin_login_does_not_notify_other_sessions(): void
    {
        $user = User::factory()->systemAdmin()->create();

        Notification::fake();

        $this->registerSession($user, str_repeat('a', 40));

        $this->loginWithOtp($user);

        Notification::assertNotSentTo($user, LoginFromNewDeviceNotification::class);
    }

    public function test_registration_without_notify_skips_new_device_notification(): void
    {
        $user = User::factory()->systemAdmin()->create();

        Notification::fake();

        $this->registerSession($user, str_repeat('a', 40));
        $this->registerSession($user, str_repeat('b', 40), notify: false);

        Notification::assertNothingSent();
        $this->assertDatabaseCount('login_session_notifications', 0);
    }

    private function registerSession(User $user, string $rawSessionId, bool $notify = true): LoginSession
    {
        $request = Request::create('/', 'POST', [], [], [], [
            'REMOTE_ADDR' => '203.0.113.10',
            'HTTP_USER_AGENT' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
        ]);

        $store = new Store('simko_test', new ArraySessionHandler(30), $rawSessionId);
        $request->setLaravelSession($store);

        return app(LoginSessionService::class)->register($user, $request, $notify);
    }

    private function useSession(string $rawSessionId, User $user): void
    {
        $cookie = (string) config('session.cookie', 'laravel_session');

        // withCookie() already encrypts test cookies the way EncryptCookies expects.
        $this->app['session']->setId($rawSessionId);
        $this->withCookie($cookie, $rawSessionId);
        $this->withCredentials();
        $this->actingAs($user);
    }

    private function sentNotification(User $user): LoginFromNewDeviceNotification
    {
        $sent = null;

        Notification::assertSentTo(
            $user,
            LoginFromNewDeviceNotification::class,
            function (LoginFromNewDeviceNotification $notification) use (&$sent): bool {
                $sent = $notification;

                return true;
            },
        );

        $this->assertInstanceOf(LoginFromNewDeviceNotification::class, $sent);

        return $sent;
    }

    private function tokenFromUrl(string $url): string
    {
        $path = (string) parse_url($url, PHP_URL_PATH);
        preg_match('/\/login-sesi\/([^\/]+)\/respon/', $path, $matches);

        return (string) ($matches[1] ?? '');
    }
}
