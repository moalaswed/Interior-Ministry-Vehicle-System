<?php

namespace App\Filament\Resources\Warehouses\RelationManagers;

use App\Models\SparePart;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Actions\CreateAction;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;

class SparePartIssuesRelationManager extends RelationManager
{
    protected static string $relationship = 'sparePartIssues';

    protected static ?string $title = 'صرفات قطع الغيار';

    protected static ?string $recordTitleAttribute = 'id';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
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
                    ->preload(),

                TextInput::make('qty')
                    ->label('الكمية')
                    ->required()
                    ->numeric()
                    ->minValue(0.001)
                    ->step(0.001)
                    ->default(1),

                Select::make('issued_by')
                    ->label('صرف بواسطة')
                    ->required()
                    ->searchable()
                    ->relationship('issuedBy', 'name')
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
                    ->columnSpanFull(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('رقم الصرف')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('sparePart.name')
                    ->label('قطعة الغيار')
                    ->searchable()
                    ->sortable()
                    ->default('-'),

                TextColumn::make('sparePart.sku')
                    ->label('رمز القطعة (SKU)')
                    ->searchable()
                    ->sortable()
                    ->default('-')
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('qty')
                    ->label('الكمية')
                    ->sortable()
                    ->formatStateUsing(fn ($state, $record) => number_format($state, 3) . ' ' . ($record->sparePart->unit ?? ''))
                    ->alignEnd(),

                TextColumn::make('issuedBy.name')
                    ->label('صرف بواسطة')
                    ->searchable()
                    ->sortable()
                    ->default('-'),

                TextColumn::make('issue_date')
                    ->label('تاريخ الصرف')
                    ->date('Y-m-d')
                    ->sortable()
                    ->default('-'),

                TextColumn::make('status')
                    ->label('حالة القطعة')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'available' => 'success',
                        'issued' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'available' => 'متوفرة',
                        'issued' => 'مصروفة',
                        default => $state,
                    })
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('تاريخ الإنشاء')
                    ->dateTime('Y-m-d H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('inventoryTransactions_count')
                    ->label('عدد الحركات')
                    ->counts('inventoryTransactions')
                    ->badge()
                    ->color('info')
                    ->toggleable(),
            ])
            ->filters([
                SelectFilter::make('spare_part_id')
                    ->label('قطعة الغيار')
                    ->relationship('sparePart', 'name')
                    ->searchable()
                    ->preload(),

                SelectFilter::make('status')
                    ->label('حالة القطعة')
                    ->options([
                        'available' => 'متوفرة',
                        'issued' => 'مصروفة',
                    ]),
            ])
            ->headerActions([
                CreateAction::make()
                    ->label('إضافة صرف جديد')
                    ->modalHeading('إضافة صرف قطع غيار')
                    ->mutateFormDataUsing(function (array $data): array {
                        // تعيين warehouse_id تلقائياً من السجل الحالي
                        $data['warehouse_id'] = $this->ownerRecord->id;
                        
                        // توليد ID جديد
                        $lastId = \App\Models\SparePartIssue::max('id') ?? 0;
                        $data['id'] = $lastId + 1;

                        // التأكد من تعيين issue_date إذا لم يكن موجوداً
                        if (!isset($data['issue_date']) || empty($data['issue_date'])) {
                            $data['issue_date'] = now()->format('Y-m-d');
                        }

                        // التأكد من تعيين status إذا لم يكن موجوداً
                        if (!isset($data['status']) || empty($data['status'])) {
                            $data['status'] = 'issued';
                        }

                        return $data;
                    }),
            ])
            ->recordActions([
                EditAction::make()
                    ->modalHeading('تعديل صرف قطع غيار'),
                DeleteAction::make(),
            ])
            ->defaultSort('created_at', 'desc')
            ->heading('صرفات قطع الغيار من هذا المستودع')
            ->description('عرض وإدارة جميع صرفات قطع الغيار المرتبطة بهذا المستودع')
            ->emptyStateHeading('لا توجد صرفات قطع غيار')
            ->emptyStateDescription('قم بإضافة صرف جديد للبدء');
    }
}

