<?php

namespace App\Filament\Resources\CallForPaperScreens\Pages;

use App\Filament\Resources\CallForPaperScreens\CallForPaperScreenResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditCallForPaperScreen extends EditRecord
{
    protected static string $resource = CallForPaperScreenResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
