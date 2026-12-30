<?php

namespace App\Filament\Resources\PaperSubmissions\Pages;

use App\Filament\Resources\PaperSubmissions\PaperSubmissionResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPaperSubmission extends EditRecord
{
    protected static string $resource = PaperSubmissionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
