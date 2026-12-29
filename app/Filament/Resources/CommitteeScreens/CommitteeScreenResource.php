<?php

namespace App\Filament\Resources\CommitteeScreens;

use App\Filament\Resources\CommitteeScreens\Pages\CreateCommitteeScreen;
use App\Filament\Resources\CommitteeScreens\Pages\EditCommitteeScreen;
use App\Filament\Resources\CommitteeScreens\Pages\ListCommitteeScreens;
use App\Filament\Resources\CommitteeScreens\Schemas\CommitteeScreenForm;
use App\Filament\Resources\CommitteeScreens\Tables\CommitteeScreensTable;
use App\Models\CommitteeScreen;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class CommitteeScreenResource extends Resource
{
    protected static ?string $model = CommitteeScreen::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return CommitteeScreenForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CommitteeScreensTable::configure($table);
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
            'index' => ListCommitteeScreens::route('/'),
            'create' => CreateCommitteeScreen::route('/create'),
            'edit' => EditCommitteeScreen::route('/{record}/edit'),
        ];
    }
}
