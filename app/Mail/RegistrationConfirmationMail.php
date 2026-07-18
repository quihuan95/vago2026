<?php

namespace App\Mail;

use App\Models\Registration;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class RegistrationConfirmationMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Registration $registration) {}

    public function envelope(): Envelope
    {
        $title = trim(($this->registration->academic_title ? $this->registration->academic_title.' ' : '').$this->registration->full_name);

        return new Envelope(
            subject: 'VAGO 2026 – Registration Confirmation – '.$title,
        );
    }

    public function content(): Content
    {
        $lang = $this->registration->form_language === 'vi' ? 'vi' : 'en';
        $view = $this->registration->isInvitedSpeaker()
            ? "mail.registration-confirmation-invited-speaker-{$lang}"
            : "mail.registration-confirmation-{$lang}";

        return new Content(markdown: $view);
    }
}
