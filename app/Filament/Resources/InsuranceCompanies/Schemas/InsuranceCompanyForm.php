<?php

namespace App\Filament\Resources\InsuranceCompanies\Schemas;

use App\Models\Lookup;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class InsuranceCompanyForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Hidden::make('type')
                    ->default(Lookup::INSURANCE_COMPANY),

                TextInput::make('value')
                    ->label('اسم شركة التأمين')
                    ->required()
                    ->maxLength(255)
                    ->validationAttribute('اسم شركة التأمين')
                    ->validationMessages([
                        'required' => 'يجب إدخال اسم شركة التأمين.',
                    ]),

                TextInput::make('sort_order')
                    ->label('الترتيب')
                    ->numeric()
                    ->default(0),

                Toggle::make('is_active')
                    ->label('نشط')
                    ->default(true),
            ]);
    }
}

