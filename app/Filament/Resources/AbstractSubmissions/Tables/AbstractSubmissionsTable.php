<?php

namespace App\Filament\Resources\AbstractSubmissions\Tables;

use App\Support\AbstractSubmissionLabels;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class AbstractSubmissionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('abstract_id')->searchable()->sortable(),
                TextColumn::make('title')->limit(40)->searchable(),
                TextColumn::make('specialty')->formatStateUsing(fn ($state) => AbstractSubmissionLabels::specialty((string) $state)),
                TextColumn::make('email')->searchable(),
                TextColumn::make('submission_type')->formatStateUsing(fn ($state) => AbstractSubmissionLabels::submissionType((string) $state)),
                TextColumn::make('created_at')->dateTime()->sortable(),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ]);
    }
}
