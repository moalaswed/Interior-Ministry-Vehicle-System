<?php

namespace App\Filament\Resources\ManufactureCountries\Pages;

use App\Filament\Resources\ManufactureCountries\ManufactureCountryResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditManufactureCountry extends EditRecord
{
    protected static string $resource = ManufactureCountryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}

