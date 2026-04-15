<?php

namespace App\Filament\Resources\VehicleStatusUpdates;

use App\Filament\Resources\VehicleStatusUpdates\Pages\CreateVehicleStatusUpdate;
use App\Filament\Resources\VehicleStatusUpdates\Pages\ListVehicleStatusUpdates;
use App\Filament\Resources\VehicleStatusUpdates\Schemas\VehicleStatusUpdateForm;
use App\Filament\Resources\VehicleStatusUpdates\Tables\VehicleStatusUpdatesTable;
use App\Models\Vehicle;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class VehicleStatusUpdateResource extends Resource
{
    protected static ?string $model = Vehicle::class;

    protected static ?string $navigationLabel = 'تحديث حالة المركبة';

    protected static ?string $modelLabel = 'تحديث حالة';

    protected static ?string $pluralModelLabel = 'تحديث حالة المركبات';

    protected static string|BackedEnum|null $navigationIcon = null;

    public static function getNavigationGroup(): ?string
    {
        return 'المركبات';
    }

    public static function form(Schema $schema): Schema
    {
        return VehicleStatusUpdateForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return VehicleStatusUpdatesTable::configure($table);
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
            'index' => ListVehicleStatusUpdates::route('/'),
            'create' => CreateVehicleStatusUpdate::route('/create'),
        ];
    }

    public static function canEdit($record): bool
    {
        return false;
    }

    public static function canDelete($record): bool
    {
        return false;
    }
}

