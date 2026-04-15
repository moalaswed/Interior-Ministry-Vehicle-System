<?php

namespace App\Filament\Resources\Vehicles\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class VehiclesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('رقم المركبة')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('military_no')
                    ->label('الرقم العسكري')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('civil_plate_no')
                    ->label('رقم اللوحة المدنية')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('chassis_no')
                    ->label('رقم الشاصي')
                    ->searchable(),
                TextColumn::make('engine_no')
                    ->label('رقم المحرك')
                    ->searchable(),
                TextColumn::make('vehicle_type')
                    ->label('نوع المركبة')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('current_status')
                    ->label('الحالة التشغيلية')
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        '1' => 'جديدة',
                        '2' => 'مستعملة',
                        'available' => 'متاحة',
                        'decommissioned' => 'مخردة',
                        'maintenance' => 'صيانة',
                        default => $state,
                    })
                    ->searchable()
                    ->sortable(),
                TextColumn::make('agency.agency_name')
                    ->label('الجهة')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('location.name')
                    ->label('الموقع الحالي')
                    ->searchable()
                    ->sortable(),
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

