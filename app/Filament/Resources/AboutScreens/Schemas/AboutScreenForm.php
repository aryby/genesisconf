<?php

namespace App\Filament\Resources\AboutScreens\Schemas;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class AboutScreenForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title'),
                RichEditor::make('content')
                    ->columnSpanFull(),
                TagsInput::make('objectives')
                    ->columnSpanFull(),
                RichEditor::make('who_should_attend')
                    ->columnSpanFull(),
                TextInput::make('about_the_host_title'),
                RichEditor::make('about_the_host_content')
                    ->columnSpanFull(),
            ]);
    }
}
