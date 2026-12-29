<?php

namespace App\Filament\Resources\CallForPaperScreens\Pages;

use App\Filament\Resources\CallForPaperScreens\CallForPaperScreenResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCallForPaperScreens extends ListRecords
{
    protected static string $resource = CallForPaperScreenResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
