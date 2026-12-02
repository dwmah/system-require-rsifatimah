<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ApplicantPasswordResetOtpNotification extends Notification
{
    use Queueable;

    public function __construct(public readonly string $otp) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Kode OTP Pemulihan Password')
            ->greeting('Halo '.$notifiable->name)
            ->line('Gunakan kode OTP berikut untuk memulihkan password akun pelamar Anda:')
            ->line('**'.$this->otp.'**')
            ->line('Kode ini berlaku selama 5 menit dan hanya dapat digunakan sekali.')
            ->line('Jika Anda tidak meminta pemulihan password, abaikan email ini.');
    }
}
