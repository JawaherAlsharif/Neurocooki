<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

// one simple email layout for every store notification
class NoticeMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $title,
        public array $lines,
        public ?string $buttonText = null,
        public ?string $buttonUrl = null,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: $this->title);
    }

    public function content(): Content
    {
        return new Content(view: 'emails.notice');
    }
}
