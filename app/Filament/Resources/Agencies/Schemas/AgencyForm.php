<?php

namespace App\Filament\Resources\Agencies\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class AgencyForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('agency_name')
                    ->label('الجهة')
                    ->required(),
                TextInput::make('parent_id')
                    ->label('الجهة الرئيسية')
                    ->numeric()
                    ->default(null),
            ]);
    }
}
