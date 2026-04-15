<?php

namespace App\Filament\Resources\Tamleeks\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class TamleeksTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('رقم التمليك')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('vehicle.id')
                    ->label('رقم المركبة')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('vehicle.vehicle_type')
                    ->label('نوع المركبة')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('vehicle.military_no')
                    ->label('الرقم العسكري للمركبة')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('owner_type')
                    ->label('رتبة المالك')
                    ->formatStateUsing(fn (string $state): string => match($state) {
                        'officer' => 'ضابط',
                        'nco' => 'ضابط صف',
                        'employee' => 'موظف',
                        default => $state,
                    })
                    ->badge()
                    ->color(fn (string $state): string => match($state) {
                        'officer' => 'primary',
                        'nco' => 'info',
                        'employee' => 'success',
                        default => 'gray',
                    })
                    ->searchable()
                    ->sortable(),

                TextColumn::make('owner_full_name')
                    ->label('الاسم الثلاثي لمالك المركبة الجديد')
                    ->searchable()
                    ->sortable()
                    ->default('-'),

                TextColumn::make('owner_national_no')
                    ->label('الرقم الوطني')
                    ->searchable()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('owner_military_no')
                    ->label('الرقم العسكري')
                    ->searchable()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('owner_phone')
                    ->label('رقم الهاتف')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('ownership_price')
                    ->label('سعر التمليك')
                    ->formatStateUsing(fn($state) => $state !== null
                        ? number_format((float) $state, 2, '.', ',') . ' LYD'
                        : '-')
                    ->sortable(),

                TextColumn::make('currency')
                    ->label('العملة')
                    ->formatStateUsing(fn (string $state): string => match($state) {
                        'LYD' => 'دينار ليبي',
                        'USD' => 'دولار أمريكي',
                        'EUR' => 'يورو',
                        default => $state,
                    })
                    ->searchable()
                    ->sortable(),

                TextColumn::make('ownership_start_at')
                    ->label('تاريخ بداية التمليك')
                    ->dateTime()
                    ->sortable(),

                TextColumn::make('ownership_end_at')
                    ->label('تاريخ نهاية التمليك')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('status')
                    ->label('الحالة')
                    ->formatStateUsing(fn (string $state): string => match($state) {
                        'active' => 'نشط',
                        'completed' => 'مكتمل',
                        'cancelled' => 'ملغي',
                        'expired' => 'منتهي',
                        default => $state,
                    })
                    ->badge()
                    ->color(fn (string $state): string => match($state) {
                        'active' => 'success',
                        'completed' => 'info',
                        'cancelled' => 'danger',
                        'expired' => 'warning',
                        default => 'gray',
                    })
                    ->searchable()
                    ->sortable(),

                TextColumn::make('document_no')
                    ->label('رقم المستند')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('notes')
                    ->label('ملاحظات')
                    ->limit(50)
                    ->tooltip(fn ($record) => $record->notes)
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('user.name')
                    ->label('أنشأ بواسطة')
                    ->searchable()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('created_at')
                    ->label('تاريخ الإنشاء')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('updated_at')
                    ->label('تاريخ التحديث')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}

