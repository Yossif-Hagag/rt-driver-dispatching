<?php

namespace App\Filament\Resources\TripEvents\Pages;

use App\Filament\Resources\TripEvents\TripEventResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditTripEvent extends EditRecord
{
    protected static string $resource = TripEventResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
