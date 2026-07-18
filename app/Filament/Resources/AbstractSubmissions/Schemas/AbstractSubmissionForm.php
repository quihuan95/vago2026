<?php

namespace App\Filament\Resources\AbstractSubmissions\Schemas;

use App\Support\SpecialtyTracks;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class AbstractSubmissionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('abstract_id')->disabled(),
            Select::make('specialty')->options(fn () => SpecialtyTracks::forSelect('en'))->required(),
            TextInput::make('track_other'),
            TextInput::make('title')->required()->columnSpanFull(),
            Textarea::make('authors')->required()->columnSpanFull(),
            TextInput::make('email')->email()->required(),
            TextInput::make('phone'),
            TextInput::make('country')->required(),
            TextInput::make('institution'),
            Select::make('submission_type')->options([
                'free_paper' => 'Free Paper',
                'case_report' => 'Case Report',
                'poster' => 'Poster',
            ]),
            Select::make('presentation_type')->options([
                'oral' => 'Oral',
                'poster' => 'Poster',
                'either' => 'Either',
            ]),
            TextInput::make('file_path'),
            TextInput::make('form_language')->maxLength(8),
        ]);
    }
}
