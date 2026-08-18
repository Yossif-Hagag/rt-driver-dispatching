<?php

namespace App\Filament\Resources\Trips\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class TripForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('customer_id')
                    ->required()
                    ->numeric(),
                TextInput::make('driver_id')
                    ->numeric(),
                TextInput::make('pickup_latitude')
                    ->required()
                    ->numeric(),
                TextInput::make('pickup_longitude')
                    ->required()
                    ->numeric(),
                Select::make('status')
                    ->options([
            'searching' => 'Searching',
            'accepted' => 'Accepted',
            'arrived' => 'Arrived',
            'started' => 'Started',
            'completed' => 'Completed',
        ])
                    ->default('searching')
                    ->required(),
            ]);
    }
}
