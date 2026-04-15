<?php

namespace App\Filament\Resources\VehiclePurchases\Pages;

use App\Filament\Resources\VehiclePurchases\VehiclePurchaseResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListVehiclePurchases extends ListRecords
{
    protected static string $resource = VehiclePurchaseResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

