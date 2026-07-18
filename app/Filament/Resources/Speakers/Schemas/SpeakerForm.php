<?php

namespace App\Filament\Resources\Speakers\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class SpeakerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->required(),
            TextInput::make('title'),
            TextInput::make('affiliation'),
            Textarea::make('bio_en')->columnSpanFull(),
            Textarea::make('bio_vi')->columnSpanFull(),
            TextInput::make('photo_path'),
            TextInput::make('sort_order')->numeric()->default(0),
            Toggle::make('is_published')->default(false),
        ]);
    }
}
