<?php

namespace App\Filament\Resources\CommitteeScreens\Pages;

use App\Filament\Resources\CommitteeScreens\CommitteeScreenResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditCommitteeScreen extends EditRecord
{
    protected static string $resource = CommitteeScreenResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
