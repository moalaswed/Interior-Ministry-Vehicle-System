<?php

namespace App\Filament\Resources\VehicleStatusUpdates\Pages;

use App\Filament\Resources\VehicleStatusUpdates\VehicleStatusUpdateResource;
use Filament\Resources\Pages\ListRecords;

class ListVehicleStatusUpdates extends ListRecords
{
    protected static string $resource = VehicleStatusUpdateResource::class;

    protected static ?string $title = 'تحديث حالة المركبة';
}

