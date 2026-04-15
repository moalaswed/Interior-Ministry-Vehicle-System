<?php

namespace App\Filament\Resources\Warehouses\Schemas;

use App\Models\Location;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class WarehouseForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('اسم المستودع')
                    ->required()
                    ->maxLength(150)
                    ->placeholder('أدخل اسم المستودع'),

                Select::make('location_id')
                    ->label('الموقع')
                    ->searchable()
                    ->options(function () {
                        return Location::query()
                            ->get()
                            ->mapWithKeys(function ($location) {
                                return [$location->id => $location->name];
                            });
                    })
                    ->placeholder('اختر الموقع (اختياري)')
                    ->helperText('الموقع الجغرافي للمستودع'),
            ]);
    }
}

