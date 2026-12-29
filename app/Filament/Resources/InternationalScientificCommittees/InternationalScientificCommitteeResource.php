<?php

namespace App\Filament\Resources\InternationalScientificCommittees;

use App\Filament\Resources\InternationalScientificCommittees\Pages\CreateInternationalScientificCommittee;
use App\Filament\Resources\InternationalScientificCommittees\Pages\EditInternationalScientificCommittee;
use App\Filament\Resources\InternationalScientificCommittees\Pages\ListInternationalScientificCommittees;
use App\Filament\Resources\InternationalScientificCommittees\Schemas\InternationalScientificCommitteeForm;
use App\Filament\Resources\InternationalScientificCommittees\Tables\InternationalScientificCommitteesTable;
use App\Models\InternationalScientificCommittee;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class InternationalScientificCommitteeResource extends Resource
{
    protected static ?string $model = InternationalScientificCommittee::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return InternationalScientificCommitteeForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return InternationalScientificCommitteesTable::configure($table);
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
            'index' => ListInternationalScientificCommittees::route('/'),
            'create' => CreateInternationalScientificCommittee::route('/create'),
            'edit' => EditInternationalScientificCommittee::route('/{record}/edit'),
        ];
    }
}
