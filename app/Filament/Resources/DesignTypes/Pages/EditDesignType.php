<?php

namespace App\Filament\Resources\DesignTypes\Pages;

use App\Filament\Resources\DesignTypes\DesignTypeResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditDesignType extends EditRecord
{
    protected static string $resource = DesignTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}

