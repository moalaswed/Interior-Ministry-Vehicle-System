<?php

namespace App\Filament\Resources\SparePartIssues\Pages;

use App\Filament\Resources\SparePartIssues\SparePartIssueResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditSparePartIssue extends EditRecord
{
    protected static string $resource = SparePartIssueResource::class;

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

