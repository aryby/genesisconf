<?php

namespace App\Filament\Resources\CoChairCommittees\Pages;

use App\Filament\Resources\CoChairCommittees\CoChairCommitteeResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditCoChairCommittee extends EditRecord
{
    protected static string $resource = CoChairCommitteeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
