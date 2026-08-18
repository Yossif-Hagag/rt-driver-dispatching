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
                    ->required(),
                TextInput::make('current_latitude')
                    ->numeric(),
                TextInput::make('current_longitude')
                    ->numeric(),
                Toggle::make('is_available')
                    ->required(),
            ]);
    }
}
