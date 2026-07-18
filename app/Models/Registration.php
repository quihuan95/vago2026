<?php

namespace App\Models;

use App\Enums\PaymentStatus;
use Illuminate\Database\Eloquent\Model;

class Registration extends Model
{
    protected $fillable = [
        'delegate_id',
        'category',
        'academic_title',
        'full_name',
        'email',
        'phone',
        'country',
        'institution',
        'professional_title',
        'form_language',
        'payment_method',
        'payment_status',
        'amount_usd',
        'identity_path',
        'payment_proof_path',
        'txn_ref',
        'email_status',
        'email_sent_at',
        'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'payment_status' => PaymentStatus::class,
            'amount_usd' => 'decimal:2',
            'email_sent_at' => 'datetime',
            'paid_at' => 'datetime',
        ];
    }

    public function isInvitedSpeaker(): bool
    {
        return $this->category === 'invited_speaker';
    }

    public function isPaid(): bool
    {
        return $this->payment_status === PaymentStatus::Paid;
    }
}
