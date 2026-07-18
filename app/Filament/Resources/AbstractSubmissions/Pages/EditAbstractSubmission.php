<?php

namespace App\Filament\Resources\AbstractSubmissions\Pages;

use App\Filament\Resources\AbstractSubmissions\AbstractSubmissionResource;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditAbstractSubmission extends EditRecord
{
    protected static string $resource = AbstractSubmissionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
        ];
    }
}
