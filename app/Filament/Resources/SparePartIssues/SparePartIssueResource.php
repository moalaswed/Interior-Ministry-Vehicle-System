<?php

namespace App\Filament\Resources\SparePartIssues;

use App\Filament\Resources\SparePartIssues\Pages\CreateSparePartIssue;
use App\Filament\Resources\SparePartIssues\Pages\EditSparePartIssue;
use App\Filament\Resources\SparePartIssues\Pages\ListSparePartIssues;
use App\Filament\Resources\SparePartIssues\RelationManagers\InventoryTransactionsRelationManager;
use App\Filament\Resources\SparePartIssues\Schemas\SparePartIssueForm;
use App\Filament\Resources\SparePartIssues\Tables\SparePartIssuesTable;
use App\Models\SparePartIssue;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class SparePartIssueResource extends Resource
{
    protected static ?string $model = SparePartIssue::class;

    protected static ?string $navigationLabel = 'طلبات صرف قطع الغيار';

    protected static ?string $modelLabel = 'طلب صرف قطعة غيار';

    protected static ?string $pluralModelLabel = 'طلبات صرف قطع الغيار';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-archive-box';

    public static function getNavigationGroup(): ?string
    {
        return 'الصيانة';
    }

    public static function shouldRegisterNavigation(): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return SparePartIssueForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SparePartIssuesTable::configure($table);
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->with(['warehouse', 'sparePart', 'issuedBy']);
    }

    public static function getRelations(): array
    {
        return [
            InventoryTransactionsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSparePartIssues::route('/'),
            'create' => CreateSparePartIssue::route('/create'),
            'edit' => EditSparePartIssue::route('/{record}/edit'),
        ];
    }
}

