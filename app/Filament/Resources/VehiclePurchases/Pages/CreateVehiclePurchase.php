<?php

namespace App\Filament\Resources\VehiclePurchases\Pages;

use App\Filament\Resources\VehiclePurchases\VehiclePurchaseResource;
use Filament\Resources\Pages\CreateRecord;

class CreateVehiclePurchase extends CreateRecord
{
    protected static string $resource = VehiclePurchaseResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}

