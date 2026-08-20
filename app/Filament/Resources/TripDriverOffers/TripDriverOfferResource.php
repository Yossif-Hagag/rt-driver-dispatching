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
use UnitEnum;

class TripDriverOfferResource extends Resource
{
    protected static ?string $model = TripDriverOffer::class;

    protected static string|BackedEnum|null $navigationIcon = "heroicon-o-tag";
    protected static string|BackedEnum|null $activeNavigationIcon = "heroicon-s-tag";
    protected static string|UnitEnum|null $navigationGroup = 'Driver';

    protected static ?string $navigationLabel = 'Trip Driver Offers';
    protected static ?string $modelLabel = 'Trip Driver Offer';
    protected static ?string $pluralModelLabel = 'Trip Driver Offers';
    protected static ?int $navigationSort = 2;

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
