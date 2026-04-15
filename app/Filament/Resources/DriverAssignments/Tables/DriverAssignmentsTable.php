<?php

namespace App\Filament\Resources\DriverAssignments\Tables;

use App\Filament\Resources\DriverAssignments\Pages\UpdateDriverStatus;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class DriverAssignmentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('رقم التكليف')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('permit_no')
                    ->label('رقم التصريح')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('reference_no')
                    ->label('الرقم المرجعي')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('vehicle.military_no')
                    ->label('المركبة')
                    ->formatStateUsing(fn ($record) => $record->vehicle ? "{$record->vehicle->id} - {$record->vehicle->vehicle_type} ({$record->vehicle->military_no})" : '-')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('driver.full_name')
                    ->label('السائق')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('driver_rank')
                    ->label('الرتبة')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('destination')
                    ->label('الوجهة')
                    ->searchable()
                    ->limit(30),
                TextColumn::make('assignment_date')
                    ->label('تاريخ التكليف')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('departure_date')
                    ->label('تاريخ الذهاب')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('expected_return_date')
                    ->label('تاريخ العودة المتوقع')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('actual_return_date')
                    ->label('تاريخ العودة الفعلي')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('status')
                    ->label('الحالة')
                    ->formatStateUsing(fn (string $state): string => match($state) {
                        'assigned' => 'مكلف',
                        'unassigned' => 'غير مكلف',
                        default => $state,
                    })
                    ->badge()
                    ->color(fn (string $state): string => match($state) {
                        'assigned' => 'success',
                        'unassigned' => 'danger',
                        default => 'gray',
                    })
                    ->searchable()
                    ->sortable(),
                TextColumn::make('assignedBy.name')
                    ->label('تم التكليف بواسطة')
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
                Action::make('update_status')
                    ->label('تحديث حالة السائق')
                    ->icon('heroicon-o-arrow-path')
                    ->color('primary')
                    ->url(fn ($record) => UpdateDriverStatus::getUrl(['record' => $record->id])),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}

