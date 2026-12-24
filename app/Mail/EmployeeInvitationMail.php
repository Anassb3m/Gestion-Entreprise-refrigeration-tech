<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class EmployeeInvitationMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $employeeName,
        public string $organizationName,
        public string $username,
        public string $acceptanceUrl,
        public string $expiresAt
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Activez votre accès à '.$this->organizationName);
    }

    public function content(): Content
    {
        return new Content(view: 'emails.employee-invitation');
    }
}
