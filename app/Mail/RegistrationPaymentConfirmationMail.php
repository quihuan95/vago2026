<?php

namespace App\Mail;

use App\Models\Registration;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class RegistrationPaymentConfirmationMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Registration $registration) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'VAGO 2026 – Payment Confirmation – '.$this->registration->delegate_id,
        );
    }

    public function content(): Content
    {
        $lang = $this->registration->form_language === 'vi' ? 'vi' : 'en';

        return new Content(markdown: "mail.registration-payment-confirmation-{$lang}");
    }
}
