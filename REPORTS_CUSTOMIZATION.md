# 🎨 دليل تخصيص التقارير - Reports Customization Guide

## 📋 جدول المحتويات
1. [تخصيص الألوان](#تخصيص-الألوان)
2. [إضافة فلاتر للتقارير](#إضافة-فلاتر-للتقارير)
3. [تخصيص الرأس والتذييل](#تخصيص-الرأس-والتذييل)
4. [إضافة رسوم بيانية](#إضافة-رسوم-بيانية)
5. [تصدير Excel/PDF](#تصدير-excelpdf)
6. [إضافة صلاحيات](#إضافة-صلاحيات)

---

## 🎨 تخصيص الألوان

### تغيير لون رأس الجدول
في `resources/views/filament/clusters/reports/layouts/print.blade.php`:

```css
.report-table thead {
    background: #1e40af;  /* الأزرق الافتراضي */
    color: white;
}
```

**أمثلة ألوان بديلة:**
```css
/* أخضر */
background: #059669;

/* أحمر */
background: #dc2626;

/* برتقالي */
background: #ea580c;

/* بنفسجي */
background: #7c3aed;
```

### تخصيص ألوان Status Badges

```css
/* إضافة حالة جديدة */
.status-custom {
    background: #fef3c7;
    color: #92400e;
}
```

**استخدامها في Blade:**
```blade
<span class="status-badge status-custom">حالة مخصصة</span>
```

---

## 🔍 إضافة فلاتر للتقارير

### مثال: فلتر حسب التاريخ

#### 1. تحديث Page Class
```php
<?php
// app/Filament/Clusters/Reports/Pages/VehiclesReport.php

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;

class VehiclesReport extends Page implements HasForms
{
    use InteractsWithForms;
    
    public ?array $data = [];
    
    public function mount(): void
    {
        $this->form->fill([
            'start_date' => now()->startOfMonth(),
            'end_date' => now()->endOfMonth(),
        ]);
    }
    
    public function form(Form $form): Form
    {
        return $form
            ->schema([
                DatePicker::make('start_date')
                    ->label('من تاريخ')
                    ->required(),
                DatePicker::make('end_date')
                    ->label('إلى تاريخ')
                    ->required(),
            ])
            ->statePath('data');
    }
    
    public function getViewData(): array
    {
        $startDate = $this->data['start_date'] ?? null;
        $endDate = $this->data['end_date'] ?? null;
        
        $query = Vehicle::with(['model.manufacturer', 'type', 'agency']);
        
        if ($startDate && $endDate) {
            $query->whereBetween('created_at', [$startDate, $endDate]);
        }
        
        return [
            'vehicles' => $query->orderBy('plate_number')->get(),
            'reportDate' => now()->format('Y-m-d'),
            'reportTime' => now()->format('H:i'),
            'startDate' => $startDate,
            'endDate' => $endDate,
        ];
    }
}
```

#### 2. تحديث Blade View
```blade
<x-filament-panels::page>
    {{-- الفلاتر --}}
    <div class="no-print" style="margin-bottom: 20px;">
        <form wire:submit="$refresh">
            {{ $this->form }}
            
            <div style="margin-top: 15px;">
                <x-filament::button type="submit">
                    تطبيق الفلتر
                </x-filament::button>
            </div>
        </form>
    </div>
    
    {{-- باقي التقرير --}}
    @php
        $data = $this->getViewData();
    @endphp
    
    @extends('filament.clusters.reports.layouts.print', [...])
    
    @section('content')
        @if(isset($data['startDate']) && isset($data['endDate']))
            <div style="margin-bottom: 15px; padding: 10px; background: #eff6ff; border-radius: 6px;">
                <strong>الفترة:</strong> من {{ $data['startDate'] }} إلى {{ $data['endDate'] }}
            </div>
        @endif
        
        {{-- باقي المحتوى --}}
    @endsection
</x-filament-panels::page>
```

### مثال: فلتر حسب الوكالة

```php
use Filament\Forms\Components\Select;

public function form(Form $form): Form
{
    return $form
        ->schema([
            Select::make('agency_id')
                ->label('الوكالة')
                ->options(Agency::pluck('name', 'id'))
                ->searchable()
                ->placeholder('جميع الوكالات'),
        ])
        ->statePath('data');
}

public function getViewData(): array
{
    $query = Vehicle::with(['model.manufacturer', 'type', 'agency']);
    
    if ($agencyId = $this->data['agency_id'] ?? null) {
        $query->where('agency_id', $agencyId);
    }
    
    return [
        'vehicles' => $query->get(),
        // ...
    ];
}
```

---

## 📄 تخصيص الرأس والتذييل

### تغيير شعار الوزارة

في `print.blade.php`:
```blade
<div class="ministry-logo">
    <img src="{{ asset('path/to/your/logo.png') }}" 
         alt="شعار الوزارة" 
         style="width: 100%; height: 100%; object-fit: contain;">
</div>
```

### إضافة معلومات إضافية في الرأس

```blade
<div class="report-header">
    <div class="ministry-logo">...</div>
    <div class="ministry-name">وزارة الداخلية</div>
    <div class="department-name">نظام إدارة مركبات الوزارة</div>
    
    {{-- إضافة جديدة --}}
    <div style="color: #64748b; font-size: 14px; margin-top: 5px;">
        المديرية العامة للنقل والمواصلات
    </div>
    
    <div class="report-title">{{ $title ?? 'تقرير' }}</div>
</div>
```

### تخصيص التوقيعات

```blade
<div class="signatures">
    <div class="signature-box">
        <div class="signature-line"></div>
        <div class="signature-label">المعد</div>
        <div style="font-size: 11px; color: #64748b; margin-top: 5px;">
            قسم التقارير
        </div>
    </div>
    
    <div class="signature-box">
        <div class="signature-line"></div>
        <div class="signature-label">المدير</div>
        <div style="font-size: 11px; color: #64748b; margin-top: 5px;">
            مدير الإدارة
        </div>
    </div>
    
    <div class="signature-box">
        <div class="signature-line"></div>
        <div class="signature-label">المدير العام</div>
        <div style="font-size: 11px; color: #64748b; margin-top: 5px;">
            المديرية العامة
        </div>
    </div>
</div>
```

---

## 📊 إضافة رسوم بيانية

### باستخدام Chart.js

#### 1. إضافة المكتبة في Layout
```blade
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@endpush
```

#### 2. إضافة Canvas في التقرير
```blade
@section('content')
    <div class="summary-box">
        <div class="summary-title">ملخص التقرير</div>
        <div style="max-width: 600px; margin: 20px auto;">
            <canvas id="vehiclesChart"></canvas>
        </div>
    </div>
    
    @push('scripts')
    <script>
        const ctx = document.getElementById('vehiclesChart');
        new Chart(ctx, {
            type: 'pie',
            data: {
                labels: ['نشط', 'غير نشط', 'تحت الصيانة'],
                datasets: [{
                    data: [{{ $activeVehicles }}, {{ $inactiveVehicles }}, {{ $maintenanceVehicles }}],
                    backgroundColor: ['#10b981', '#ef4444', '#f59e0b']
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                    }
                }
            }
        });
    </script>
    @endpush
@endsection
```

---

## 📥 تصدير Excel/PDF

### تصدير Excel باستخدام Laravel Excel

#### 1. تثبيت الحزمة
```bash
composer require maatwebsite/excel
```

#### 2. إنشاء Export Class
```php
<?php
// app/Exports/VehiclesExport.php

namespace App\Exports;

use App\Models\Vehicle;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class VehiclesExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Vehicle::with(['model.manufacturer', 'type', 'agency'])
            ->get()
            ->map(function ($vehicle) {
                return [
                    'رقم اللوحة' => $vehicle->plate_number,
                    'الموديل' => $vehicle->model->name ?? '',
                    'النوع' => $vehicle->type->name ?? '',
                    'سنة الصنع' => $vehicle->manufacture_year,
                    'الوكالة' => $vehicle->agency->name ?? '',
                    'الحالة' => $vehicle->status,
                ];
            });
    }
    
    public function headings(): array
    {
        return [
            'رقم اللوحة',
            'الموديل',
            'النوع',
            'سنة الصنع',
            'الوكالة',
            'الحالة',
        ];
    }
}
```

#### 3. إضافة زر التصدير في Page
```php
use App\Exports\VehiclesExport;
use Maatwebsite\Excel\Facades\Excel;
use Filament\Actions\Action;

protected function getHeaderActions(): array
{
    return [
        Action::make('exportExcel')
            ->label('تصدير Excel')
            ->icon('heroicon-o-arrow-down-tray')
            ->action(fn () => Excel::download(new VehiclesExport, 'vehicles.xlsx')),
    ];
}
```

### تصدير PDF باستخدام DomPDF

#### 1. تثبيت الحزمة
```bash
composer require barryvdh/laravel-dompdf
```

#### 2. إضافة Action
```php
use Barryvdh\DomPDF\Facade\Pdf;

protected function getHeaderActions(): array
{
    return [
        Action::make('exportPdf')
            ->label('تصدير PDF')
            ->icon('heroicon-o-document-arrow-down')
            ->action(function () {
                $data = $this->getViewData();
                $pdf = Pdf::loadView('filament.clusters.reports.pages.vehicles-report-pdf', $data);
                return response()->streamDownload(function () use ($pdf) {
                    echo $pdf->output();
                }, 'vehicles-report.pdf');
            }),
    ];
}
```

---

## 🔐 إضافة صلاحيات

### طريقة 1: باستخدام Policy

#### 1. إنشاء Policy
```bash
php artisan make:policy ReportPolicy
```

#### 2. تعريف الصلاحيات
```php
<?php
// app/Policies/ReportPolicy.php

namespace App\Policies;

use App\Models\User;

class ReportPolicy
{
    public function viewVehiclesReport(User $user): bool
    {
        return $user->hasRole(['admin', 'manager']);
    }
    
    public function viewDriversReport(User $user): bool
    {
        return $user->hasRole(['admin', 'manager', 'hr']);
    }
    
    public function viewMaintenanceReport(User $user): bool
    {
        return $user->hasRole(['admin', 'maintenance_manager']);
    }
}
```

#### 3. تطبيقها في Page
```php
use Illuminate\Support\Facades\Gate;

public static function canAccess(): bool
{
    return Gate::allows('viewVehiclesReport', auth()->user());
}
```

### طريقة 2: باستخدام Middleware

```php
protected static ?string $middleware = ['auth', 'can:view-reports'];
```

### طريقة 3: إخفاء من Navigation
```php
public static function shouldRegisterNavigation(): bool
{
    return auth()->user()->hasRole('admin');
}
```

---

## 🎨 تخصيصات CSS إضافية

### إضافة Watermark
```css
.page::before {
    content: "سري";
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%) rotate(-45deg);
    font-size: 120px;
    color: rgba(220, 38, 38, 0.1);
    font-weight: 700;
    z-index: -1;
    pointer-events: none;
}
```

### تخصيص الطباعة للصفحات المتعددة
```css
@media print {
    .page-break {
        page-break-after: always;
    }
    
    thead {
        display: table-header-group;
    }
    
    tfoot {
        display: table-footer-group;
    }
}
```

### إضافة QR Code
```blade
{{-- استخدام حزمة simple-qrcode --}}
<div style="text-align: center; margin-top: 20px;">
    {!! QrCode::size(100)->generate(url()->current()) !!}
    <p style="font-size: 11px; color: #64748b; margin-top: 5px;">
        امسح للتحقق من صحة التقرير
    </p>
</div>
```

---

## 🚀 تحسينات الأداء

### 1. Caching
```php
use Illuminate\Support\Facades\Cache;

public function getViewData(): array
{
    $vehicles = Cache::remember('vehicles-report', 3600, function () {
        return Vehicle::with(['model.manufacturer', 'type', 'agency'])->get();
    });
    
    return [
        'vehicles' => $vehicles,
        // ...
    ];
}
```

### 2. Lazy Loading للصور
```blade
<img src="{{ $vehicle->image }}" 
     loading="lazy" 
     alt="{{ $vehicle->plate_number }}">
```

### 3. Pagination للتقارير الكبيرة
```php
public function getViewData(): array
{
    return [
        'vehicles' => Vehicle::with(['model', 'type'])
            ->paginate(50),
        // ...
    ];
}
```

---

## 📱 جعل التقارير Responsive

### إضافة Media Queries
```css
@media (max-width: 768px) {
    .report-table {
        font-size: 11px;
    }
    
    .report-table th,
    .report-table td {
        padding: 6px;
    }
    
    .summary-content {
        grid-template-columns: 1fr;
    }
}
```

---

## 🎯 أمثلة متقدمة

### تقرير مع مقارنة شهرية
```php
public function getViewData(): array
{
    $currentMonth = Vehicle::whereMonth('created_at', now()->month)->count();
    $lastMonth = Vehicle::whereMonth('created_at', now()->subMonth()->month)->count();
    $growth = $lastMonth > 0 ? (($currentMonth - $lastMonth) / $lastMonth) * 100 : 0;
    
    return [
        'currentMonth' => $currentMonth,
        'lastMonth' => $lastMonth,
        'growth' => round($growth, 2),
        // ...
    ];
}
```

### تقرير مع إحصائيات متقدمة
```php
public function getViewData(): array
{
    $vehicles = Vehicle::with(['model', 'type', 'agency'])->get();
    
    return [
        'vehicles' => $vehicles,
        'statistics' => [
            'total' => $vehicles->count(),
            'average_age' => $vehicles->avg('manufacture_year'),
            'most_common_type' => $vehicles->groupBy('type_id')
                ->sortByDesc(fn($group) => $group->count())
                ->first()
                ->first()
                ->type
                ->name ?? 'N/A',
        ],
        // ...
    ];
}
```

---

## 📚 موارد إضافية

- [Filament Documentation](https://filamentphp.com/docs)
- [Laravel Excel](https://docs.laravel-excel.com)
- [DomPDF](https://github.com/barryvdh/laravel-dompdf)
- [Chart.js](https://www.chartjs.org)
- [Simple QR Code](https://www.simplesoftware.io/#/docs/simple-qrcode)

---

## 🎉 الخلاصة

يمكنك تخصيص التقارير بالكامل من خلال:
- ✅ تغيير الألوان والتصميم
- ✅ إضافة فلاتر وبحث متقدم
- ✅ تخصيص الرأس والتذييل
- ✅ إضافة رسوم بيانية
- ✅ تصدير Excel/PDF
- ✅ إضافة صلاحيات وأمان
- ✅ تحسين الأداء

الوحدة مرنة جداً وقابلة للتخصيص بالكامل! 🚀

