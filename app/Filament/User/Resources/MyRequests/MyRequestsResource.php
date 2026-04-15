<?php

namespace App\Filament\User\Resources\MyRequests;

use App\Filament\User\Resources\MyRequests\Pages\ListMyRequests;
use App\Models\MovementRequest;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class MyRequestsResource extends Resource
{
    protected static ?string $model = MovementRequest::class;

    protected static ?string $navigationLabel = 'طلباتي';

    protected static ?string $modelLabel = 'طلب';

    protected static ?string $pluralModelLabel = 'طلباتي';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;

    public static function getNavigationGroup(): ?string
    {
        return 'الطلبات';
    }

    public static function shouldRegisterNavigation(): bool
    {
        return false;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                \Filament\Tables\Columns\TextColumn::make('id')
                    ->label('رقم الطلب')
                    ->sortable(),
                \Filament\Tables\Columns\TextColumn::make('request_type')
                    ->label('نوع الطلب')
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'DISPATCH' => 'إرسالية',
                        'ASSIGNMENT' => 'تكليف',
                        default => $state,
                    }),
                \Filament\Tables\Columns\TextColumn::make('request_date')
                    ->label('تاريخ الطلب')
                    ->date('Y-m-d'),
                \Filament\Tables\Columns\TextColumn::make('status')
                    ->label('الحالة')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'APPROVED' => 'success',
                        'PENDING' => 'warning',
                        'REJECTED' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'DRAFT' => 'مسودة',
                        'PENDING' => 'قيد الانتظار',
                        'APPROVED' => 'موافق عليه',
                        'REJECTED' => 'مرفوض',
                        'IN_PROGRESS' => 'قيد التنفيذ',
                        'COMPLETED' => 'مكتمل',
                        'CANCELLED' => 'ملغي',
                        default => $state,
                    }),
            ])
            ->filters([
                //
            ])
            ->actions([
                //
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
    {
        return parent::getEloquentQuery()
            ->where('created_by', auth()->id()); // Only show requests created by current user
    }

    public static function getPages(): array
    {
        return [
            'index' => ListMyRequests::route('/'),
        ];
    }
}