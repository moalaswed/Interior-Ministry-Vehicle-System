<?php

namespace App\Filament\Resources\Drivers\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class DriverForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('driver_type')
                    ->label('نوع السائق')
                    ->options([
                        'ضابط' => 'ضابط',
                        'ضابط صف' => 'ضابط صف',
                        'موظف' => 'موظف',
                    ])
                    ->required()
                    ->live()
                    ->native(false),
                
                TextInput::make('full_name')
                    ->label(fn ($get) => match($get('driver_type')) {
                        'ضابط' => 'اسم الضابط',
                        'ضابط صف' => 'اسم ضابط الصف',
                        'موظف' => 'اسم الموظف',
                        default => 'الاسم',
                    })
                    ->required()
                    ->visible(fn ($get) => !empty($get('driver_type'))),
                
                TextInput::make('rank')
                    ->label('الرتبة')
                    ->required()
                    ->visible(fn ($get) => !empty($get('driver_type'))),
                
                TextInput::make('military_no')
                    ->label('الرقم العسكري')
                    ->required()
                    ->numeric()
                    ->validationAttribute('رقم العسكري')
                    ->rules(['required', 'numeric', 'regex:/^\d{1,8}$/'])
                    ->validationMessages([
                        'required' => 'يجب إدخال رقم العسكري.',
                        'numeric' => 'يجب أن يكون رقم العسكري أرقاماً فقط.',
                        'regex' => 'يجب أن يكون رقم العسكري لا يزيد عن 8 أرقام.',
                    ])
                    ->extraInputAttributes(['maxlength' => '8'])
                    ->visible(fn ($get) => $get('driver_type') === 'ضابط صف'),
                
                TextInput::make('national_no')
                    ->label('الرقم الوطني')
                    ->required()
                    ->numeric()
                    ->validationAttribute('رقم الوطني')
                    ->rules(['required', 'numeric', 'regex:/^\d{12}$/'])
                    ->validationMessages([
                        'required' => 'يجب إدخال رقم الوطني.',
                        'numeric' => 'يجب أن يكون رقم الوطني أرقاماً فقط.',
                        'regex' => 'يجب أن يكون رقم الوطني 12 رقم بالضبط.',
                    ])
                    ->extraInputAttributes(['maxlength' => '12'])
                    ->visible(fn ($get) => in_array($get('driver_type'), ['ضابط', 'موظف'])),
                
                Select::make('agency_id')
                    ->label('الجهة')
                    ->relationship('agency', 'agency_name')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->visible(fn ($get) => !empty($get('driver_type'))),
                
                TextInput::make('phone')
                    ->label('الهاتف')
                    ->tel()
                    ->default(null)
                    ->visible(fn ($get) => !empty($get('driver_type'))),
                
                Textarea::make('notes')
                    ->label('الملاحظات')
                    ->default(null)
                    ->columnSpanFull()
                    ->visible(fn ($get) => !empty($get('driver_type'))),
                
                Toggle::make('is_active')
                    ->label('الحالة')
                    ->required()
                    ->visible(fn ($get) => !empty($get('driver_type'))),
            ]);
    }
}
