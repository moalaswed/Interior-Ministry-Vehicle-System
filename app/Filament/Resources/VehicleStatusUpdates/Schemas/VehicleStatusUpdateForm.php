<?php

namespace App\Filament\Resources\VehicleStatusUpdates\Schemas;

use App\Models\Vehicle;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class VehicleStatusUpdateForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('vehicle_id')
                    ->label('المركبة')
                    ->options(function () {
                        return Vehicle::query()
                            ->get()
                            ->mapWithKeys(function ($vehicle) {
                                $status = self::getStatusLabel($vehicle->current_status);
                                return [
                                    $vehicle->id => "رقم عسكري: {$vehicle->military_no} - رقم مدني: {$vehicle->civil_plate_no} - الحالة: {$status}"
                                ];
                            });
                    })
                    ->searchable()
                    ->required()
                    ->live()
                    ->afterStateUpdated(function ($state, callable $set) {
                        if ($state) {
                            $vehicle = Vehicle::find($state);
                            if ($vehicle) {
                                $set('current_status_display', self::getStatusLabel($vehicle->current_status));
                            }
                        }
                    })
                    ->default(request()->get('vehicle_id')),
                    
                TextInput::make('current_status_display')
                    ->label('الحالة الحالية')
                    ->disabled()
                    ->dehydrated(false)
                    ->default(function () {
                        $vehicleId = request()->get('vehicle_id');
                        if ($vehicleId) {
                            $vehicle = Vehicle::find($vehicleId);
                            if ($vehicle) {
                                return self::getStatusLabel($vehicle->current_status);
                            }
                        }
                        return '';
                    }),
                    
                Select::make('new_status')
                    ->label('الحالة الجديدة')
                    ->options([
                        'available' => 'متاحة',
                        'maintenance' => 'تحت الصيانة',
                        'assigned' => 'مكلفة/مصروفة',
                        'decommissioned' => 'مخردة',
                    ])
                    ->required(),
                    
                Textarea::make('reason')
                    ->label('السبب')
                    ->rows(3),
            ]);
    }
    
    public static function getStatusLabel(string $status): string
    {
        return match ($status) {
            '1' => 'جديدة',
            '2' => 'مستعملة',
            'available' => 'متاحة',
            'maintenance' => 'تحت الصيانة',
            'assigned' => 'مكلفة/مصروفة',
            'decommissioned' => 'مخردة',
            default => $status,
        };
    }
}

