<?php

namespace App\Filament\Resources\Tamleeks\Pages;

use App\Filament\Resources\Tamleeks\TamleekResource;
use Filament\Resources\Pages\CreateRecord;

class CreateTamleek extends CreateRecord
{
    protected static string $resource = TamleekResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}

