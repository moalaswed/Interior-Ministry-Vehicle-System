<?php

namespace App\Filament\Resources\VehicleDecommissions\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;
use App\Models\Agency;
use App\Models\Vehicle;

class VehicleDecommissionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('vehicle_id')
                    ->label('رقم المركبة')
                    ->required()
                    ->numeric()
                    ->live()
                    ->afterStateUpdated(function ($state, $set) {
                        if ($state) {
                            $vehicle = Vehicle::find($state);
                            if ($vehicle && $vehicle->agency_id) {
                                $set('agency_id', $vehicle->agency_id);
                            }
                        }
                    })
                    ->validationAttribute('رقم المركبة')
                    ->validationMessages([
                        'required' => 'يجب إدخال رقم المركبة.',
                    ]),
                DatePicker::make('decommission_at')
                    ->label('تاريخ التخريد')
                    ->required()
                    ->displayFormat('d/m/Y')
                    ->native(false)
                    ->validationAttribute('تاريخ التخريد')
                    ->validationMessages([
                        'required' => 'يجب إدخال تاريخ التخريد.',
                    ]),
                Select::make('agency_id')
                    ->label('الجهة')
                    ->relationship('agency', 'agency_name')
                    ->searchable()
                    ->preload()
                    ->native(false)
                    ->default(function ($get) {
                        // If editing, try to get from vehicle relationship
                        $vehicleId = $get('vehicle_id');
                        if ($vehicleId) {
                            $vehicle = Vehicle::find($vehicleId);
                            if ($vehicle && $vehicle->agency_id) {
                                return $vehicle->agency_id;
                            }
                        }
                        return null;
                    })
                    ->validationAttribute('الجهة'),
                TextInput::make('reason')
                    ->label('السبب')
                    ->required()
                    ->maxLength(255)
                    ->validationAttribute('السبب')
                    ->validationMessages([
                        'required' => 'يجب إدخال السبب.',
                    ]),
                Textarea::make('committee_notes')
                    ->label('ملاحظات اللجنة')
                    ->rows(4)
                    ->default(null)
                    ->columnSpanFull()
                    ->validationAttribute('ملاحظات اللجنة'),
                TextInput::make('document_no')
                    ->label('رقم الوثيقة')
                    ->maxLength(80)
                    ->default(null)
                    ->validationAttribute('رقم الوثيقة'),
                Select::make('status')
                    ->label('الحالة')
                    ->options([
                        'PENDING' => 'قيد الانتظار',
                        'APPROVED' => 'موافق عليه',
                        'EXECUTED' => 'منفذ',
                    ])
                    ->default('PENDING')
                    ->required()
                    ->native(false)
                    ->validationAttribute('الحالة')
                    ->validationMessages([
                        'required' => 'يجب إدخال الحالة.',
                    ]),
                TextInput::make('created_by')
                    ->label('أنشأ بواسطة')
                    ->required()
                    ->numeric()
                    ->default(fn () => auth()->id())
                    ->validationAttribute('أنشأ بواسطة')
                    ->validationMessages([
                        'required' => 'يجب إدخال منشئ السجل.',
                    ]),
            ]);
    }
}
