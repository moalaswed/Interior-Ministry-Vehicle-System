<?php

namespace App\Filament\Resources\Tamleeks\Pages;

use App\Filament\Resources\Tamleeks\TamleekResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTamleeks extends ListRecords
{
    protected static string $resource = TamleekResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

