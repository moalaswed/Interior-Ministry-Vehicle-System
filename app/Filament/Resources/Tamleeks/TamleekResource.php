<?php

namespace App\Filament\Resources\Tamleeks;

use App\Filament\Resources\Tamleeks\Pages\CreateTamleek;
use App\Filament\Resources\Tamleeks\Pages\EditTamleek;
use App\Filament\Resources\Tamleeks\Pages\ListTamleeks;
use App\Filament\Resources\Tamleeks\Schemas\TamleekForm;
use App\Filament\Resources\Tamleeks\Tables\TamleeksTable;
use App\Models\Tamleek;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class TamleekResource extends Resource
{
    protected static ?string $model = Tamleek::class;

    protected static ?string $navigationLabel = 'تمليك المركبات';

    protected static ?string $modelLabel = 'تمليك مركبة';

    protected static ?string $pluralModelLabel = 'تمليك المركبات';

    protected static string|BackedEnum|null $navigationIcon = null;

    public static function getNavigationGroup(): ?string
    {
        return 'المركبات';
    }

    public static function form(Schema $schema): Schema
    {
        return TamleekForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TamleeksTable::configure($table);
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
            'index' => ListTamleeks::route('/'),
            'create' => CreateTamleek::route('/create'),
            'edit' => EditTamleek::route('/{record}/edit'),
        ];
    }
}

