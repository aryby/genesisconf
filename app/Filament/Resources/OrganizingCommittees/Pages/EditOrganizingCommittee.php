<?php

namespace App\Filament\Resources\OrganizingCommittees\Pages;

use App\Filament\Resources\OrganizingCommittees\OrganizingCommitteeResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditOrganizingCommittee extends EditRecord
{
    protected static string $resource = OrganizingCommitteeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
