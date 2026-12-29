<?php

namespace App\Filament\Resources\TrackTopics\Pages;

use App\Filament\Resources\TrackTopics\TrackTopicResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditTrackTopic extends EditRecord
{
    protected static string $resource = TrackTopicResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
