<?php

namespace App\Filament\Resources\TripDriverOffers\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class TripDriverOfferForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('trip_id')
                    ->label('Trip')
                    ->relationship('trip', 'name')
                    ->required(),
                Select::make('driver_id')
                    ->label('Driver')
                    ->relationship('driver', 'name')
                    ->required(),
                TextInput::make('distance')
                    ->label('Distance (km)')
                    ->numeric()
                    ->required(),
                Select::make('status')
                    ->label('Offer Status')
                    ->options([
                        'pending' => 'Pending',
                        'accepted' => 'Accepted',
                        'rejected' => 'Rejected',
                    ])
                    ->required()
                    ->default('pending'),
            ]);
    }
}
