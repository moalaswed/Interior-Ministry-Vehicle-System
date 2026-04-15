<?php

namespace App\Filament\Resources\MaintenanceWorkOrders\Pages;

use App\Filament\Resources\MaintenanceWorkOrders\MaintenanceWorkOrderResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditMaintenanceWorkOrder extends EditRecord
{
    protected static string $resource = MaintenanceWorkOrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}

