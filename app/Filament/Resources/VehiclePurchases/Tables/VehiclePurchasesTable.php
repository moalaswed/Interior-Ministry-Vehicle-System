<?php

namespace App\Filament\Resources\VehiclePurchases\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class VehiclePurchasesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('رقم الشراء')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('vp_no')
                    ->label('رقم طلب الشراء')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('vehicle_purchase_request.pr_no')
                    ->label('طلب الشراء')
                    ->formatStateUsing(function ($state, $record) {
                        if ($state) {
                            return $state;
                        }
                        // Fallback: try to get from relationship
                        if ($record && $record->vehicle_purchase_request) {
                            return $record->vehicle_purchase_request->pr_no ?? '-';
                        }
                        return '-';
                    })
                    ->searchable()
                    ->sortable(),
                TextColumn::make('purchase_order_id')
                    ->label('أمر الشراء')
                    ->formatStateUsing(function ($state) {
                        if (!$state) return '-';
                        $options = [
                            'minister' => 'وزير الداخلية',
                            'deputy_minister' => 'وكيل الوزارة',
                            'head_of_agency' => 'رئيس الجهة /المصلحة',
                        ];
                        return $options[$state] ?? $state;
                    })
                    ->searchable()
                    ->sortable(),
                TextColumn::make('vendor_id')
                    ->label('المورد')
                    ->formatStateUsing(function ($state) {
                        if (!$state) return '-';
                        $lookup = \App\Models\Lookup::find($state);
                        return $lookup ? $lookup->value : '-';
                    })
                    ->searchable()
                    ->sortable(),
                TextColumn::make('vehicle_id')
                    ->label('المركبة')
                    ->formatStateUsing(function ($state) {
                        if (!$state) return '-';
                        $lookup = \App\Models\Lookup::find($state);
                        return $lookup ? $lookup->value : '-';
                    })
                    ->searchable()
                    ->sortable(),
                TextColumn::make('vehicle_model')
                    ->label('موديل المركبة')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('qty')
                    ->label('الكمية')
                    ->numeric(locale: 'en')
                    ->sortable(),
                TextColumn::make('unit_price')
                    ->label('سعر الوحدة')
                    ->formatStateUsing(fn($state) => $state !== null
                        ? number_format((float) $state, 2, '.', ',') . ' LYD'
                        : '-')
                    ->sortable(),
                TextColumn::make('total_amount')
                    ->label('المبلغ الإجمالي')
                    ->getStateUsing(function ($record) {
                        if (!$record) {
                            return '-';
                        }

                        // Get values from record
                        $qty = $record->qty ?? 0;
                        $unitPrice = $record->unit_price ?? 0;
                        $currency = $record->currency ?? 'LYD';
                        $totalAmount = $record->total_amount;

                        // Use total_amount if available and not zero, otherwise calculate
                        $amount = null;
                        if ($totalAmount !== null && $totalAmount !== '' && $totalAmount != 0) {
                            $amount = (float)$totalAmount;
                        } else {
                            // Calculate from qty and unit_price
                            if ($qty > 0 && $unitPrice > 0) {
                                $amount = (float)$qty * (float)$unitPrice;
                            } else {
                                return '-';
                            }
                        }

                        // Format the amount
                        return number_format($amount, 2) . ' ' . $currency;
                    })
                    ->sortable(query: function ($query, string $direction): \Illuminate\Database\Eloquent\Builder {
                        return $query->orderBy('total_amount', $direction);
                    }),
                TextColumn::make('currency')
                    ->label('العملة')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('status')
                    ->label('الحالة')
                    ->formatStateUsing(fn (string $state): string => match($state) {
                        'pending' => 'قيد الانتظار',
                        'ordered' => 'مطلوب',
                        'purchased' => 'تم الشراء',
                        'received' => 'مستلم',
                        'cancelled' => 'ملغي',
                        default => $state,
                    })
                    ->badge()
                    ->color(fn (string $state): string => match($state) {
                        'pending' => 'warning',
                        'ordered' => 'info',
                        'purchased' => 'success',
                        'received' => 'success',
                        'cancelled' => 'danger',
                        default => 'gray',
                    })
                    ->searchable()
                    ->sortable(),
                TextColumn::make('ordered_at')
                    ->label('تاريخ الطلب')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('purchased_at')
                    ->label('تاريخ الشراء')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('received_at')
                    ->label('تاريخ الاستلام')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('invoice_no')
                    ->label('رقم الفاتورة')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('document_no')
                    ->label('رقم المستند')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('created_at')
                    ->label('تاريخ الإنشاء')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->label('تاريخ التحديث')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}

