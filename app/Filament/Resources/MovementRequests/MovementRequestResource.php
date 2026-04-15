<?php

namespace App\Filament\Resources\MovementRequests;

use App\Filament\Resources\MovementRequests\Pages\CreateMovementRequest;
use App\Filament\Resources\MovementRequests\Pages\EditMovementRequest;
use App\Filament\Resources\MovementRequests\Pages\ListMovementRequests;
use App\Filament\Resources\MovementRequests\Schemas\MovementRequestForm;
use App\Filament\Resources\MovementRequests\Tables\MovementRequestsTable;
use App\Models\MovementRequest;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class MovementRequestResource extends Resource
{
    protected static ?string $model = MovementRequest::class;

    protected static ?string $navigationLabel = 'صرف المركبات';

    protected static ?string $modelLabel = 'طلب صرف مركبة';

    protected static ?string $pluralModelLabel = 'صرف المركبات';

    protected static string|BackedEnum|null $navigationIcon = null;

    public static function getNavigationGroup(): ?string
    {
        return 'المركبات';
    }

    public static function form(Schema $schema): Schema
    {
        return MovementRequestForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MovementRequestsTable::configure($table);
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
            'index' => ListMovementRequests::route('/'),
            'create' => CreateMovementRequest::route('/create'),
            'edit' => EditMovementRequest::route('/{record}/edit'),
        ];
    }
}

