<?php

namespace App\Filament\Resources\DriverLocations\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class DriverLocationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('driver_id')
                    ->required()
                    ->numeric(),
                TextInput::make('latitude')
                    ->required()
                    ->numeric(),
                TextInput::make('longitude')
                    ->required()
                    ->numeric(),
            ]);
    }
}
