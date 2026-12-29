<?php

namespace App\Filament\Resources\SteeringCommittees\Pages;

use App\Filament\Resources\SteeringCommittees\SteeringCommitteeResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListSteeringCommittees extends ListRecords
{
    protected static string $resource = SteeringCommitteeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
