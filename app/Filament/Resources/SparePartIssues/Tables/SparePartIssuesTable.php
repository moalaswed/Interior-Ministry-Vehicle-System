<?php

namespace App\Filament\Resources\SparePartIssues\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Tables\Filters\SelectFilter;

class SparePartIssuesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('رقم الصرف')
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

                TextColumn::make('sparePart.sku')
                    ->label('رمز القطعة (SKU)')
                    ->searchable()
                    ->sortable()
                    ->default('-')
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('qty')
                    ->label('الكمية')
                    ->sortable()
                    ->formatStateUsing(fn ($state, $record) => number_format($state, 3) . ' ' . ($record->sparePart->unit ?? ''))

                    ->alignEnd(),

                TextColumn::make('issuedBy.name')
                    ->label('صرف بواسطة')
                    ->searchable()
                    ->sortable()
                    ->default('-'),

                TextColumn::make('issue_date')
                    ->label('تاريخ الصرف')
                    ->date('Y-m-d')
                    ->sortable()
                    ->default('-'),

                TextColumn::make('status')
                    ->label('حالة القطعة')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'available' => 'success',
                        'issued' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'available' => 'متوفرة',
                        'issued' => 'مصروفة',
                        default => $state,
                    })
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('تاريخ الإنشاء')
                    ->dateTime('Y-m-d H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('inventoryTransactions_count')
                    ->label('عدد الحركات')
                    ->counts('inventoryTransactions')
                    ->badge()
                    ->color('info')
                    ->toggleable(),
            ])
            ->filters([
                SelectFilter::make('warehouse_id')
                    ->label('المستودع')
                    ->relationship('warehouse', 'name')
                    ->searchable()
                    ->preload(),

                SelectFilter::make('spare_part_id')
                    ->label('قطعة الغيار')
                    ->relationship('sparePart', 'name')
                    ->searchable()
                    ->preload(),

                SelectFilter::make('status')
                    ->label('حالة القطعة')
                    ->options([
                        'available' => 'متوفرة',
                        'issued' => 'مصروفة',
                    ]),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }
}

