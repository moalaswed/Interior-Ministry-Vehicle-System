<?php

namespace App\Filament\Resources\DesignTypes\Pages;

use App\Filament\Resources\DesignTypes\DesignTypeResource;
use App\Models\Lookup;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Pages\ListRecords;

class ListDesignTypes extends ListRecords
{
    protected static string $resource = DesignTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('إضافة نوع تصميم')
                ->modalHeading('إضافة نوع تصميم')
                ->form([
                    Hidden::make('type')->default(Lookup::DESIGN_TYPE),
                    TextInput::make('value')
                        ->label('نوع التصميم')
                        ->required()
                        ->maxLength(100)
                        ->rules([
                            'required',
                            'max:100',
                            function () {
                                return function (string $attribute, $value, \Closure $fail) {
                                    $exists = Lookup::where('type', Lookup::DESIGN_TYPE)
                                        ->where('value', $value)
                                        ->exists();
                                    
                                    if ($exists) {
                                        $fail('نوع التصميم هذا موجود بالفعل في النظام.');
                                    }
                                };
                            },
                        ]),
                ]),
        ];
    }
}

