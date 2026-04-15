<?php

namespace App\Filament\Resources\VehiclePurchases;

use App\Filament\Resources\VehiclePurchases\Pages\CreateVehiclePurchase;
use App\Filament\Resources\VehiclePurchases\Pages\EditVehiclePurchase;
use App\Filament\Resources\VehiclePurchases\Pages\ListVehiclePurchases;
use App\Filament\Resources\VehiclePurchases\Schemas\VehiclePurchaseForm;
use App\Filament\Resources\VehiclePurchases\Tables\VehiclePurchasesTable;
use App\Models\VehiclePurchase;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class VehiclePurchaseResource extends Resource
{
    protected static ?string $model = VehiclePurchase::class;

    protected static ?string $navigationLabel = 'شراء المركبات';

    protected static ?string $modelLabel = 'شراء مركبة';

    protected static ?string $pluralModelLabel = 'طلبات لشراء المركبات';

    protected static string|BackedEnum|null $navigationIcon = null;

    public static function getNavigationGroup(): ?string
    {
        return 'المركبات';
    }

    public static function form(Schema $schema): Schema
    {
        return VehiclePurchaseForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return VehiclePurchasesTable::configure($table);
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->with('vehicle_purchase_request');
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
            'index' => ListVehiclePurchases::route('/'),
            'create' => CreateVehiclePurchase::route('/create'),
            'edit' => EditVehiclePurchase::route('/{record}/edit'),
        ];
    }
}

