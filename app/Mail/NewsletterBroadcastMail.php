<?php

namespace App\Mail;

use App\Models\NewsletterSubscriber;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Headers;
use Illuminate\Queue\SerializesModels;

class NewsletterBroadcastMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public NewsletterSubscriber $subscriber,
        public string $subjectText,
        public string $contentHtml,
        public ?string $sectorName = null,
        public string $broadcastType = 'announcement'
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->subjectText,
        );
    }

    public function headers(): Headers
    {
        if (empty($this->subscriber->unsubscribe_token) || $this->subscriber->unsubscribe_token === 'preview-token') {
            return new Headers();
        }

        $unsubUrl = route('newsletter.unsubscribe', ['token' => $this->subscriber->unsubscribe_token]);

        return new Headers(
            text: [
                'List-Unsubscribe' => "<{$unsubUrl}>",
                'List-Unsubscribe-Post' => 'List-Unsubscribe=One-Click',
            ],
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.newsletter-broadcast',
        );
    }
}