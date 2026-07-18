<x-mail::message>
# VAGO 2026 — Payment Confirmation

Dear **{{ $registration->academic_title }} {{ $registration->full_name }}**,

We have received your payment for VAGO 2026.

<x-mail::panel>
**Payment details**
<x-mail-info-rows :rows="[
    ['label' => 'Delegate ID', 'value' => $registration->delegate_id],
    ['label' => 'Amount (VND)', 'value' => \App\Support\ConferenceFeeCalculator::formatAmount((float) $registration->amount_usd)],
    ['label' => 'Transaction', 'value' => $registration->txn_ref],
]" />
</x-mail::panel>

Thanks,<br>
{{ config('conference.name') }} Secretariat
</x-mail::message>
