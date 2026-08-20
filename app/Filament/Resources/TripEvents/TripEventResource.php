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
use UnitEnum;
use Illuminate\Database\Eloquent\Model;

class TripEventResource extends Resource
{
    protected static ?string $model = TripEvent::class;

    protected static string|BackedEnum|null $navigationIcon = "heroicon-o-clipboard-document-list";
    protected static string|BackedEnum|null $activeNavigationIcon = "heroicon-s-clipboard-document-list";
    protected static string|UnitEnum|null $navigationGroup = 'Trip';

    protected static ?string $navigationLabel = 'Trip Events';
    protected static ?string $modelLabel = 'Trip Event';
    protected static ?string $pluralModelLabel = 'Trip Events';
    protected static ?int $navigationSort = 3;

    public static function canCreate(): bool { return false; }
    public static function canEdit(Model $record): bool { return false; }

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
        ];
    }
}
