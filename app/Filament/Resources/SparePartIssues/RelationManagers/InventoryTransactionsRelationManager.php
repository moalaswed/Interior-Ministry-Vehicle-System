<?php

namespace App\Filament\Resources\SparePartIssues\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;

class InventoryTransactionsRelationManager extends RelationManager
{
    protected static string $relationship = 'inventoryTransactions';

    protected static ?string $title = 'حركات المخزون';

    protected static ?string $recordTitleAttribute = 'id';

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('رقم الحركة')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('warehouse.name')
                    ->label('المستودع')
                    ->searchable()
                    ->sortable()
                    ->default('-'),

                TextColumn::make('sparePart.name')
                    ->label('قطعة الغيار')
                    ->searchable()
                    ->sortable()
                    ->default('-'),

                TextColumn::make('tx_type')
                    ->label('نوع الحركة')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'IN' => 'success',
                        'OUT' => 'danger',
                        'ADJUST' => 'warning',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'IN' => 'دخول',
                        'OUT' => 'خروج',
                        'ADJUST' => 'تعديل',
                        default => $state,
                    }),

                TextColumn::make('qty')
                    ->label('الكمية')
                    ->sortable()
                    ->formatStateUsing(fn ($state, $record) => number_format($state, 3) . ' ' . ($record->sparePart->unit ?? ''))
                    ->alignEnd(),

                TextColumn::make('ref_type')
                    ->label('نوع المرجع')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('ref_id')
                    ->label('رقم المرجع')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('notes')
                    ->label('ملاحظات')
                    ->searchable()
                    ->limit(50)
                    ->toggleable(),

                TextColumn::make('created_at')
                    ->label('تاريخ الحركة')
                    ->dateTime('Y-m-d H:i')
                    ->sortable(),

                TextColumn::make('created_by')
                    ->label('أنشئ بواسطة')
                    ->formatStateUsing(function ($state) {
                        $user = \App\Models\User::find($state);
                        return $user ? $user->name : '-';
                    })
                    ->searchable()
                    ->toggleable(),
            ])
            ->filters([
                SelectFilter::make('tx_type')
                    ->label('نوع الحركة')
                    ->options([
                        'IN' => 'دخول',
                        'OUT' => 'خروج',
                        'ADJUST' => 'تعديل',
                    ]),
            ])
            ->defaultSort('created_at', 'desc')
            ->heading('حركات المخزون المرتبطة بهذا الصرف')
            ->description('عرض جميع حركات المخزون التي تم إنشاؤها تلقائياً من هذا الصرف');
    }

    protected function canCreate(): bool
    {
        // منع إنشاء حركات يدوياً - يتم إنشاؤها تلقائياً فقط
        return false;
    }

    protected function canEdit($record): bool
    {
        // منع تعديل الحركات - هي سجلات تقنية
        return false;
    }

    protected function canDelete($record): bool
    {
        // منع حذف الحركات - هي سجلات تقنية
        return false;
    }
}

