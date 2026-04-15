<?php

namespace App\Filament\Resources\VehicleDecommissions\Pages;

use App\Filament\Resources\VehicleDecommissions\VehicleDecommissionResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditVehicleDecommission extends EditRecord
{
    protected static string $resource = VehicleDecommissionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
