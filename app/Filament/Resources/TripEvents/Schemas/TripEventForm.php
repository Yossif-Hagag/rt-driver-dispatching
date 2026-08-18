<?php

namespace App\Filament\Resources\TripEvents\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class TripEventForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('trip_id')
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
                    ->required(),
            ]);
    }
}
