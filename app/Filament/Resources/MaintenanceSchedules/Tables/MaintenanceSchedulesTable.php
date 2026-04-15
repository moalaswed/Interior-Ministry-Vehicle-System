<?php

namespace App\Filament\Resources\MaintenanceSchedules\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Tables\Filters\SelectFilter;

class MaintenanceSchedulesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('vehicle.military_no')
                    ->label('الرقم العسكري')
                    ->getStateUsing(function ($record) {
                        if ($record && $record->vehicle) {
                            return $record->vehicle->military_no ?? '-';
                        }
                        // Fallback: load relationship if not loaded
                        if ($record) {
                            $record->load('vehicle');
                            if ($record->vehicle) {
                                return $record->vehicle->military_no ?? '-';
                            }
                        }
                        return '-';
                    })
                    ->searchable()
                    ->sortable(),

                TextColumn::make('vehicle.civil_plate_no')
                    ->label('الرقم المدني')
                    ->getStateUsing(function ($record) {
                        if ($record && $record->vehicle) {
                            return $record->vehicle->civil_plate_no ?? '-';
                        }
                        // Fallback: load relationship if not loaded
                        if ($record) {
                            $record->load('vehicle');
                            if ($record->vehicle) {
                                return $record->vehicle->civil_plate_no ?? '-';
                            }
                        }
                        return '-';
                    })
                    ->searchable()
                    ->sortable(),

                TextColumn::make('schedule_type')
                    ->label('نوع الصيانة')
                    ->searchable()
                    ->sortable()
                    ->badge(),

                TextColumn::make('interval_km')
                    ->label('المسافة (كم)')
                    ->numeric(locale: 'en')
                    ->sortable()
                    ->suffix(' كم'),

                TextColumn::make('last_done_at')
                    ->label('آخر صيانة')
                    ->dateTime('Y-m-d')
                    ->sortable(),

                TextColumn::make('next_due_at')
                    ->label('الصيانة القادمة')
                    ->dateTime('Y-m-d')
                    ->sortable()
                    ->badge()
                    ->color(fn ($state) => now()->greaterThan($state) ? 'danger' : 'success'),

                IconColumn::make('is_active')
                    ->label('نشط')
                    ->boolean(),
            ])
            ->filters([
                SelectFilter::make('is_active')
                    ->label('الحالة')
                    ->options([
                        '1' => 'نشط',
                        '0' => 'غير نشط',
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
            ->defaultSort('next_due_at', 'asc');
    }
}

