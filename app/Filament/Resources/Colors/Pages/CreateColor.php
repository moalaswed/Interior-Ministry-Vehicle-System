<?php

namespace App\Filament\Resources\Colors\Pages;

use App\Filament\Resources\Colors\ColorResource;
use App\Filament\Resources\Colors\Schemas\ColorForm;
use Filament\Resources\Pages\CreateRecord;

class CreateColor extends CreateRecord
{
    protected static string $resource = ColorResource::class;

    protected function getFormSchema(): array
    {
        return ColorForm::configure($this->form)->getSchema();
    }
}
