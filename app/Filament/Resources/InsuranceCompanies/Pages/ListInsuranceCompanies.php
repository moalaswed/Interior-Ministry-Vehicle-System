<?php

namespace App\Filament\Resources\InsuranceCompanies\Pages;

use App\Filament\Resources\InsuranceCompanies\InsuranceCompanyResource;
use App\Models\Lookup;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Pages\ListRecords;

class ListInsuranceCompanies extends ListRecords
{
    protected static string $resource = InsuranceCompanyResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('إضافة شركة تأمين')
                ->modalHeading('إضافة شركة تأمين')
                ->form([
                    Hidden::make('type')->default(Lookup::INSURANCE_COMPANY),
                    TextInput::make('value')
                        ->label('اسم شركة التأمين')
                        ->required()
                        ->maxLength(255)
                        ->rules([
                            'required',
                            'max:255',
                            function () {
                                return function (string $attribute, $value, \Closure $fail) {
                                    $exists = Lookup::where('type', Lookup::INSURANCE_COMPANY)
                                        ->where('value', $value)
                                        ->exists();
                                    
                                    if ($exists) {
                                        $fail('هذه الشركة موجودة بالفعل في النظام.');
                                    }
                                };
                            },
                        ]),
                ]),
        ];
    }
}

