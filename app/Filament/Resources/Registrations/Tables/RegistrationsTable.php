<?php

namespace App\Filament\Resources\Registrations\Tables;

use App\Support\RegistrationLabels;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class RegistrationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('delegate_id')->searchable()->sortable(),
                TextColumn::make('full_name')->searchable(),
                TextColumn::make('email')->searchable(),
                TextColumn::make('category')->formatStateUsing(fn ($state) => RegistrationLabels::category((string) $state)),
                TextColumn::make('payment_status')
                    ->badge()
                    ->formatStateUsing(fn ($state) => RegistrationLabels::paymentStatus(is_object($state) ? $state->value : (string) $state)),
                TextColumn::make('amount_usd')->money('USD'),
                TextColumn::make('created_at')->dateTime()->sortable(),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ]);
    }
}
