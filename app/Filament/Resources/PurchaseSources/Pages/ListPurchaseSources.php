<?php

namespace App\Filament\Resources\PurchaseSources\Pages;

use App\Filament\Resources\PurchaseSources\PurchaseSourceResource;
use App\Models\Lookup;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Pages\ListRecords;

class ListPurchaseSources extends ListRecords
{
    protected static string $resource = PurchaseSourceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('إضافة مصدر شراء')
                ->modalHeading('إضافة مصدر شراء')
                ->form([
                    Hidden::make('type')->default(Lookup::PURCHASE_SOURCE),
                    TextInput::make('value')
                        ->label('مصدر الشراء')
                        ->required()
                        ->maxLength(100)
                        ->rules([
                            'required',
                            'max:100',
                            function () {
                                return function (string $attribute, $value, \Closure $fail) {
                                    $exists = Lookup::where('type', Lookup::PURCHASE_SOURCE)
                                        ->where('value', $value)
                                        ->exists();
                                    
                                    if ($exists) {
                                        $fail('مصدر الشراء هذا موجود بالفعل في النظام.');
                                    }
                                };
                            },
                        ]),
                ]),
        ];
    }
}

