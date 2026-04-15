<?php

namespace App\Filament\Resources\DesignTypes\Schemas;

use App\Models\Lookup;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class DesignTypeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Hidden::make('type')
                    ->default(Lookup::DESIGN_TYPE),

                TextInput::make('value')
                    ->label('نوع التصميم')
                    ->required()
                    ->maxLength(100),
            ]);
    }
}

