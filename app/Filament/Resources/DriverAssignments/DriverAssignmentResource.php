<?php

namespace App\Filament\Resources\DriverAssignments;

use App\Filament\Resources\DriverAssignments\Pages\CreateDriverAssignment;
use App\Filament\Resources\DriverAssignments\Pages\EditDriverAssignment;
use App\Filament\Resources\DriverAssignments\Pages\ListDriverAssignments;
use App\Filament\Resources\DriverAssignments\Schemas\DriverAssignmentForm;
use App\Filament\Resources\DriverAssignments\Tables\DriverAssignmentsTable;
use App\Models\DriverAssignment;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class DriverAssignmentResource extends Resource
{
    protected static ?string $model = DriverAssignment::class;

    protected static ?string $navigationLabel = 'تكليف السائقين';

    protected static ?string $modelLabel = 'تكليف سائق';

    protected static ?string $pluralModelLabel = 'تكليفات السائقين';

    protected static string|BackedEnum|null $navigationIcon = null;

    public static function getNavigationGroup(): ?string
    {
        return 'السائقين';
    }

    public static function form(Schema $schema): Schema
    {
        return DriverAssignmentForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DriverAssignmentsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListDriverAssignments::route('/'),
            'create' => CreateDriverAssignment::route('/create'),
            'edit' => EditDriverAssignment::route('/{record}/edit'),
            'update-status' => \App\Filament\Resources\DriverAssignments\Pages\UpdateDriverStatus::route('/{record}/update-status'),
        ];
    }
}

