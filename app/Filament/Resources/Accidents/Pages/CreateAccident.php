<?php

namespace App\Filament\Resources\Accidents\Pages;

use App\Filament\Resources\Accidents\AccidentResource;
use Filament\Resources\Pages\CreateRecord;

class CreateAccident extends CreateRecord
{
    protected static string $resource = AccidentResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}

