<?php

namespace App\Filament\Resources\VehicleStatusUpdates\Tables;

use App\Filament\Resources\VehicleStatusUpdates\Pages\CreateVehicleStatusUpdate;
use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class VehicleStatusUpdatesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('رقم المركبة')
                    ->sortable()
                    ->searchable(),
                    
                TextColumn::make('military_no')
                    ->label('الرقم العسكري')
                    ->sortable()
                    ->searchable(),
                    
                TextColumn::make('civil_plate_no')
                    ->label('رقم اللوحة المدنية')
                    ->sortable()
                    ->searchable(),
                    
                TextColumn::make('chassis_no')
                    ->label('رقم الشاصي')
                    ->searchable(),
                    
                TextColumn::make('engine_no')
                    ->label('رقم المحرك')
                    ->searchable(),
                    
                TextColumn::make('vehicle_type')
                    ->label('نوع المركبة')
                    ->sortable()
                    ->searchable(),
                    
                TextColumn::make('current_status')
                    ->label('الحالة التشغيلية')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        '1' => 'جديدة',
                        '2' => 'مستعملة',
                        'available' => 'متاحة',
                        'maintenance' => 'تحت الصيانة',
                        'assigned' => 'مكلفة/مصروفة',
                        'decommissioned' => 'مخردة',
                        default => $state,
                    })
                    ->color(fn (string $state): string => match ($state) {
                        '1', 'available' => 'success',
                        '2' => 'info',
                        'maintenance' => 'warning',
                        'assigned' => 'primary',
                        'decommissioned' => 'danger',
                        default => 'gray',
                    })
                    ->sortable(),
                    
                TextColumn::make('agency.agency_name')
                    ->label('الجهة')
                    ->sortable()
                    ->searchable(),
            ])
            ->filters([
                SelectFilter::make('current_status')
                    ->label('الحالة التشغيلية')
                    ->options([
                        '1' => 'جديدة',
                        '2' => 'مستعملة',
                        'available' => 'متاحة',
                        'maintenance' => 'تحت الصيانة',
                        'assigned' => 'مكلفة/مصروفة',
                        'decommissioned' => 'مخردة',
                    ]),
            ])
            ->recordActions([
                Action::make('update_status')
                    ->label('تحديث الحالة')
                    ->icon('heroicon-o-arrow-path')
                    ->color('primary')
                    ->url(fn ($record) => CreateVehicleStatusUpdate::getUrl(['vehicle_id' => $record->id])),
            ])
            ->defaultSort('id', 'desc');
    }
}

