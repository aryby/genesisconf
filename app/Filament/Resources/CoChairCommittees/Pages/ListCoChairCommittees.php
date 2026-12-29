<?php

namespace App\Filament\Resources\CoChairCommittees\Pages;

use App\Filament\Resources\CoChairCommittees\CoChairCommitteeResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCoChairCommittees extends ListRecords
{
    protected static string $resource = CoChairCommitteeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
