<?php

namespace App\Filament\Resources\ManufactureCountries;

use App\Filament\Resources\ManufactureCountries\Pages;
use App\Filament\Resources\ManufactureCountries\Schemas\ManufactureCountryForm;
use App\Filament\Resources\ManufactureCountries\Tables\ManufactureCountriesTable;
use App\Models\Lookup;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ManufactureCountryResource extends Resource
{
    protected static ?string $model = Lookup::class;

    protected static string|\UnitEnum|null $navigationGroup = 'دلائل';
    protected static ?string $navigationLabel = 'بلدان الصنع';
    protected static string|\BackedEnum|null $navigationIcon = null;

    public static function form(Schema $schema): Schema
    {
        return ManufactureCountryForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ManufactureCountriesTable::configure($table);
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->where('type', Lookup::MANUFACTURE_COUNTRY);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListManufactureCountries::route('/'),
            'edit' => Pages\EditManufactureCountry::route('/{record}/edit'),
        ];
    }

    public static function getModelLabel(): string
    {
        return 'بلد صنع';
    }

    public static function getPluralModelLabel(): string
    {
        return 'بلدان الصنع';
    }
}

