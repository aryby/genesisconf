<?php

namespace App\Filament\Resources\TrackTopics;

use App\Filament\Resources\TrackTopics\Pages\CreateTrackTopic;
use App\Filament\Resources\TrackTopics\Pages\EditTrackTopic;
use App\Filament\Resources\TrackTopics\Pages\ListTrackTopics;
use App\Filament\Resources\TrackTopics\Schemas\TrackTopicForm;
use App\Filament\Resources\TrackTopics\Tables\TrackTopicsTable;
use App\Models\TrackTopic;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class TrackTopicResource extends Resource
{
    protected static ?string $model = TrackTopic::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return TrackTopicForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TrackTopicsTable::configure($table);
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
            'index' => ListTrackTopics::route('/'),
            'create' => CreateTrackTopic::route('/create'),
            'edit' => EditTrackTopic::route('/{record}/edit'),
        ];
    }
}
