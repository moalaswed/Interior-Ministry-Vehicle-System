<?php

namespace App\Filament\Resources\Vehicles\Schemas;

use App\Models\Agency;
use App\Models\Location;
use App\Models\Lookup;
use App\Models\Vehicle;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class VehicleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('id')
                    ->label('رقم المركبة')
                    ->numeric()
                    ->disabled()
                    ->visibleOn('edit'),
                TextInput::make('military_no')
                    ->label('الرقم العسكري')
                    ->numeric()
                    ->required()
                    ->unique(table: Vehicle::class, ignoreRecord: true)
                    ->validationAttribute('الرقم العسكري')
                    ->rules(['required', 'numeric', 'regex:/^\d{1,8}$/'])
                    ->validationMessages([
                        'required' => 'يجب إدخال الرقم العسكري.',
                        'numeric' => 'يجب أن يكون الرقم العسكري أرقاماً فقط.',
                        'regex' => 'يجب أن يكون رقم العسكري لا يزيد عن 8 أرقام.',
                        'unique' => 'الرقم العسكري موجود مسبقاً.',
                    ])
                    ->extraInputAttributes(['maxlength' => '8']),
                TextInput::make('civil_plate_no')
                    ->label('رقم اللوحة المدنية')
                    ->numeric()
                    ->required()
                    ->unique(table: Vehicle::class, ignoreRecord: true)
                    ->validationAttribute('رقم اللوحة المدنية')
                    ->rules(['required', 'numeric', 'regex:/^\d{1,13}$/'])
                    ->validationMessages([
                        'required' => 'يجب إدخال رقم اللوحة المدنية.',
                        'numeric' => 'رقم اللوحة المدنية يجب أن يكون رقماً فقط.',
                        'regex' => 'يجب أن يكون رقم اللوحة المدنية لا يزيد عن 13 رقم.',
                        'unique' => 'رقم اللوحة المدنية موجود مسبقاً.',
                    ]),
                TextInput::make('chassis_no')
                    ->label('رقم الشاصي')
                    ->required()
                    ->unique(table: Vehicle::class, ignoreRecord: true)
                    ->validationAttribute('رقم الشاصي')
                    ->length(17)
                    ->regex('/^[A-Za-z0-9]{17}$/')
                    ->extraInputAttributes([
                        'maxlength' => 17,
                        'dir' => 'ltr',
                    ])
                    ->rules(['required'])
                    ->validationMessages([
                        'required' => 'يجب إدخال رقم الشاصي.',
                        'unique' => 'رقم الشاصي موجود مسبقاً.',
                    ]),
                TextInput::make('engine_no')
                    ->label('رقم المحرك')
                    ->required()
                    ->unique(table: Vehicle::class, ignoreRecord: true)
                    ->length(17)
                    ->regex('/^[A-Za-z0-9]{17}$/')
                    ->extraInputAttributes([
                        'maxlength' => 17,
                        'dir' => 'ltr',
                    ])
                    ->rules(['required'])
                    ->validationMessages([
                        'required' => 'يجب إدخال رقم المحرك.',
                        'unique' => 'رقم المحرك موجود مسبقاً.',
                    ]),
                
                Select::make('vehicle_type')
                    ->label('نوع المركبة')
                    ->options(fn () => Lookup::where('type', Lookup::VEHICLE_TYPE)
                        ->pluck('value', 'value')
                        ->toArray())
                    ->searchable()
                    ->preload()
                    ->required()
                    ->validationAttribute('نوع المركبة')
                    ->rules(['required'])
                    ->validationMessages([
                        'required' => 'يجب اختيار نوع المركبة.',
                    ]),
                Select::make('model')
                    ->label('موديل المركبة')
                    ->options(fn () => Lookup::where('type', Lookup::VEHICLE_MODEL)
                        ->pluck('value', 'value')
                        ->toArray())
                    ->searchable()
                    ->preload()
                    ->required()
                    ->validationMessages([
                        'required' => 'يجب اختيار موديل المركبة.',
                    ]),
                Select::make('design_type')
                    ->label('نوع التصميم')
                    ->options(fn () => Lookup::where('type', Lookup::DESIGN_TYPE)
                        ->pluck('value', 'value')
                        ->toArray())
                    ->searchable()
                    ->preload()
                    ->required()
                    ->validationMessages([
                        'required' => 'يجب اختيار نوع التصميم.',
                    ]),
                TextInput::make('manufacture_year')
                    ->label('سنة الصنع')
                    ->numeric()
                    ->rules(['nullable', 'numeric'])
                    ->required()
                    ->validationMessages([
                        'required' => 'يجب اختيار نوع التصميم.',
                        'numeric' => 'سنة الصنع يجب أن تكون رقماً فقط.',
                    ]),
                Select::make('manufacture_country')
                    ->label('بلد الصنع')
                    ->options(fn () => Lookup::where('type', Lookup::MANUFACTURE_COUNTRY)
                        ->pluck('value', 'value')
                        ->toArray())
                    ->searchable()
                    ->preload(),
                TextInput::make('horsepower')
                    ->label('القدرة الحصانية')
                    ->numeric()
                    ->rules(['nullable', 'numeric'])
                    ->validationMessages([
                        'numeric' => 'القدرة الحصانية يجب أن تكون رقماً فقط.',
                    ]),
                TextInput::make('purchase_price')
                    ->label('سعر الشراء')
                    ->numeric()
                    ->prefix('$')
                    ->rules(['nullable', 'numeric'])
                    ->required()
                    ->validationMessages([
                        'required' => 'يجب كتابة سعر الشراء.',
                        'numeric' => 'سعر الشراء يجب أن يكون رقماً فقط.',
                    ]),
                TextInput::make('payload_kg')
                    ->label('الحمولة (كجم)')
                    ->numeric()
                    ->rules(['nullable', 'numeric'])
                    ->validationMessages([
                        'numeric' => 'الحمولة يجب أن تكون رقماً فقط.',
                    ]),
                Select::make('color')
                    ->label('اللون')
                    ->options(fn () => Lookup::where('type', Lookup::COLOR)
                        ->pluck('value', 'value')
                        ->toArray())
                    ->searchable()
                    ->preload(),
                TextInput::make('odometer_value')
                    ->label('قيمة عداد المسافة')
                    ->numeric()
                    ->rules(['nullable', 'numeric'])
                    ->validationMessages([
                        'numeric' => 'قيمة عداد المسافة يجب أن تكون رقماً فقط.',
                    ]),
                Select::make('current_status')
                    ->label('الحالة التشغيلية')
                    ->options([
                        '1' => 'جديدة',
                        '2' => 'مستعملة',
                    ])
                    ->required()
                    ->validationAttribute('الحالة التشغيلية')
                    ->rules(['required', 'in:1,2'])
                    ->validationMessages([
                        'required' => 'يجب اختيار الحالة التشغيلية.',
                        'in' => 'الحالة التشغيلية المختارة غير صحيحة.',
                    ]),
                Select::make('agency_id')
                    ->label('الجهة')
                    ->relationship('agency', 'agency_name')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->validationMessages([
                        'required' => 'يجب اختيار الجهة.',
                    ]),
               /*Select::make('current_location_id')
                    ->label('الموقع الحالي')
                    ->options(fn () => Location::query()->pluck('name', 'id')->toArray())
                    ->searchable()
                    ->preload(),
                Textarea::make('notes')
                    ->label('ملاحظات')
                    ->rows(3),*/
            ])->columns(3);
    }
}

