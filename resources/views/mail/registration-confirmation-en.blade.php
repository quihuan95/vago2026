<x-mail::message>
# VAGO 2026 — Registration Confirmation

Dear **{{ $registration->academic_title }} {{ $registration->full_name }}**,

Thank you for registering for VAGO 2026.

<x-mail::panel>
**Registration details**
<x-mail-info-rows :rows="[
    ['label' => 'Delegate ID', 'value' => $registration->delegate_id],
    ['label' => 'Email', 'value' => $registration->email],
    ['label' => 'Country', 'value' => $registration->country],
    ['label' => 'Institution', 'value' => $registration->institution],
    ['label' => 'Fee (VND)', 'value' => \App\Support\ConferenceFeeCalculator::formatAmount((float) $registration->amount_usd)],
    ['label' => 'Payment', 'value' => $registration->payment_method],
]" />
</x-mail::panel>

@if ($registration->payment_method === 'wire_transfer')
Please complete the wire transfer using the conference bank details and keep your payment proof.
@endif

Thanks,<br>
{{ config('conference.name') }} Secretariat
</x-mail::message>
