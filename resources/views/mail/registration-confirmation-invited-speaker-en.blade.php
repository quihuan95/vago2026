<x-mail::message>
# VAGO 2026 — Invited Speaker Confirmation

Dear **{{ $registration->academic_title }} {{ $registration->full_name }}**,

Thank you for joining VAGO 2026 as an **Invited Speaker**. Your registration is complimentary.

<x-mail::panel>
**Registration details**
<x-mail-info-rows :rows="[
    ['label' => 'Delegate ID', 'value' => $registration->delegate_id],
    ['label' => 'Email', 'value' => $registration->email],
    ['label' => 'Country', 'value' => $registration->country],
    ['label' => 'Institution', 'value' => $registration->institution],
    ['label' => 'Category', 'value' => 'Invited Speaker'],
]" />
</x-mail::panel>

We look forward to welcoming you in Hanoi.

Thanks,<br>
{{ config('conference.name') }} Secretariat
</x-mail::message>
