<?php

namespace App\Notifications\Auth;

use App\Models\LoginSession;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class LoginFromNewDeviceNotification extends Notification
{
    use Queueable;

    /**
     * @param  array{approve: string, deny: string}  $urls
     */
    public function __construct(
        public readonly LoginSession $loginSession,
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
        $device = trim(implode(' · ', array_filter([
            $this->loginSession->device,
            $this->loginSession->browser,
            $this->loginSession->os,
        ], static fn ($value) => is_string($value) && $value !== '')));

        return (new MailMessage)
            ->subject("Login baru terdeteksi di akun {$appName} Anda")
            ->greeting("Halo {$notifiable->name},")
            ->line("Kami mencatat login baru ke akun {$appName} Anda pada {$this->loginSession->logged_in_at->format('d M Y, H:i')} WITA.")
            ->line('Detail sesi baru:')
            ->line("- Perangkat: {$device}")
            ->line("- Alamat IP: {$this->loginSession->ip_address}")
            ->line('Jika ini Anda sendiri, konfirmasi session ini. Jika tidak, tolak segera—sesi baru dan sesi lain akan diakhiri.')
            ->action('Ya, ini saya', $this->urls['approve'])
            ->action('Bukan saya', $this->urls['deny'])
            ->line("Setiap tautan hanya dapat digunakan sekali dan kedaluwarsa dalam {$this->expiresMinutes} menit.")
            ->line('Jika Anda memilih "Bukan saya", segera ubah password Anda setelah masuk kembali.')
            ->line('Notifikasi di dalam aplikasi tetap tersimpan meskipun tautan email sudah kedaluwarsa.');
    }

    /**
     * @param  User  $notifiable
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'login_from_new_device',
            'login_session_id' => $this->loginSession->id,
        ];
    }
}
