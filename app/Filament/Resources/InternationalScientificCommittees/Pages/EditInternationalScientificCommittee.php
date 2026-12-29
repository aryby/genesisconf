<?php

namespace App\Filament\Resources\InternationalScientificCommittees\Pages;

use App\Filament\Resources\InternationalScientificCommittees\InternationalScientificCommitteeResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditInternationalScientificCommittee extends EditRecord
{
    protected static string $resource = InternationalScientificCommitteeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
