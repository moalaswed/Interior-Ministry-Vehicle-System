<?php

namespace App\Filament\Resources\VehiclePurchases\Schemas;

use App\Models\Lookup;
use App\Models\Vendor;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class VehiclePurchaseForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('vp_no')
                    ->label('رقم الإشاري لطلب الشراء')
                    ->numeric()
                    ->validationAttribute('رقم الإشاري لطلب الشراء')
                    ->rules(['required', 'numeric', 'regex:/^\d{1,8}$/'])
                    ->validationMessages([
                        'required' => 'يجب إدخال رقم الإشاري لطلب الشراء.',
                        'numeric' => 'يجب أن يكون رقم الإشاري لطلب الشراء أرقاماً فقط.',
                        'regex' => 'يجب أن يكون رقم الإشاري لطلب الشراء لا يزيد عن 8 أرقام.',
                    ])
                    ->extraInputAttributes(['maxlength' => '8'])
                    ->required(),

                Select::make('purchase_order_id')
                    ->label('أمر الشراء بطلب:')
                    ->required()
                    ->options([
                        'minister' => 'وزير الداخلية',
                        'deputy_minister' => 'وكيل الوزارة',
                        'head_of_agency' => 'رئيس الجهة /المصلحة',
                    ])
                    ->searchable()
                    ->preload(),

                Select::make('vendor_id')
                    ->label('المورد')
                    ->required()
                    ->options(fn () => Lookup::where('type', Lookup::PURCHASE_SOURCE)
                        ->where('is_active', true)
                        ->orderBy('sort_order')
                        ->pluck('value', 'id')
                        ->toArray())
                    ->searchable()
                    ->preload()
                    ->nullable(),

                Select::make('vehicle_id')
                    ->label('نوع المركبة')
                    ->options(fn () => Lookup::where('type', Lookup::VEHICLE_TYPE)
                        ->where('is_active', true)
                        ->orderBy('sort_order')
                        ->pluck('value', 'id')
                        ->toArray())
                    ->searchable()
                    ->preload()
                    ->required(),

                Select::make('vehicle_model')
                    ->label('موديل المركبة')
                    ->options(fn () => Lookup::where('type', Lookup::VEHICLE_MODEL)
                        ->where('is_active', true)
                        ->orderBy('sort_order')
                        ->pluck('value', 'value')
                        ->toArray())
                    ->searchable()
                    ->preload()
                    ->required(),

                DateTimePicker::make('ordered_at')
                    ->label('تاريخ الطلب')
                    ->required(),

                DateTimePicker::make('purchased_at')
                    ->label('تاريخ الشراء')
                    ->required(),

                DateTimePicker::make('received_at')
                    ->label('تاريخ الاستلام')
                    ->required(),

                TextInput::make('qty')
                    ->label('الكمية')
                    ->numeric()
                    ->required()
                    ->default(1)
                    ->live(onBlur: true)
                    ->afterStateUpdated(function (?string $state, Set $set, Get $get) {
                        $qty = (float) ($state ?? 0);
                        $unitPrice = (float) ($get('unit_price') ?? 0);
                        $set('total_amount', $qty * $unitPrice);
                    }),

                TextInput::make('unit_price')
                    ->label('سعر الوحدة')
                    ->numeric()
                    ->required()
                    ->live(onBlur: true)
                    ->afterStateUpdated(function (?string $state, Set $set, Get $get) {
                        $qty = (float) ($get('qty') ?? 0);
                        $unitPrice = (float) ($state ?? 0);
                        $set('total_amount', $qty * $unitPrice);
                    }),

                TextInput::make('total_amount')
                    ->label('المبلغ الإجمالي')
                    ->numeric()
                    ->disabled(),

                Select::make('currency')
                    ->label('العملة')
                    ->options([
                        'LYD' => 'دينار ليبي',
                        'USD' => 'دولار أمريكي',
                        'EUR' => 'يورو',
                    ])
                    ->required()
                    ->default('LYD'),

                TextInput::make('invoice_no')
                    ->label('رقم الفاتورة')
                    ->required()
                    ->numeric()
                    ->validationAttribute('رقم الفاتورة')
                    ->rules(['required', 'numeric', 'regex:/^\d{1,8}$/'])
                    ->validationMessages([
                        'required' => 'يجب إدخال رقم الفاتورة.',
                        'numeric' => 'يجب أن يكون رقم الفاتورة أرقاماً فقط.',
                        'regex' => 'يجب أن يكون رقم الفاتورة لا يزيد عن 8 أرقام.',
                    ])
                    ->extraInputAttributes(['maxlength' => '8'])
                    ->required(),

                TextInput::make('document_no')
                    ->label('رقم المستند')
                    ->required()
                    ->numeric()
                    ->validationAttribute('رقم المستند')
                    ->rules(['required', 'numeric', 'regex:/^\d{1,8}$/'])
                    ->validationMessages([
                        'required' => 'يجب إدخال رقم المستند.',
                        'numeric' => 'يجب أن يكون رقم المستند أرقاماً فقط.',
                        'regex' => 'يجب أن يكون رقم المستند لا يزيد عن 8 أرقام.',
                    ])
                    ->extraInputAttributes(['maxlength' => '8'])
                    ->required(),

                Select::make('status')
                    ->label('الحالة')
                    ->options([
                        'pending' => 'قيد الانتظار',
                        'ordered' => 'مطلوب',
                        'purchased' => 'تم الشراء',
                        'received' => 'مستلم',
                        'cancelled' => 'ملغي',
                    ])
                    ->required()
                    ->default('pending'),

                Textarea::make('notes')
                    ->label('ملاحظات')
                    ->rows(3),

                Hidden::make('created_by')
                    ->default(fn () => auth()->id()),
            ])->columns(2);
    }
}

