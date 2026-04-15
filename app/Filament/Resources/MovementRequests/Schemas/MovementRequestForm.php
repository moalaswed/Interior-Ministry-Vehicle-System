<?php

namespace App\Filament\Resources\MovementRequests\Schemas;

use App\Models\Agency;
use App\Models\Driver;
use App\Models\Vehicle;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class MovementRequestForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('request_type')
                    ->label('نوع الطلب')
                    ->options([
                        'DISPATCH' => 'إرسالية',
                        'ASSIGNMENT' => 'تكليف',
                    ])
                    ->required()
                    ->validationAttribute('نوع الطلب')
                    ->rules(['required', 'in:DISPATCH,ASSIGNMENT'])
                    ->validationMessages([
                        'required' => 'يجب اختيار نوع الطلب.',
                        'in' => 'نوع الطلب المختار غير صحيح.',
                    ]),
                TextInput::make('permit_no')
                    ->label('رقم التصريح')
                    ->required()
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
                    ->numeric()
                    ->validationAttribute('رقم الإشاري')
                    ->rules(['required', 'numeric', 'regex:/^\d{1,8}$/'])
                    ->validationMessages([
                        'required' => 'يجب إدخال رقم الإشاري.',
                        'numeric' => 'يجب أن يكون رقم الإشاري أرقاماً فقط.',
                        'regex' => 'يجب أن يكون رقم الإشاري لا يزيد عن 8 أرقام.',
                    ])
                    ->extraInputAttributes(['maxlength' => '8']),
                Select::make('requesting_agency_id')
                    ->label('الوكالة الطالبة')
                    ->options(fn() => Agency::query()->pluck('agency_name', 'id')->toArray())
                    ->searchable()
                    ->required()
                    ->preload(),
                TextInput::make('delivered_by_doc')
                    ->label('تم التسليم بوثيقة')
                    ->numeric()
                    ->validationAttribute('تم التسليم برقم وثيقة')
                    ->rules(['required', 'numeric', 'regex:/^\d{1,8}$/'])
                    ->validationMessages([
                        'required' => 'يجب إدخال رقم الوثيقة.',
                        'numeric' => 'يجب أن يكون رقم الوثيقة أرقاماً فقط.',
                        'regex' => 'يجب أن يكون رقم الوثيقة لا يزيد عن 8 أرقام.',
                    ])
                    ->extraInputAttributes(['maxlength' => '8'])
                    ->required(),
                TextInput::make('recipient_name')
                    ->label('اسم المستلم')
                    ->required(),
                TextInput::make('recipient_rank')
                    ->label('رتبة المستلم')
                    ->required(),
                TextInput::make('destination')
                    ->label('الوجهة')
                    ->required()
                    ->validationAttribute('الوجهة')
                    ->rules(['required'])
                    ->validationMessages([
                        'required' => 'يجب إدخال الوجهة.',
                    ]),
                Select::make('vehicle_id')
                    ->label('المركبة')
                    ->options(fn() => Vehicle::query()
                        ->whereNotIn('current_status', ['decommissioned', 'maintenance'])
                        ->get()
                        ->mapWithKeys(fn(Vehicle $vehicle) => [
                            $vehicle->id => "{$vehicle->id} - {$vehicle->vehicle_type} ({$vehicle->military_no})"
                        ])
                        ->toArray())
                    ->searchable()
                    ->required()
                    ->preload()
                    ->validationAttribute('المركبة')
                    ->rules(['required'])
                    ->validationMessages([
                        'required' => 'يجب اختيار المركبة.',
                    ]),
                Select::make('driver_id')
                    ->label('السائق')
                    ->options(fn() => Driver::query()
                        ->where('is_active', true)
                        ->whereDoesntHave('driverAssignments', function ($query) {
                            $query->whereIn('status', ['assigned']);
                        })
                        ->get()
                        ->mapWithKeys(fn(Driver $driver) => [
                            $driver->id => "{$driver->full_name} - {$driver->military_no}" . ($driver->rank ? " ({$driver->rank})" : "")
                        ])
                        ->toArray())
                    ->searchable()
                    ->preload()
                    ->required()
                    ->validationAttribute('السائق')
                    ->rules(['required'])
                    ->validationMessages([
                        'required' => 'يجب اختيار السائق.',
                    ])
                    ->helperText('يظهر فقط السائقين النشطين والمتاحين'),
                TextInput::make('driver_rank')
                    ->label('رتبة السائق')
                    ->required(),
                DateTimePicker::make('request_date')
                    ->label('تاريخ الطلب')
                    ->required()
                    ->default(now())
                    ->validationAttribute('تاريخ الطلب')
                    ->rules(['required'])
                    ->validationMessages([
                        'required' => 'يجب إدخال تاريخ الطلب.',
                    ]),
                DateTimePicker::make('expected_return_at')
                    ->label('تاريخ العودة المتوقع'),
                Select::make('status')
                    ->label('الحالة')
                    ->required()
                    ->options([
                        'pending' => 'قيد الانتظار',
                        'approved' => 'موافق عليه',
                        'rejected' => 'مرفوض',
                        'completed' => 'مكتمل',
                    ])
                    ->required()
                    ->default('pending')
                    ->validationAttribute('الحالة')
                    ->rules(['required', 'in:pending,approved,rejected,completed'])
                    ->validationMessages([
                        'required' => 'يجب اختيار الحالة.',
                        'in' => 'الحالة المختارة غير صحيحة.',
                    ]),
                Textarea::make('notes')
                    ->label('ملاحظات')
                    ->rows(3),
            ]);
    }
}

