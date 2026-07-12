<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class StaffCredentialsMail extends Mailable
{
    use Queueable, SerializesModels;

    public array $credentials;

    public function __construct(array $credentials)
    {
        $this->credentials = $credentials;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your Login Credentials',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.staff-credentials',
        );
    }
}
