<?php

namespace App\Filament\Resources\PurchaseSources\Pages;

use App\Filament\Resources\PurchaseSources\PurchaseSourceResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPurchaseSource extends EditRecord
{
    protected static string $resource = PurchaseSourceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}

