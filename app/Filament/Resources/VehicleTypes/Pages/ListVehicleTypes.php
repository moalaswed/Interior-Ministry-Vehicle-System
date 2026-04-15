<?php

namespace App\Filament\Resources\VehicleTypes\Pages;

use App\Filament\Resources\VehicleTypes\VehicleTypeResource;
use App\Models\Lookup;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Pages\ListRecords;

class ListVehicleTypes extends ListRecords
{
    protected static string $resource = VehicleTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('إضافة نوع مركبة')
                ->modalHeading('إضافة نوع مركبة')
                ->form([
                    Hidden::make('type')->default(Lookup::VEHICLE_TYPE),
                    TextInput::make('value')
                        ->label('نوع المركبة')
                        ->required()
                        ->maxLength(100)
                        ->rules([
                            'required',
                            'max:100',
                            function () {
                                return function (string $attribute, $value, \Closure $fail) {
                                    $exists = Lookup::where('type', Lookup::VEHICLE_TYPE)
                                        ->where('value', $value)
                                        ->exists();
                                    
                                    if ($exists) {
                                        $fail('نوع المركبة هذا موجود بالفعل في النظام.');
                                    }
                                };
                            },
                        ]),
                ]),
        ];
    }
}

