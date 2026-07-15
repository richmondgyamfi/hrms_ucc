<?php

namespace App\Mail;

use App\Models\PromotionAssessor;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PromotionAssessorInvitation extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public PromotionAssessor $assessor) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Promotion Assessor Invitation',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.promotion-assessor',
            with: [
                'assessorName' => $this->assessor->name,
                'reviewUrl' => route('promotion.assessment', $this->assessor->token),
            ],
        );
    }
}
