<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OtpMail extends Mailable
{
    use Queueable, SerializesModels;

    public $otpCode;

    // Menangkap angka OTP dari Controller
    public function __construct($otpCode)
    {
        $this->otpCode = $otpCode;
    }

    // Judul Email
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Kode Verifikasi SIMBA IKM Batam',
        );
    }

    // Mengarahkan ke file tampilan (desain) email
    public function content(): Content
    {
        return new Content(
            view: 'emails.otp', 
        );
    }
}