<?php

namespace App\Filament\Resources\VehicleDecommissions;

use App\Filament\Resources\VehicleDecommissions\Pages\CreateVehicleDecommission;
use App\Filament\Resources\VehicleDecommissions\Pages\EditVehicleDecommission;
use App\Filament\Resources\VehicleDecommissions\Pages\ListVehicleDecommissions;
use App\Filament\Resources\VehicleDecommissions\Schemas\VehicleDecommissionForm;
use App\Filament\Resources\VehicleDecommissions\Tables\VehicleDecommissionsTable;
use App\Models\VehicleDecommission;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class VehicleDecommissionResource extends Resource
{
    protected static ?string $model = VehicleDecommission::class;

    protected static string|BackedEnum|null $navigationIcon = null;

    protected static ?string $recordTitleAttribute = 'id';

    protected static ?string $navigationLabel = 'المركبات المخرده';
    protected static ?string $modelLabel = 'المركبات المخرده';
    protected static ?string $pluralModelLabel = 'المركبات المخرده';

    public static function getNavigationGroup(): ?string
    {
        return 'المركبات';
    }

    public static function form(Schema $schema): Schema
    {
        return VehicleDecommissionForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return VehicleDecommissionsTable::configure($table);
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
            'index' => ListVehicleDecommissions::route('/'),
            'create' => CreateVehicleDecommission::route('/create'),
            'edit' => EditVehicleDecommission::route('/{record}/edit'),
        ];
    }
}
