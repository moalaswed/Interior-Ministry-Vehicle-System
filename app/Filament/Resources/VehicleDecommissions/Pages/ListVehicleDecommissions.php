<?php

namespace App\Filament\Resources\VehicleDecommissions\Pages;

use App\Filament\Resources\VehicleDecommissions\VehicleDecommissionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListVehicleDecommissions extends ListRecords
{
    protected static string $resource = VehicleDecommissionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
