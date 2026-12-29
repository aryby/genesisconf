<?php

namespace App\Filament\Resources\SteeringCommittees;

use App\Filament\Resources\SteeringCommittees\Pages\CreateSteeringCommittee;
use App\Filament\Resources\SteeringCommittees\Pages\EditSteeringCommittee;
use App\Filament\Resources\SteeringCommittees\Pages\ListSteeringCommittees;
use App\Filament\Resources\SteeringCommittees\Schemas\SteeringCommitteeForm;
use App\Filament\Resources\SteeringCommittees\Tables\SteeringCommitteesTable;
use App\Models\SteeringCommittee;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class SteeringCommitteeResource extends Resource
{
    protected static ?string $model = SteeringCommittee::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return SteeringCommitteeForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SteeringCommitteesTable::configure($table);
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
            'index' => ListSteeringCommittees::route('/'),
            'create' => CreateSteeringCommittee::route('/create'),
            'edit' => EditSteeringCommittee::route('/{record}/edit'),
        ];
    }
}
