<?php

namespace App\Filament\Resources\ManufactureCountries\Schemas;

use App\Models\Lookup;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ManufactureCountryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Hidden::make('type')
                    ->default(Lookup::MANUFACTURE_COUNTRY),

                TextInput::make('value')
                    ->label('بلد الصنع')
                    ->required()
                    ->maxLength(100),
            ]);
    }
}

