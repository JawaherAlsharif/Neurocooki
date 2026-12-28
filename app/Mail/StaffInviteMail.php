<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class StaffInviteMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public User $user, public User $owner, public string $url) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'دعوة للانضمام لفريق نيروكوكي');
    }

    public function content(): Content
    {
        return new Content(view: 'emails.invite');
    }
}
