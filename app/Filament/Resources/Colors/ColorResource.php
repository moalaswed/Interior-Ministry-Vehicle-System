<?php

namespace App\Filament\Resources\Colors;

use App\Filament\Resources\Colors\Pages;
use App\Filament\Resources\Colors\Schemas\ColorForm;
use App\Filament\Resources\Colors\Tables\ColorsTable;
use App\Models\Lookup;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ColorResource extends Resource
{
    protected static ?string $model = Lookup::class;

    protected static string|\UnitEnum|null $navigationGroup = 'دلائل';
    protected static ?string $navigationLabel = 'الألوان';
    protected static string|\BackedEnum|null $navigationIcon = null;

    public static function form(Schema $schema): Schema
    {
        return ColorForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ColorsTable::configure($table);
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->where('type', Lookup::COLOR);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListColors::route('/'),
            //'create' => Pages\CreateColor::route('/create'),
            //'edit'   => Pages\EditColor::route('/{record}/edit'),
        ];
    }

    public static function getModelLabel(): string
    {
        return 'لون';
    }

    public static function getPluralModelLabel(): string
    {
        return 'الوان';
    }
}
