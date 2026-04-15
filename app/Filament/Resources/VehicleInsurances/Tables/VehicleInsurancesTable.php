<?php

namespace App\Filament\Resources\VehicleInsurances\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class VehicleInsurancesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('رقم التأمين')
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

                TextColumn::make('policy_no')
                    ->label('رقم البوليصة')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('provider')
                    ->label('شركة التأمين')
                    ->searchable()
                    ->sortable()
                    ->default('-'),

                TextColumn::make('issued_at')
                    ->label('تاريخ الإصدار')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('expires_at')
                    ->label('تاريخ الانتهاء')
                    ->dateTime()
                    ->sortable()
                    ->color(fn ($record) => $record->expires_at < now() ? 'danger' : ($record->expires_at < now()->addDays(30) ? 'warning' : 'success'))
                    ->badge(),

                TextColumn::make('status')
                    ->label('الحالة')
                    ->formatStateUsing(fn (string $state): string => match(strtolower($state)) {
                        'active' => 'نشط',
                        'expired' => 'منتهي',
                        'suspended' => 'معلق',
                        'cancelled' => 'ملغي',
                        default => $state,
                    })
                    ->badge()
                    ->color(fn (string $state): string => match(strtolower($state)) {
                        'active' => 'success',
                        'expired' => 'danger',
                        'suspended' => 'warning',
                        'cancelled' => 'gray',
                        default => 'gray',
                    })
                    ->searchable()
                    ->sortable(),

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

