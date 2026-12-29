<?php

namespace App\Filament\Resources\OrganizingCommittees\Pages;

use App\Filament\Resources\OrganizingCommittees\OrganizingCommitteeResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListOrganizingCommittees extends ListRecords
{
    protected static string $resource = OrganizingCommitteeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
