<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class LoginAlertMail extends Mailable
{
    public function __construct(
        public User $user,
        public string $confirmUrl,
        public string $rejectUrl,
        public string $loginTime,
        public string $ipAddress,
        public string $device
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Pemberitahuan Login Akun - ' . config('app.name')
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.login-alert'
        );
    }
}
