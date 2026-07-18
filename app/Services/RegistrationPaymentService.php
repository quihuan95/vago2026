<?php

namespace App\Services;

use App\Enums\PaymentStatus;
use App\Mail\RegistrationPaymentConfirmationMail;
use App\Models\Registration;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class RegistrationPaymentService
{
    public function __construct(
        protected ReceiptPdfService $receiptPdf,
    ) {}

    public function markAsPaid(Registration $registration, ?string $txnRef = null): MailSendResult
    {
        if ($registration->isPaid()) {
            return MailSendResult::ok('already_paid');
        }

        $registration->forceFill([
            'payment_status' => PaymentStatus::Paid,
            'paid_at' => now(),
            'txn_ref' => $txnRef ?: $registration->txn_ref,
        ])->save();

        $this->receiptPdf->generate($registration);

        return $this->sendPaymentConfirmation($registration);
    }

    public function sendPaymentConfirmation(Registration $registration): MailSendResult
    {
        if (config('mail.default') === 'log') {
            return MailSendResult::fail('MAIL_MAILER is set to log; email was not sent.');
        }

        try {
            Mail::to($registration->email)->send(new RegistrationPaymentConfirmationMail($registration));

            return MailSendResult::ok();
        } catch (Throwable $e) {
            Log::error('Payment confirmation mail failed', [
                'delegate_id' => $registration->delegate_id,
                'error' => $e->getMessage(),
            ]);

            return MailSendResult::fail($e->getMessage());
        }
    }
}
