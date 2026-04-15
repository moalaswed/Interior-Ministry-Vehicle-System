<?php

namespace App\Filament\Resources\MaintenanceWorkOrders\Schemas;

use App\Models\Lookup;
use App\Models\Vehicle;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Hidden;
use Filament\Schemas\Schema;

class MaintenanceWorkOrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('vehicle_id')
                    ->label('المركبة')
                    ->required()
                    ->searchable()
                    ->options(function () {
                        return Vehicle::query()
                            ->get()
                            ->mapWithKeys(function ($vehicle) {
                                return [$vehicle->id => "رقم عسكري: {$vehicle->military_no} - رقم مدني: {$vehicle->civil_plate_no}"];
                            });
                    }),

                Select::make('wo_type')
                    ->label('نوع الصيانة')
                    ->required()
                    ->searchable()
                    ->options(function () {
                        return Lookup::where('type', Lookup::MAINTENANCE_TYPE)
                            ->pluck('value', 'value');
                    }),

                DateTimePicker::make('opened_at')
                    ->label('تاريخ فتح أمر العمل')
                    ->required()
                    ->default(now()),

                DateTimePicker::make('closed_at')
                    ->label('تاريخ إغلاق أمر العمل')
                    ->helperText('اترك فارغاً إذا كان لا يزال مفتوحاً'),

                Select::make('status')
                    ->label('حالة أمر العمل')
                    ->required()
                    ->options([
                        'OPEN' => 'مفتوح',
                        'IN_PROGRESS' => 'قيد التنفيذ',
                        'WAITING_PARTS' => 'في انتظار قطع الغيار',
                        'CLOSED' => 'مغلق',
                        'CANCELLED' => 'ملغي',
                    ])
                    ->default('OPEN'),

                DateTimePicker::make('next_due_at')
                    ->label('موعد الصيانة القادمة')
                    ->helperText('متى موعد الصيانة التالية؟'),

                Textarea::make('description')
                    ->label('وصف العمل')
                    ->rows(3)
                    ->columnSpanFull(),

                Textarea::make('notes')
                    ->label('ملاحظات')
                    ->rows(3)
                    ->columnSpanFull(),

                Hidden::make('created_by')
                    ->default(auth()->id()),
            ]);
    }
}

