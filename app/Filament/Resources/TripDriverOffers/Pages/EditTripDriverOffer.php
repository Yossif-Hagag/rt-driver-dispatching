<?php

namespace App\Filament\Resources\TripDriverOffers\Pages;

use App\Filament\Resources\TripDriverOffers\TripDriverOfferResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditTripDriverOffer extends EditRecord
{
    protected static string $resource = TripDriverOfferResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
