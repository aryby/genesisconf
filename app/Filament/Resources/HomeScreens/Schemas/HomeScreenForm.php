<?php

namespace App\Filament\Resources\HomeScreens\Schemas;

use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class HomeScreenForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('hero_title')
                    ->required()
                    ->maxLength(255),
                TextInput::make('slug')
                    ->required()
                    ->alphaDash()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true),
                TagsInput::make('highlights')
                    ->columnSpanFull(),
                RichEditor::make('welcome_text')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('date_place')
                    ->required()
                    ->maxLength(255),
                Textarea::make('subtitle')
                    ->rows(3)
                    ->maxLength(500)
                    ->columnSpanFull(),
            ]);
    }
}
