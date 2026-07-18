<x-mail::message>
# VAGO 2026 — Xác nhận diễn giả mời

Kính gửi **{{ $registration->academic_title }} {{ $registration->full_name }}**,

Cảm ơn bạn đã tham dự VAGO 2026 với tư cách **Diễn giả mời**. Đăng ký của bạn được miễn phí.

<x-mail::panel>
**Chi tiết đăng ký**
<x-mail-info-rows :rows="[
    ['label' => 'Mã đại biểu', 'value' => $registration->delegate_id],
    ['label' => 'Email', 'value' => $registration->email],
    ['label' => 'Quốc gia', 'value' => $registration->country],
    ['label' => 'Đơn vị', 'value' => $registration->institution],
    ['label' => 'Danh mục', 'value' => 'Diễn giả mời'],
]" />
</x-mail::panel>

Chúng tôi rất mong được đón tiếp bạn tại Hà Nội.

Trân trọng,<br>
Ban thư ký {{ config('conference.name') }}
</x-mail::message>
