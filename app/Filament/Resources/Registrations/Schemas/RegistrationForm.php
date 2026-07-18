<?php

namespace App\Filament\Resources\Registrations\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class RegistrationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('delegate_id')->disabled(),
            Select::make('category')->options([
                'invited_speaker' => 'Invited Speaker',
                'independent_delegate' => 'Independent Delegate',
            ])->required(),
            TextInput::make('academic_title'),
            TextInput::make('full_name')->required(),
            TextInput::make('email')->email()->required(),
            TextInput::make('phone'),
            TextInput::make('country')->required(),
            TextInput::make('institution'),
            Select::make('professional_title')->options([
                'doctor' => 'Doctor',
                'student_trainee_nurse' => 'Student / Trainee / Nurse',
            ]),
            Select::make('payment_method')->options([
                'online' => 'Online',
                'wire_transfer' => 'Wire transfer',
                'complimentary' => 'Complimentary',
            ]),
            Select::make('payment_status')->options([
                'payment_required' => 'Payment required',
                'pending_verification' => 'Pending verification',
                'paid' => 'Paid',
                'failed' => 'Failed',
                'cancelled' => 'Cancelled',
                'expired' => 'Expired',
            ]),
            TextInput::make('amount_usd')->numeric(),
            TextInput::make('txn_ref'),
            TextInput::make('form_language')->maxLength(8),
        ]);
    }
}
