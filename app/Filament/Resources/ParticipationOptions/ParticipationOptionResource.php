<?php

namespace App\Filament\Resources\ParticipationOptions;

use App\Filament\Resources\ParticipationOptions\Pages\CreateParticipationOption;
use App\Filament\Resources\ParticipationOptions\Pages\EditParticipationOption;
use App\Filament\Resources\ParticipationOptions\Pages\ListParticipationOptions;
use App\Filament\Resources\ParticipationOptions\Schemas\ParticipationOptionForm;
use App\Filament\Resources\ParticipationOptions\Tables\ParticipationOptionsTable;
use App\Models\ParticipationOption;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ParticipationOptionResource extends Resource
{
    protected static ?string $model = ParticipationOption::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return ParticipationOptionForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ParticipationOptionsTable::configure($table);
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
            'index' => ListParticipationOptions::route('/'),
            'create' => CreateParticipationOption::route('/create'),
            'edit' => EditParticipationOption::route('/{record}/edit'),
        ];
    }
}
