<x-mail::message>
# VAGO 2026 — Xác nhận đăng ký

Kính gửi **{{ $registration->academic_title }} {{ $registration->full_name }}**,

Cảm ơn bạn đã đăng ký tham dự VAGO 2026.

<x-mail::panel>
**Chi tiết đăng ký**
<x-mail-info-rows :rows="[
    ['label' => 'Mã đại biểu', 'value' => $registration->delegate_id],
    ['label' => 'Email', 'value' => $registration->email],
    ['label' => 'Quốc gia', 'value' => $registration->country],
    ['label' => 'Đơn vị', 'value' => $registration->institution],
    ['label' => 'Phí (VND)', 'value' => \App\Support\ConferenceFeeCalculator::formatAmount((float) $registration->amount_usd)],
    ['label' => 'Thanh toán', 'value' => $registration->payment_method],
]" />
</x-mail::panel>

@if ($registration->payment_method === 'wire_transfer')
Vui lòng hoàn tất chuyển khoản theo thông tin ngân hàng hội nghị và giữ minh chứng thanh toán.
@endif

Trân trọng,<br>
Ban thư ký {{ config('conference.name') }}
</x-mail::message>
