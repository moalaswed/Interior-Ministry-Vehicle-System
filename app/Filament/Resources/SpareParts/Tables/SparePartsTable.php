<?php

namespace App\Filament\Resources\SpareParts\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Tables\Filters\Filter;

class SparePartsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('sku')
                    ->label('رمز القطعة')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('name')
                    ->label('اسم قطعة الغيار')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('unit')
                    ->label('وحدة القياس')
                    ->sortable(),

                TextColumn::make('min_level')
                    ->label('الحد الأدنى')
                    ->numeric(locale: 'en')
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('تاريخ الإضافة')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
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

