<?php

namespace App\Filament\Resources\CallForPaperScreens;

use App\Filament\Resources\CallForPaperScreens\Pages\CreateCallForPaperScreen;
use App\Filament\Resources\CallForPaperScreens\Pages\EditCallForPaperScreen;
use App\Filament\Resources\CallForPaperScreens\Pages\ListCallForPaperScreens;
use App\Filament\Resources\CallForPaperScreens\Schemas\CallForPaperScreenForm;
use App\Filament\Resources\CallForPaperScreens\Tables\CallForPaperScreensTable;
use App\Models\CallForPaperScreen;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class CallForPaperScreenResource extends Resource
{
    protected static ?string $model = CallForPaperScreen::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return CallForPaperScreenForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CallForPaperScreensTable::configure($table);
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
            'index' => ListCallForPaperScreens::route('/'),
            'create' => CreateCallForPaperScreen::route('/create'),
            'edit' => EditCallForPaperScreen::route('/{record}/edit'),
        ];
    }
}
