<?php

namespace App\Filament\Resources\Registrations\Schemas;

use App\Support\Countries;
use App\Support\RegistrationLabels;
use App\Support\StorageUrl;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class RegistrationInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextEntry::make('delegate_id'),
            TextEntry::make('category')->formatStateUsing(fn ($state) => RegistrationLabels::category((string) $state)),
            TextEntry::make('full_name'),
            TextEntry::make('email'),
            TextEntry::make('country')->formatStateUsing(fn ($state) => Countries::label((string) $state)),
            TextEntry::make('payment_status')->badge()->formatStateUsing(fn ($state) => RegistrationLabels::paymentStatus(is_object($state) ? $state->value : (string) $state)),
            TextEntry::make('amount_usd'),
            TextEntry::make('identity_path')
                ->label('Identity')
                ->url(fn ($state) => StorageUrl::url($state), true)
                ->placeholder('—'),
            TextEntry::make('payment_proof_path')
                ->label('Payment proof')
                ->url(fn ($state) => StorageUrl::url($state), true)
                ->placeholder('—'),
            TextEntry::make('email_status'),
            TextEntry::make('paid_at')->dateTime(),
        ]);
    }
}
