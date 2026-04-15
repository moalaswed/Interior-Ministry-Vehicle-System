<?php

namespace App\Filament\Resources\MaintenanceTypes\Pages;

use App\Filament\Resources\MaintenanceTypes\MaintenanceTypeResource;
use App\Models\Lookup;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Pages\ListRecords;

class ListMaintenanceTypes extends ListRecords
{
    protected static string $resource = MaintenanceTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('إضافة نوع صيانة')
                ->modalHeading('إضافة نوع صيانة')
                ->form([
                    Hidden::make('type')->default(Lookup::MAINTENANCE_TYPE),
                    TextInput::make('value')
                        ->label('نوع الصيانة')
                        ->required()
                        ->maxLength(100)
                        ->rules([
                            'required',
                            'max:100',
                            function () {
                                return function (string $attribute, $value, \Closure $fail) {
                                    $exists = Lookup::where('type', Lookup::MAINTENANCE_TYPE)
                                        ->where('value', $value)
                                        ->exists();
                                    
                                    if ($exists) {
                                        $fail('هذا النوع موجود بالفعل في النظام.');
                                    }
                                };
                            },
                        ]),
                ]),
        ];
    }
}

