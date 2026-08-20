<?php

namespace App\Filament\Resources\Drivers\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class DriverForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
               TextInput::make('name')
                    ->label('Driver name')
                    ->required()
                    ->maxLength(255),
                TextInput::make('phone')
                    ->label('Phone number')
                    ->tel()
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),
                Toggle::make('is_available')
                    ->label('Is Available?')
                    ->default(true),
                TextInput::make('current_latitude')
                    ->label('Current Latitude')
                    ->numeric()
                    ->nullable(),
                TextInput::make('current_longitude')
                    ->label('Current Longitude')
                    ->numeric()
                    ->nullable(),
            ]);
    }
}
