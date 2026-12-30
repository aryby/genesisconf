<?php

namespace App\Filament\Resources\PaperSubmissions\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PaperSubmissionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user_id')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('paper_id')
                    ->searchable(),
                TextColumn::make('participant_category')
                    ->searchable(),
                TextColumn::make('submission_type')
                    ->searchable(),
                TextColumn::make('language')
                    ->searchable(),
                TextColumn::make('track')
                    ->searchable(),
                TextColumn::make('title')
                    ->searchable(),
                TextColumn::make('manuscript_path')
                    ->searchable(),
                TextColumn::make('source_file_path')
                    ->searchable(),
                TextColumn::make('status')
                    ->searchable(),
                IconColumn::make('originality_confirmed')
                    ->boolean(),
                IconColumn::make('anonymized_confirmed')
                    ->boolean(),
                IconColumn::make('similarity_check_confirmed')
                    ->boolean(),
                IconColumn::make('presentation_confirmed')
                    ->boolean(),
                IconColumn::make('privacy_confirmed')
                    ->boolean(),
                TextColumn::make('submitted_at')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
