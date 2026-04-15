<?php

namespace App\Filament\Resources\PurchaseSources\Schemas;

use App\Models\Lookup;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PurchaseSourceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Hidden::make('type')
                    ->default(Lookup::PURCHASE_SOURCE),

                TextInput::make('value')
                    ->label('مصدر الشراء')
                    ->required()
                    ->maxLength(100),
            ]);
    }
}

