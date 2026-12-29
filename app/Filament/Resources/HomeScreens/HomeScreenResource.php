<?php

namespace App\Filament\Resources\HomeScreens;

use App\Filament\Resources\HomeScreens\Pages\CreateHomeScreen;
use App\Filament\Resources\HomeScreens\Pages\EditHomeScreen;
use App\Filament\Resources\HomeScreens\Pages\ListHomeScreens;
use App\Filament\Resources\HomeScreens\Schemas\HomeScreenForm;
use App\Filament\Resources\HomeScreens\Tables\HomeScreensTable;
use App\Models\HomeScreen;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class HomeScreenResource extends Resource
{
    protected static ?string $model = HomeScreen::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return HomeScreenForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return HomeScreensTable::configure($table);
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
            'index' => ListHomeScreens::route('/'),
            'create' => CreateHomeScreen::route('/create'),
            'edit' => EditHomeScreen::route('/{record}/edit'),
        ];
    }
}
