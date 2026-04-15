<?php

namespace App\Filament\Resources\MaintenanceWorkOrders\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Tables\Filters\SelectFilter;

class MaintenanceWorkOrdersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('رقم الأمر')
                    ->sortable(),

                TextColumn::make('vehicle.military_no')
                    ->label('الرقم العسكري')
                    ->searchable()
                    ->sortable()
                    ->default('-'),

                TextColumn::make('vehicle.civil_plate_no')
                    ->label('الرقم المدني')
                    ->searchable()
                    ->sortable()
                    ->default('-'),

                TextColumn::make('vehicle.vehicle_type')
                    ->label('نوع المركبة')
                    ->searchable()
                    ->sortable()
                    ->default('-'),

                TextColumn::make('vehicle.model')
                    ->label('موديل المركبة')
                    ->searchable()
                    ->sortable()
                    ->default('-'),

                TextColumn::make('wo_type')
                    ->label('نوع الصيانة')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color('info'),

                TextColumn::make('status')
                    ->label('الحالة')
                    ->badge()
                    ->color(fn (string $state): string => match (strtoupper($state)) {
                        'OPEN' => 'gray',
                        'IN_PROGRESS' => 'warning',
                        'WAITING_PARTS' => 'danger',
                        'CLOSED' => 'success',
                        'CANCELLED' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match (strtoupper($state)) {
                        'OPEN' => 'مفتوح',
                        'IN_PROGRESS' => 'قيد التنفيذ',
                        'WAITING_PARTS' => 'في انتظار قطع الغيار',
                        'CLOSED' => 'مغلق',
                        'CANCELLED' => 'ملغي',
                        default => $state,
                    }),

                TextColumn::make('opened_at')
                    ->label('تاريخ الفتح')
                    ->dateTime('Y-m-d')
                    ->sortable(),

                TextColumn::make('closed_at')
                    ->label('تاريخ الإغلاق')
                    ->dateTime('Y-m-d')
                    ->sortable()
                    ->placeholder('لم يُغلق بعد'),

                TextColumn::make('next_due_at')
                    ->label('الصيانة القادمة')
                    ->dateTime('Y-m-d')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('الحالة')
                    ->options([
                        'OPEN' => 'مفتوح',
                        'IN_PROGRESS' => 'قيد التنفيذ',
                        'CLOSED' => 'مغلق',
                        'CANCELLED' => 'ملغي',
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
            ->defaultSort('opened_at', 'desc');
    }
}

