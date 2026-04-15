<?php

namespace App\Filament\Resources\SpareParts\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class SparePartForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('sku')
                    ->label('رمز القطعة (SKU)')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(50),

                TextInput::make('name')
                    ->label('اسم قطعة الغيار')
                    ->required()
                    ->maxLength(255),

                TextInput::make('unit')
                    ->label('وحدة القياس')
                    ->maxLength(20)
                    ->placeholder('مثل: قطعة، لتر، كجم'),

                TextInput::make('min_level')
                    ->label('الحد الأدنى للمخزون')
                    ->numeric()
                    ->minValue(0)
                    ->suffix('وحدة')
                    ->helperText('سيتم تنبيهك عند الوصول لهذا المستوى'),
            ]);
    }
}

