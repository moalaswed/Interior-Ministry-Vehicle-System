<?php

namespace App\Filament\Resources\VehicleInsurances\Schemas;

use App\Models\Lookup;
use App\Models\Vehicle;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class VehicleInsuranceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('vehicle_id')
                    ->label('المركبة')
                    ->options(fn () => Vehicle::query()
                        ->get()
                        ->mapWithKeys(fn (Vehicle $vehicle) => [
                            $vehicle->id => "{$vehicle->id} - {$vehicle->vehicle_type} ({$vehicle->military_no})"
                        ])
                        ->toArray())
                    ->searchable()
                    ->preload()
                    ->required()
                    ->validationAttribute('المركبة')
                    ->rules(['required'])
                    ->validationMessages([
                        'required' => 'يجب اختيار المركبة.',
                    ]),

                TextInput::make('policy_no')
                    ->label('رقم البوليصة')
                    ->required()
                    ->numeric()
                    ->validationAttribute('رقم البوليصة')
                    ->rules(['required', 'numeric', 'regex:/^\d{1,10}$/'])
                    ->validationMessages([
                        'required' => 'يجب إدخال رقم البوليصة.',
                        'numeric' => 'يجب أن يكون رقم البوليصة أرقاماً فقط.',
                        'regex' => 'يجب أن يكون رقم البوليصة لا يزيد عن 10 أرقام.',
                    ])
                    ->extraInputAttributes(['maxlength' => '10']),

                Select::make('provider')
                    ->label('شركة التأمين')
                    ->required()
                    ->options(fn () => Lookup::query()
                        ->where('type', Lookup::INSURANCE_COMPANY)
                        ->where('is_active', true)
                        ->orderBy('sort_order')
                        ->orderBy('value')
                        ->get()
                        ->mapWithKeys(fn (Lookup $lookup) => [
                            $lookup->value => $lookup->value
                        ])
                        ->toArray())
                    ->searchable()
                    ->preload()
                    ->nullable(),

                DateTimePicker::make('issued_at')
                    ->label('تاريخ الإصدار')
                    ->default(now()),

                DateTimePicker::make('expires_at')
                    ->label('تاريخ الانتهاء')
                    ->required()
                    ->after('issued_at')
                    ->validationAttribute('تاريخ الانتهاء')
                    ->rules(['required'])
                    ->validationMessages([
                        'required' => 'يجب إدخال تاريخ الانتهاء.',
                    ]),

                Select::make('status')
                    ->label('الحالة')
                    ->options([
                        'active' => 'نشط',
                        'expired' => 'منتهي',
                        'suspended' => 'معلق',
                        'cancelled' => 'ملغي',
                    ])
                    ->required()
                    ->default('active')
                    ->validationAttribute('الحالة')
                    ->rules(['required', 'in:active,expired,suspended,cancelled'])
                    ->validationMessages([
                        'required' => 'يجب اختيار الحالة.',
                        'in' => 'الحالة المختارة غير صحيحة.',
                    ]),

                Textarea::make('notes')
                    ->label('ملاحظات')
                    ->rows(3)
                    ->columnSpanFull(),

                Hidden::make('created_by')
                    ->default(fn () => auth()->id()),
            ])->columns(2);
    }
}

