<?php

namespace App\Filament\Resources\HonoraryCommittees;

use App\Filament\Resources\HonoraryCommittees\Pages\CreateHonoraryCommittee;
use App\Filament\Resources\HonoraryCommittees\Pages\EditHonoraryCommittee;
use App\Filament\Resources\HonoraryCommittees\Pages\ListHonoraryCommittees;
use App\Filament\Resources\HonoraryCommittees\Schemas\HonoraryCommitteeForm;
use App\Filament\Resources\HonoraryCommittees\Tables\HonoraryCommitteesTable;
use App\Models\HonoraryCommittee;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class HonoraryCommitteeResource extends Resource
{
    protected static ?string $model = HonoraryCommittee::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return HonoraryCommitteeForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return HonoraryCommitteesTable::configure($table);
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
            'index' => ListHonoraryCommittees::route('/'),
            'create' => CreateHonoraryCommittee::route('/create'),
            'edit' => EditHonoraryCommittee::route('/{record}/edit'),
        ];
    }
}
