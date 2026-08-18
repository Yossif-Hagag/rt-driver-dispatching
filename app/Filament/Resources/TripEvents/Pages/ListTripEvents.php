<?php

namespace App\Filament\Resources\TripEvents\Pages;

use App\Filament\Resources\TripEvents\TripEventResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTripEvents extends ListRecords
{
    protected static string $resource = TripEventResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
