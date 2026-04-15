<?php

namespace App\Filament\Resources\MaintenanceTypes\Schemas;

use App\Models\Lookup;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class MaintenanceTypeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Hidden::make('type')
                    ->default(Lookup::MAINTENANCE_TYPE),

                TextInput::make('value')
                    ->label('نوع الصيانة')
                    ->required()
                    ->maxLength(100),
            ]);
    }
}

