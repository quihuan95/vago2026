<?php

namespace App\Filament\Resources\Registrations\Pages;

use App\Filament\Resources\Registrations\RegistrationResource;
use App\Services\RegistrationConfirmationService;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;

class ViewRegistration extends ViewRecord
{
    protected static string $resource = RegistrationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('resendMail')
                ->label('Resend confirmation')
                ->action(function (RegistrationConfirmationService $service) {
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
