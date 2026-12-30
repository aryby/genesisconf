<?php

namespace App\Filament\Resources\PaperSubmissions\Pages;

use App\Filament\Resources\PaperSubmissions\PaperSubmissionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPaperSubmissions extends ListRecords
{
    protected static string $resource = PaperSubmissionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
