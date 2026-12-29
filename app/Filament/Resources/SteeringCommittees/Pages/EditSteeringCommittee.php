<?php

namespace App\Filament\Resources\SteeringCommittees\Pages;

use App\Filament\Resources\SteeringCommittees\SteeringCommitteeResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditSteeringCommittee extends EditRecord
{
    protected static string $resource = SteeringCommitteeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
