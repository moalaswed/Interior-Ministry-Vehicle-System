<?php

namespace App\Filament\Resources\SparePartIssues\Pages;

use App\Filament\Resources\SparePartIssues\SparePartIssueResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListSparePartIssues extends ListRecords
{
    protected static string $resource = SparePartIssueResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('إضافة صرف جديد'),
        ];
    }
}

