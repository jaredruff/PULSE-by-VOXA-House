<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class ActionPlanMail extends Mailable
{
    public function __construct(
        private string $pdfPath,
        private string $businessName
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your Personalised Social Media Action Plan — VOXA House'
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'Template::emails.action_plan',
            with: [
                'businessName' => $this->businessName,
            ]
        );
    }

    public function attachments(): array
    {
        return [
            Attachment::fromPath($this->pdfPath)
                ->as('VOXA-House-Social-Media-Action-Plan.pdf')
                ->withMime('application/pdf'),
        ];
    }
}
