<?php

namespace App\Filament\Resources\HonoraryCommittees\Pages;

use App\Filament\Resources\HonoraryCommittees\HonoraryCommitteeResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListHonoraryCommittees extends ListRecords
{
    protected static string $resource = HonoraryCommitteeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
