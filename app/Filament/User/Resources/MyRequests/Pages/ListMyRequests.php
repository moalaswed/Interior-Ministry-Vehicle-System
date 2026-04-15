<?php

namespace App\Filament\User\Resources\MyRequests\Pages;

use App\Filament\User\Resources\MyRequests\MyRequestsResource;
use Filament\Resources\Pages\ListRecords;

class ListMyRequests extends ListRecords
{
    protected static string $resource = MyRequestsResource::class;

    public function getTitle(): string
    {
        return 'طلباتي';
    }
}