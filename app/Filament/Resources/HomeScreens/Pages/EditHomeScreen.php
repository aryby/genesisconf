<?php

namespace App\Filament\Resources\HomeScreens\Pages;

use App\Filament\Resources\HomeScreens\HomeScreenResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditHomeScreen extends EditRecord
{
    protected static string $resource = HomeScreenResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
