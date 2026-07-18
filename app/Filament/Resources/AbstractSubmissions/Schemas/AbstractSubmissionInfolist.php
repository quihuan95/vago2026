<?php

namespace App\Filament\Resources\AbstractSubmissions\Schemas;

use App\Support\AbstractSubmissionLabels;
use App\Support\StorageUrl;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class AbstractSubmissionInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextEntry::make('abstract_id'),
            TextEntry::make('specialty')->formatStateUsing(fn ($state) => AbstractSubmissionLabels::specialty((string) $state)),
            TextEntry::make('title'),
            TextEntry::make('authors'),
            TextEntry::make('email'),
            TextEntry::make('submission_type')->formatStateUsing(fn ($state) => AbstractSubmissionLabels::submissionType((string) $state)),
            TextEntry::make('presentation_type')->formatStateUsing(fn ($state) => AbstractSubmissionLabels::presentationType((string) $state)),
            TextEntry::make('file_path')
                ->url(fn ($state) => StorageUrl::url($state), true)
                ->placeholder('—'),
            TextEntry::make('email_status'),
        ]);
    }
}
