<?php

namespace App\Filament\Resources\DesignTypes;

use App\Filament\Resources\DesignTypes\Pages;
use App\Filament\Resources\DesignTypes\Schemas\DesignTypeForm;
use App\Filament\Resources\DesignTypes\Tables\DesignTypesTable;
use App\Models\Lookup;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class DesignTypeResource extends Resource
{
    protected static ?string $model = Lookup::class;

    protected static string|\UnitEnum|null $navigationGroup = 'دلائل';
    protected static ?string $navigationLabel = 'أنواع التصميم';
    protected static string|\BackedEnum|null $navigationIcon = null;

    public static function form(Schema $schema): Schema
    {
        return DesignTypeForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DesignTypesTable::configure($table);
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->where('type', Lookup::DESIGN_TYPE);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListDesignTypes::route('/'),
            'edit' => Pages\EditDesignType::route('/{record}/edit'),
        ];
    }

    public static function getModelLabel(): string
    {
        return 'نوع تصميم';
    }

    public static function getPluralModelLabel(): string
    {
        return 'أنواع التصميم';
    }
}

