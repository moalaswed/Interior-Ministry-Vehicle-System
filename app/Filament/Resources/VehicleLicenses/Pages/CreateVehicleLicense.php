<?php

namespace App\Filament\Resources\VehicleLicenses\Pages;

use App\Filament\Resources\VehicleLicenses\VehicleLicenseResource;
use Filament\Resources\Pages\CreateRecord;

class CreateVehicleLicense extends CreateRecord
{
    protected static string $resource = VehicleLicenseResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}

