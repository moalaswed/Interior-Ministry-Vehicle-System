<?php

namespace App\Filament\Resources\Accidents\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use App\Models\Agency;

class AccidentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                DateTimePicker::make('accident_date')
                    ->label('تاريخ الحادث')
                    ->required()
                    ->displayFormat('d/m/Y H:i')
                    ->native(false)
                    ->validationAttribute('تاريخ الحادث')
                    ->validationMessages([
                        'required' => 'يجب إدخال تاريخ الحادث.',
                    ]),

                TextInput::make('accident_place')
                    ->label('مكان الحادث')
                    ->required()
                    ->maxLength(255)
                    ->validationAttribute('مكان الحادث')
                    ->validationMessages([
                        'required' => 'يجب إدخال مكان الحادث.',
                    ]),

                TextInput::make('driver_name')
                    ->label('اسم السائق')
                    ->required()
                    ->maxLength(150)
                    ->validationAttribute('اسم السائق')
                    ->validationMessages([
                        'required' => 'يجب إدخال اسم السائق.',
                    ]),

                TextInput::make('vehicle')
                    ->label('المركبة')
                    ->required()
                    ->maxLength(255)
                    ->validationAttribute('المركبة'),

                TextInput::make('license_plate')
                    ->label('رقم اللوحة')
                    ->required()
                    ->validationAttribute('رقم اللوحة')
                    ->rules(['required', 'regex:/^\d{1,13}$/'])
                    ->validationMessages([
                        'required' => 'يجب إدخال رقم اللوحة.',
                    ])
                    ->extraInputAttributes(['maxlength' => '13']),

                Select::make('agency_id')
                    ->label('الجهة')
                    ->required()
                    ->relationship('agency', 'agency_name')
                    ->searchable()
                    ->preload()
                    ->native(false)
                    ->validationAttribute('الجهة'),

                TextInput::make('belongs_to')
                    ->label('التابع الى:')
                    ->required()
                    ->maxLength(255)
                    ->validationAttribute('التابع الى'),

                TextInput::make('military_no')
                    ->label('الرقم العسكري')
                    ->numeric()
                    ->unique(ignoreRecord: true)
                    ->validationAttribute('الرقم العسكري')
                    ->rules(['numeric', 'regex:/^\d{1,8}$/'])
                    ->validationMessages([
                        'numeric' => 'يجب أن يكون الرقم العسكري أرقاماً فقط.',
                        'regex' => 'يجب أن يكون الرقم العسكري لا يزيد عن 8 أرقام.',
                    ])
                    ->extraInputAttributes(['maxlength' => '8']),

                TextInput::make('national_no')
                    ->label('الرقم الوطني')
                    ->numeric()
                    ->required()
                    ->validationAttribute('رقم الوطني')
                    ->rules(['required', 'numeric', 'regex:/^\d{12}$/'])
                    ->validationMessages([
                        'required' => 'يجب إدخال رقم الوطني.',
                        'numeric' => 'يجب أن يكون رقم الوطني أرقاماً فقط.',
                        'regex' => 'يجب أن يكون رقم الوطني 12 رقم بالضبط.',
                    ])
                    ->extraInputAttributes(['maxlength' => '12'])
                    ->unique(ignoreRecord: true),

                TextInput::make('accident_type')
                    ->label('نوع الحادث')
                    ->required()
                    ->maxLength(80),

                Select::make('severity')
                    ->label('شدة الحادث')
                    ->required()
                    ->options([
                        'MINOR' => 'بسيط',
                        'MODERATE' => 'متوسط',
                        'SEVERE' => 'شديد',
                        'FATAL' => 'مميت',
                    ])
                    ->native(false),

                TextInput::make('casualties_count')
                    ->label('عدد الإصابات')
                    ->numeric()
                    ->minValue(0)
                    ->validationAttribute('عدد الإصابات'),

                Textarea::make('damages_description')
                    ->label('وصف الأضرار')
                    ->required()
                    ->rows(4)
                    ->columnSpanFull(),

                TextInput::make('police_report_no')
                    ->label('رقم تقرير الشرطة')
                    ->required()    
                    ->maxLength(80)
                    ->validationAttribute('رقم تقرير الشرطة'),

                Textarea::make('notes')
                    ->label('ملاحظات')
                    ->rows(3)
                    ->columnSpanFull(),

                FileUpload::make('images')
                    ->label('صور الحادث')
                    ->image()
                    ->multiple()
                    ->directory('accidents')
                    ->disk('public')
                    ->visibility('public')
                    ->imageEditor()
                    ->imageEditorAspectRatios([
                        null,
                        '16:9',
                        '4:3',
                        '1:1',
                    ])
                    ->maxFiles(10)
                    ->minFiles(0)
                    ->acceptedFileTypes(['image/*'])
                    ->helperText('يمكنك رفع حتى 10 صور')
                    ->downloadable()
                    ->openable()
                    ->previewable()
                    ->columnSpanFull(),
            ]);
    }
}

