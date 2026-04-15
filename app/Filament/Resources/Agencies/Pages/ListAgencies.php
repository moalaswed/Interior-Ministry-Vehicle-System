<?php

namespace App\Filament\Resources\Agencies\Pages;

use App\Filament\Resources\Agencies\AgencyResource;
use App\Models\Agency;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Pages\ListRecords;

class ListAgencies extends ListRecords
{
    protected static string $resource = AgencyResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('إضافة جهة')
                ->modalHeading('إضافة جهة')
                ->form([
                    TextInput::make('agency_name')
                        ->label('اسم الجهة')
                        ->required()
                        ->maxLength(255)
                        ->rules([
                            'required',
                            'max:255',
                            function () {
                                return function (string $attribute, $value, \Closure $fail) {
                                    $exists = Agency::where('agency_name', $value)->exists();
                                    
                                    if ($exists) {
                                        $fail('هذه الجهة موجودة بالفعل في النظام.');
                                    }
                                };
                            },
                        ]),
                    TextInput::make('parent_id')
                        ->label('الجهة الرئيسية')
                        ->numeric()
                        ->default(null),
                ]),
        ];
    }
}
