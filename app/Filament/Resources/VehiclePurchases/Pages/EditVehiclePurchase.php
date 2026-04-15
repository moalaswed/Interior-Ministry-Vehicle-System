<?php

namespace App\Filament\Resources\VehiclePurchases\Pages;

use App\Filament\Resources\VehiclePurchases\VehiclePurchaseResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditVehiclePurchase extends EditRecord
{
    protected static string $resource = VehiclePurchaseResource::class;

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

