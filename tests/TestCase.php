<?php

namespace Tests;

use App\Models\User;
use App\Notifications\Auth\LoginApprovalNotification;
use App\Notifications\Auth\LoginOtpNotification;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\Notification;
use Laravel\Fortify\Features;

abstract class TestCase extends BaseTestCase
{
    protected function skipUnlessFortifyHas(string $feature, ?string $message = null): void
    {
        if (! Features::enabled($feature)) {
            $this->markTestSkipped($message ?? "Fortify feature [{$feature}] is not enabled.");
        }
    }

    /**
     * Login lengkap: password -> konfirmasi email -> OTP.
     * Kode/tautan diambil dari notifikasi yang difake.
     *
     * @param  array<string, mixed>  $credentials
     */
    protected function loginWithOtp(User $user, array $credentials = []): void
    {
        Notification::fake();

        $this->post(route('login.store'), array_merge([
            'email' => $user->email,
            'password' => 'password',
            'accepted_tos' => '1',
            'accepted_tc' => '1',
        ], $credentials))->assertRedirect(route('login.approval.challenge'));

        $approveUrl = null;

        Notification::assertSentTo($user, LoginApprovalNotification::class, function (LoginApprovalNotification $notification) use (&$approveUrl) {
            $approveUrl = $notification->urls['approve'];

            return $approveUrl !== '';
        });

        $this->get($approveUrl)->assertRedirect(route('login.approval.approved'));

        $this->getJson(route('login.approval.status'))
            ->assertOk()
            ->assertJsonPath('status', 'otp_sent');

        $code = null;

        Notification::assertSentTo($user, LoginOtpNotification::class, function (LoginOtpNotification $notification) use (&$code) {
            $code = $notification->code;

            return true;
        });

        $this->post(route('login.otp.verify'), ['code' => $code])
            ->assertSessionHasNoErrors();
    }
}
