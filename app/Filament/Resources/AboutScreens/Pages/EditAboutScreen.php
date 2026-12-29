<?php

namespace App\Filament\Resources\AboutScreens\Pages;

use App\Filament\Resources\AboutScreens\AboutScreenResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditAboutScreen extends EditRecord
{
    protected static string $resource = AboutScreenResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
