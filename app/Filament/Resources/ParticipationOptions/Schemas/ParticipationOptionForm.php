<?php

namespace App\Filament\Resources\ParticipationOptions\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ParticipationOptionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('option'),
                TextInput::make('generaltitle'),
                TextInput::make('language'),
                TextInput::make('submitype'),
                TextInput::make('notes'),
                TextInput::make('publication'),
                TextInput::make('fee'),
            ]);
    }
}
