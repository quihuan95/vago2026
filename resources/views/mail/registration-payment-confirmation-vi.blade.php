<x-mail::message>
# VAGO 2026 — Xác nhận thanh toán

Kính gửi **{{ $registration->academic_title }} {{ $registration->full_name }}**,

Chúng tôi đã nhận được thanh toán của bạn cho VAGO 2026.

<x-mail::panel>
**Chi tiết thanh toán**
<x-mail-info-rows :rows="[
    ['label' => 'Mã đại biểu', 'value' => $registration->delegate_id],
    ['label' => 'Số tiền (VND)', 'value' => \App\Support\ConferenceFeeCalculator::formatAmount((float) $registration->amount_usd)],
    ['label' => 'Mã giao dịch', 'value' => $registration->txn_ref],
]" />
</x-mail::panel>

Trân trọng,<br>
Ban thư ký {{ config('conference.name') }}
</x-mail::message>
