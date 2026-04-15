<?php

namespace App\Filament\Resources\VehicleModels\Schemas;

use App\Models\Lookup;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class VehicleModelForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Hidden::make('type')
                    ->default(Lookup::VEHICLE_MODEL),

                TextInput::make('value')
                    ->label('موديل المركبة')
                    ->required()
                    ->maxLength(100),
            ]);
    }
}

