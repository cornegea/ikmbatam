<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\DB;

class SendOTPVerification extends Notification
{
    use Queueable;

    public function __construct()
    {
        //
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        // 1. Membuat 6 angka acak
        $otp = rand(100000, 999999);

        // 2. Simpan atau Update kode ke tabel email_otps
        DB::table('email_otps')->updateOrInsert(
            ['email' => $notifiable->email],
            [
                'otp' => $otp,
                'expires_at' => now()->addMinutes(15), // Berlaku 15 menit
                'created_at' => now()
            ]
        );

        // 3. Tampilan Email yang akan muncul di Mailtrap
        return (new MailMessage)
            ->subject('Kode Verifikasi Email IKM Batam')
            ->greeting('Halo, ' . $notifiable->username)
            ->line('Terima kasih telah mendaftar. Gunakan kode di bawah ini untuk memverifikasi akun Anda:')
            ->line($otp) // Menampilkan angka OTP
            ->line('Kode ini hanya berlaku selama 15 menit.')
            ->line('Jika Anda tidak merasa mendaftar, abaikan email ini.');
    }
}