<?php

namespace App\Filament\Resources\Tamleeks\Schemas;

use App\Models\Tamleek;
use App\Models\Vehicle;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class TamleekForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('vehicle_id')
                    ->label('المركبة')
                    ->options(function () {
                        $currentRecordId = request()->route('record');
                        
                        // Get vehicle IDs that have tamleek records with status "completed"
                        $takenVehicleIds = Tamleek::query()
                            ->where('status', 'completed')
                            ->when($currentRecordId, function ($query) use ($currentRecordId) {
                                // If editing, exclude the current record's vehicle
                                $query->where('id', '!=', $currentRecordId);
                            })
                            ->pluck('vehicle_id')
                            ->toArray();
                        
                        return Vehicle::query()
                            ->whereNotIn('id', $takenVehicleIds)
                            ->get()
                            ->mapWithKeys(fn (Vehicle $vehicle) => [
                                $vehicle->id => "{$vehicle->id} - {$vehicle->vehicle_type} ({$vehicle->military_no})"
                            ])
                            ->toArray();
                    })
                    ->searchable()
                    ->preload()
                    ->required()
                    ->validationAttribute('المركبة')
                    ->rules(['required'])
                    ->validationMessages([
                        'required' => 'يجب اختيار المركبة.',
                    ])
                    ->helperText('يظهر فقط المركبات التي ليس لديها تمليك بحالة مكتمل'),

                Select::make('owner_type')
                    ->label('رتبة المالك')
                    ->options([
                        'officer' => 'ضابط',
                        'nco' => 'ضابط صف',
                        'employee' => 'موظف',
                    ])
                    ->required()
                    ->default('officer')
                    ->live()
                    ->afterStateUpdated(function (?string $state, Set $set) {
                        // يمكن إضافة منطق إضافي هنا إذا لزم الأمر
                    })
                    ->validationAttribute('رتبة المالك')
                    ->rules(['required', 'in:officer,nco,employee'])
                    ->validationMessages([
                        'required' => 'يجب اختيار رتبة المالك.',
                        'in' => 'رتبة المالك المختارة غير صحيحة.',
                    ]),

                TextInput::make('owner_full_name')
                    ->label('الاسم الثلاثي لمالك المركبة الجديد')
                    ->required()
                    ->maxLength(255)
                    ->validationAttribute('الاسم الثلاثي لمالك المركبة الجديد')
                    ->validationMessages([
                        'required' => 'يجب إدخال الاسم الثلاثي لمالك المركبة الجديد.',
                    ]),

                TextInput::make('owner_national_no')
                    ->label('الرقم الوطني')
                    ->numeric()
                    ->validationAttribute('رقم الوطني')
                    ->rules(['required', 'numeric', 'regex:/^\d{12}$/'])
                    ->validationMessages([
                        'required' => 'يجب إدخال رقم الوطني.',
                        'numeric' => 'يجب أن يكون رقم.',
                        'regex' => 'يجب أن يكون رقم الوطني لا يزيد عن 12 رقم.',
                    ])
                    ->extraInputAttributes(['maxlength' => '12'])
                    ->required(),

                TextInput::make('owner_military_no')
                    ->label('الرقم العسكري')
                    ->numeric()
                    ->validationAttribute('رقم العسكري')
                    ->rules(['required', 'numeric', 'regex:/^\d{1,8}$/'])
                    ->validationMessages([
                        'required' => 'يجب إدخال رقم العسكري.',
                        'numeric' => 'يجب أن يكون رقم العسكري أرقاماً فقط.',
                        'regex' => 'يجب أن يكون رقم العسكري لا يزيد عن 8 أرقام.',
                    ])
                    ->extraInputAttributes(['maxlength' => '8'])
                    ->required(),

                TextInput::make('owner_phone')
                    ->label('رقم الهاتف')
                    ->tel()
                    ->validationAttribute('رقم الهاتف')
                    ->rules(['required', 'numeric', 'regex:/^\d{10}$/'])
                    ->validationMessages([
                        'required' => 'يجب إدخال رقم الهاتف.',
                        'numeric' => 'يجب أن يكون رقم الهاتف أرقاماً فقط.',
                        'regex' => 'يجب أن يكون رقم الهاتف لا يزيد عن 10 أرقام.',
                    ])
                    ->extraInputAttributes(['maxlength' => '10'])
                    ->required(),

                TextInput::make('ownership_price')
                    ->label('سعر التمليك')
                    ->required()
                    ->numeric()
                    ->prefix('LYD')
                    ->step(0.01),

                Select::make('currency')
                    ->label('العملة')
                    ->options([
                        'LYD' => 'دينار ليبي',
                        'USD' => 'دولار أمريكي',
                        'EUR' => 'يورو',
                    ])
                    ->required()
                    ->default('LYD')
                    ->validationAttribute('العملة')
                    ->rules(['required'])
                    ->validationMessages([
                        'required' => 'يجب اختيار العملة.',
                    ]),

                DateTimePicker::make('ownership_start_at')
                    ->label('تاريخ بداية التمليك')
                    ->required()
                    ->default(now())
                    ->validationAttribute('تاريخ بداية التمليك')
                    ->rules(['required'])
                    ->validationMessages([
                        'required' => 'يجب إدخال تاريخ بداية التمليك.',
                    ]),

                Select::make('status')
                    ->label('الحالة')
                    ->options([
                        'completed' => 'مكتمل',
                        'cancelled' => 'ملغي',
                    ])
                    ->required()
                    ->default('completed')
                    ->validationAttribute('الحالة')
                    ->rules(['required', 'in:completed,cancelled'])
                    ->validationMessages([
                        'required' => 'يجب اختيار الحالة.',
                        'in' => 'الحالة المختارة غير صحيحة.',
                    ]),

                TextInput::make('document_no')
                    ->label('رقم المستند')
                    ->numeric()
                    ->validationAttribute('رقم المستند')
                    ->rules(['required', 'numeric', 'regex:/^\d{1,6}$/'])
                    ->validationMessages([
                        'required' => 'يجب إدخال رقم المستند.',
                        'numeric' => 'يجب أن يكون رقم المستند أرقاماً فقط.',
                        'regex' => 'يجب أن يكون رقم المستند لا يزيد عن 6 أرقام.',
                    ])
                    ->extraInputAttributes(['maxlength' => '6'])
                    ->required(),

                Textarea::make('notes')
                    ->label('ملاحظات')
                    ->rows(3)
                    ->columnSpanFull(),

                Hidden::make('created_by')
                    ->default(fn () => auth()->id()),
            ])->columns(2);
    }
}

