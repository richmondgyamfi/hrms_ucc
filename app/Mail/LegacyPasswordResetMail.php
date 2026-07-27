<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * The password-reset link, sent to a staff member's email. Carries the raw token; it is never
 * stored, so this message is the only place it exists.
 */
class LegacyPasswordResetMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $name,
        public string $resetUrl,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Reset your UCC HR password');
    }

    public function content(): Content
    {
        return new Content(view: 'emails.legacy-password-reset');
    }
}
