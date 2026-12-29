<?php

namespace App\Filament\Resources\OrganizingCommittees;

use App\Filament\Resources\OrganizingCommittees\Pages\CreateOrganizingCommittee;
use App\Filament\Resources\OrganizingCommittees\Pages\EditOrganizingCommittee;
use App\Filament\Resources\OrganizingCommittees\Pages\ListOrganizingCommittees;
use App\Filament\Resources\OrganizingCommittees\Schemas\OrganizingCommitteeForm;
use App\Filament\Resources\OrganizingCommittees\Tables\OrganizingCommitteesTable;
use App\Models\OrganizingCommittee;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class OrganizingCommitteeResource extends Resource
{
    protected static ?string $model = OrganizingCommittee::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return OrganizingCommitteeForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return OrganizingCommitteesTable::configure($table);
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
            'index' => ListOrganizingCommittees::route('/'),
            'create' => CreateOrganizingCommittee::route('/create'),
            'edit' => EditOrganizingCommittee::route('/{record}/edit'),
        ];
    }
}
