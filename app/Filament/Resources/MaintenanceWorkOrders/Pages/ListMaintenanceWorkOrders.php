<?php

namespace App\Filament\Resources\MaintenanceWorkOrders\Pages;

use App\Filament\Resources\MaintenanceWorkOrders\MaintenanceWorkOrderResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListMaintenanceWorkOrders extends ListRecords
{
    protected static string $resource = MaintenanceWorkOrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('إضافة أمر صيانة'),
        ];
    }
}

