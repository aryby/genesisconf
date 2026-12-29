<?php

namespace App\Filament\Resources\HonoraryCommittees\Pages;

use App\Filament\Resources\HonoraryCommittees\HonoraryCommitteeResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditHonoraryCommittee extends EditRecord
{
    protected static string $resource = HonoraryCommitteeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
