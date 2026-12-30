<?php

namespace App\Filament\Resources\PaperSubmissions\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class PaperSubmissionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('user_id')
                    ->numeric(),
                TextInput::make('paper_id'),
                TextInput::make('participant_category')
                    ->required(),
                TextInput::make('submission_type')
                    ->required(),
                TextInput::make('language')
                    ->required(),
                TextInput::make('track')
                    ->required(),
                TextInput::make('title')
                    ->required(),
                Textarea::make('abstract')
                    ->required()
                    ->columnSpanFull(),
                Textarea::make('keywords')
                    ->required()
                    ->columnSpanFull(),
                Textarea::make('ai_usage')
                    ->columnSpanFull(),
                TextInput::make('manuscript_path'),
                TextInput::make('source_file_path'),
                TextInput::make('status')
                    ->required()
                    ->default('under_review'),
                Toggle::make('originality_confirmed')
                    ->required(),
                Toggle::make('anonymized_confirmed')
                    ->required(),
                Toggle::make('similarity_check_confirmed')
                    ->required(),
                Toggle::make('presentation_confirmed')
                    ->required(),
                Toggle::make('privacy_confirmed')
                    ->required(),
                DateTimePicker::make('submitted_at')
                    ->required(),
            ]);
    }
}
