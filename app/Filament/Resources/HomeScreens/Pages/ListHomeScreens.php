<?php

namespace App\Filament\Resources\HomeScreens\Pages;

use App\Filament\Resources\HomeScreens\HomeScreenResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListHomeScreens extends ListRecords
{
    protected static string $resource = HomeScreenResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
