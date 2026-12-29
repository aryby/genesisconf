<?php

namespace App\Filament\Resources\HeaderSettings\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;


class HeaderSettingsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                // Add your table columns here
                ImageColumn::make('logo'),
                TextColumn::make('title')
                ->searchable()
                ->sortable(),
                TextColumn::make('details'),
            ])
            ->filters([
        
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
