<?php

namespace App\Console\Commands;

use App\Mail\RegistrationConfirmationMail;
use App\Models\Registration;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class ConferenceMailTestCommand extends Command
{
    protected $signature = 'conference:mail-test {email : Recipient email address}';

    protected $description = 'Send a sample VAGO 2026 registration confirmation mail';

    public function handle(): int
    {
        $email = (string) $this->argument('email');

        $registration = new Registration([
            'delegate_id' => 'VAGO26-DEL-0000',
            'category' => 'independent_delegate',
            'academic_title' => 'Dr',
            'full_name' => 'Test Delegate',
            'email' => $email,
            'phone' => '+84 000 000 000',
            'country' => 'VN',
            'institution' => 'VAGO',
            'professional_title' => 'doctor',
            'form_language' => 'en',
            'payment_method' => 'online',
            'payment_status' => 'payment_required',
            'amount_usd' => 100,
        ]);

        Mail::to($email)->send(new RegistrationConfirmationMail($registration));

        $this->info("Test mail queued/sent to {$email} via ".config('mail.default'));

        return self::SUCCESS;
    }
}
