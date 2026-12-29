<?php

namespace App\Filament\Resources\AboutScreens;

use App\Filament\Resources\AboutScreens\Pages\CreateAboutScreen;
use App\Filament\Resources\AboutScreens\Pages\EditAboutScreen;
use App\Filament\Resources\AboutScreens\Pages\ListAboutScreens;
use App\Filament\Resources\AboutScreens\Schemas\AboutScreenForm;
use App\Filament\Resources\AboutScreens\Tables\AboutScreensTable;
use App\Models\AboutScreen;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class AboutScreenResource extends Resource
{
    protected static ?string $model = AboutScreen::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return AboutScreenForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AboutScreensTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAboutScreens::route('/'),
            'create' => CreateAboutScreen::route('/create'),
            'edit' => EditAboutScreen::route('/{record}/edit'),
        ];
    }
}
