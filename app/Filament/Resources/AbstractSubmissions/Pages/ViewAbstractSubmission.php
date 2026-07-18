<?php

namespace App\Filament\Resources\AbstractSubmissions\Pages;

use App\Filament\Resources\AbstractSubmissions\AbstractSubmissionResource;
use App\Services\AbstractConfirmationService;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;

class ViewAbstractSubmission extends ViewRecord
{
    protected static string $resource = AbstractSubmissionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('resendMail')
                ->label('Resend confirmation')
                ->action(function (AbstractConfirmationService $service) {
                    $result = $service->send($this->record);
                    Notification::make()
                        ->title($result->success ? 'Email sent' : 'Email failed')
                        ->body($result->message)
                        ->{$result->success ? 'success' : 'danger'}()
                        ->send();
                }),
            EditAction::make(),
        ];
    }
}
