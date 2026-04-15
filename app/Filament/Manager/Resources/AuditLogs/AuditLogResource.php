<?php

namespace App\Filament\Manager\Resources\AuditLogs;

use App\Filament\Manager\Resources\AuditLogs\Pages\ManageAuditLogs;
use App\Models\AuditLog;
use BackedEnum;
use Illuminate\Database\Eloquent\Model;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class AuditLogResource extends Resource
{
    protected static ?string $model = AuditLog::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-clipboard-document-list';
    protected static \UnitEnum|string|null $navigationGroup = 'النظام';
    protected static ?string $modelLabel = 'سجل التدقيق';
    protected static ?string $pluralModelLabel = 'سجلات التدقيق';

    protected static ?string $recordTitleAttribute = 'action';

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit(Model $record): bool
    {
        return false;
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('user_id')
                    ->numeric()
                    ->default(null),
                TextInput::make('action')
                    ->required(),
                TextInput::make('entity_type')
                    ->default(null),
                TextInput::make('entity_id')
                    ->numeric()
                    ->default(null),
                TextInput::make('ip_address')
                    ->default(null),
                TextInput::make('user_agent')
                    ->default(null),
                Textarea::make('details')
                    ->default(null)
                    ->columnSpanFull(),
            ]);
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('user.name')
                    ->label('User'),
                TextEntry::make('action'),
                TextEntry::make('entity_type'),
                TextEntry::make('entity_id'),
                TextEntry::make('ip_address'),
                TextEntry::make('user_agent'),
                \Filament\Infolists\Components\ViewEntry::make('details')
                    ->label(fn($record) => match ($record->action) {
                        'Update' => 'Changes (Before vs After)',
                        'Create' => 'New Record Details',
                        'Delete' => 'Deleted Record Details',
                        default => 'Details'
                    })
                    ->view('filament.infolists.audit-changes')
                    ->columnSpanFull(),
                TextEntry::make('created_at')
                    ->dateTime(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('action')
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('entity_id')
                    ->label('Entity ID')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('user.name')
                    ->label('اسم المستخدم')
                    ->sortable(),
                TextColumn::make('action')
                    ->label('الحدث')
                    ->searchable()
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'Create' => 'success',
                        'Update' => 'warning',
                        'Delete' => 'danger',
                        'Restore' => 'info',
                        'Login' => 'primary',
                        'Logout' => 'gray',
                        default => 'gray',
                    }),
                TextColumn::make('entity_type')
                    ->searchable()
                    ->formatStateUsing(fn($state) => class_basename($state)),
                TextColumn::make('ip_address')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make(),
            ])
            ->toolbarActions([
                // Default bulk actions removed
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageAuditLogs::route('/'),
        ];
    }
}
