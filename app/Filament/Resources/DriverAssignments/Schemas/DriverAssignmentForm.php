<?php

namespace App\Filament\Resources\DriverAssignments\Schemas;

use App\Models\Agency;
use App\Models\Driver;
use App\Models\MovementRequest;
use App\Models\Vehicle;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class DriverAssignmentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('permit_no')
                    ->label('رقم التصريح')
                    ->required()
                    ->live(onBlur: true)
                    ->afterStateUpdated(function (?string $state, Set $set, Get $get) {
                        if (!$state) return;
                        
                        $refNo = $get('reference_no');
                        static::loadMovementRequest($state, $refNo, $set);
                    })
                    ->numeric()
                    ->validationAttribute('رقم التصريح')
                    ->rules(['required', 'numeric', 'regex:/^\d{1,8}$/'])
                    ->validationMessages([
                        'required' => 'يجب إدخال رقم التصريح.',
                        'numeric' => 'يجب أن يكون رقم التصريح أرقاماً فقط.',
                        'regex' => 'يجب أن يكون رقم التصريح لا يزيد عن 8 أرقام.',
                    ])
                    ->extraInputAttributes(['maxlength' => '8']),
                
                TextInput::make('reference_no')
                    ->label('الرقم الإشاري')
                    ->required()
                    ->live(onBlur: true)
                    ->afterStateUpdated(function (?string $state, Set $set, Get $get) {
                        if (!$state) return;
                        
                        $permitNo = $get('permit_no');
                        static::loadMovementRequest($permitNo, $state, $set);
                    })
                    ->required()
                    ->numeric()
                    ->validationAttribute('رقم الإشاري')
                    ->rules(['required', 'numeric', 'regex:/^\d{1,8}$/'])
                    ->validationMessages([
                        'required' => 'يجب إدخال رقم الإشاري.',
                        'numeric' => 'يجب أن يكون رقم الإشاري أرقاماً فقط.',
                        'regex' => 'يجب أن يكون رقم الإشاري لا يزيد عن 8 أرقام.',
                    ])
                    ->extraInputAttributes(['maxlength' => '8']),

                Hidden::make('movement_request_id'),

                Select::make('vehicle_id')
                    ->label('المركبة')
                    ->required()
                    ->options(fn () => Vehicle::query()
                        ->get()
                        ->mapWithKeys(fn (Vehicle $vehicle) => [
                            $vehicle->id => "{$vehicle->id} - {$vehicle->vehicle_type} ({$vehicle->military_no})"
                        ])
                        ->toArray())
                    ->searchable()
                    ->preload(),

                Select::make('driver_id')
                    ->label('السائق')
                    ->required()
                    ->options(fn () => Driver::query()
                        ->get()
                        ->mapWithKeys(fn (Driver $driver) => [
                            $driver->id => "{$driver->full_name} - {$driver->military_no}"
                        ])
                        ->toArray())
                    ->searchable()
                    ->preload()
                    ->live()
                    ->afterStateUpdated(function (?int $state, Set $set) {
                        if (!$state) return;
                        
                        $driver = Driver::find($state);
                        if ($driver) {
                            $set('driver_rank', $driver->rank ?? '');
                        }
                    }),

                TextInput::make('driver_rank')
                    ->label('رتبة السائق')
                    ->required(),

                Select::make('destination')
                    ->label('الجهة')
                    ->options(fn () => Agency::query()->pluck('agency_name', 'agency_name')->toArray())
                    ->searchable()
                    ->preload()
                    ->required()
                    ->validationAttribute('الجهة')
                    ->rules(['required'])
                    ->validationMessages([
                        'required' => 'يجب اختيار الجهة.',
                    ]),

                DateTimePicker::make('assignment_date')
                    ->label('تاريخ التكليف')
                    ->required()
                    ->default(now())
                    ->validationAttribute('تاريخ التكليف')
                    ->rules(['required'])
                    ->validationMessages([
                        'required' => 'يجب إدخال تاريخ التكليف.',
                    ]),

                DateTimePicker::make('departure_date')
                    ->label('تاريخ الذهاب')
                    ->required()
                    ->validationAttribute('تاريخ الذهاب'),

                DateTimePicker::make('expected_return_date')
                    ->label('تاريخ العودة المتوقع'),

                DateTimePicker::make('actual_return_date')
                    ->label('تاريخ العودة الفعلي')
                    ->required(),

                Select::make('status')
                    ->label('الحالة')
                    ->options([
                        'assigned' => 'مكلف',
                        'unassigned' => 'غير مكلف',
                    ])
                    ->required()
                    ->default('assigned')
                    ->validationAttribute('الحالة')
                    ->rules(['required', 'in:assigned,unassigned'])
                    ->validationMessages([
                        'required' => 'يجب اختيار الحالة.',
                        'in' => 'الحالة المختارة غير صحيحة.',
                    ]),

                Textarea::make('notes')
                    ->label('ملاحظات')
                    ->rows(3),

                Hidden::make('assigned_by')
                    ->default(fn () => auth()->id()),
            ])->columns(2);
    }

    protected static function loadMovementRequest(?string $permitNo, ?string $refNo, Set $set): void
    {
        if (!$permitNo || !$refNo) return;

        $request = MovementRequest::where('permit_no', $permitNo)
            ->where('reference_no', $refNo)
            ->whereIn('status', ['approved'])
            ->first();

        if ($request) {
            $set('movement_request_id', $request->id);
            $set('vehicle_id', $request->vehicle_id);
            $set('destination', $request->destination);
            $set('expected_return_date', $request->expected_return_at);
            
            if ($request->driver_id) {
                $set('driver_id', $request->driver_id);
                $driver = Driver::find($request->driver_id);
                if ($driver) {
                    $set('driver_rank', $driver->rank ?? '');
                }
            }
        }
    }
}

