<?php

namespace App\Filament\Resources\Accidents;

use App\Filament\Resources\Accidents\Pages\CreateAccident;
use App\Filament\Resources\Accidents\Pages\EditAccident;
use App\Filament\Resources\Accidents\Pages\ListAccidents;
use App\Filament\Resources\Accidents\Schemas\AccidentForm;
use App\Filament\Resources\Accidents\Tables\AccidentsTable;
use App\Models\Accident;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;

class AccidentResource extends Resource
{
    protected static ?string $model = Accident::class;

    protected static ?string $navigationLabel = 'الحوادث';

    protected static ?string $modelLabel = 'حادث';

    protected static ?string $pluralModelLabel = 'الحوادث';

    protected static string|BackedEnum|null $navigationIcon = null;

    public static function getNavigationGroup(): ?string
    {
        return 'الصيانة';
    }

    public static function form(Schema $schema): Schema
    {
        return AccidentForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AccidentsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAccidents::route('/'),
            'create' => CreateAccident::route('/create'),
            'edit' => EditAccident::route('/{record}/edit'),
        ];
    }
}

