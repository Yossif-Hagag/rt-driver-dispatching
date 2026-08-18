<?php

namespace App\Filament\Resources\TripEvents;

use App\Filament\Resources\TripEvents\Pages\CreateTripEvent;
use App\Filament\Resources\TripEvents\Pages\EditTripEvent;
use App\Filament\Resources\TripEvents\Pages\ListTripEvents;
use App\Filament\Resources\TripEvents\Schemas\TripEventForm;
use App\Filament\Resources\TripEvents\Tables\TripEventsTable;
use App\Models\TripEvent;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class TripEventResource extends Resource
{
    protected static ?string $model = TripEvent::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return TripEventForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TripEventsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListTripEvents::route('/'),
            'create' => CreateTripEvent::route('/create'),
            'edit' => EditTripEvent::route('/{record}/edit'),
        ];
    }
}
