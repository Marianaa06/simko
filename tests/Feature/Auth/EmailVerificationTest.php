<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class EmailVerificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_sends_verification_and_redirects_to_login(): void
    {
        Notification::fake();

        $response = $this->post(route('register.store'), [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'accepted_terms' => '1',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('status');

        $user = User::query()->where('email', 'test@example.com')->firstOrFail();
        $this->assertNull($user->email_verified_at);

        Notification::assertSentTo($user, VerifyEmail::class);
        $this->assertGuest();
    }

    public function test_verification_link_works_without_being_logged_in(): void
    {
        Notification::fake();

        $user = User::factory()->unverified()->create();

        $verificationUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(60),
            ['id' => $user->id, 'hash' => sha1($user->email)]
        );

        $response = $this->get($verificationUrl);

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('status', 'Email berhasil diverifikasi. Silakan login.');
        $this->assertNotNull($user->fresh()->email_verified_at);
    }

    public function test_unverified_user_can_login_after_verifying_email(): void
    {
        Notification::fake();

        $user = User::factory()->unverified()->create([
            'password' => 'password',
        ]);

        // Belum verifikasi: login ditolak dan verifikasi dikirim ulang.
        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'password',
            'accepted_tos' => '1',
            'accepted_tc' => '1',
        ])->assertSessionHasErrors('email');

        $this->assertNull($user->fresh()->email_verified_at);

        $verificationUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(60),
            ['id' => $user->id, 'hash' => sha1($user->email)]
        );

        $this->get($verificationUrl)->assertRedirect(route('login'));
        $this->assertNotNull($user->fresh()->email_verified_at);

        // Setelah verifikasi, login harus lanjut ke tahap approval (bukan ditolak unverified).
        $response = $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'password',
            'accepted_tos' => '1',
            'accepted_tc' => '1',
        ]);

        $response->assertRedirect(route('login.approval.challenge'));
        $response->assertSessionHasNoErrors();
    }

    public function test_invalid_verification_hash_is_rejected(): void
    {
        $user = User::factory()->unverified()->create();

        $verificationUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(60),
            ['id' => $user->id, 'hash' => sha1('wrong-email@example.com')]
        );

        $this->get($verificationUrl)->assertForbidden();
        $this->assertNull($user->fresh()->email_verified_at);
    }

    public function test_already_verified_user_gets_friendly_status(): void
    {
        $user = User::factory()->create(); // already verified by default

        $verificationUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(60),
            ['id' => $user->id, 'hash' => sha1($user->email)]
        );

        $response = $this->get($verificationUrl);

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('status', 'Email Anda sudah terverifikasi. Silakan login.');
    }
}
