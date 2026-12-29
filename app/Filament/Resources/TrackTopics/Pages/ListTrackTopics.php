<?php

namespace App\Filament\Resources\TrackTopics\Pages;

use App\Filament\Resources\TrackTopics\TrackTopicResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTrackTopics extends ListRecords
{
    protected static string $resource = TrackTopicResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
