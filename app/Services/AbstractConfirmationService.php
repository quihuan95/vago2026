<?php

namespace App\Services;

use App\Mail\AbstractSubmissionConfirmationMail;
use App\Models\AbstractSubmission;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class AbstractConfirmationService
{
    public function send(AbstractSubmission $submission): MailSendResult
    {
        if (config('mail.default') === 'log') {
            return MailSendResult::fail('MAIL_MAILER is set to log; email was not sent.');
        }

        try {
            Mail::to($submission->email)->send(new AbstractSubmissionConfirmationMail($submission));

            $submission->forceFill([
                'email_status' => 'sent',
                'email_sent_at' => now(),
            ])->save();

            return MailSendResult::ok();
        } catch (Throwable $e) {
            Log::error('Abstract confirmation mail failed', [
                'abstract_id' => $submission->abstract_id,
                'error' => $e->getMessage(),
            ]);

            $submission->forceFill([
                'email_status' => 'failed',
            ])->save();

            return MailSendResult::fail($e->getMessage());
        }
    }
}
