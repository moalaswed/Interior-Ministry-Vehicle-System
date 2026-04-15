<?php

namespace App\Filament\Resources\MovementRequests\Pages;

use App\Filament\Resources\MovementRequests\MovementRequestResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditMovementRequest extends EditRecord
{
    protected static string $resource = MovementRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}

