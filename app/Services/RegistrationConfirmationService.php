<?php

namespace App\Services;

use App\Mail\RegistrationConfirmationMail;
use App\Models\Registration;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class RegistrationConfirmationService
{
    public function send(Registration $registration): MailSendResult
    {
        if (config('mail.default') === 'log') {
            return MailSendResult::fail('MAIL_MAILER is set to log; email was not sent.');
        }

        try {
            Mail::to($registration->email)->send(new RegistrationConfirmationMail($registration));

            $registration->forceFill([
                'email_status' => 'sent',
                'email_sent_at' => now(),
            ])->save();

            return MailSendResult::ok();
        } catch (Throwable $e) {
            Log::error('Registration confirmation mail failed', [
                'delegate_id' => $registration->delegate_id,
                'error' => $e->getMessage(),
            ]);

            $registration->forceFill([
                'email_status' => 'failed',
            ])->save();

            return MailSendResult::fail($e->getMessage());
        }
    }
}
