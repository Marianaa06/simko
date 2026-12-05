<?php

namespace App\Notifications\Auth;

use App\Models\LoginApprovalChallenge;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class LoginApprovalNotification extends Notification
{
    use Queueable;

    /**
     * @param  array{approve: string, deny: string}  $urls
     */
    public function __construct(
        public readonly LoginApprovalChallenge $challenge,
        public readonly array $urls,
        public readonly int $expiresMinutes,
    ) {}

    /**
     * @param  User  $notifiable
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /** @param User $notifiable */
    public function toMail(object $notifiable): MailMessage
    {
        $appName = (string) config('app.name', 'SIMKO');

        return (new MailMessage)
            ->subject("Konfirmasi percobaan login {$appName}")
            ->markdown('emails.auth.login-approval', [
                'user' => $notifiable,
                'challenge' => $this->challenge,
                'urls' => $this->urls,
                'expiresMinutes' => $this->expiresMinutes,
            ]);
    }

    /**
     * @param  User  $notifiable
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'login_approval',
            'challenge_id' => $this->challenge->id,
        ];
    }
}
