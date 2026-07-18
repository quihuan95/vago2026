<x-mail::message>
# VAGO 2026 — Abstract Submission Confirmation

Dear author,

Thank you for submitting your abstract to VAGO 2026.

<x-mail::panel>
**Submission details**
<x-mail-info-rows :rows="[
    ['label' => 'Abstract ID', 'value' => $submission->abstract_id],
    ['label' => 'Title', 'value' => $submission->title],
    ['label' => 'Specialty', 'value' => $submission->specialty],
    ['label' => 'Email', 'value' => $submission->email],
]" />
</x-mail::panel>

Thanks,<br>
{{ config('conference.name') }} Secretariat
</x-mail::message>
