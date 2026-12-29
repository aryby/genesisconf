<?php

namespace App\Filament\Resources\CallForPaperScreens\Schemas;

use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class CallForPaperScreenForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title'),
                RichEditor::make('content')
                    ->columnSpanFull(),
                Textarea::make('welcom_contributions')
                    ->columnSpanFull(),

                TagsInput::make('contributions')
                    ->columnSpanFull(),
                Textarea::make('notes_contributions')
                    ->columnSpanFull(),

                Toggle::make('is_publiched')
                    ->required(),
            ]);
    }
}
