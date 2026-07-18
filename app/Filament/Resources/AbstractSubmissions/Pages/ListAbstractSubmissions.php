<?php

namespace App\Filament\Resources\AbstractSubmissions\Pages;

use App\Filament\Resources\AbstractSubmissions\AbstractSubmissionResource;
use Filament\Resources\Pages\ListRecords;

class ListAbstractSubmissions extends ListRecords
{
    protected static string $resource = AbstractSubmissionResource::class;
}
