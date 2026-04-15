<?php

namespace App\Filament\Resources\Accidents\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;

class AccidentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('رقم الحادث')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('accident_date')
                    ->label('تاريخ الحادث')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('accident_place')
                    ->label('مكان الحادث')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('driver_name')
                    ->label('اسم السائق')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('vehicle')
                    ->label('المركبة')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('license_plate')
                    ->label('رقم اللوحة')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('agency.agency_name')
                    ->label('الجهة')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('belongs_to')
                    ->label('التابع الى:')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('military_no')
                    ->label('الرقم العسكري')
                    ->sortable()
                    ->searchable()
                    ->toggleable(),

                TextColumn::make('national_no')
                    ->label('الرقم الوطني')
                    ->sortable()
                    ->searchable()
                    ->toggleable(),

                TextColumn::make('accident_type')
                    ->label('نوع الحادث')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('severity')
                    ->label('شدة الحادث')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'MINOR' => 'success',
                        'MODERATE' => 'warning',
                        'SEVERE' => 'danger',
                        'FATAL' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'MINOR' => 'بسيط',
                        'MODERATE' => 'متوسط',
                        'SEVERE' => 'شديد',
                        'FATAL' => 'مميت',
                        default => $state,
                    })
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('casualties_count')
                    ->label('عدد الإصابات')
                    ->numeric()
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('police_report_no')
                    ->label('رقم تقرير الشرطة')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),

                ImageColumn::make('images')
                    ->label('الصور')
                    ->circular()
                    ->stacked()
                    ->limit(3)
                    ->limitedRemainingText()
                    ->defaultImageUrl(url('/images/placeholder.png'))
                    ->toggleable(),

                TextColumn::make('created_at')
                    ->label('تاريخ الإضافة')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('severity')
                    ->label('شدة الحادث')
                    ->options([
                        'MINOR' => 'بسيط',
                        'MODERATE' => 'متوسط',
                        'SEVERE' => 'شديد',
                        'FATAL' => 'مميت',
                    ]),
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
            ->defaultSort('accident_date', 'desc');
    }
}

