<?php

namespace App\Filament\Pages\Reports\General;

use App\Exports\ReportExport;
use App\Models\Agency;
use App\Models\Driver;
use App\Models\Lookup;
use App\Models\Report;
use App\Models\Vehicle;
use App\Models\Warehouse;
use App\Models\SparePart;
use App\Services\ReportDataService;
use ArPHP\I18N\Arabic;
use BackedEnum;
use Barryvdh\DomPDF\Facade\Pdf;
use Filament\Actions\Action;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Maatwebsite\Excel\Facades\Excel;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;

class GeneralReportsIndex extends Page implements HasTable
{
    use InteractsWithTable;

    protected static ?string $navigationLabel = 'تقارير عامة';

    protected static \UnitEnum|string|null $navigationGroup = 'التقارير';

    protected static string|BackedEnum|null $navigationIcon = null;

    protected static ?int $navigationSort = 1;

    protected static ?string $title = 'تقارير عامة';

    protected string $view = 'filament.pages.reports.general.general-reports-index';

    public function table(Table $table): Table
    {
        return $table
            ->query(Report::query())
            ->columns([
            TextColumn::make('type')
            ->label('نوع التقرير')
            ->formatStateUsing(fn($state) => Report::TYPES[$state] ?? $state)
            ->searchable()
            ->sortable(),

            TextColumn::make('title')
            ->label('العنوان')
            ->searchable()
            ->sortable(),

            TextColumn::make('created_at')
            ->label('تاريخ الإنشاء')
            ->formatStateUsing(function ($state) {
            if (!$state) {
                return '';
            }
            // Convert to Libya timezone (UTC+2)
            $libyaTime = $state->setTimezone(new \DateTimeZone('+02:00'));
            return $libyaTime->format('Y-m-d H:i');
        })
            ->sortable(),

            TextColumn::make('creator.name')
            ->label('أنشأ بواسطة')
            ->default('غير محدد')
            ->sortable(),
        ])
            ->recordActions([
            Action::make('export_pdf')
            ->label('تصدير PDF')
            ->icon('heroicon-o-arrow-right')
            ->iconPosition('after')
            ->extraAttributes([
                'class' => 'pdf-export-button',
            ])
            ->action(function (Report $record) {
            return $this->exportToPdf($record);
        }),
        ])
            ->toolbarActions([
            Action::make('create')
            ->label('إضافة تقرير جديد')
            ->icon('heroicon-o-plus')
            ->color('primary')
            ->form(function () {
            $components = [
                    Select::make('type')
                    ->label('نوع التقرير')
                    ->options(Report::TYPES)
                    ->required()
                    ->native(false)
                    ->live()
                    ->afterStateUpdated(fn($state, $set) => $set('report_data', [])),

                    TextInput::make('title')
                    ->label('عنوان التقرير')
                    ->required()
                    ->maxLength(255),
                ];

            // Fields for "تقرير عن المركبات المصروفة" (disbursed_vehicles)
            $components[] = Select::make('agencies_temp')
                ->label('الجهات')
                ->options(fn() => Agency::query()->pluck('agency_name', 'id')->toArray())
                ->searchable()
                ->preload()
                ->multiple()
                ->dehydrated(true)
                ->helperText('اختر الجهات للفلترة - سيتم عرض السجلات التي تحتوي على الجهات المحددة فقط')
                ->placeholder('اختر الجهات')
                ->visible(fn($get) => $get('type') === 'disbursed_vehicles');

            // Use a flat field for vehicle_filter to make it easier to track
            $components[] = Select::make('vehicle_filter_temp')
                ->label('المركبات')
                ->options([
                    'all' => 'جميع المركبات',
                    'specific' => 'مركبات معينة',
                ])
                ->default('all')
                ->native(false)
                ->live()
                ->dehydrated(false)
                ->afterStateUpdated(function ($state, $set) {
                $set('report_data.vehicle_filter', $state);
                if ($state === 'all') {
                    $set('report_data.vehicles', null);
                }
            }
            )
                ->visible(fn($get) => $get('type') === 'disbursed_vehicles');

            $components[] = Select::make('vehicle_types_temp')
                ->label('نوع المركبة')
                ->options(fn() => \App\Models\Vehicle::query()
            ->whereNotNull('vehicle_type')
            ->distinct()
            ->pluck('vehicle_type', 'vehicle_type')
            ->toArray())
                ->searchable()
                ->preload()
                ->multiple()
                ->dehydrated(true)
                ->helperText('اختر نوع المركبة للفلترة (مثال: كيا) - سيتم عرض السجلات التي تحتوي على نوع المركبة المحدد فقط')
                ->placeholder('اختر نوع المركبة')
                ->visible(function ($get) {
                $type = $get('type');
                if ($type !== 'disbursed_vehicles') {
                    return false;
                }

                $vehicleFilter = $get('vehicle_filter_temp') ?? 'all';
                return $vehicleFilter === 'specific';
            }
            );


            $components[] = DatePicker::make('disbursement_date_from')
                ->label('تاريخ الصرف من')
                ->displayFormat('d/m/Y')
                ->format('Y-m-d')
                ->native(false)
                ->helperText('اختر تاريخ البداية للتصفية')
                ->placeholder('اختر التاريخ')
                ->visible(fn($get) => $get('type') === 'disbursed_vehicles');

            $components[] = DatePicker::make('disbursement_date_to')
                ->label('تاريخ الصرف إلى')
                ->displayFormat('d/m/Y')
                ->format('Y-m-d')
                ->native(false)
                ->helperText('اختر تاريخ النهاية للتصفية')
                ->placeholder('اختر التاريخ')
                ->visible(fn($get) => $get('type') === 'disbursed_vehicles');


            // Fields for "تقرير المركبات المرخصة والمؤمنة" (licensed_insured_vehicles)
            $components[] = DatePicker::make('date_from')
                ->label('تاريخ من')
                ->displayFormat('d/m/Y')
                ->format('Y-m-d')
                ->native(false)
                ->helperText('اختر تاريخ البداية للتصفية')
                ->placeholder('اختر التاريخ')
                ->visible(fn($get) => $get('type') === 'licensed_insured_vehicles');

            $components[] = DatePicker::make('date_to')
                ->label('تاريخ إلى')
                ->displayFormat('d/m/Y')
                ->format('Y-m-d')
                ->native(false)
                ->helperText('اختر تاريخ النهاية للتصفية')
                ->placeholder('اختر التاريخ')
                ->visible(fn($get) => $get('type') === 'licensed_insured_vehicles');

            $components[] = Select::make('license_status_temp')
                ->label('حالة الرخصة')
                ->options([
                    'ACTIVE' => 'نشط',
                    'EXPIRED' => 'منتهي',
                ])
                ->native(false)
                ->dehydrated(true)
                ->visible(fn($get) => $get('type') === 'licensed_insured_vehicles');

            $components[] = Select::make('insurance_status_temp')
                ->label('حالة التأمين')
                ->options([
                    'ACTIVE' => 'نشط',
                    'EXPIRED' => 'منتهي',
                ])
                ->native(false)
                ->dehydrated(true)
                ->visible(fn($get) => $get('type') === 'licensed_insured_vehicles');

            // Fields for "تقرير عن الصيانة" (maintenance)
            $components[] = DatePicker::make('date_from')
                ->label('تاريخ من')
                ->displayFormat('d/m/Y')
                ->format('Y-m-d')
                ->native(false)
                ->helperText('اختر تاريخ البداية للتصفية')
                ->placeholder('اختر التاريخ')
                ->visible(fn($get) => $get('type') === 'maintenance');

            $components[] = DatePicker::make('date_to')
                ->label('تاريخ إلى')
                ->displayFormat('d/m/Y')
                ->format('Y-m-d')
                ->native(false)
                ->helperText('اختر تاريخ النهاية للتصفية')
                ->placeholder('اختر التاريخ')
                ->visible(fn($get) => $get('type') === 'maintenance');

            $components[] = Select::make('status_temp_maintenance')
                ->label('الحالة')
                ->options([
                    'OPEN' => 'مفتوح',
                    'IN_PROGRESS' => 'قيد التنفيذ',
                    'WAITING_PARTS' => 'في انتظار قطع الغيار',
                    'CLOSED' => 'مغلق',
                    'CANCELLED' => 'ملغي',
                ])
                ->native(false)
                ->dehydrated(true)
                ->visible(fn($get) => $get('type') === 'maintenance');

            $components[] = Select::make('wo_type_temp_maintenance')
                ->label('نوع الصيانة')
                ->options(function () {
                return \App\Models\Lookup::where('type', \App\Models\Lookup::MAINTENANCE_TYPE)
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->pluck('value', 'value')
                ->toArray();
            }
            )
                ->searchable()
                ->native(false)
                ->dehydrated(true)
                ->visible(fn($get) => $get('type') === 'maintenance');

            // Fields for "تقرير عن قطع الغيار" (spare_parts)
            $components[] = Select::make('warehouses_temp_spare_parts')
                ->label('المستودعات')
                ->options(fn() => Warehouse::query()->pluck('name', 'id')->toArray())
                ->searchable()
                ->preload()
                ->multiple()
                ->dehydrated(true)
                ->helperText('اختر المستودعات للفلترة - سيتم عرض السجلات التي تحتوي على المستودعات المحددة فقط')
                ->placeholder('اختر المستودعات')
                ->visible(fn($get) => $get('type') === 'spare_parts');

            $components[] = Select::make('spare_part_filter_temp')
                ->label('قطع الغيار')
                ->options([
                    'all' => 'جميع قطع الغيار',
                    'specific' => 'قطع غيار معينة',
                ])
                ->default('all')
                ->native(false)
                ->live()
                ->dehydrated(false)
                ->afterStateUpdated(function ($state, $set) {
                $set('report_data.spare_part_filter', $state);
                if ($state === 'all') {
                    $set('spare_parts_temp', null);
                }
            }
            )
                ->visible(fn($get) => $get('type') === 'spare_parts');

            $components[] = Select::make('spare_parts_temp')
                ->label('اختر قطع الغيار')
                ->options(fn() => SparePart::query()
            ->get()
            ->mapWithKeys(fn($part) => [
            $part->id => "{$part->name} ({$part->sku})"
            ])
            ->toArray())
                ->searchable()
                ->preload()
                ->multiple()
                ->native(false)
                ->dehydrated(true)
                ->helperText('اختر قطع الغيار للفلترة - سيتم عرض السجلات التي تحتوي على قطع الغيار المحددة فقط')
                ->placeholder('اختر قطع الغيار')
                ->visible(function ($get) {
                $type = $get('type');
                if ($type !== 'spare_parts') {
                    return false;
                }

                $sparePartFilter = $get('spare_part_filter_temp') ?? 'all';
                return $sparePartFilter === 'specific';
            }
            );

            $components[] = DatePicker::make('date_from')
                ->label('تاريخ من')
                ->displayFormat('d/m/Y')
                ->format('Y-m-d')
                ->native(false)
                ->helperText('اختر تاريخ البداية للتصفية')
                ->placeholder('اختر التاريخ')
                ->visible(fn($get) => $get('type') === 'spare_parts');

            $components[] = DatePicker::make('date_to')
                ->label('تاريخ إلى')
                ->displayFormat('d/m/Y')
                ->format('Y-m-d')
                ->native(false)
                ->helperText('اختر تاريخ النهاية للتصفية')
                ->placeholder('اختر التاريخ')
                ->visible(fn($get) => $get('type') === 'spare_parts');

            $components[] = Select::make('status_temp_spare_parts')
                ->label('الحالة')
                ->options([
                    'available' => 'متوفرة',
                    'issued' => 'مصروفة',
                ])
                ->native(false)
                ->dehydrated(true)
                ->helperText('اختر الحالة للفلترة - سيتم عرض السجلات التي تحتوي على الحالة المحددة فقط')
                ->placeholder('اختر الحالة')
                ->visible(fn($get) => $get('type') === 'spare_parts');

            // Fields for "تقرير عن السائقين" (drivers)
            $components[] = Select::make('agencies_temp_drivers')
                ->label('الجهات')
                ->options(fn() => Agency::query()->pluck('agency_name', 'id')->toArray())
                ->searchable()
                ->preload()
                ->multiple()
                ->dehydrated(true)
                ->helperText('اختر الجهات للفلترة - سيتم عرض السجلات التي تحتوي على الجهات المحددة فقط')
                ->placeholder('اختر الجهات')
                ->visible(fn($get) => $get('type') === 'drivers');

            $components[] = Select::make('is_active_temp_drivers')
                ->label('الحالة')
                ->options([
                    '1' => 'نشط',
                    '0' => 'غير نشط',
                ])
                ->native(false)
                ->dehydrated(true)
                ->helperText('اختر الحالة للفلترة - سيتم عرض السجلات التي تحتوي على الحالة المحددة فقط')
                ->placeholder('اختر الحالة')
                ->visible(fn($get) => $get('type') === 'drivers');

            // Fields for "تقرير عن الحوادث" (accidents)
            $components[] = DatePicker::make('date_from')
                ->label('تاريخ من')
                ->displayFormat('d/m/Y')
                ->format('Y-m-d')
                ->native(false)
                ->helperText('اختر تاريخ البداية للتصفية')
                ->placeholder('اختر التاريخ')
                ->visible(fn($get) => $get('type') === 'accidents');

            $components[] = DatePicker::make('date_to')
                ->label('تاريخ إلى')
                ->displayFormat('d/m/Y')
                ->format('Y-m-d')
                ->native(false)
                ->helperText('اختر تاريخ النهاية للتصفية')
                ->placeholder('اختر التاريخ')
                ->visible(fn($get) => $get('type') === 'accidents');

            // Fields for "تقرير عن المركبات المخردة" (scrapped_vehicles)
            $components[] = Select::make('agencies_temp_scrapped')
                ->label('الجهات')
                ->options(fn() => Agency::query()->pluck('agency_name', 'id')->toArray())
                ->searchable()
                ->preload()
                ->multiple()
                ->dehydrated(true)
                ->helperText('اختر الجهات للفلترة - سيتم عرض السجلات التي تحتوي على الجهات المحددة فقط')
                ->placeholder('اختر الجهات')
                ->visible(fn($get) => $get('type') === 'scrapped_vehicles');

            $components[] = DatePicker::make('date_from')
                ->label('تاريخ من')
                ->displayFormat('d/m/Y')
                ->format('Y-m-d')
                ->native(false)
                ->helperText('اختر تاريخ البداية للتصفية')
                ->placeholder('اختر التاريخ')
                ->visible(fn($get) => $get('type') === 'scrapped_vehicles');

            $components[] = DatePicker::make('date_to')
                ->label('تاريخ إلى')
                ->displayFormat('d/m/Y')
                ->format('Y-m-d')
                ->native(false)
                ->helperText('اختر تاريخ النهاية للتصفية')
                ->placeholder('اختر التاريخ')
                ->visible(fn($get) => $get('type') === 'scrapped_vehicles');

            // Move description to the end
            $components[] = Textarea::make('description')
                ->label('الوصف')
                ->rows(3);

            return $components;
        })
            ->action(function (array $data) {
            // Log EVERYTHING that comes from the form
            \Log::info('🔍 COMPLETE FORM DATA RECEIVED', [
                    'all_data' => $data,
                    'all_keys' => array_keys($data),
                    'type' => $data['type'] ?? 'not set',
                    'title' => $data['title'] ?? 'not set',
                    'has_report_data' => isset($data['report_data']),
                    'report_data' => $data['report_data'] ?? 'NOT SET',
                ]);

            $reportData = $data['report_data'] ?? [];

            // WORKAROUND: Manually extract date values from anywhere in the $data array
            // This is a fix for Filament's DatePicker dehydration issue with nested fields
            $dateFields = [
                    'disbursement_date_from',
                    'disbursement_date_to',
                    'receipt_date',
                    'expires_at_from',
                    'expires_at_to',
                    'opened_at_from',
                    'opened_at_to',
                    'closed_at_from',
                    'closed_at_to',
                    'issue_date_from',
                    'issue_date_to',
                    'license_expires_at_from',
                    'license_expires_at_to',
                    'assignment_date_from',
                    'assignment_date_to',
                    'accident_date_from',
                    'accident_date_to',
                    'decommission_date_from',
                    'decommission_date_to',
                    'acquired_date_from',
                    'acquired_date_to',
                    'date_from',
                    'date_to',
                ];

            foreach ($dateFields as $field) {
                // Check if the field exists directly in $data
                if (isset($data[$field]) && !empty($data[$field])) {
                    $reportData[$field] = $data[$field];
                    \Log::info("Found date field '$field' in root data", ['value' => $data[$field]]);
                }

                // Check if it exists with report_data. prefix
                $prefixedField = "report_data.$field";
                if (isset($data[$prefixedField]) && !empty($data[$prefixedField])) {
                    $reportData[$field] = $data[$prefixedField];
                    \Log::info("Found date field '$prefixedField' in data", ['value' => $data[$prefixedField]]);
                }
            }

            // Handle vehicle_types - ensure it's properly extracted from nested structure
            // The issue is that Filament might send empty array [] when nothing is selected
            // but we need to preserve the array structure even if empty
            if (isset($data['report_data']['vehicle_types'])) {
                $reportData['vehicle_types'] = $data['report_data']['vehicle_types'];
                \Log::info('Found vehicle_types in report_data', [
                        'vehicle_types' => $reportData['vehicle_types'],
                        'is_array' => is_array($reportData['vehicle_types']),
                        'count' => is_array($reportData['vehicle_types']) ? count($reportData['vehicle_types']) : 'N/A',
                    ]);
            }
            elseif (isset($data['vehicle_types'])) {
                $reportData['vehicle_types'] = $data['vehicle_types'];
                \Log::info('Found vehicle_types in root data', [
                        'vehicle_types' => $reportData['vehicle_types'],
                        'count' => is_array($reportData['vehicle_types']) ? count($reportData['vehicle_types']) : 'N/A',
                    ]);
            }
            elseif (isset($data['report_data.vehicle_types'])) {
                $reportData['vehicle_types'] = $data['report_data.vehicle_types'];
                \Log::info('Found vehicle_types with report_data. prefix', [
                        'vehicle_types' => $reportData['vehicle_types'],
                        'count' => is_array($reportData['vehicle_types']) ? count($reportData['vehicle_types']) : 'N/A',
                    ]);
            }
            else {
                // If not found anywhere, set to empty array to maintain structure
                $reportData['vehicle_types'] = [];
                \Log::warning('vehicle_types not found in any location, setting to empty array', [
                        'all_data_keys' => array_keys($data),
                        'report_data_keys' => isset($data['report_data']) && is_array($data['report_data']) ? array_keys($data['report_data']) : 'not array',
                    ]);
            }

            // Explicitly extract license_status and insurance_status
            // Check temp fields first (similar to agencies_temp pattern)
            if (isset($data['license_status_temp']) && !empty($data['license_status_temp'])) {
                $reportData['license_status'] = $data['license_status_temp'];
                \Log::info('✅ Found license_status_temp and mapped to report_data.license_status', [
                        'license_status' => $reportData['license_status'],
                    ]);
            }
            elseif (isset($data['report_data']['license_status']) && !empty($data['report_data']['license_status'])) {
                $reportData['license_status'] = $data['report_data']['license_status'];
                \Log::info('✅ Found license_status in report_data', [
                        'license_status' => $reportData['license_status'],
                    ]);
            }
            elseif (isset($data['license_status']) && !empty($data['license_status'])) {
                $reportData['license_status'] = $data['license_status'];
                \Log::info('✅ Found license_status in root data', [
                        'license_status' => $reportData['license_status'],
                    ]);
            }
            else {
                \Log::warning('❌ license_status not found in any location', [
                        'all_keys' => array_keys($data),
                        'has_license_status_temp' => isset($data['license_status_temp']),
                        'license_status_temp' => $data['license_status_temp'] ?? 'not set',
                    ]);
            }

            if (isset($data['insurance_status_temp']) && !empty($data['insurance_status_temp'])) {
                $reportData['insurance_status'] = $data['insurance_status_temp'];
                \Log::info('✅ Found insurance_status_temp and mapped to report_data.insurance_status', [
                        'insurance_status' => $reportData['insurance_status'],
                    ]);
            }
            elseif (isset($data['report_data']['insurance_status']) && !empty($data['report_data']['insurance_status'])) {
                $reportData['insurance_status'] = $data['report_data']['insurance_status'];
                \Log::info('✅ Found insurance_status in report_data', [
                        'insurance_status' => $reportData['insurance_status'],
                    ]);
            }
            elseif (isset($data['insurance_status']) && !empty($data['insurance_status'])) {
                $reportData['insurance_status'] = $data['insurance_status'];
                \Log::info('✅ Found insurance_status in root data', [
                        'insurance_status' => $reportData['insurance_status'],
                    ]);
            }
            else {
                \Log::warning('❌ insurance_status not found in any location', [
                        'all_keys' => array_keys($data),
                        'has_insurance_status_temp' => isset($data['insurance_status_temp']),
                        'insurance_status_temp' => $data['insurance_status_temp'] ?? 'not set',
                    ]);
            }

            // Log the incoming data for debugging
            \Log::info('Report creation data received', [
                    'type' => $data['type'] ?? 'unknown',
                    'reportData' => $reportData,
                    'reportData_keys' => array_keys($reportData),
                    'vehicle_types_in_reportData' => $reportData['vehicle_types'] ?? 'not set',
                    'vehicle_types_count' => is_array($reportData['vehicle_types'] ?? null) ? count($reportData['vehicle_types']) : 'N/A',
                    'license_status' => $reportData['license_status'] ?? 'not set',
                    'insurance_status' => $reportData['insurance_status'] ?? 'not set',
                ]);

            // Map the temporary vehicle_filter_temp to report_data.vehicle_filter for disbursed_vehicles
            if (isset($data['vehicle_filter_temp'])) {
                $reportData['vehicle_filter'] = $data['vehicle_filter_temp'];
            }

            // Map the temporary agencies_temp to report_data.agencies for disbursed_vehicles
            if (isset($data['agencies_temp'])) {
                if (is_array($data['agencies_temp']) && count($data['agencies_temp']) > 0) {
                    $reportData['agencies'] = $data['agencies_temp'];
                    \Log::info('✅ Found agencies_temp and mapped to report_data.agencies', [
                            'agencies' => $reportData['agencies'],
                            'count' => count($reportData['agencies']),
                        ]);
                }
                else {
                    $reportData['agencies'] = [];
                    \Log::info('Found agencies_temp but it is empty', [
                            'agencies_temp' => $data['agencies_temp'],
                        ]);
                }
            }


            // Map agencies_temp_drivers for drivers
            if (isset($data['agencies_temp_drivers'])) {
                if (is_array($data['agencies_temp_drivers']) && count($data['agencies_temp_drivers']) > 0) {
                    $reportData['agencies'] = $data['agencies_temp_drivers'];
                    \Log::info('✅ Found agencies_temp_drivers and mapped to report_data.agencies', [
                            'agencies' => $reportData['agencies'],
                            'count' => count($reportData['agencies']),
                        ]);
                }
                else {
                    $reportData['agencies'] = [];
                }
            }
            elseif (isset($data['report_data']['agencies']) && is_array($data['report_data']['agencies']) && count($data['report_data']['agencies']) > 0) {
                $reportData['agencies'] = $data['report_data']['agencies'];
                \Log::info('✅ Found agencies in report_data', [
                        'agencies' => $reportData['agencies'],
                        'count' => count($reportData['agencies']),
                    ]);
            }

            // Map is_active_temp_drivers for drivers
            if (isset($data['is_active_temp_drivers']) && $data['is_active_temp_drivers'] !== '') {
                $reportData['is_active'] = $data['is_active_temp_drivers'];
                \Log::info('✅ Found is_active_temp_drivers and mapped to report_data.is_active', [
                        'is_active' => $reportData['is_active'],
                    ]);
            }
            elseif (isset($data['report_data']['is_active']) && $data['report_data']['is_active'] !== '') {
                $reportData['is_active'] = $data['report_data']['is_active'];
                \Log::info('✅ Found is_active in report_data', [
                        'is_active' => $reportData['is_active'],
                    ]);
            }


            // Map agencies_temp_scrapped for scrapped_vehicles
            if (isset($data['agencies_temp_scrapped'])) {
                if (is_array($data['agencies_temp_scrapped']) && count($data['agencies_temp_scrapped']) > 0) {
                    $reportData['agencies'] = $data['agencies_temp_scrapped'];
                    \Log::info('✅ Found agencies_temp_scrapped and mapped to report_data.agencies', [
                            'agencies' => $reportData['agencies'],
                            'count' => count($reportData['agencies']),
                        ]);
                }
                else {
                    $reportData['agencies'] = [];
                }
            }
            elseif (isset($data['report_data']['agencies']) && is_array($data['report_data']['agencies']) && count($data['report_data']['agencies']) > 0) {
                $reportData['agencies'] = $data['report_data']['agencies'];
                \Log::info('✅ Found agencies in report_data', [
                        'agencies' => $reportData['agencies'],
                        'count' => count($reportData['agencies']),
                    ]);
            }

            // Map the temporary vehicle_types_temp to report_data.vehicle_types for disbursed_vehicles
            if (isset($data['vehicle_types_temp'])) {
                if (is_array($data['vehicle_types_temp']) && count($data['vehicle_types_temp']) > 0) {
                    $reportData['vehicle_types'] = $data['vehicle_types_temp'];
                    \Log::info('✅ Found vehicle_types_temp and mapped to report_data.vehicle_types', [
                            'vehicle_types' => $reportData['vehicle_types'],
                            'count' => count($reportData['vehicle_types']),
                        ]);
                }
                else {
                    $reportData['vehicle_types'] = [];
                    \Log::info('Found vehicle_types_temp but it is empty', [
                            'vehicle_types_temp' => $data['vehicle_types_temp'],
                        ]);
                }
            }
            else {
                \Log::warning('vehicle_types_temp not found in form data', [
                        'all_keys' => array_keys($data),
                    ]);
            }

            // Map warehouses_temp_spare_parts for spare_parts
            if (isset($data['warehouses_temp_spare_parts'])) {
                if (is_array($data['warehouses_temp_spare_parts']) && count($data['warehouses_temp_spare_parts']) > 0) {
                    $reportData['warehouses'] = $data['warehouses_temp_spare_parts'];
                    \Log::info('✅ Found warehouses_temp_spare_parts and mapped to report_data.warehouses', [
                            'warehouses' => $reportData['warehouses'],
                            'count' => count($reportData['warehouses']),
                        ]);
                }
                else {
                    $reportData['warehouses'] = [];
                }
            }
            elseif (isset($data['report_data']['warehouses']) && is_array($data['report_data']['warehouses']) && count($data['report_data']['warehouses']) > 0) {
                $reportData['warehouses'] = $data['report_data']['warehouses'];
                \Log::info('✅ Found warehouses in report_data', [
                        'warehouses' => $reportData['warehouses'],
                        'count' => count($reportData['warehouses']),
                    ]);
            }

            // Map status_temp_spare_parts for spare_parts
            if (isset($data['status_temp_spare_parts']) && !empty($data['status_temp_spare_parts'])) {
                $reportData['status'] = $data['status_temp_spare_parts'];
                \Log::info('✅ Found status_temp_spare_parts and mapped to report_data.status', [
                        'status' => $reportData['status'],
                    ]);
            }
            elseif (isset($data['report_data']['status']) && !empty($data['report_data']['status'])) {
                $reportData['status'] = $data['report_data']['status'];
                \Log::info('✅ Found status in report_data', [
                        'status' => $reportData['status'],
                    ]);
            }

            // Map spare_parts_temp for spare_parts
            if (isset($data['spare_parts_temp'])) {
                if (is_array($data['spare_parts_temp']) && count($data['spare_parts_temp']) > 0) {
                    $reportData['spare_parts'] = $data['spare_parts_temp'];
                    \Log::info('✅ Found spare_parts_temp and mapped to report_data.spare_parts', [
                            'spare_parts' => $reportData['spare_parts'],
                            'count' => count($reportData['spare_parts']),
                        ]);
                }
                else {
                    $reportData['spare_parts'] = [];
                }
            }
            elseif (isset($data['report_data']['spare_parts']) && is_array($data['report_data']['spare_parts']) && count($data['report_data']['spare_parts']) > 0) {
                $reportData['spare_parts'] = $data['report_data']['spare_parts'];
                \Log::info('✅ Found spare_parts in report_data', [
                        'spare_parts' => $reportData['spare_parts'],
                        'count' => count($reportData['spare_parts']),
                    ]);
            }

            // Map the temporary spare_part_filter_temp to report_data.spare_part_filter for spare_parts
            if (isset($data['spare_part_filter_temp'])) {
                $reportData['spare_part_filter'] = $data['spare_part_filter_temp'];
                \Log::info('✅ Found spare_part_filter_temp and mapped to report_data.spare_part_filter', [
                        'spare_part_filter' => $reportData['spare_part_filter'],
                    ]);
            }
            elseif (isset($data['report_data']['spare_part_filter']) && !empty($data['report_data']['spare_part_filter'])) {
                $reportData['spare_part_filter'] = $data['report_data']['spare_part_filter'];
                \Log::info('✅ Found spare_part_filter in report_data', [
                        'spare_part_filter' => $reportData['spare_part_filter'],
                    ]);
            }
            else {
                // Default to 'specific' if spare_parts are selected, otherwise 'all'
                if (isset($data['spare_parts_temp']) && is_array($data['spare_parts_temp']) && count($data['spare_parts_temp']) > 0) {
                    $reportData['spare_part_filter'] = 'specific';
                    \Log::info('✅ Set spare_part_filter to "specific" because spare_parts_temp has values', [
                            'spare_parts_temp' => $data['spare_parts_temp'],
                        ]);
                }
                else {
                    $reportData['spare_part_filter'] = 'all';
                    \Log::info('✅ Set spare_part_filter to "all" (default)');
                }
            }

            // Map status_temp_maintenance for maintenance
            if (isset($data['status_temp_maintenance']) && !empty($data['status_temp_maintenance'])) {
                $reportData['status'] = $data['status_temp_maintenance'];
                \Log::info('✅ Found status_temp_maintenance and mapped to report_data.status', [
                        'status' => $reportData['status'],
                    ]);
            }
            elseif (isset($data['report_data']['status']) && !empty($data['report_data']['status'])) {
                $reportData['status'] = $data['report_data']['status'];
                \Log::info('✅ Found status in report_data', [
                        'status' => $reportData['status'],
                    ]);
            }

            // Map wo_type_temp_maintenance for maintenance
            if (isset($data['wo_type_temp_maintenance']) && !empty($data['wo_type_temp_maintenance'])) {
                $reportData['wo_type'] = $data['wo_type_temp_maintenance'];
                \Log::info('✅ Found wo_type_temp_maintenance and mapped to report_data.wo_type', [
                        'wo_type' => $reportData['wo_type'],
                    ]);
            }
            elseif (isset($data['report_data']['wo_type']) && !empty($data['report_data']['wo_type'])) {
                $reportData['wo_type'] = $data['report_data']['wo_type'];
                \Log::info('✅ Found wo_type in report_data', [
                        'wo_type' => $reportData['wo_type'],
                    ]);
            }


            // Ensure all expected fields exist in reportData, even if null
            // This helps with debugging and ensures consistency
            $expectedFields = [
                    'agencies', 'vehicle_types', 'vehicles', 'vehicle_filter',
                    'disbursement_date_from', 'disbursement_date_to', 'receipt_date',
                    'drivers', 'driver_filter',
                    'expires_at_from', 'expires_at_to', 'license_status', 'insurance_status',
                    'opened_at_from', 'opened_at_to', 'closed_at_from', 'closed_at_to',
                    'status', 'wo_type',
                    'warehouses', 'spare_parts', 'spare_part_filter',
                    'issue_date_from', 'issue_date_to',
                    'is_active', 'license_expires_at_from', 'license_expires_at_to',
                    'assignment_date_from', 'assignment_date_to',
                    'accident_date_from', 'accident_date_to', 'severity', 'accident_type',
                    'decommission_date_from', 'decommission_date_to',
                    'acquired_date_from', 'acquired_date_to', 'acquisition_type',
                    'date_from', 'date_to',
                ];

            foreach ($expectedFields as $field) {
                if (!isset($reportData[$field])) {
                    $reportData[$field] = null;
                }
            }

            // Log what we're about to save
            \Log::info('Report data before save', [
                    'type' => $data['type'],
                    'reportData' => $reportData,
                    'has_disbursement_date_from' => isset($reportData['disbursement_date_from']),
                    'disbursement_date_from_value' => $reportData['disbursement_date_from'] ?? 'not set',
                    'has_disbursement_date_to' => isset($reportData['disbursement_date_to']),
                    'disbursement_date_to_value' => $reportData['disbursement_date_to'] ?? 'not set',
                    'has_vehicle_types' => isset($reportData['vehicle_types']),
                    'vehicle_types' => $reportData['vehicle_types'] ?? 'not set',
                    'vehicle_types_is_array' => is_array($reportData['vehicle_types'] ?? null),
                    'vehicle_types_count' => is_array($reportData['vehicle_types'] ?? null) ? count($reportData['vehicle_types']) : 'N/A',
                ]);

            Report::create([
                    'type' => $data['type'],
                    'title' => $data['title'],
                    'description' => $data['description'] ?? null,
                    'data' => $reportData,
                    'status' => 'draft',
                    'created_by' => auth()->id(),
                ]);

            Notification::make()
                ->success()
                ->title('تم إنشاء التقرير')
                ->body('تم إنشاء التقرير بنجاح.')
                ->send();
        }),
        ])
            ->emptyStateHeading('لا توجد تقارير')
            ->emptyStateDescription('ابدأ بإنشاء تقرير جديد')
            ->emptyStateIcon('heroicon-o-document-text');
    }

    protected function exportToPdf(Report $report)
    {
        $arabic = new Arabic();
        $reportDataService = new ReportDataService();

        // Process Arabic text to fix rendering issues
        $typeLabel = $arabic->utf8Glyphs(Report::TYPES[$report->type] ?? $report->type, 50, false);
        $title = $arabic->utf8Glyphs($report->title, 50, false);
        $description = $report->description ? $arabic->utf8Glyphs($report->description, 50, false) : null;
        $status = $arabic->utf8Glyphs($report->status === 'draft' ? 'مسودة' : ($report->status === 'completed' ? 'مكتمل' : 'مؤرشف'), 50, false);
        $creatorName = $arabic->utf8Glyphs($report->creator->name ?? 'غير محدد', 50, false);

        // Get actual report data from database
        $reportData = $reportDataService->getReportData($report);

        // Process report filters/parameters for display
        $processedData = [];
        $fieldLabels = [
            'agencies' => 'الجهات',
            'vehicle_filter' => 'المركبات',
            'vehicles' => 'اختر المركبات',
            'disbursement_date_from' => 'تاريخ الصرف من',
            'disbursement_date_to' => 'تاريخ الصرف إلى',
            'receipt_date' => 'تاريخ الاستلام',
            'expires_at_from' => 'تاريخ الانتهاء من',
            'expires_at_to' => 'تاريخ الانتهاء إلى',
            'license_status' => 'حالة الرخصة',
            'insurance_status' => 'حالة التأمين',
            'opened_at_from' => 'تاريخ الفتح من',
            'opened_at_to' => 'تاريخ الفتح إلى',
            'closed_at_from' => 'تاريخ الإغلاق من',
            'closed_at_to' => 'تاريخ الإغلاق إلى',
            'status' => 'الحالة',
            'wo_type' => 'نوع الصيانة',
            'warehouses' => 'المستودعات',
            'spare_part_filter' => 'قطع الغيار',
            'spare_parts' => 'اختر قطع الغيار',
            'issue_date_from' => 'تاريخ الصرف من',
            'issue_date_to' => 'تاريخ الصرف إلى',
            'driver_filter' => 'السائقين',
            'drivers' => 'اختر السائقين',
            'is_active' => 'الحالة',
            'license_expires_at_from' => 'تاريخ انتهاء الرخصة من',
            'license_expires_at_to' => 'تاريخ انتهاء الرخصة إلى',
            'assignment_date_from' => 'تاريخ التكليف من',
            'assignment_date_to' => 'تاريخ التكليف إلى',
            'accident_date_from' => 'تاريخ الحادث من',
            'accident_date_to' => 'تاريخ الحادث إلى',
            'severity' => 'الشدة',
            'accident_type' => 'نوع الحادث',
            'decommission_date_from' => 'تاريخ الخردة من',
            'decommission_date_to' => 'تاريخ الخردة إلى',
            'acquired_date_from' => 'تاريخ الاستلام من',
            'acquired_date_to' => 'تاريخ الاستلام إلى',
            'acquisition_type' => 'نوع الاستلام',
            'vehicle_types' => 'نوع المركبة',
        ];

        if ($report->data && is_array($report->data)) {
            foreach ($report->data as $key => $value) {
                // Get Arabic label for the field
                $label = $fieldLabels[$key] ?? $key;
                $processedKey = $arabic->utf8Glyphs($label, 50, false);

                // Format the value based on type
                if (is_array($value)) {
                    // Handle arrays (like agencies, vehicles)
                    if ($key === 'agencies') {
                        // Get agency names
                        $agencyIds = $value;
                        $agencyNames = Agency::whereIn('id', $agencyIds)
                            ->pluck('agency_name')
                            ->toArray();
                        $processedValue = array_map(fn($v) => $arabic->utf8Glyphs($v, 50, false), $agencyNames);
                    }
                    elseif ($key === 'vehicles') {
                        // Get vehicle details
                        $vehicleIds = $value;
                        $vehicles = Vehicle::whereIn('id', $vehicleIds)
                            ->get()
                            ->map(fn($v) => "{$v->id} - {$v->vehicle_type} - رقم عسكري: {$v->military_no}")
                            ->toArray();
                        $processedValue = array_map(fn($v) => $arabic->utf8Glyphs($v, 50, false), $vehicles);
                    }
                    elseif ($key === 'warehouses') {
                        // Get warehouse names
                        $warehouseIds = $value;
                        $warehouseNames = Warehouse::whereIn('id', $warehouseIds)
                            ->pluck('name')
                            ->toArray();
                        $processedValue = array_map(fn($v) => $arabic->utf8Glyphs($v, 50, false), $warehouseNames);
                    }
                    elseif ($key === 'spare_parts') {
                        // Get spare part details
                        $sparePartIds = $value;
                        $spareParts = SparePart::whereIn('id', $sparePartIds)
                            ->get()
                            ->map(fn($p) => "{$p->name} ({$p->sku})")
                            ->toArray();
                        $processedValue = array_map(fn($v) => $arabic->utf8Glyphs($v, 50, false), $spareParts);
                    }
                    elseif ($key === 'drivers') {
                        // Get driver details
                        $driverIds = $value;
                        $drivers = Driver::whereIn('id', $driverIds)
                            ->get()
                            ->map(fn($d) => "{$d->id} - {$d->full_name} - رقم عسكري: {$d->military_no}")
                            ->toArray();
                        $processedValue = array_map(fn($v) => $arabic->utf8Glyphs($v, 50, false), $drivers);
                    }
                    elseif ($key === 'vehicle_types') {
                        // Get vehicle types
                        $processedValue = array_map(fn($v) => $arabic->utf8Glyphs($v), $value);
                    }
                    else {
                        $processedValue = array_map(fn($v) => $arabic->utf8Glyphs($v, 50, false), $value);
                    }
                    $processedData[$processedKey] = $processedValue;
                }
                else {
                    // Handle single values
                    if ($key === 'vehicle_filter') {
                        $processedValue = $value === 'all'
                            ? $arabic->utf8Glyphs('جميع المركبات', 50, false)
                            : $arabic->utf8Glyphs('مركبات معينة', 50, false);
                    }
                    elseif ($key === 'driver_filter') {
                        $processedValue = $value === 'all'
                            ? $arabic->utf8Glyphs('جميع السائقين', 50, false)
                            : $arabic->utf8Glyphs('سائقين معينين', 50, false);
                    }
                    elseif (in_array($key, ['disbursement_date_from', 'disbursement_date_to', 'receipt_date', 'expires_at_from', 'expires_at_to', 'opened_at_from', 'opened_at_to', 'closed_at_from', 'closed_at_to', 'issue_date_from', 'issue_date_to', 'license_expires_at_from', 'license_expires_at_to', 'assignment_date_from', 'assignment_date_to', 'accident_date_from', 'accident_date_to', 'decommission_date_from', 'decommission_date_to', 'acquired_date_from', 'acquired_date_to']) && $value) {
                        // Format dates
                        try {
                            $date = \Carbon\Carbon::parse($value);
                            $processedValue = $arabic->utf8Glyphs($date->format('Y-m-d'), 50, false);
                        }
                        catch (\Exception $e) {
                            $processedValue = $arabic->utf8Glyphs($value ?? '', 50, false);
                        }
                    }
                    elseif ($key === 'license_status') {
                        $statusMap = [
                            'ACTIVE' => 'نشط',
                            'EXPIRED' => 'منتهي',
                            'CANCELLED' => 'ملغي',
                        ];
                        $processedValue = $arabic->utf8Glyphs($statusMap[$value] ?? $value, 50, false);
                    }
                    elseif ($key === 'insurance_status') {
                        $statusMap = [
                            'ACTIVE' => 'نشط',
                            'EXPIRED' => 'منتهي',
                            'CANCELLED' => 'ملغي',
                        ];
                        $processedValue = $arabic->utf8Glyphs($statusMap[$value] ?? $value, 50, false);
                    }
                    elseif ($key === 'status' && $report->type === 'maintenance') {
                        $statusMap = [
                            'OPEN' => 'مفتوح',
                            'IN_PROGRESS' => 'قيد التنفيذ',
                            'CLOSED' => 'مغلق',
                            'CANCELLED' => 'ملغي',
                        ];
                        $processedValue = $arabic->utf8Glyphs($statusMap[$value] ?? $value, 50, false);
                    }
                    elseif ($key === 'wo_type') {
                        $typeMap = [
                            'PREVENTIVE' => 'وقائية',
                            'CORRECTIVE' => 'تصحيحية',
                            'EMERGENCY' => 'طارئة',
                        ];
                        $processedValue = $arabic->utf8Glyphs($typeMap[$value] ?? $value, 50, false);
                    }
                    elseif ($key === 'spare_part_filter') {
                        $processedValue = $value === 'all'
                            ? $arabic->utf8Glyphs('جميع قطع الغيار', 50, false)
                            : $arabic->utf8Glyphs('قطع غيار معينة', 50, false);
                    }
                    elseif ($key === 'is_active' && $report->type === 'drivers') {
                        $statusMap = [
                            '1' => 'نشط',
                            '0' => 'غير نشط',
                            true => 'نشط',
                            false => 'غير نشط',
                        ];
                        $processedValue = $arabic->utf8Glyphs($statusMap[$value] ?? ($value ? 'نشط' : 'غير نشط'), 50, false);
                    }
                    elseif ($key === 'status' && $report->type === 'spare_parts') {
                        $statusMap = [
                            'available' => 'متوفرة',
                            'issued' => 'مصروفة',
                        ];
                        $processedValue = $arabic->utf8Glyphs($statusMap[$value] ?? $value, 50, false);
                    }
                    elseif ($key === 'severity' && $report->type === 'accidents') {
                        $severityMap = [
                            'MINOR' => 'بسيط',
                            'MODERATE' => 'متوسط',
                            'SEVERE' => 'شديد',
                            'FATAL' => 'مميت',
                        ];
                        $processedValue = $arabic->utf8Glyphs($severityMap[$value] ?? $value, 50, false);
                    }
                    elseif ($key === 'status' && $report->type === 'scrapped_vehicles') {
                        $statusMap = [
                            'PENDING' => 'قيد الانتظار',
                            'APPROVED' => 'موافق عليه',
                            'EXECUTED' => 'منفذ',
                        ];
                        $processedValue = $arabic->utf8Glyphs($statusMap[$value] ?? $value, 50, false);
                    }
                    else {
                        $processedValue = $arabic->utf8Glyphs($value ?? '', 50, false);
                    }
                    $processedData[$processedKey] = $processedValue;
                }
            }
        }

        // Process Arabic labels
        $labels = [
            'reportType' => $arabic->utf8Glyphs('نوع التقرير', 50, false),
            'title' => $arabic->utf8Glyphs('العنوان', 50, false),
            'description' => $arabic->utf8Glyphs('الوصف', 50, false),
            'status' => $arabic->utf8Glyphs('الحالة', 50, false),
            'createdAt' => $arabic->utf8Glyphs('تاريخ الإنشاء', 50, false),
            'createdBy' => $arabic->utf8Glyphs('أنشأ بواسطة', 50, false),
            'reportData' => $arabic->utf8Glyphs('بيانات التقرير', 50, false),
            'reportTypeLabel' => $arabic->utf8Glyphs('نوع التقرير:'),
            'libya' => $arabic->utf8Glyphs('دولة ليبيا'),
            'ministry' => $arabic->utf8Glyphs('وزارة الداخلية'),
            'administration' => $arabic->utf8Glyphs('الإدارة العامة لشؤون الآليات'),
            'time' => $arabic->utf8Glyphs('الوقت'),
            'date' => $arabic->utf8Glyphs('التاريخ'),
            'approved' => $arabic->utf8Glyphs('يعتمد،،'),
            'directorTitle' => $arabic->utf8Glyphs('مدير الإدارة العامة لشؤون الآليات'),
            'stampPlace' => $arabic->utf8Glyphs('مكان الختم والتوقيع'),
            'reportResults' => $arabic->utf8Glyphs('نتائج التقرير'),
            'summary' => $arabic->utf8Glyphs('ملخص'),
            'details' => $arabic->utf8Glyphs('التفاصيل'),
        ];

        // Get report creation date and time from the report record
        // Convert to Libya timezone (UTC+2) and use 24-hour format
        if ($report->created_at) {
            // Convert to Libya timezone (UTC+2)
            $libyaTime = $report->created_at->setTimezone(new \DateTimeZone('+02:00'));
            $currentDate = $libyaTime->format('Y-m-d');
            $currentTime = $libyaTime->format('H:i'); // 24-hour format (00-23)
        }
        else {
            // Use current time in Libya timezone (UTC+2)
            $libyaTime = now()->setTimezone(new \DateTimeZone('+02:00'));
            $currentDate = $libyaTime->format('Y-m-d');
            $currentTime = $libyaTime->format('H:i'); // 24-hour format (00-23)
        }

        // Logo path - convert to absolute file path for DomPDF
        $logoPath = public_path('images/mio-removebg-preview.png');
        if (file_exists($logoPath)) {
            // Convert to data URI for better compatibility
            $logoData = base64_encode(file_get_contents($logoPath));
            $logoMime = mime_content_type($logoPath);
            $logoPath = 'data:' . $logoMime . ';base64,' . $logoData;
        }
        else {
            $logoPath = null;
        }

        $data = [
            'report' => $report,
            'typeLabel' => $typeLabel,
            'title' => $title,
            'description' => $description,
            'status' => $status,
            'creatorName' => $creatorName,
            'processedData' => $processedData,
            'reportData' => $reportData, // Actual data from database
            'labels' => $labels,
            'currentDate' => $currentDate,
            'currentTime' => $currentTime,
            'logoPath' => $logoPath,
            'arabic' => $arabic, // Pass Arabic processor for template
        ];

        $html = view('filament.pages.reports.general.report-pdf', $data)->render();

        $pdf = Pdf::loadHTML($html)
            ->setPaper('a4', 'landscape')
            ->setOption('defaultFont', 'dejavu sans')
            ->setOption('isRemoteEnabled', true)
            ->setOption('isHtml5ParserEnabled', true)
            ->setOption('isFontSubsettingEnabled', false)
            ->setOption('isPhpEnabled', true);

        $fileName = 'report_' . $report->id . '_' . now()->format('Y-m-d') . '.pdf';

        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, $fileName);
    }

    protected function exportToExcel(Report $report)
    {
        $fileName = 'report_' . $report->id . '_' . now()->format('Y-m-d') . '.xlsx';

        return Excel::download(new ReportExport($report), $fileName);
    }
}
