<?php

namespace App\Notifications\Auth;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class LoginOtpNotification extends Notification
{
    use Queueable;

    public function __construct(
        /** Kode OTP hanya ada di memori untuk dikirim, tidak pernah disimpan plaintext. */
        public readonly string $code,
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
            ->subject("Kode verifikasi login {$appName}")
            ->greeting("Halo {$notifiable->name},")
            ->line("Kami menerima percobaan login ke akun {$appName} Anda.")
            ->line('Gunakan kode OTP berikut untuk menyelesaikan proses login:')
            ->line("**{$this->code}**")
            ->line("Kode ini berlaku selama {$this->expiresMinutes} menit dan hanya dapat digunakan sekali.")
            ->line('Jangan bagikan kode ini kepada siapa pun. SIMKO tidak pernah meminta kode OTP melalui telepon atau pesan teks.')
            ->line('Jika Anda tidak melakukan login ini, abaikan email ini dan segera ubah password Anda.');
    }

    /**
     * @param  User  $notifiable
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'login_otp',
        ];
    }
}
