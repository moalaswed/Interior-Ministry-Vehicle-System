<?php

namespace App\Filament\Resources\Tamleeks\Pages;

use App\Filament\Resources\Tamleeks\TamleekResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditTamleek extends EditRecord
{
    protected static string $resource = TamleekResource::class;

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

