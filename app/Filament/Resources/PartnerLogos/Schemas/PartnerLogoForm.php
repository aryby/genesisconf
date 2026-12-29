<?php

namespace App\Filament\Resources\PartnerLogos\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class PartnerLogoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                            ->required()
                            ->maxLength(255),
                        FileUpload::make('image')
                            ->label('Logo image')
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                            ->disk('public')
                            ->directory('partner-logos')
                            ->visibility('public')
                            ->maxSize(5120)
                            ->helperText('Upload a JPG, PNG, or WebP logo up to 5 MB. Existing site logos can be replaced here.')
                            ->columnSpanFull(),
                        TextInput::make('url')
                            ->label('Website link')
                            ->url()
                            ->maxLength(255)
                            ->nullable()
                            ->columnSpanFull(),
                        TextInput::make('sort_order')
                            ->label('Display order')
                            ->numeric()
                            ->integer()
                            ->minValue(0)
                            ->default(0)
                            ->required(),
                        Toggle::make('is_active')
                            ->label('Visible on website')
                            ->default(true),
            ]);
    }
}
