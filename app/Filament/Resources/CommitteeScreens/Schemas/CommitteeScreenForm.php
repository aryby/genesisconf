<?php

namespace App\Filament\Resources\CommitteeScreens\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class CommitteeScreenForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title'),
                Textarea::make('notes')
                    ->columnSpanFull(),
            ]);
    }
}
