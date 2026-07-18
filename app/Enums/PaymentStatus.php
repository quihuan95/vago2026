<?php

namespace App\Enums;

enum PaymentStatus: string
{
    case PaymentRequired = 'payment_required';
    case PendingVerification = 'pending_verification';
    case Paid = 'paid';
    case Failed = 'failed';
    case Cancelled = 'cancelled';
    case Expired = 'expired';

    public function label(?string $locale = null): string
    {
        return \App\Support\RegistrationLabels::paymentStatus($this->value, $locale);
    }
}
