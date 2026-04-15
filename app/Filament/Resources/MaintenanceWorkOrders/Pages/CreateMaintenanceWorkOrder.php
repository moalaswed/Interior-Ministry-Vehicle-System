<?php

namespace App\Filament\Resources\MaintenanceWorkOrders\Pages;

use App\Filament\Resources\MaintenanceWorkOrders\MaintenanceWorkOrderResource;
use Filament\Resources\Pages\CreateRecord;

class CreateMaintenanceWorkOrder extends CreateRecord
{
    protected static string $resource = MaintenanceWorkOrderResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}

