<?php

namespace App\Livewire;

use App\Enums\PaymentStatus;
use App\Livewire\Concerns\PersistsWizardStateInSession;
use App\Models\Registration;
use App\Services\DelegateIdGenerator;
use App\Services\OnePayService;
use App\Services\RegistrationConfirmationService;
use App\Support\ConferenceFeeCalculator;
use App\Support\Countries;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithFileUploads;

class RegistrationForm extends Component
{
    use PersistsWizardStateInSession;
    use WithFileUploads;

    public int $step = 1;

    public string $category = '';

    public string $academic_title = '';

    public string $full_name = '';

    public string $email = '';

    public string $phone = '';

    public string $country = '';

    public string $institution = '';

    public string $professional_title = '';

    public string $payment_method = '';

    public mixed $identity = null;

    public ?string $identity_path = null;

    public mixed $payment_proof = null;

    public ?string $payment_proof_path = null;

    public bool $submitted = false;

    public ?string $delegate_id = null;

    public float $amount_usd = 0;

    public function mount(): void
    {
        $this->mountPersistsWizardStateInSession();

        if (app()->isLocal() && request()->filled('preview')) {
            $this->step = (int) request('preview', 1);
            if ($this->step >= 8) {
                $this->submitted = true;
                $this->delegate_id = 'VAGO26-DEL-PREVIEW';
            }
        }
    }

    protected function wizardSessionKey(): string
    {
        return 'wizard.registration';
    }

    protected function wizardPersistableProperties(): array
    {
        return [
            'step', 'category', 'academic_title', 'full_name', 'email', 'phone',
            'country', 'institution', 'professional_title', 'payment_method',
            'identity_path', 'payment_proof_path', 'amount_usd',
        ];
    }

    public function rulesForStep(int $step): array
    {
        return match ($step) {
            1 => ['category' => ['required', 'in:invited_speaker,independent_delegate']],
            2 => [
                'academic_title' => ['required', 'string', 'max:50'],
                'full_name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'email', 'max:255'],
                'phone' => ['required', 'string', 'max:50'],
                'country' => ['required', 'string', 'max:16'],
                'institution' => ['required', 'string', 'max:255'],
            ],
            3 => [
                'professional_title' => ['required', 'in:member,non_member'],
                'identity' => [$this->identity_path ? 'nullable' : 'required', 'file', 'max:5120'],
            ],
            4 => $this->category === 'invited_speaker'
                ? []
                : ['payment_method' => ['required', 'in:wire_transfer']],
            5 => $this->payment_method === 'wire_transfer'
                ? ['payment_proof' => [$this->payment_proof_path ? 'nullable' : 'required', 'file', 'max:5120']]
                : [],
            default => [],
        };
    }

    public function nextStep(): void
    {
        $this->validate($this->rulesForStep($this->step));

        if ($this->step === 3 && $this->identity) {
            $this->identity_path = $this->identity->store('identities', 'public');
            $this->identity = null;
        }

        if ($this->step === 5 && $this->payment_proof) {
            $this->payment_proof_path = $this->payment_proof->store('payment-proofs', 'public');
            $this->payment_proof = null;
        }

        $this->amount_usd = $this->category === 'invited_speaker'
            ? 0.0
            : ConferenceFeeCalculator::amountUsd($this->country, $this->professional_title);

        if ($this->category === 'invited_speaker' && $this->step === 3) {
            $this->payment_method = 'complimentary';
            $this->step = 6;
            $this->persistWizardState();

            return;
        }

        if ($this->step === 3) {
            $this->payment_method = 'wire_transfer';
        }

        $this->step++;
        $this->persistWizardState();
    }

    public function previousStep(): void
    {
        if ($this->category === 'invited_speaker' && $this->step === 6) {
            $this->step = 3;
            $this->persistWizardState();

            return;
        }

        if ($this->payment_method === 'online' && $this->step === 6) {
            $this->step = 4;
            $this->persistWizardState();

            return;
        }

        $this->step = max(1, $this->step - 1);
        $this->persistWizardState();
    }

    public function submit(
        DelegateIdGenerator $ids,
        RegistrationConfirmationService $mail,
        OnePayService $onePay,
    ): void {
        $this->validate($this->rulesForStep(min($this->step, 5)));

        $formLanguage = Countries::isVietnam($this->country) ? 'vi' : 'en';
        $isInvited = $this->category === 'invited_speaker';
        $amount = $isInvited ? 0.0 : ConferenceFeeCalculator::amountUsd($this->country, $this->professional_title);

        $registration = DB::transaction(function () use ($ids, $formLanguage, $isInvited, $amount) {
            $status = match (true) {
                $isInvited => PaymentStatus::Paid,
                $this->payment_method === 'wire_transfer' => PaymentStatus::PendingVerification,
                default => PaymentStatus::PaymentRequired,
            };

            return Registration::query()->create([
                'delegate_id' => $ids->generate(),
                'category' => $this->category,
                'academic_title' => $this->academic_title,
                'full_name' => $this->full_name,
                'email' => $this->email,
                'phone' => $this->phone,
                'country' => $this->country,
                'institution' => $this->institution,
                'professional_title' => $this->professional_title,
                'form_language' => $formLanguage,
                'payment_method' => $isInvited ? 'complimentary' : $this->payment_method,
                'payment_status' => $status,
                'amount_usd' => $amount,
                'identity_path' => $this->identity_path,
                'payment_proof_path' => $this->payment_proof_path,
                'paid_at' => $isInvited ? now() : null,
            ]);
        });

        $mail->send($registration);

        $this->delegate_id = $registration->delegate_id;
        $this->amount_usd = (float) $registration->amount_usd;
        $this->clearWizardState();

        if (! $isInvited && $this->payment_method === 'online') {
            $this->redirect($onePay->createPaymentLink($registration), navigate: false);

            return;
        }

        $this->submitted = true;
        $this->step = 8;
    }

    public function stepLabelKey(): string
    {
        return match ($this->step) {
            1 => 'step_category',
            2 => 'step_profile',
            3 => 'step_professional',
            4 => 'step_payment',
            5 => 'step_proof',
            default => 'step_review',
        };
    }

    public function render()
    {
        return view('livewire.registration-form', [
            'countries' => Countries::forSelect(),
            'feePreview' => $this->category === 'invited_speaker'
                ? 0
                : ConferenceFeeCalculator::amountUsd($this->country ?: 'VN', $this->professional_title ?: 'non_member'),
        ]);
    }
}
