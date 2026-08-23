<?php

namespace App\Filament\Resources\Drivers\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;

class DriversTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Name')
                    ->toggleable()
                    ->searchable()
                    ->sortable(),
                TextColumn::make('phone')
                    ->label('Phone number')
                    ->toggleable()
                    ->searchable(),
                IconColumn::make('is_available')
                    ->label('Availability')
                    ->boolean()
                    ->toggleable()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger'),
                TextColumn::make('current_latitude')
                    ->label('Lat')
                    ->toggleable()
                    ->sortable(),
                TextColumn::make('current_longitude')
                    ->label('Lng')
                    ->toggleable()
                    ->sortable(),

                TextColumn::make('created_at')
                    ->sortable()
                    ->dateTime('M d, Y')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime('M d, Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                TernaryFilter::make('is_available')
                    ->label('Availability')
                    ->placeholder('All')
                    ->trueLabel('Available Only')
                    ->falseLabel('Not Available Only'),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
