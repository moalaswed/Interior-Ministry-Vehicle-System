<?php

namespace App\Filament\Resources\VehicleTypes\Schemas;

use App\Models\Lookup;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class VehicleTypeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Hidden::make('type')
                    ->default(Lookup::VEHICLE_TYPE),

                TextInput::make('value')
                    ->label('نوع المركبة')
                    ->required()
                    ->maxLength(100),
            ]);
    }
}

