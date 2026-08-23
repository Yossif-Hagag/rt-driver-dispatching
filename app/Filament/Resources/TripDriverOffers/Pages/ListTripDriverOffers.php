<?php

namespace App\Filament\Resources\TripDriverOffers\Pages;

use App\Filament\Resources\TripDriverOffers\TripDriverOfferResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTripDriverOffers extends ListRecords
{
    protected static string $resource = TripDriverOfferResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
