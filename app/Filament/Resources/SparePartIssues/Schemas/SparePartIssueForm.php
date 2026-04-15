<?php

namespace App\Filament\Resources\SparePartIssues\Schemas;

use App\Models\SparePart;
use App\Models\User;
use App\Models\Warehouse;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class SparePartIssueForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('warehouse_id')
                    ->label('المستودع')
                    ->required()
                    ->searchable()
                    ->options(function () {
                        return Warehouse::query()
                            ->get()
                            ->mapWithKeys(function ($warehouse) {
                                return [$warehouse->id => $warehouse->name];
                            });
                    })
                    ->reactive()
                    ->afterStateUpdated(fn ($state, callable $set) => $set('warehouse_id', $state)),

                Select::make('spare_part_id')
                    ->label('قطعة الغيار')
                    ->required()
                    ->searchable()
                    ->options(function () {
                        return SparePart::query()
                            ->get()
                            ->mapWithKeys(function ($part) {
                                return [$part->id => "{$part->name} ({$part->sku})"];
                            });
                    })
                    ->reactive()
                    ->afterStateUpdated(fn ($state, callable $set) => $set('spare_part_id', $state)),

                TextInput::make('qty')
                    ->label('الكمية')
                    ->required()
                    ->numeric()
                    ->minValue(0.001)
                    ->step(0.001)
                    ->default(1)
                    ->helperText('أدخل الكمية المطلوب صرفها'),

                Select::make('issued_by')
                    ->label('صرف بواسطة')
                    ->required()
                    ->searchable()
                    ->options(function () {
                        return User::query()
                            ->get()
                            ->mapWithKeys(function ($user) {
                                return [$user->id => $user->name];
                            });
                    })
                    ->default(fn () => auth()->id()),

                DatePicker::make('issue_date')
                    ->label('تاريخ الصرف')
                    ->required()
                    ->default(now())
                    ->displayFormat('Y-m-d')
                    ->helperText('تاريخ صرف قطعة الغيار'),

                Select::make('status')
                    ->label('حالة القطعة')
                    ->required()
                    ->options([
                        'available' => 'متوفرة',
                        'issued' => 'مصروفة',
                    ])
                    ->default('issued')
                    ->helperText('حالة قطعة الغيار'),

                Textarea::make('notes')
                    ->label('ملاحظات')
                    ->rows(3)
                    ->columnSpanFull()
                    ->placeholder('أي ملاحظات إضافية حول عملية الصرف...'),
            ]);
    }
}

