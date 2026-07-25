<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class UndanganValidasiNotification extends Notification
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
        return (new MailMessage)
            ->subject('Undangan Validasi Berkas - IKM Batam')
            ->greeting('Halo, ' . $notifiable->username . '!')
            ->line('Kabar baik! Pengajuan online Anda telah diperiksa dan dinyatakan **Lolos Verifikasi Administrasi**.')
            ->line('Langkah selanjutnya, kami mengundang Anda untuk melakukan validasi dokumen fisik dan sampel produk langsung ke kantor.')
            ->line('**Waktu Kunjungan:**')
            ->line('Anda dapat datang pada hari kerja (Senin - Jumat) pukul 09:00 - 15:00 WIB.')
            ->line('**Lokasi:**')
            ->line('Kantor Disperindag Kota Batam.')
            ->line('**Dokumen yang Wajib Dibawa:**')
            ->line('- KTP Asli')
            ->line('- Dokumen NIB Asli')
            ->line('- Sampel produk yang diajukan')
            ->action('Lihat Detail Pengajuan', url('/pengajuan'))
            ->line('Terima kasih atas kerja sama Anda.');
    }
}