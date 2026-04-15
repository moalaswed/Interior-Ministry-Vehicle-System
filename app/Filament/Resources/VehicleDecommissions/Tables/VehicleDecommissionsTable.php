<?php

namespace App\Filament\Resources\VehicleDecommissions\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class VehicleDecommissionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('ID')
                    ->numeric(locale: 'en')
                    ->sortable(),
                TextColumn::make('vehicle.civil_plate_no')
                    ->label('رقم اللوحة')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('vehicle.military_no')
                    ->label('الرقم العسكري')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('vehicle.vehicle_type')
                    ->label('نوع المركبة')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('agency.agency_name')
                    ->label('الجهة')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('decommission_at')
                    ->label('تاريخ التخريد')
                    ->date()
                    ->sortable(),
                TextColumn::make('reason')
                    ->label('السبب')
                    ->searchable(),
                TextColumn::make('creator.name')
                    ->label('أنشأ بواسطة')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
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
