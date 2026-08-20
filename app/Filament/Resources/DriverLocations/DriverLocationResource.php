<?php

namespace App\Filament\Resources\DriverLocations;

use App\Filament\Resources\DriverLocations\Pages\CreateDriverLocation;
use App\Filament\Resources\DriverLocations\Pages\EditDriverLocation;
use App\Filament\Resources\DriverLocations\Pages\ListDriverLocations;
use App\Filament\Resources\DriverLocations\Schemas\DriverLocationForm;
use App\Filament\Resources\DriverLocations\Tables\DriverLocationsTable;
use App\Models\DriverLocation;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;
use Illuminate\Database\Eloquent\Model;

class DriverLocationResource extends Resource
{
    protected static ?string $model = DriverLocation::class;

    protected static string|BackedEnum|null $navigationIcon = "heroicon-o-globe-alt";
    protected static string|BackedEnum|null $activeNavigationIcon = "heroicon-s-globe-alt";
    protected static string|UnitEnum|null $navigationGroup = 'Driver';

    protected static ?string $navigationLabel = 'Driver Locations';
    protected static ?string $modelLabel = 'Driver Location';
    protected static ?string $pluralModelLabel = 'Driver Locations';
    protected static ?int $navigationSort = 3;


    public static function canCreate(): bool { return false; }
    public static function canEdit(Model $record): bool { return false; }

    public static function form(Schema $schema): Schema
    {
        return DriverLocationForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DriverLocationsTable::configure($table);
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
            'index' => ListDriverLocations::route('/'),
        ];
    }
}
