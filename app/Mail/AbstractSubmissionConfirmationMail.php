<?php

namespace App\Mail;

use App\Models\AbstractSubmission;
use App\Models\Setting;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AbstractSubmissionConfirmationMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public AbstractSubmission $submission) {}

    public function envelope(): Envelope
    {
        $reply = Setting::getValue('secretariat_email', config('conference.mail.secretariat_fallback'));

        return new Envelope(
            subject: 'VAGO 2026 – Abstract Submission – '.$this->submission->abstract_id,
            replyTo: [new Address((string) $reply)],
        );
    }

    public function content(): Content
    {
        $lang = $this->submission->form_language === 'vi' ? 'vi' : 'en';

        return new Content(markdown: "mail.abstract-submission-confirmation-{$lang}");
    }
}
