<?php

namespace App\Filament\Resources\AboutScreens\Pages;

use App\Filament\Resources\AboutScreens\AboutScreenResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListAboutScreens extends ListRecords
{
    protected static string $resource = AboutScreenResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
