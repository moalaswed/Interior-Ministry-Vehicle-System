<?php

namespace App\Filament\Resources\MaintenanceSchedules\Schemas;

use App\Models\Lookup;
use App\Models\Vehicle;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class MaintenanceScheduleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('vehicle_id')
                    ->label('المركبة')
                    ->required()
                    ->searchable()
                    ->live()
                    ->options(function () {
                        return Vehicle::query()
                            ->get()
                            ->mapWithKeys(function ($vehicle) {
                                return [$vehicle->id => "رقم عسكري: {$vehicle->military_no} - رقم مدني: {$vehicle->civil_plate_no}"];
                            });
                    })
                    ->afterStateUpdated(function ($state, Set $set) {
                        if ($state) {
                            $vehicle = Vehicle::find($state);
                            if ($vehicle) {
                                $set('vehicle_military_no', $vehicle->military_no);
                                $set('vehicle_civil_plate_no', $vehicle->civil_plate_no);
                            } else {
                                $set('vehicle_military_no', null);
                                $set('vehicle_civil_plate_no', null);
                            }
                        } else {
                            $set('vehicle_military_no', null);
                            $set('vehicle_civil_plate_no', null);
                        }
                    })
                    ->helperText('اختر المركبة المطلوب جدولة صيانتها'),

                TextInput::make('vehicle_military_no')
                    ->label('الرقم العسكري')
                    ->disabled()
                    ->dehydrated(false)
                    ->default(function (Get $get) {
                        $vehicleId = $get('vehicle_id');
                        if ($vehicleId) {
                            $vehicle = Vehicle::find($vehicleId);
                            return $vehicle ? $vehicle->military_no : null;
                        }
                        return null;
                    })
                    ->visible(fn (Get $get) => !empty($get('vehicle_id'))),

                TextInput::make('vehicle_civil_plate_no')
                    ->label('الرقم المدني')
                    ->disabled()
                    ->dehydrated(false)
                    ->default(function (Get $get) {
                        $vehicleId = $get('vehicle_id');
                        if ($vehicleId) {
                            $vehicle = Vehicle::find($vehicleId);
                            return $vehicle ? $vehicle->civil_plate_no : null;
                        }
                        return null;
                    })
                    ->visible(fn (Get $get) => !empty($get('vehicle_id'))),

                Select::make('schedule_type')
                    ->label('نوع الصيانة')
                    ->required()
                    ->searchable()
                    ->options(function () {
                        return Lookup::where('type', Lookup::MAINTENANCE_TYPE)
                            ->pluck('value', 'value');
                    })
                    ->helperText('اختر نوع الصيانة من الدلائل'),

                TextInput::make('interval_km')
                    ->label('المسافة بالكيلومتر (للصيانة الدورية)')
                    ->numeric()
                    ->minValue(0)
                    ->suffix('كم')
                    ->helperText('اترك فارغاً إذا لم تكن دورية'),

                DateTimePicker::make('last_done_at')
                    ->label('تاريخ آخر صيانة')
                    ->helperText('متى تمت الصيانة الأخيرة؟'),

                DateTimePicker::make('next_due_at')
                    ->label('تاريخ الصيانة القادمة')
                    ->required()
                    ->helperText('متى موعد الصيانة القادمة؟'),

                Toggle::make('is_active')
                    ->label('نشط')
                    ->default(true)
                    ->helperText('هل هذه الجدولة نشطة؟'),
            ]);
    }
}

