<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class VerificationCodeMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public User $user, public string $code, public string $purpose = 'verify') {}

    public function envelope(): Envelope
    {
        $subject = $this->purpose === 'login' ? __('رمز الدخول لنيروكوكي') : __('رمز التحقق من نيروكوكي');

        return new Envelope(subject: $subject.': '.$this->code);
    }

    public function content(): Content
    {
        return new Content(view: 'emails.code');
    }
}
