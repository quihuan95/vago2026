<x-mail::message>
# VAGO 2026 — Xác nhận nộp abstract

Kính gửi quý tác giả,

Cảm ơn bạn đã nộp abstract cho VAGO 2026.

<x-mail::panel>
**Chi tiết bài nộp**
<x-mail-info-rows :rows="[
    ['label' => 'Mã abstract', 'value' => $submission->abstract_id],
    ['label' => 'Tiêu đề', 'value' => $submission->title],
    ['label' => 'Chuyên ngành', 'value' => $submission->specialty],
    ['label' => 'Email', 'value' => $submission->email],
]" />
</x-mail::panel>

Trân trọng,<br>
Ban thư ký {{ config('conference.name') }}
</x-mail::message>
