<?php

namespace App\Filament\Resources\VehicleTypes;

use App\Filament\Resources\VehicleTypes\Pages;
use App\Filament\Resources\VehicleTypes\Schemas\VehicleTypeForm;
use App\Filament\Resources\VehicleTypes\Tables\VehicleTypesTable;
use App\Models\Lookup;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class VehicleTypeResource extends Resource
{
    protected static ?string $model = Lookup::class;

    protected static string|\UnitEnum|null $navigationGroup = 'دلائل';
    protected static ?string $navigationLabel = 'أنواع المركبات';
    protected static string|\BackedEnum|null $navigationIcon = null;

    public static function form(Schema $schema): Schema
    {
        return VehicleTypeForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return VehicleTypesTable::configure($table);
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->where('type', Lookup::VEHICLE_TYPE);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListVehicleTypes::route('/'),
            'edit' => Pages\EditVehicleType::route('/{record}/edit'),
        ];
    }

    public static function getModelLabel(): string
    {
        return 'نوع مركبة';
    }

    public static function getPluralModelLabel(): string
    {
        return 'أنواع المركبات';
    }
}

