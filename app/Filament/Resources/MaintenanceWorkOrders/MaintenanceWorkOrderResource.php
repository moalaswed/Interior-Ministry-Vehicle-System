<?php

namespace App\Filament\Resources\MaintenanceWorkOrders;

use App\Filament\Resources\MaintenanceWorkOrders\Pages\CreateMaintenanceWorkOrder;
use App\Filament\Resources\MaintenanceWorkOrders\Pages\EditMaintenanceWorkOrder;
use App\Filament\Resources\MaintenanceWorkOrders\Pages\ListMaintenanceWorkOrders;
use App\Filament\Resources\MaintenanceWorkOrders\Schemas\MaintenanceWorkOrderForm;
use App\Filament\Resources\MaintenanceWorkOrders\Tables\MaintenanceWorkOrdersTable;
use App\Models\MaintenanceWorkOrder;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class MaintenanceWorkOrderResource extends Resource
{
    protected static ?string $model = MaintenanceWorkOrder::class;

    protected static ?string $navigationLabel = 'سجلات الصيانة';

    protected static ?string $modelLabel = 'سجل صيانة';

    protected static ?string $pluralModelLabel = 'سجلات الصيانة';

    protected static string|BackedEnum|null $navigationIcon = null;

    public static function getNavigationGroup(): ?string
    {
        return 'الصيانة';
    }

    public static function form(Schema $schema): Schema
    {
        return MaintenanceWorkOrderForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MaintenanceWorkOrdersTable::configure($table);
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->with('vehicle');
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
            'index' => ListMaintenanceWorkOrders::route('/'),
            'create' => CreateMaintenanceWorkOrder::route('/create'),
            'edit' => EditMaintenanceWorkOrder::route('/{record}/edit'),
        ];
    }
}

