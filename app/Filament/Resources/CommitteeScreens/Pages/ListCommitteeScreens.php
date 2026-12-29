<?php

namespace App\Filament\Resources\CommitteeScreens\Pages;

use App\Filament\Resources\CommitteeScreens\CommitteeScreenResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCommitteeScreens extends ListRecords
{
    protected static string $resource = CommitteeScreenResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
