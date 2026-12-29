<?php

namespace App\Filament\Resources\CoChairCommittees;

use App\Filament\Resources\CoChairCommittees\Pages\CreateCoChairCommittee;
use App\Filament\Resources\CoChairCommittees\Pages\EditCoChairCommittee;
use App\Filament\Resources\CoChairCommittees\Pages\ListCoChairCommittees;
use App\Filament\Resources\CoChairCommittees\Schemas\CoChairCommitteeForm;
use App\Filament\Resources\CoChairCommittees\Tables\CoChairCommitteesTable;
use App\Models\CoChairCommittee;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class CoChairCommitteeResource extends Resource
{
    protected static ?string $model = CoChairCommittee::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return CoChairCommitteeForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CoChairCommitteesTable::configure($table);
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
            'index' => ListCoChairCommittees::route('/'),
            'create' => CreateCoChairCommittee::route('/create'),
            'edit' => EditCoChairCommittee::route('/{record}/edit'),
        ];
    }
}
