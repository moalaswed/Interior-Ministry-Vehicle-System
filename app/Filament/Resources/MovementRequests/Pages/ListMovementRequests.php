<?php

namespace App\Filament\Resources\MovementRequests\Pages;

use App\Filament\Resources\MovementRequests\MovementRequestResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListMovementRequests extends ListRecords
{
    protected static string $resource = MovementRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

