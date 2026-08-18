<?php

namespace App\Filament\Resources\TripDriverOffers;

use App\Filament\Resources\TripDriverOffers\Pages\CreateTripDriverOffer;
use App\Filament\Resources\TripDriverOffers\Pages\EditTripDriverOffer;
use App\Filament\Resources\TripDriverOffers\Pages\ListTripDriverOffers;
use App\Filament\Resources\TripDriverOffers\Schemas\TripDriverOfferForm;
use App\Filament\Resources\TripDriverOffers\Tables\TripDriverOffersTable;
use App\Models\TripDriverOffer;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class TripDriverOfferResource extends Resource
{
    protected static ?string $model = TripDriverOffer::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return TripDriverOfferForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TripDriverOffersTable::configure($table);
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
            'index' => ListTripDriverOffers::route('/'),
            'create' => CreateTripDriverOffer::route('/create'),
            'edit' => EditTripDriverOffer::route('/{record}/edit'),
        ];
    }
}
