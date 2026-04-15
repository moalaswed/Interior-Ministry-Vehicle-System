<?php

namespace App\Filament\Resources\MaintenanceTypes;

use App\Filament\Resources\MaintenanceTypes\Pages;
use App\Filament\Resources\MaintenanceTypes\Schemas\MaintenanceTypeForm;
use App\Filament\Resources\MaintenanceTypes\Tables\MaintenanceTypesTable;
use App\Models\Lookup;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class MaintenanceTypeResource extends Resource
{
    protected static ?string $model = Lookup::class;

    protected static string|\UnitEnum|null $navigationGroup = 'دلائل';
    protected static ?string $navigationLabel = 'أنواع الصيانة';
    protected static string|\BackedEnum|null $navigationIcon = null;

    public static function form(Schema $schema): Schema
    {
        return MaintenanceTypeForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MaintenanceTypesTable::configure($table);
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->where('type', Lookup::MAINTENANCE_TYPE);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMaintenanceTypes::route('/'),
            'edit' => Pages\EditMaintenanceType::route('/{record}/edit'),
        ];
    }

    public static function getModelLabel(): string
    {
        return 'نوع صيانة';
    }

    public static function getPluralModelLabel(): string
    {
        return 'أنواع الصيانة';
    }
}

