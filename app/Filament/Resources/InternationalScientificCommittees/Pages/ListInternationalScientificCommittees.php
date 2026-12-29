<?php

namespace App\Filament\Resources\InternationalScientificCommittees\Pages;

use App\Filament\Resources\InternationalScientificCommittees\InternationalScientificCommitteeResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListInternationalScientificCommittees extends ListRecords
{
    protected static string $resource = InternationalScientificCommitteeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
