<?php

namespace App\Filament\Resources\Colors\Pages;

use App\Filament\Resources\Colors\ColorResource;
use App\Models\Lookup;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Pages\ListRecords;

class ListColors extends ListRecords
{
    protected static string $resource = ColorResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('إضافة لون')
                ->modalHeading('إضافة لون')
                ->form([
                    Hidden::make('type')->default(Lookup::COLOR),
                    TextInput::make('value')
                        ->label('اللون')
                        ->required()
                        ->maxLength(100)
                        ->rules([
                            'required',
                            'max:100',
                            function () {
                                return function (string $attribute, $value, \Closure $fail) {
                                    $exists = Lookup::where('type', Lookup::COLOR)
                                        ->where('value', $value)
                                        ->exists();
                                    
                                    if ($exists) {
                                        $fail('هذا اللون موجود بالفعل في النظام.');
                                    }
                                };
                            },
                        ]),
                ]),
        ];
    }
}
