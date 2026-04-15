<?php

namespace App\Filament\Resources\ManufactureCountries\Pages;

use App\Filament\Resources\ManufactureCountries\ManufactureCountryResource;
use App\Models\Lookup;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Pages\ListRecords;

class ListManufactureCountries extends ListRecords
{
    protected static string $resource = ManufactureCountryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('إضافة بلد صنع')
                ->modalHeading('إضافة بلد صنع')
                ->form([
                    Hidden::make('type')->default(Lookup::MANUFACTURE_COUNTRY),
                    TextInput::make('value')
                        ->label('بلد الصنع')
                        ->required()
                        ->maxLength(100)
                        ->rules([
                            'required',
                            'max:100',
                            function () {
                                return function (string $attribute, $value, \Closure $fail) {
                                    $exists = Lookup::where('type', Lookup::MANUFACTURE_COUNTRY)
                                        ->where('value', $value)
                                        ->exists();
                                    
                                    if ($exists) {
                                        $fail('هذا البلد موجود بالفعل في النظام.');
                                    }
                                };
                            },
                        ]),
                ]),
        ];
    }
}

