<?php

namespace App\Filament\Resources\HeaderSettings\Schemas;

use Filament\Schemas\Schema;
//use Filament\Forms\Components\RichEditor;
//use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;

class HeaderSettingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                // Add your form components here
                FileUpload::make('logo')
                            ->label('Logo image')
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                            ->disk('public')
                            ->directory('logo')
                            ->visibility('public')
                            ->maxSize(5120)
                            ->helperText('Upload a JPG, PNG, or WebP logo up to 5 MB. Existing site logos can be replaced here.')
                            ->columnSpanFull(),
                TextInput::make('title')
                            ->label('Header Title')
                            ->maxLength(255)
                            ->columnSpanFull(),
                Textarea::make('details')
                            ->label('Header Details')
                            ->maxLength(65535)
                            ->columnSpanFull(),
            ]);
    }
}
