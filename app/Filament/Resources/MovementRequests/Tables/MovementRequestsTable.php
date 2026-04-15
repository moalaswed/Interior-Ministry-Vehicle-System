<?php

namespace App\Filament\Resources\MovementRequests\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class MovementRequestsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('رقم الطلب')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('request_type')
                    ->label('نوع الطلب')
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'mission' => 'مهمة',
                        'assignment', 'ASSIGNMENT' => 'تكليف',
                        'dispatch', 'DISPATCH' => 'إرسالية',
                        'other' => 'أخرى',
                        default => $state,
                    })
                    ->searchable()
                    ->sortable(),
                TextColumn::make('permit_no')
                    ->label('رقم التصريح')
                    ->searchable(),
                TextColumn::make('reference_no')
                    ->label('الرقم الإشاري')
                    ->searchable(),
                TextColumn::make('requestingAgency.agency_name')
                    ->label('الوكالة الطالبة')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('vehicle.id')
                    ->label('المركبة')
                    ->formatStateUsing(fn($record) => $record->vehicle ? "{$record->vehicle->id} - {$record->vehicle->vehicle_type}" : '-')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('driver.full_name')
                    ->label('السائق')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('destination')
                    ->label('الوجهة')
                    ->searchable(),
                TextColumn::make('request_date')
                    ->label('تاريخ الطلب')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('expected_return_at')
                    ->label('تاريخ العودة المتوقع')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('status')
                    ->label('الحالة')
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'pending', 'PENDING' => 'قيد الانتظار',
                        'approved', 'APPROVED' => 'موافق عليه',
                        'rejected', 'REJECTED' => 'مرفوض',
                        'completed', 'COMPLETED' => 'مكتمل',
                        default => $state,
                    })
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'pending', 'PENDING' => 'warning',
                        'approved', 'APPROVED' => 'success',
                        'rejected', 'REJECTED' => 'danger',
                        'completed', 'COMPLETED' => 'info',
                        default => 'gray',
                    })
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

