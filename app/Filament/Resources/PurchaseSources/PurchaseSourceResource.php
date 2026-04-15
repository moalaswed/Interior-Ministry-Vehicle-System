<?php

namespace App\Filament\Resources\PurchaseSources;

use App\Filament\Resources\PurchaseSources\Pages;
use App\Filament\Resources\PurchaseSources\Schemas\PurchaseSourceForm;
use App\Filament\Resources\PurchaseSources\Tables\PurchaseSourcesTable;
use App\Models\Lookup;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class PurchaseSourceResource extends Resource
{
    protected static ?string $model = Lookup::class;

    protected static string|\UnitEnum|null $navigationGroup = 'دلائل';
    protected static ?string $navigationLabel = 'مصادر الشراء';
    protected static string|\BackedEnum|null $navigationIcon = null;

    public static function form(Schema $schema): Schema
    {
        return PurchaseSourceForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PurchaseSourcesTable::configure($table);
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->where('type', Lookup::PURCHASE_SOURCE);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPurchaseSources::route('/'),
            'edit' => Pages\EditPurchaseSource::route('/{record}/edit'),
        ];
    }

    public static function getModelLabel(): string
    {
        return 'مصدر شراء';
    }

    public static function getPluralModelLabel(): string
    {
        return 'مصادر الشراء';
    }
}

