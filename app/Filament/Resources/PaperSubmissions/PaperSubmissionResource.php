<?php

namespace App\Filament\Resources\PaperSubmissions;

use App\Filament\Resources\PaperSubmissions\Pages\CreatePaperSubmission;
use App\Filament\Resources\PaperSubmissions\Pages\EditPaperSubmission;
use App\Filament\Resources\PaperSubmissions\Pages\ListPaperSubmissions;
use App\Filament\Resources\PaperSubmissions\Schemas\PaperSubmissionForm;
use App\Filament\Resources\PaperSubmissions\Tables\PaperSubmissionsTable;
use App\Models\PaperSubmission;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PaperSubmissionResource extends Resource
{
    protected static ?string $model = PaperSubmission::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return PaperSubmissionForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PaperSubmissionsTable::configure($table);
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
            'index' => ListPaperSubmissions::route('/'),
            'create' => CreatePaperSubmission::route('/create'),
            'edit' => EditPaperSubmission::route('/{record}/edit'),
        ];
    }
}
